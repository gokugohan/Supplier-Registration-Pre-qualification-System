<?php

namespace Database\Seeders;

use App\Models\EvaluationCriteria;
use App\Models\Tender;
use Illuminate\Database\Seeder;

class EvaluationCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $standardCriteria = [
            [
                'name' => 'Legal Compliance',
                'description' => 'Valid business registration, tax clearance, SORCA certificate, and required declarations. This is a mandatory pass/fail criterion.',
                'criteria_type' => 'pass_fail',
                'max_score' => null,
                'min_pass_score' => null,
                'is_mandatory' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Financial Capacity',
                'description' => 'Assessment of financial strength based on audited financial statements (3 years), bank reference, net worth, and annual turnover relative to contract value.',
                'criteria_type' => 'scored',
                'max_score' => 30,
                'min_pass_score' => 18,
                'is_mandatory' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Technical Capacity',
                'description' => 'Assessment of technical resources including equipment, facilities, technical staff, and quality management systems.',
                'criteria_type' => 'scored',
                'max_score' => 30,
                'min_pass_score' => 18,
                'is_mandatory' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Past Experience',
                'description' => 'Relevant contract experience in the past 5 years, including contract values, complexity, and client references.',
                'criteria_type' => 'scored',
                'max_score' => 25,
                'min_pass_score' => 15,
                'is_mandatory' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Key Personnel',
                'description' => 'Qualifications and experience of key staff including project manager, engineers, and technical specialists.',
                'criteria_type' => 'scored',
                'max_score' => 15,
                'min_pass_score' => 9,
                'is_mandatory' => true,
                'sort_order' => 5,
            ],
        ];

        $tenders = Tender::all();
        foreach ($tenders as $tender) {
            foreach ($standardCriteria as $criteria) {
                EvaluationCriteria::firstOrCreate(
                    ['tender_id' => $tender->id, 'name' => $criteria['name']],
                    $criteria
                );
            }
        }
    }
}
