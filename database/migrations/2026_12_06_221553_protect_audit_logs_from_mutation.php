<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE FUNCTION public.prevent_audit_log_mutation()
            RETURNS trigger
            LANGUAGE plpgsql
            AS \$\$
            BEGIN
                RAISE EXCEPTION
                    'Os registros de auditoria não podem ser alterados ou excluídos.'
                    USING ERRCODE = '55000';

                RETURN NULL;
            END;
            \$\$;
        ");

        DB::unprepared("
            CREATE TRIGGER protect_audit_logs
            BEFORE UPDATE OR DELETE OR TRUNCATE
            ON public.audit_logs
            FOR EACH STATEMENT
            EXECUTE FUNCTION public.prevent_audit_log_mutation();
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS protect_audit_logs
            ON public.audit_logs;
        ");

        DB::unprepared("
            DROP FUNCTION IF EXISTS
            public.prevent_audit_log_mutation();
        ");
    }
};