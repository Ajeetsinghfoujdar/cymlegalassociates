<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advocate;
use App\Models\Appointment;
use App\Models\CaseDocument;
use App\Models\Client;
use App\Models\Enquiry;
use App\Models\LegalCase;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total_enquiries' => Enquiry::count(),
            'unopened_enquiries' => Enquiry::unopenedCount(),
            'pending_client_signups' => Client::pendingApprovalCount(),
            'total_clients' => Client::where(function ($q) {
                $q->whereHas('enquiries', fn ($e) => $e->where('status', 'converted')->orWhereNotNull('converted_at'))
                    ->orWhereHas('cases');

                if (Client::hasApprovalColumn()) {
                    $q->orWhere(function ($approvedSub) {
                        $approvedSub->where('approval_status', 'approved')->whereNotNull('approved_at');
                    });
                }
            })->count(),
            'total_active_cases' => LegalCase::whereIn('current_status', ['open', 'active', 'hearing_scheduled'])->count(),
            'pending_cases' => LegalCase::where('current_status', 'pending')->count(),
            'completed_cases' => LegalCase::whereIn('current_status', ['completed', 'closed'])->count(),
            'new_lawyer_registrations' => Advocate::where('status', 'pending')->count(),
            'approved_lawyers' => Advocate::where('status', 'approved')->count(),
            'upcoming_appointments' => Appointment::where('status', 'scheduled')->where('scheduled_at', '>=', now())->count(),
            'upcoming_court_dates' => LegalCase::whereNotNull('next_hearing_date')->whereDate('next_hearing_date', '>=', now()->toDateString())->count(),
            'pending_documents' => CaseDocument::where('is_client_requested', true)->count(),
            'upcoming_seminars' => Seminar::whereDate('seminar_date', '>=', now()->toDateString())->count(),
        ];

        $recentEnquiries = Enquiry::latest()->limit(6)->get();
        $upcomingHearings = LegalCase::with(['client', 'assignedAdvocate'])
            ->whereNotNull('next_hearing_date')
            ->whereDate('next_hearing_date', '>=', now()->toDateString())
            ->orderBy('next_hearing_date')
            ->limit(6)
            ->get();
        $pendingAdvocates = Advocate::where('status', 'pending')->latest()->limit(5)->get();
        $pendingClients = Client::pendingApproval()->latest()->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries', 'upcomingHearings', 'pendingAdvocates', 'pendingClients'));
    }

    public function reports(Request $request): View
    {
        abort_unless($request->user()->hasPermission('reports.view'), 403);

        $enquiriesByService = Enquiry::selectRaw('service_required, count(*) as total')
            ->groupBy('service_required')
            ->orderByDesc('total')
            ->get();

        $casesByStatus = LegalCase::selectRaw('current_status, count(*) as total')
            ->groupBy('current_status')
            ->get();

        $lawyersByState = Advocate::where('status', 'approved')
            ->selectRaw('state, count(*) as total')
            ->groupBy('state')
            ->orderByDesc('total')
            ->get();

        return view('admin.reports', compact('enquiriesByService', 'casesByStatus', 'lawyersByState'));
    }

    public function exportCsv(Request $request, string $module): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('reports.view'), 403);

        $filename = "cym-{$module}-" . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($module) {
            $out = fopen('php://output', 'w');
            if ($module === 'enquiries') {
                fputcsv($out, ['Enquiry ID', 'Name', 'Email', 'WhatsApp', 'Country', 'State', 'City', 'Service', 'Status', 'Priority', 'AI Department', 'Created At']);
                Enquiry::latest()->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $r) {
                        fputcsv($out, [$r->enquiry_code, $r->full_name, $r->email, $r->whatsapp_number, $r->country, $r->state, $r->city, $r->service_required, $r->status, $r->priority, $r->ai_department, $r->created_at]);
                    }
                });
            } elseif ($module === 'clients') {
                fputcsv($out, ['Client Code', 'Name', 'Email', 'WhatsApp', 'Country', 'State', 'City', 'Category', 'Marketing Consent']);
                Client::latest()->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $r) {
                        fputcsv($out, [$r->client_code, $r->full_name, $r->email, $r->whatsapp_number, $r->country, $r->state, $r->city, $r->category, $r->marketing_consent ? 'Yes' : 'No']);
                    }
                });
            } elseif ($module === 'cases') {
                fputcsv($out, ['Case ID', 'Case Number', 'Title', 'Category', 'Client', 'Status', 'Next Hearing Date']);
                LegalCase::with('client')->latest()->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $r) {
                        fputcsv($out, [$r->case_id, $r->case_number, $r->title, $r->case_category, $r->client?->full_name, $r->current_status, $r->next_hearing_date?->format('Y-m-d')]);
                    }
                });
            } elseif ($module === 'lawyers') {
                fputcsv($out, ['Reg No', 'Full Name', 'Email', 'State', 'City', 'Practice Area', 'Experience', 'Status']);
                Advocate::latest()->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $r) {
                        fputcsv($out, [$r->registration_number, $r->full_name, $r->email, $r->state, $r->city, $r->primary_practice_area, $r->years_of_experience, $r->status]);
                    }
                });
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
