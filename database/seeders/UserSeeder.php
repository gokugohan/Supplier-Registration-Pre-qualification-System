<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@cna.gov.tl'],
            [
                'name' => 'CNA Administrator',
                'password' => Hash::make('Admin@1234!'),
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Procurement Officer
        $officer = User::firstOrCreate(
            ['email' => 'officer@cna.gov.tl'],
            [
                'name' => 'Maria da Costa',
                'password' => Hash::make('Officer@1234!'),
                'role' => 'procurement_officer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Evaluators
        $eval1 = User::firstOrCreate(
            ['email' => 'evaluator1@cna.gov.tl'],
            [
                'name' => 'João Gusmão',
                'password' => Hash::make('Eval@1234!'),
                'role' => 'evaluator',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $eval2 = User::firstOrCreate(
            ['email' => 'evaluator2@cna.gov.tl'],
            [
                'name' => 'Ana Pereira',
                'password' => Hash::make('Eval@1234!'),
                'role' => 'evaluator',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $eval3 = User::firstOrCreate(
            ['email' => 'evaluator3@cna.gov.tl'],
            [
                'name' => 'Bendito Soares',
                'password' => Hash::make('Eval@1234!'),
                'role' => 'evaluator',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Sample Suppliers
        $suppliers = [
            ['name' => 'Timor Construction Lda', 'email' => 'info@timorconstruction.tl', 'nif' => '123456789', 'sorca' => 'SORCA-2019-0123', 'district' => 'Dili'],
            ['name' => 'Dili Infrastructure SARL', 'email' => 'contact@diliinfra.tl', 'nif' => '234567890', 'sorca' => 'SORCA-2018-0456', 'district' => 'Dili'],
            ['name' => 'Pacific Build Corp', 'email' => 'info@pacificbuild.tl', 'nif' => '345678901', 'sorca' => 'SORCA-2020-0789', 'district' => 'Baucau'],
            ['name' => 'Build East Timor', 'email' => 'admin@buildeast.tl', 'nif' => '456789012', 'sorca' => 'SORCA-2021-0321', 'district' => 'Ermera'],
        ];

        foreach ($suppliers as $i => $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('Supplier@1234!'),
                    'role' => 'supplier',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            Supplier::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => $data['name'],
                    'nif_number' => $data['nif'],
                    'sorca_number' => $data['sorca'],
                    'business_type' => 'local',
                    'address_street' => 'Rua Principal No. ' . ($i + 1),
                    'address_district' => $data['district'],
                    'address_country' => 'Timor-Leste',
                    'phone' => '+670 77' . str_pad($i * 1111111, 7, '0', STR_PAD_LEFT),
                    'email' => $data['email'],
                    'established_year' => 2010 + $i,
                    'number_of_employees' => 25 + ($i * 15),
                    'status' => 'active',
                    'registered_at' => now()->subYears(2 + $i),
                ]
            );
        }
    }
}
