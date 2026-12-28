```
UPDATE encounters e
SET provider_id = p.provider_id
FROM (
    SELECT DISTINCT ON (e.id)
        e.id AS encounter_id,
        p.id AS provider_id
    FROM encounters e
    JOIN providers p
        ON p.tenant_id = e.tenant_id
    ORDER BY e.id, random()
) p
WHERE e.id = p.encounter_id;
```

# Before
```
QUERY PLAN                                                                        
-----------------------------------
 Sort  (cost=351.35..351.58 rows=93 width=30) (actual time=6.506..6.517 rows=97 loops=1)
   Sort Key: service_date
   Sort Method: quicksort  Memory: 30kB
   Buffers: shared hit=154
   ->  Bitmap Heap Scan on encounters  (cost=43.31..348.31 rows=93 width=30) (actual time=0.299..2.096 rows=97 loops=1)
         Recheck Cond: (tenant_id = 3)
         Filter: ((deleted_at IS NULL) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date))
         Rows Removed by Filter: 1903
         Heap Blocks: exact=141
         Buffers: shared hit=151
         ->  Bitmap Index Scan on encounters_tenant_id_member_id_index  (cost=0.00..43.28 rows=2000 width=0) (actual time=0.237..0.237 rows=2000 loops=1)
               Index Cond: (tenant_id = 3)
               Buffers: shared hit=10
 Planning:
   Buffers: shared hit=119
 Planning Time: 5.117 ms
 Execution Time: 8.056 ms
(17 rows)
```

# After
```
QUERY PLAN                                                                     
-----------------------------------
 Sort  (cost=199.50..199.73 rows=93 width=30) (actual time=0.962..0.973 rows=97 loops=1)
   Sort Key: service_date
   Sort Method: quicksort  Memory: 30kB
   Buffers: shared hit=81
   ->  Bitmap Heap Scan on encounters  (cost=5.47..196.46 rows=93 width=30) (actual time=0.431..0.894 rows=97 loops=1)
         Recheck Cond: ((tenant_id = 3) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date) AND (deleted_at IS NULL))
         Heap Blocks: exact=76
         Buffers: shared hit=81
         ->  Bitmap Index Scan on encounters_tenant_service_date_idx  (cost=0.00..5.45 rows=93 width=0) (actual time=0.389..0.390 rows=97 loops=1)
               Index Cond: ((tenant_id = 3) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date))
               Buffers: shared hit=5
 Planning:
   Buffers: shared hit=52 read=1
 Planning Time: 1.151 ms
 Execution Time: 1.056 ms
(15 rows)
```


# After removing "AND deleted_at IS NULL"
```
QUERY PLAN                                                                        
-----------------------------------
 Sort  (cost=351.35..351.58 rows=93 width=30) (actual time=1.737..1.746 rows=97 loops=1)
   Sort Key: service_date
   Sort Method: quicksort  Memory: 30kB
   Buffers: shared hit=148
   ->  Bitmap Heap Scan on encounters  (cost=43.31..348.31 rows=93 width=30) (actual time=0.326..1.668 rows=97 loops=1)
         Recheck Cond: (tenant_id = 3)
         Filter: ((service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date))
         Rows Removed by Filter: 1903
         Heap Blocks: exact=141
         Buffers: shared hit=148
         ->  Bitmap Index Scan on encounters_tenant_id_member_id_index  (cost=0.00..43.28 rows=2000 width=0) (actual time=0.265..0.265 rows=2000 loops=1)
               Index Cond: (tenant_id = 3)
               Buffers: shared hit=7
 Planning Time: 0.280 ms
 Execution Time: 1.823 ms
(15 rows)
```

# Equivalent Queries
```
-- 1
SELECT TOP 20 MemberId, LastName + ', ' + FirstName AS FullName, ISNULL(Phone, 'n/a') AS Phone
FROM dbo.Members WITH (NOLOCK)
WHERE TenantId = @TenantId AND LastName LIKE 'smi%'
ORDER BY LastName;
```

```
SELECT member_id as MemberId, last_name || ', ' || first_name AS FullName, COALEASE(phone, 'n/a') AS Phone
FROM members
WHERE tenent_id = :tenant_id AND last_name ILIKE 'smi%'
ORDER BY last_name
LIMIT 20;
```
---
```
-- 2
SELECT e.ProviderId, COUNT(*) AS Visits
FROM dbo.Encounters e
WHERE e.ServiceDate >= DATEADD(day, -90, GETDATE()) AND e.Status = 'Completed'
GROUP BY e.ProviderId
HAVING COUNT(*) > 10;
```

```
SELECT e.provider_id ProviderId, COUNT(*) AS Visits
FROM encounters e
WHERE e.service_date >= CURRENT_DATE - 90 AND e.status = 'Completed'
GROUP BY e.provider_id
HAVING COUNT(*) > 10;
```
---
```
-- 3
SELECT MemberId, DATEDIFF(year, Dob, GETDATE()) AS Age, IIF(IsActive = 1, 'Y', 'N') AS Active
FROM dbo.Members;
```

```
SELECT member_id MemberId, EXTRACT(YEAR FROM AGE(CURRENT_DATE, dob))::INT AS Age,
CASE WHEN is_active = 1 THEN 'Y' ELSE 'N' END AS Active
FROM members;
```
---
```
-- 4
SELECT MemberId, JSON_VALUE(Meta, '$.language') AS Language
FROM dbo.Members
WHERE JSON_VALUE(Meta, '$.interpreter') = 'true';
```

```
SELECT member_id MemberId, meta->>'language' AS Language
FROM members
WHERE meta->>'interpreter' = 'true';
```
---
```
-- 5
MERGE dbo.Providers AS t
USING (SELECT @TenantId AS TenantId, @Npi AS Npi, @LastName AS LastName) AS s
ON t.TenantId = s.TenantId AND t.Npi = s.Npi
WHEN MATCHED THEN UPDATE SET LastName = s.LastName
WHEN NOT MATCHED THEN INSERT (TenantId, Npi, LastName) VALUES (s.TenantId, s.Npi, s.LastName);
```

```
INSERT INTO providers (tenant_id, npi, last_name)
VALUES (:TenantId, :Npi, :LastName)
ON CONFLICT (tenant_id, npi)
DO UPDATE
SET last_name = EXCLUDED.last_name;
```
