<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Diagnosis;
use App\Models\Encounter;
use App\Models\Member;
use App\Models\Provider;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class ClinicLabSeeder extends Seeder
{
    private const ENCOUNTERS = 10_000;

    public function run(): void
    {
        /*

        // Old seeder code. Left for reference puppose

        DB::statement(<<<'SQL'
        INSERT INTO tenants(name, code, settings, created_at, updated_at)
        SELECT 'Tenant ' || n, 'T' || n, '{}', now(), now()
        FROM generate_series(1,5) AS n
        SQL);

        DB::statement(<<<'SQL'
        INSERT INTO members(uuid, tenant_id, mrn, first_name, last_name, dob, status, meta, created_at, updated_at)
        SELECT  gen_random_uuid(),
                (n % 5) + 1,
                'MRN-' || n,
                'First' || n,
                'Last' || n,
                date '1940-01-01' + (random() * 25000)::int,
                'active',
                '{}',
                now(),
                now()
        FROM generate_series(1, 2000) AS n
        SQL);

        DB::statement(<<<'SQL'
        INSERT INTO providers(tenant_id, npi, first_name, last_name, speciality, is_active, created_at, updated_at)
        SELECT  (n % 5) + 1,
                lpad(n::text, 10, '0'),
                'Prov First' || n,
                'Prov Last' || n,
                '{}',
                true,
                now(),
                now()
        FROM generate_series(1, 200) AS n
        SQL);

        DB::statement(<<<'SQL'
        INSERT INTO encounters(tenant_id, member_id, provider_id, service_date, status, type, created_at, updated_at)
        SELECT  m.tenant_id,
                m.id,
                NULL,
                date '2024-01-01' + (random() * 700)::int,
                (ARRAY['scheduled', 'completed', 'cancelled'])[1 + floor(random() * 3)::int],
                (ARRAY['awv', 'office_visit', 'telehealth'])[1 + floor(random() * 3)::int],
                now(),
                now()
        FROM generate_series(1, ?::int) AS n
        JOIN members m on m.id = 1 + (n % 2000)
        SQL, [self::ENCOUNTERS]);

        // Fresh statistics so the planner sees the real row counts.
        DB::statement('ANALYZE');

        */

        $this->call(DiagnosisSeeder::class);

        $diagnoses = Diagnosis::all();

        Tenant::factory()->count(3)->create()->each(function (Tenant $tenant) use ($diagnoses): void {
            $providers = Provider::factory()->count(10)->for($tenant)->create();

            Member::factory()
                ->count(100)
                ->for($tenant)
                ->create()
                ->each(function (Member $member) use ($tenant, $providers, $diagnoses): void {
                    Encounter::factory()
                        ->count(fake()->numberBetween(1, 6))
                        ->for($tenant)
                        ->for($member)
                        ->state(fn (): array => ['provider_id' => $providers->random()->id])
                        ->create()
                        ->each(function (Encounter $encounter) use ($diagnoses): void {
                            // TODO: attach 1-3 random diagnoses: exactly one with is_primary = true;
                            // with the help of Claude
                            $pivotRows = $diagnoses
                                ->shuffle()
                                ->take(fake()->numberBetween(1, 3))
                                ->mapWithKeys(fn (Diagnosis $diagnosis, int $index): array => [
                                    $diagnosis->id => ['is_primary' => $index === 0],
                                ])
                                ->all();

                            $encounter->diagnoses()->attach($pivotRows);

                        });
                });

        });
    }
}
