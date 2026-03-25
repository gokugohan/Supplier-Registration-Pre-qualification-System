<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentVerifyRequest;
use App\Models\Application;
use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct(private DocumentService $documentService) {}

    public function store(Request $request, Application $application)
    {
        // Only supplier who owns the application can upload
        $user = auth()->user();
        abort_unless($user->isSupplier() && $user->supplier && $user->supplier->id === $application->supplier_id, 403);
        abort_unless($application->status === 'draft', 403, 'Cannot upload documents to a submitted application.');

        $request->validate([
            'document'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'section_type'  => 'required|string',
            'document_type' => 'required|string',
            'document_label'=> 'required|string|max:255',
        ]);

        $document = $this->documentService->upload(
            $application,
            $request->file('document'),
            $request->section_type,
            $request->document_type,
            $request->document_label
        );

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'document' => $document]);
        }

        return back()->with('success', "Document '{$document->document_label}' uploaded successfully.");
    }

    public function download(Document $document)
    {
        $user = auth()->user();

        // Suppliers can only download their own docs; officers/evaluators can download all
        if ($user->isSupplier()) {
            abort_unless($user->supplier && $user->supplier->id === $document->application->supplier_id, 403);
        }

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'File not found.');

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }

    public function verify(DocumentVerifyRequest $request, Document $document)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);

        if ($request->action === 'verify') {
            $this->documentService->verify($document);
            $message = "Document '{$document->document_label}' verified.";
        } else {
            $this->documentService->reject($document, $request->rejection_reason);
            $message = "Document '{$document->document_label}' rejected.";
        }

        return back()->with('success', $message);
    }

    public function destroy(Document $document)
    {
        $user = auth()->user();
        abort_unless($user->isSupplier() && $user->supplier && $user->supplier->id === $document->application->supplier_id, 403);
        abort_unless($document->application->status === 'draft', 403);

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
