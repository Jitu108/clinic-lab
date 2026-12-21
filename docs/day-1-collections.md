// TODO: members split into seniors (>= 65) and the rest. Hint: partition()
> [$s, $o] = $patients -> partition(fn ($patient): bool => $patient['age'] >= 65);

// TODO: a dictionary id => name. Hint: pluck('name', 'id')
> $patients -> pluck('name', 'id');

// TODO: the oldest patient on Medicaid, or null. Hint: where()->sortByDesc()->first()
> $patients -> where('plan', '=', 'Medicaid');
