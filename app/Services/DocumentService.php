<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    // Document requirements per section
    public static array $requiredDocuments = [
        'legal_docs' => [
            ['type' => 'business_registration', 'label' => 'SORCA Business Registration Certificate', 'required' => true],
            ['type' => 'nif_certificate', 'label' => 'NIF Tax Registration Certificate', 'required' => true],
            ['type' => 'tax_clearance', 'label' => 'Tax Clearance Certificate (max 90 days old)', 'required' => true],
            ['type' => 'directors_list', 'label' => 'List of Directors/Shareholders (notarized)', 'required' => true],
            ['type' => 'power_of_attorney', 'label' => 'Power of Attorney (if applicable)', 'required' => false],
        ],
        'financial_capacity' => [
            ['type' => 'audit_report_y1', 'label' => 'Audited Financial Statements 2023', 'required' => true],
            ['type' => 'audit_report_y2', 'label' => 'Audited Financial Statements 2022', 'required' => true],
            ['type' => 'audit_report_y3', 'label' => 'Audited Financial Statements 2021', 'required' => true],
            ['type' => 'bank_reference', 'label' => 'Bank Reference Letter', 'required' => true],
            ['type' => 'bank_statement', 'label' => 'Bank Statements (last 3 months)', 'required' => true],
        ],
        'technical_capacity' => [
            ['type' => 'equipment_list', 'label' => 'Equipment List with Ownership Evidence', 'required' => true],
            ['type' => 'iso_certificate', 'label' => 'ISO/Quality Certificate (if applicable)', 'required' => false],
            ['type' => 'facility_evidence', 'label' => 'Workshop/Facility Evidence', 'required' => false],
        ],
        'past_experience' => [
            ['type' => 'completion_certificates', 'label' => 'Contract Completion Certificates', 'required' => true],
            ['type' => 'reference_letters', 'label' => 'Client Reference Letters', 'required' => false],
        ],
        'key_personnel' => [
            ['type' => 'cvs', 'label' => 'CVs for Key Personnel', 'required' => true],
            ['type' => 'academic_certificates', 'label' => 'Academic/Professional Certificates', 'required' => true],
        ],
        'declarations' => [
            ['type' => 'signed_declaration', 'label' => 'Signed Declaration Form', 'required' => true],
        ],
    ];

    public function upload(Application $application, UploadedFile $file, string $sectionType, string $documentType, string $documentLabel): Document
    {
        $folder = "documents/{$application->id}/{$sectionType}";
        $fileName = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs($folder, $fileName, 'local');

        $isRequired = collect(self::$requiredDocuments[$sectionType] ?? [])
            ->where('type', $documentType)
            ->value('required') ?? true;

        // Remove old document of same type if exists
        Document::where('application_id', $application->id)
            ->where('document_type', $documentType)
            ->each(function ($doc) {
                Storage::disk('local')->delete($doc->file_path);
                $doc->delete();
            });

        $document = Document::create([
            'application_id'        => $application->id,
            'section_type'          => $sectionType,
            'document_type'         => $documentType,
            'document_label'        => $documentLabel,
            'file_name'             => $file->getClientOriginalName(),
            'file_path'             => $path,
            'file_size'             => $file->getSize(),
            'mime_type'             => $file->getMimeType(),
            'is_required'           => $isRequired,
            'verification_status'   => 'pending',
            'uploaded_at'           => now(),
        ]);

        AuditLog::record('document.uploaded', $document, [], [
            'document_type' => $documentType,
            'section_type' => $sectionType,
        ]);

        return $document;
    }

    public function verify(Document $document): void
    {
        $document->update([
            'verification_status'   => 'verified',
            'verified_by'           => auth()->id(),
            'verified_at'           => now(),
            'rejection_reason'      => null,
        ]);

        AuditLog::record('document.verified', $document, ['status' => 'pending'], ['status' => 'verified']);
    }

    public function reject(Document $document, string $reason): void
    {
        $document->update([
            'verification_status'   => 'rejected',
            'verified_by'           => auth()->id(),
            'verified_at'           => now(),
            'rejection_reason'      => $reason,
        ]);

        AuditLog::record('document.rejected', $document, ['status' => 'pending'], ['status' => 'rejected', 'reason' => $reason]);
    }

    public function getDocumentStatus(Application $application, string $sectionType): array
    {
        $required = self::$requiredDocuments[$sectionType] ?? [];
        $uploaded = $application->documents()->where('section_type', $sectionType)->get()->keyBy('document_type');

        $status = [];
        foreach ($required as $doc) {
            $uploaded_doc = $uploaded->get($doc['type']);
            $status[] = [
                'type'              => $doc['type'],
                'label'             => $doc['label'],
                'required'          => $doc['required'],
                'uploaded'          => $uploaded_doc !== null,
                'verification'      => $uploaded_doc?->verification_status,
                'document'          => $uploaded_doc,
            ];
        }
        return $status;
    }
}
