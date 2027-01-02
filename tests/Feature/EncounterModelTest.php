<?php

declare(strict_types=1);

use App\Enums\EncounterStatus;
use App\Models\Diagnosis;
use App\Models\Encounter;
use App\Models\Member;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

use function PHPUnit\Framework\assertSame;
use function Termwind\parse;

class EncounterModelTest extends TestCase
{
    use DatabaseTransactions;

    public function test_status_is_cast_to_the_enum(): void
    {
        $encounter = Encounter::factory()->completed()->create();
        $this->assertSame(EncounterStatus::Completed, $encounter->fresh()->status);
    }

    public function test_the_date_range_scope_is_inclusive_on_both_ends(): void
    {
        $tenant = Tenant::factory()->create();
        $member = Member::factory()->for($tenant)->create();

        foreach(['2026-01-01', '2026-03-01', '2026-03-31', '2026-04-01'] as $serviceDate){
            Encounter::factory()->for($tenant)->for($member)->create(['service_date' => $serviceDate]);
        }

        $count = Encounter::query()
            ->forDateRange(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'))
            ->count();

        $this->assertSame(2, $count);
    }

    public function test_pivot_data_is_stored_on_encounter_diagnoses(): void
    {
        $encounter = Encounter::factory()->create();
        $diabetes = Diagnosis::factory()->create(['icd10_code' => 'E11.9']);

        $encounter->diagnoses()->attach($diabetes->id, ['is_primary' => true]);

        $this->assertTrue($encounter->diagnoses()->first()->pivot->is_primary);
    }

    public function test_diagnosis_links_are_reachable_through_encounters(): void
    {
        // TODO: a member with 2 encounters, each with 2 diagnoses -> $member->encounterDiagnoses()->count() === 4
        $tenant = Tenant::factory()->create();
        $member = Member::factory()->for($tenant)->create();

        $encounter1 = Encounter::factory()->for($tenant)->for($member)->create();
        $encounter2 = Encounter::factory()->for($tenant)->for($member)->create();

        $encounter1->diagnoses()->attach([Diagnosis::factory()->create()]);
        $encounter1->diagnoses()->attach([Diagnosis::factory()->create()]);

        $encounter2->diagnoses()->attach([Diagnosis::factory()->create()]);
        $encounter2->diagnoses()->attach([Diagnosis::factory()->create()]);

        $this->assertSame(4, $member->encounterDiagnoses()->count());

    }

    public function test_a_member_and_its_encounters_share_a_tenant(): void
    {
        // TODO: use recycle($tenant) and assert every encounter's tenant_id matches
        $tenant = Tenant::factory()->create();
        $member = Member::factory()
            ->recycle($tenant)
            ->has(Encounter::factory())
            ->create();

        $memberTenant = $member->tenant_id;
        $encounterTenant = $member->encounters->first()->tenant_id;

        $this->assertSame($memberTenant, $encounterTenant);
    }

    public function test_the_mrn_is_normalized_on_save(): void
    {
        // TODO: create a member with mrn ' mrn-00042 ' and assert it is stored as 'MRN-00042'
        $tenant = Tenant::factory()->create();
        $member = Member::factory()->for($tenant)->create(['mrn' => 'mrn-00042']);

        $this->assertSame($member->mrn, 'MRN-00042');

    }
}
