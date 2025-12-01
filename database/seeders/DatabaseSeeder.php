<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
public function run(): void
{
DB::table('users')->insert([
[
'name' => 'Gerente HEMU',
'email' => 'gerente@hemu.local',
'password' => Hash::make('123456'),
'role' => 'GERENTE',
'created_at' => now(),
'updated_at' => now(),
],
[
'name' => 'Enfermeiro HEMU',
'email' => 'enfermeiro@hemu.local',
'password' => Hash::make('123456'),
'role' => 'ENFERMEIRO',
'created_at' => now(),
'updated_at' => now(),
],
[
'name' => 'Coletor HEMU',
'email' => 'coletor@hemu.local',
'password' => Hash::make('123456'),
'role' => 'COLETOR',
'created_at' => now(),
'updated_at' => now(),
],
]);
}
}