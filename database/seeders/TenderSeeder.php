<?php

namespace Database\Seeders;

use App\Models\Tender;
use App\Models\User;
use Illuminate\Database\Seeder;

class TenderSeeder extends Seeder
{
    public function run(): void
    {
        $officer = User::where('email', 'officer@cna.gov.tl')->first();

        $tenders = [
            [
                'reference_number' => 'CNA/2025/WOR/042',
                'title' => 'Construction of Rural Health Post in Ainaro District',
                'description' => 'Pre-qualification of contractors for the construction of a new rural health post in Ainaro District, including civil works, electrical installation, plumbing, and medical gas systems. The facility shall serve approximately 5,000 beneficiaries.',
                'category' => 'works',
                'procuring_entity' => 'Ministry of Health (Ministeriu Saúde)',
                'budget_estimate' => 850000.00,
                'prequalification_deadline' => now()->addDays(45),
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'reference_number' => 'CNA/2025/GOO/018',
                'title' => 'Supply of Medical Equipment and Furniture for National Hospital',
                'description' => 'Pre-qualification of suppliers for the supply and installation of medical equipment, hospital furniture, and related items for Hospital Nacional Guido Valadares.',
                'category' => 'goods',
                'procuring_entity' => 'Ministry of Health (Ministeriu Saúde)',
                'budget_estimate' => 1200000.00,
                'prequalification_deadline' => now()->addDays(30),
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'reference_number' => 'CNA/2025/SER/007',
                'title' => 'Consulting Services for Road Infrastructure Assessment',
                'description' => 'Pre-qualification of consulting firms to conduct a comprehensive assessment of national road infrastructure and prepare rehabilitation plans for selected priority roads.',
                'category' => 'consultancy',
                'procuring_entity' => 'Ministry of Public Works (Ministeriu Obras Públikas)',
                'budget_estimate' => 350000.00,
                'prequalification_deadline' => now()->addDays(20),
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($tenders as $data) {
            Tender::firstOrCreate(
                ['reference_number' => $data['reference_number']],
                array_merge($data, ['created_by' => $officer->id])
            );
        }
    }
}
