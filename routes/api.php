<?php

use App\Models\Enquiry;
use App\Models\LegalCase;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// REST API endpoints (Section 17)
Route::get('/health', fn () => response()->json(['status' => 'ok', 'app' => config('cyd.name')]));
Route::get('/seminars', fn () => response()->json(Seminar::where('registration_status', 'open')->orderBy('seminar_date')->get()));

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user()->load('roles'));

    Route::get('/cases', function (Request $request) {
        $user = $request->user();
        if ($user->hasPermission('cases.manage')) {
            return response()->json(LegalCase::with('client')->latest()->paginate(20));
        }
        if ($user->advocate) {
            return response()->json(LegalCase::where('assigned_advocate_id', $user->advocate->id)->latest()->paginate(20));
        }
        if ($user->client) {
            return response()->json(LegalCase::where('client_id', $user->client->id)->with('clientVisibleUpdates')->latest()->paginate(20));
        }
        return response()->json(['data' => []]);
    });

    Route::get('/enquiries', function (Request $request) {
        abort_unless($request->user()->hasPermission('enquiries.manage'), 403);
        return response()->json(Enquiry::latest()->paginate(20));
    });
});
