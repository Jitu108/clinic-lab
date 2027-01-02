<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Override;

class Member extends Model
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $fillable = ['mrn', 'first_name', 'last_name', 'dob', 'status', 'meta'];

    #[Override]
    protected static function booted()
    {
        static::creating(function (Member $member): void {
            $member->uuid ??= (string) Str::uuid();
        });
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'status' => MemberStatus::class,
            'meta' => 'array',
        ];
    }

    // With the help of Claude
    #[Override]
    public function uniqueIds()
    {
        return ['uuid'];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class);
    }

    public function encounterDiagnoses(): HasManyThrough
    {
        return $this->hasManyThrough(EncounterDiagnosis::class, Encounter::class);
    }

    // FullName Accessor
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "{$this->last_name}, {$this->first_name}"
        );
    }

    // mrn Mutator
    protected function mrn(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value === null ? null : strtoupper(trim($value))
        );
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
