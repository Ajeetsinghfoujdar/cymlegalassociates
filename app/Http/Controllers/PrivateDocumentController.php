<?php

namespace App\Http\Controllers;

use App\Models\AdvocateDocument;
use App\Models\CaseDocument;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentController extends Controller
{
    public function downloadCaseDocument(Request $request, CaseDocument $document): StreamedResponse
    {
        $user = $request->user();
        $case = $document->legalCase;

        $isAdmin = $user->hasPermission('documents.view_private') && $user->isAdminStaff();
        $isAssignedAdvocate = $user->advocate && (
            $case->assigned_advocate_id === $user->advocate->id
            || $case->assignments()->where('advocate_id', $user->advocate->id)->where('is_active', true)->exists()
        );
        $isClientOwner = $user->client && $case->client_id === $user->client->id && $document->is_client_visible;

        if (! ($isAdmin || $isAssignedAdvocate || $isClientOwner)) {
            abort(403, 'You are not authorized to access this private case document.');
        }

        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }

    public function downloadAdvocateDocument(Request $request, AdvocateDocument $document): StreamedResponse
    {
        $user = $request->user();
        $isAuthorized = ($user->hasPermission('lawyers.manage') && $user->isAdminStaff())
            || ($user->advocate && $user->advocate->id === $document->advocate_id);

        if (! $isAuthorized) {
            abort(403, 'You are not authorized to access this advocate document.');
        }

        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }

    public function downloadEnquiryDocument(Request $request, Enquiry $enquiry): StreamedResponse
    {
        $user = $request->user();
        if (! ($user->isAdminStaff() && ($user->hasPermission('enquiries.manage') || $user->hasPermission('documents.view_private')))) {
            abort(403, 'You are not authorized to access this enquiry document.');
        }

        abort_unless($enquiry->document_path && Storage::disk('private')->exists($enquiry->document_path), 404);

        return Storage::disk('private')->download($enquiry->document_path, basename($enquiry->document_path));
    }
}
