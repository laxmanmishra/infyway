<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS model_has_roles_model_id_model_type_index');
        DB::statement('DROP INDEX IF EXISTS model_has_permissions_model_id_model_type_index');
        DB::statement('DROP INDEX IF EXISTS model_has_roles_model_id_model_type_index_new');
        DB::statement('DROP INDEX IF EXISTS model_has_permissions_model_id_model_type_index_new');
        DB::statement('DROP INDEX IF EXISTS model_has_roles_tenant_id_index');
        DB::statement('DROP INDEX IF EXISTS model_has_permissions_tenant_id_index');

        if (Schema::hasTable('model_has_roles')) {
            if (Schema::hasTable('model_has_roles_old')) {
                Schema::drop('model_has_roles_old');
            }
            Schema::rename('model_has_roles', 'model_has_roles_old');

            Schema::create('model_has_roles', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->unsignedBigInteger('tenant_id');

                $table->index(['model_id', 'model_type'], 'model_has_roles_model_id_model_type_index_new');
                $table->index('tenant_id', 'model_has_roles_tenant_id_index');

                $table->primary(['tenant_id', 'role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            DB::statement(
                "INSERT INTO model_has_roles (role_id, model_type, model_id, tenant_id)\n".
                "SELECT m.role_id, m.model_type, m.model_id, COALESCE(u.tenant_id, 0)\n".
                "FROM model_has_roles_old m\n".
                "LEFT JOIN users u ON u.id = m.model_id\n"
            );

            Schema::drop('model_has_roles_old');
        }

        if (Schema::hasTable('model_has_permissions')) {
            if (Schema::hasTable('model_has_permissions_old')) {
                Schema::drop('model_has_permissions_old');
            }
            Schema::rename('model_has_permissions', 'model_has_permissions_old');

            Schema::create('model_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->unsignedBigInteger('tenant_id');

                $table->index(['model_id', 'model_type'], 'model_has_permissions_model_id_model_type_index_new');
                $table->index('tenant_id', 'model_has_permissions_tenant_id_index');

                $table->primary(['tenant_id', 'permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            DB::statement(
                "INSERT INTO model_has_permissions (permission_id, model_type, model_id, tenant_id)\n".
                "SELECT m.permission_id, m.model_type, m.model_id, COALESCE(u.tenant_id, 0)\n".
                "FROM model_has_permissions_old m\n".
                "LEFT JOIN users u ON u.id = m.model_id\n"
            );

            Schema::drop('model_has_permissions_old');
        }
    }

    public function down(): void
    {
        // Irreversible in practice for sqlite; no down migration.
    }
};
