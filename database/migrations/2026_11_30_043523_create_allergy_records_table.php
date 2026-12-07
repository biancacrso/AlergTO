<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allergy_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('substance_id')
                ->constrained('substances')
                ->restrictOnDelete();

            $table->string('reaction_type', 40);

            $table->text('manifestations');

            $table->string('severity', 20);

            $table->string('confirmation', 20);

            $table->string('source', 30);

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('updated_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('deletion_reason')->nullable();

            $table->softDeletes();

            $table->timestamps();

        });

        // Impede registros ativos duplicados
        // para o mesmo paciente e substância.
        DB::statement("
            CREATE UNIQUE INDEX allergy_records_patient_substance_active_unique
            ON allergy_records (patient_id, substance_id)
            WHERE deleted_at IS NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            DROP INDEX IF EXISTS allergy_records_patient_substance_active_unique
        ");

        Schema::dropIfExists('allergy_records');
    }
};