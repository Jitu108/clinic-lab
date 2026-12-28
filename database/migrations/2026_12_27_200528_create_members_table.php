<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique(); // public identifier for URLs and exports
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('mrn', 50);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('dob');
            $table->string('status', 20)->default('active'); // MemberStatus backing values
            $table->jsonb('meta')->default('{}');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'mrn']); // an MRN is unique inside one tenant, not globally
            $table->index(['tenant_id', 'last_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
