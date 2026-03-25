<?php

namespace App\Http\Controllers;

use App\Http\Requests\Application\ApplicantInfoRequest;
use App\Http\Requests\Application\DeclarationsRequest;
use App\Http\Requests\Application\FinancialCapacityRequest;
use App\Http\Requests\Application\KeyPersonnelRequest;
use App\Http\Requests\Application\PastExperienceRequest;
use App\Http\Requests\Application\TechnicalCapacityRequest;
use App\Models\Application;
use App\Models\ApplicationSection;
use App\Models\AuditLog;
use App\Services\DocumentService;
use Illuminate\Http\Request;

class ApplicationSectionController extends Controller
{
    private array $sectionOrder = [
        'applicant_info', 'legal_docs', 'financial_capacity',
        'technical_capacity', 'past_experience', 'key_personnel', 'declarations'
    ];

    public function show(Application $application, string $section)
    {
        $this->authorizeSupplier($application);
        abort_unless(in_array($section, $this->sectionOrder), 404);

        $sectionData = $application->sections()->where('section_type', $section)->first();
        $progress = $application->getSectionProgress();

        $documentService = new DocumentService();
        $documents = in_array($section, array_keys(DocumentService::$requiredDocuments))
            ? $documentService->getDocumentStatus($application, $section)
            : [];

        return view("applications.sections.{$section}", compact('application', 'section', 'sectionData', 'progress', 'documents'));
    }

    public function update(Request $request, Application $application, string $section)
    {
        $this->authorizeSupplier($application);
        abort_unless($application->status === 'draft', 403, 'Cannot edit a submitted application.');

        $data = $this->validateSection($request, $section);

        ApplicationSection::updateOrCreate(
            ['application_id' => $application->id, 'section_type' => $section],
            ['data' => $data, 'is_complete' => true, 'completed_at' => now()]
        );

        AuditLog::record("application.section.{$section}.saved", $application, [], ['section' => $section]);

        // Determine next section
        $currentIndex = array_search($section, $this->sectionOrder);
        $nextSection = $this->sectionOrder[$currentIndex + 1] ?? null;

        if ($nextSection) {
            return redirect()->route('applications.sections.show', [$application, $nextSection])
                ->with('success', ucwords(str_replace('_', ' ', $section)) . ' saved. Continue to next section.');
        }

        return redirect()->route('applications.show', $application)
            ->with('success', 'All sections completed. Review and submit your application.');
    }

    private function validateSection(Request $request, string $section): array
    {
        return match($section) {
            'applicant_info'        => app(ApplicantInfoRequest::class)->validated(),
            'financial_capacity'    => app(FinancialCapacityRequest::class)->validated(),
            'technical_capacity'    => app(TechnicalCapacityRequest::class)->validated(),
            'past_experience'       => app(PastExperienceRequest::class)->validated(),
            'key_personnel'         => app(KeyPersonnelRequest::class)->validated(),
            'declarations'          => app(DeclarationsRequest::class)->validated(),
            'legal_docs'            => [], // Legal docs section only has file uploads
            default                 => abort(404),
        };
    }

    private function authorizeSupplier(Application $application): void
    {
        $user = auth()->user();
        abort_unless(
            $user->isSupplier() && $user->supplier && $user->supplier->id === $application->supplier_id,
            403
        );
    }
}
