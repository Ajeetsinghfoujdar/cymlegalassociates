<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CaseUpdate;
use App\Models\LegalCase;
use App\Models\Task;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LawyerPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $advocate = $user->advocate;

        $cases = $advocate
            ? LegalCase::with(['client', 'updates'])
                ->where(function ($q) use ($advocate) {
                    $q->where('assigned_advocate_id', $advocate->id)
                        ->orWhereHas('assignments', fn ($sq) => $sq->where('advocate_id', $advocate->id)->where('is_active', true));
                })
                ->latest()
                ->get()
            : collect();

        $tasks = Task::where('assigned_to', $user->id)->orderBy('due_date')->get();
        $appointments = $advocate
            ? Appointment::with('client')->where('advocate_id', $advocate->id)->orderBy('scheduled_at')->get()
            : collect();
        $workHistory = CaseUpdate::with('legalCase')->where('updated_by', $user->id)->latest('update_datetime')->limit(15)->get();
        $notifications = $user->notifications()->latest()->limit(10)->get();

        return view('portals.lawyer.dashboard', compact('user', 'advocate', 'cases', 'tasks', 'appointments', 'workHistory', 'notifications'));
    }

    public function showCase(Request $request, LegalCase $case): View
    {
        $advocate = $request->user()->advocate;
        $authorized = $advocate && (
            $case->assigned_advocate_id === $advocate->id
            || $case->assignments()->where('advocate_id', $advocate->id)->where('is_active', true)->exists()
        );
        abort_unless($authorized, 403, 'You can only access cases authorized for you.');

        $case->load(['client', 'updates.updater', 'documents']);

        return view('portals.lawyer.case-show', compact('case', 'advocate'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        abort(403, 'Advocate profile details are managed exclusively by CYM Administration.');
    }

    public function updateTaskStatus(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->assigned_to === $request->user()->id, 403);
        $validated = $request->validate(['status' => ['required', 'in:pending,in_progress,completed']]);

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('status', 'Task status updated.');
    }
}
