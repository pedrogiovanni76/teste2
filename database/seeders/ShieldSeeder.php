<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["view_role","view_any_role","create_role","update_role","delete_role","delete_any_role","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","view_cenario","view_any_cenario","create_cenario","update_cenario","restore_cenario","restore_any_cenario","replicate_cenario","reorder_cenario","delete_cenario","delete_any_cenario","force_delete_cenario","force_delete_any_cenario","view_empresa","view_any_empresa","create_empresa","update_empresa","restore_empresa","restore_any_empresa","replicate_empresa","reorder_empresa","delete_empresa","delete_any_empresa","force_delete_empresa","force_delete_any_empresa","view_fornecedor","view_any_fornecedor","create_fornecedor","update_fornecedor","restore_fornecedor","restore_any_fornecedor","replicate_fornecedor","reorder_fornecedor","delete_fornecedor","delete_any_fornecedor","force_delete_fornecedor","force_delete_any_fornecedor","view_insumo","view_any_insumo","create_insumo","update_insumo","restore_insumo","restore_any_insumo","replicate_insumo","reorder_insumo","delete_insumo","delete_any_insumo","force_delete_insumo","force_delete_any_insumo","view_jogo","view_any_jogo","create_jogo","update_jogo","restore_jogo","restore_any_jogo","replicate_jogo","reorder_jogo","delete_jogo","delete_any_jogo","force_delete_jogo","force_delete_any_jogo","view_simulacao","view_any_simulacao","create_simulacao","update_simulacao","restore_simulacao","restore_any_simulacao","replicate_simulacao","reorder_simulacao","delete_simulacao","delete_any_simulacao","force_delete_simulacao","force_delete_any_simulacao"]}]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
