<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\Thesis;
use App\Models\ThesisDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function store(Request $request, Thesis $thesis)
    {
        if (!$request->user()->canUploadTheses() && 
            $thesis->uploaded_by !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'document' => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        $file = $request->file('document');
        $fileHash = hash_file('sha256', $file->getRealPath());

        // Check for duplicate file
        $existingDocument = Document::where('file_hash', $fileHash)->first();
        if ($existingDocument) {
            return response()->json([
                'message' => 'This document has already been uploaded.'
            ], 422);
        }

        // Deactivate previous documents for this thesis
        $thesis->documents()->update(['is_active' => false]);

        // Generate unique filename
        $filename = Str::uuid() . '.pdf';
        $filePath = 'documents/' . $filename;

        // Store file
        $file->storeAs('public', $filePath);

        // Create document record
        $document = Document::create([
            'thesis_id' => $thesis->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'file_hash' => $fileHash,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'version' => $thesis->documents()->max('version') + 1,
            'uploaded_by' => $request->user()->id,
        ]);

        // Log activity
        ActivityLog::logActivity(
            "Uploaded document for thesis: {$thesis->title}",
            $document,
            $request->user(),
            ['file_name' => $file->getClientOriginalName(), 'file_size' => $file->getSize()],
            'document_uploaded',
            'document'
        );

        return response()->json($document->load('uploader'), 201);
    }

    public function download(Request $request, Document $document)
    {
        $thesis = $document->thesis;

        // Check if user can access this document
        if ($thesis->status !== 'approved' && 
            !$request->user()?->canApproveTheses() && 
            $thesis->uploaded_by !== $request->user()?->id) {
            return response()->json(['message' => 'Document not found.'], 404);
        }

        if (!$document->exists()) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        // Increment download count
        $thesis->incrementDownloadCount();

        // Record download
        ThesisDownload::recordDownload($thesis, $document, $request->user());

        // Log activity
        if ($request->user()) {
            ActivityLog::logActivity(
                "Downloaded document: {$document->original_name} from thesis: {$thesis->title}",
                $document,
                $request->user(),
                ['thesis_id' => $thesis->id],
                'document_downloaded',
                'document'
            );
        }

        // Return file download
        return Storage::disk('public')->download(
            $document->file_path,
            $document->original_name
        );
    }

    public function view(Request $request, Document $document)
    {
        $thesis = $document->thesis;

        // Check if user can access this document
        if ($thesis->status !== 'approved' && 
            !$request->user()?->canApproveTheses() && 
            $thesis->uploaded_by !== $request->user()?->id) {
            return response()->json(['message' => 'Document not found.'], 404);
        }

        if (!$document->exists()) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        // Return file for inline viewing
        return Storage::disk('public')->response(
            $document->file_path,
            $document->original_name,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $document->original_name . '"',
            ]
        );
    }

    public function destroy(Request $request, Document $document)
    {
        $thesis = $document->thesis;

        if (!$request->user()->canApproveTheses() && 
            $thesis->uploaded_by !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $document->delete();

        return response()->json(['message' => 'Document deleted successfully.']);
    }

    public function versions(Thesis $thesis)
    {
        $documents = $thesis->documents()
            ->with('uploader')
            ->orderBy('version', 'desc')
            ->get();

        return response()->json($documents);
    }
}