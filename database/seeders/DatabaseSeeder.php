<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Reception;
use Illuminate\Support\Facades\Hash;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        // Crear roles
        $admin = Role::create(['name'=>'admin']);
        $entrenador = Role::create(['name'=>'entrenador']);
        $usuario = Role::create(['name'=>'usuario']);


        // Crear usuarios con roles
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrador', 'password' => Hash::make('12345678')]
        )->assignRole($admin);

        User::firstOrCreate(
            ['email' => 'coach@example.com'],
            ['name' => 'Entrenador', 'password' => Hash::make('12345678')]
        )->assignRole($entrenador);

        Reception::create([
            'name' => 'Entrenador',
            'lastname' => 'Principal',
            'ci' => '1515151',
            'phone' => '4645564',
            'birthdate' => '10/12/2000',
            'address' => 'Zona Miraflores calle 5',
            'user_id' => '2'
        ]);

        User::firstOrCreate(
            ['email' => 'usuario@example.com'],
            ['name' => 'Usuario', 'password' => Hash::make('12345678')]
        )->assignRole($usuario);

        // Lista de permisos agrupados por roles
        $permisosPorRol = [
            'admin' => [
                'admin.users.index',
                'admin.users.create',
                'admin.users.store',
                'admin.users.show',
                'admin.users.edit',
                'admin.users.update',
                'admin.users.confirmDelete',
                'admin.users.destroy',

                'admin.reception.index',
                'admin.reception.create',
                'admin.reception.store',
                'admin.reception.show',
                'admin.reception.edit',
                'admin.reception.update',
                'admin.reception.confirmDelete',
                'admin.reception.destroy',

                'admin.clases.index',
                'admin.clases.create',
                'admin.clases.store',
                'admin.clases.edit',
                'admin.clases.update',
                'admin.clases.confirmDelete',
                'admin.clases.destroy',

                'admin.members.index',
                'admin.members.create',
                'admin.members.store',
                'admin.members.edit',
                'admin.members.update',
                'admin.members.confirmDelete',
                'admin.members.destroy',
                'admin.audit_logs.index',

                'index',
                'clases.index',
                'mis.clases',
                'clase.inscribirse',
                'clase.cancelar',
            ],
            'entrenador' => [
                'admin.clases.index',
                'admin.clases.create',
                'admin.clases.store',
                'admin.clases.edit',
                'admin.clases.update',
                'admin.clases.confirmDelete',
                'admin.clases.destroy',

                'admin.members.index',
                'admin.members.create',
                'admin.members.store',
                'admin.members.edit',
                'admin.members.update',
                'admin.members.confirmDelete',
                'admin.members.destroy',

                'index.user',
                'clases.index',
                'mis.clases',
                'index',
                'clase.inscribirse',
                'clase.cancelar',
            ],
            'usuario' => [
                'index.user',
                'clases.index',
                'mis.clases',
                'index',
                'clase.inscribirse',
                'clase.cancelar',
            ],
        ];

        // Crear permisos y asignar roles
        foreach ($permisosPorRol as $rol => $permisos) {
            foreach ($permisos as $permiso) {
                $permisoModel = Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
                Role::findByName($rol)->givePermissionTo($permisoModel);
            }
        }
    }
}
