<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advocate;
use App\Models\CaseAssignment;
use App\Models\Client;
use App\Models\LegalCase;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cases.manage'), 403);

        $cases = LegalCase::with(['client', 'assignedAdvocate'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->input('q') . '%';
                $q->where(fn ($sub) => $sub->where('case_id', 'like', $s)
                    ->orWhere('case_number', 'like', $s)
                    ->orWhere('title', 'like', $s));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('current_status', $request->input('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $clients = Client::orderBy('full_name')->get();
        $advocates = Advocate::where('status', 'approved')->orderBy('full_name')->get();

        return view('admin.cases.index', compact('cases', 'clients', 'advocates'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cases.manage'), 403);

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'assigned_advocate_id' => ['nullable', 'exists:advocates,id'],
            'case_number' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'case_category' => ['required', 'string', 'max:150'],
            'court_authority' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'case_registration_date' => ['nullable', 'date'],
            'current_status' => ['required', 'in:open,active,pending,hearing_scheduled,completed,closed'],
            'next_hearing_date' => ['nullable', 'date'],
            'important_deadlines' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $case = LegalCase::create(array_merge($validated, [
            'case_id' => 'CYM-CASE-' . date('Y') . '-' . str_pad((string) (LegalCase::max('id') + 1), 4, '0', STR_PAD_LEFT),
        ]));

        if ($case->assignedAdvocate) {
            CaseAssignment::create([
                'case_id' => $case->id,
                'advocate_id' => $case->assigned_advocate_id,
                'user_id' => $case->assignedAdvocate->user_id,
                'assignment_role' => 'lead_advocate',
                'is_active' => true,
                'assigned_at' => now(),
            ]);
        }

        AuditLogger::log('case_created', LegalCase::class, $case->id, "Case {$case->case_id} created.");

        return redirect()->route('admin.cases.show', $case)->with('status', "Case {$case->case_id} created.");
    }

    public function show(Request $request, LegalCase $case): View
    {
        abort_unless($request->user()->hasPermission('cases.manage'), 403);

        $case->load(['client', 'assignedAdvocate', 'updates.updater', 'documents.uploader', 'tasks.assignedUser', 'appointments']);
        $advocates = Advocate::where('status', 'approved')->orderBy('full_name')->get();

        return view('admin.cases.show', compact('case', 'advocates'));
    }

    public function update(Request $request, LegalCase $case): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cases.manage'), 403);

        $validated = $request->validate([
            'assigned_advocate_id' => ['nullable', 'exists:advocates,id'],
            'case_number' => ['nullable', 'string', 'max:120'],
            'court_authority' => ['nullable', 'string', 'max:255'],
            'next_hearing_date' => ['nullable', 'date'],
            'important_deadlines' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $case->update($validated);
        AuditLogger::log('case_updated', LegalCase::class, $case->id, "Case {$case->case_id} details updated.");

        return back()->with('status', 'Case metadata updated.');
    }
}
