<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);

            $table->char('cns', 15)->unique();

            $table->char('cpf', 11)
                ->nullable()
                ->unique();

            $table->date('birth_date');

            $table->foreignId('reference_unit_id')
                ->nullable()
                ->constrained('health_units')
                ->nullOnDelete();

            $table->string('allergy_status', 30)
                ->default('not_investigated');

            $table->foreignId('allergy_status_updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('allergy_status_updated_at')
                ->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('updated_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('deletion_reason')
                ->nullable();

            $table->softDeletes();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};