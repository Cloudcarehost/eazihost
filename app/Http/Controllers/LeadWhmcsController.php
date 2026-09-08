<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\WhmcsLeadSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadWhmcsController extends Controller
{
    public function link(Request $request, Lead $lead, WhmcsLeadSyncService $whmcs): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['whmcs_client_id' => ['required', 'integer', 'min:1'], 'sync' => ['nullable', 'boolean']]);
        $lead->update(['whmcs_client_id' => $data['whmcs_client_id']]);
        $lead = ($data['sync'] ?? true) ? $whmcs->sync($lead) : $lead->fresh();
        if (! $request->expectsJson()) return back()->with('success', 'WHMCS client linked.');
        return response()->json(['message' => 'WHMCS client linked.', 'lead' => $lead]);
    }

    public function sync(Request $request, Lead $lead, WhmcsLeadSyncService $whmcs): JsonResponse|RedirectResponse
    {
        $lead = $whmcs->sync($lead);
        if (! $request->expectsJson()) return back()->with('success', 'WHMCS client details synchronized.');
        return response()->json(['message' => 'WHMCS client details synchronized.', 'lead' => $lead]);
    }
}
