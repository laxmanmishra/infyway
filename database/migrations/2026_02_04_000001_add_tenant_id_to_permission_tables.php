<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        $rolesNameGuardUnique = null;

        if ($driver === 'mysql') {
            $database = DB::connection()->getDatabaseName();

            $rows = DB::select(
                'select index_name, group_concat(column_name order by seq_in_index) as cols
                from information_schema.statistics
                where table_schema = ? and table_name = ? and non_unique = 0
                group by index_name',
                [$database, 'roles']
            );

            foreach ($rows as $row) {
                $cols = strtolower((string) ($row->cols ?? ''));
                if ($cols === 'name,guard_name') {
                    $rolesNameGuardUnique = (string) $row->index_name;
                    break;
                }
            }
        }

        Schema::table('roles', function (Blueprint $table) {
            if (! Schema::hasColumn('roles', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                $table->index('tenant_id', 'roles_tenant_id_index');
            }
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            if (! Schema::hasColumn('model_has_roles', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('role_id');
                $table->index('tenant_id', 'model_has_roles_tenant_id_index');
            }
        });

        Schema::table('model_has_permissions', function (Blueprint $table) {
            if (! Schema::hasColumn('model_has_permissions', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('permission_id');
                $table->index('tenant_id', 'model_has_permissions_tenant_id_index');
            }
        });

        if ($driver !== 'sqlite') {
            Schema::table('roles', function (Blueprint $table) {
                if (Schema::getConnection()->getDriverName() === 'mysql') {
                    $database = DB::connection()->getDatabaseName();

                    $rows = DB::select(
                        'select index_name, group_concat(column_name order by seq_in_index) as cols
                        from information_schema.statistics
                        where table_schema = ? and table_name = ? and non_unique = 0
                        group by index_name',
                        [$database, 'roles']
                    );

                    $found = null;

                    foreach ($rows as $row) {
                        $cols = strtolower((string) ($row->cols ?? ''));
                        if ($cols === 'name,guard_name') {
                            $found = (string) $row->index_name;
                            break;
                        }
                    }

                    if ($found) {
                        $table->dropUnique($found);
                    }
                } else {
                    $table->dropUnique('roles_name_guard_name_unique');
                }

                $table->unique(['tenant_id', 'name', 'guard_name'], 'roles_tenant_name_guard_unique');
            });

            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropPrimary('model_has_roles_role_model_type_primary');
                $table->primary(['tenant_id', 'role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropPrimary('model_has_permissions_permission_model_type_primary');
                $table->primary(['tenant_id', 'permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver !== 'sqlite') {
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropPrimary('model_has_permissions_permission_model_type_primary');
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropPrimary('model_has_roles_role_model_type_primary');
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            Schema::table('roles', function (Blueprint $table) {
                $table->dropUnique('roles_tenant_name_guard_unique');
                $table->unique(['name', 'guard_name'], 'roles_name_guard_name_unique');
            });
        }

        Schema::table('model_has_permissions', function (Blueprint $table) {
            if (Schema::hasColumn('model_has_permissions', 'tenant_id')) {
                $table->dropIndex('model_has_permissions_tenant_id_index');
                $table->dropColumn('tenant_id');
            }
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            if (Schema::hasColumn('model_has_roles', 'tenant_id')) {
                $table->dropIndex('model_has_roles_tenant_id_index');
                $table->dropColumn('tenant_id');
            }
        });

        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'tenant_id')) {
                $table->dropIndex('roles_tenant_id_index');
                $table->dropColumn('tenant_id');
            }
        });
    }
};
