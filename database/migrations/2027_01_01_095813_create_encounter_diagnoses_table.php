<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('encounter_diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encounter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('diagnosis_id')->constrained()->restrictOnDelete();
            $table->boolean('is_primary')->default('false');
            $table->timestamps();

            $table->unique(['encounter_id', 'diagnosis_id']);
        });

        DB::statement('CREATE UNIQUE INDEX encounter_diagnoses_one_primary ON encounter_diagnoses(encounter_id) WHERE is_primary');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Removed CONCURRENTLY as claude asked to - PostgreSQL doesn't allow it inside a transaction
        DB::statement('DROP INDEX IF EXISTS encounter_diagnoses_one_primary');

        Schema::dropIfExists('encounter_diagnoses');
    }
};
