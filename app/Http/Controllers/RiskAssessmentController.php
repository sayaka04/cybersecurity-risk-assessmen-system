<?php

namespace App\Http\Controllers;

use App\Models\RiskAssessment;
use App\Models\AssessmentSession;
use App\Models\Asset;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiskAssessmentController extends Controller
{
    public function index()
    {
        $assessments = RiskAssessment::with(['asset', 'session', 'assessor'])->orderBy('assessment_date', 'desc')->get();
        return view('risk_assessments.index', compact('assessments'));
    }

    public function create(Request $request)
    {
        if (auth()->user()->role !== 'it_security_analyst') {
            abort(403, 'Unauthorized action. Only IT Security Analysts access this.');
        }
        $sessions = AssessmentSession::where('status', 'Ongoing')->get();
        $assets = Asset::where('session_id', $request->query('session_id'))->orderBy('asset_name')->get();

        // Grab the session_id from the URL if it exists (Procedural Flow)
        $preselectedSession = $request->query('session_id');

        return view('risk_assessments.create', compact('sessions', 'assets', 'preselectedSession'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'it_security_analyst') {
            abort(403, 'Unauthorized action. Only IT Security Analysts access this.');
        }
        $validated = $request->validate([
            'session_id' => 'required|exists:assessment_sessions,session_id',
            'threat_description' => 'required|string|max:255',
            'vulnerability_description' => 'required|string|max:255',
            'cve_reference' => 'nullable|string|max:50',
            'likelihood' => 'required|integer|between:1,3',
            'impact' => 'required|integer|between:1,3',
            'mitigation_plan' => 'nullable|string',
        ]);

        if ($request->has('create_new_asset')) {
            $assetData = $request->validate([
                'new_asset_name' => 'required|string|max:100',
                'new_asset_type' => 'required|in:Hardware,Software,Database,Cloud Service',
            ]);
            $newAsset = Asset::create([
                'session_id' => $validated['session_id'],
                'asset_name' => $assetData['new_asset_name'],
                'asset_type' => $assetData['new_asset_type'],
                'managed_by' => Auth::id() ?? 1
            ]);
            $assetId = $newAsset->asset_id;
        } else {
            $request->validate(['asset_id' => 'required|exists:assets,asset_id']);
            $assetId = $request->asset_id;
        }

        $score = $validated['likelihood'] * $validated['impact'];

        if ($score <= 3) {
            $classification = 'Low';
        } elseif ($score <= 6) {
            $classification = 'Medium';
        } else {
            $classification = 'High';
        }

        $assessment = RiskAssessment::create([
            'session_id' => $validated['session_id'],
            'asset_id' => $assetId,
            'assessed_by' => Auth::id() ?? 1,
            'threat_description' => $validated['threat_description'],
            'vulnerability_description' => $validated['vulnerability_description'],
            'cve_reference' => $validated['cve_reference'],
            'likelihood' => $validated['likelihood'],
            'impact' => $validated['impact'],
            'risk_score' => $score,
            'risk_classification' => $classification,
            'status' => 'Open',
            'mitigation_plan' => $validated['mitigation_plan'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Created Risk Assessment for Asset id: ' . $assessment->asset_id,
            'ip_address' => request()->ip()
        ]);

        // Redirect back to the specific Assessment Session page!
        return redirect()->route('assessment_sessions.show', $validated['session_id'])
            ->with('success', 'Risk Assessment recorded successfully!');
    }

    public function show(RiskAssessment $riskAssessment)
    {

        // Load the related models so we can display their details easily
        $riskAssessment->load(['asset', 'session', 'assessor']);
        return view('risk_assessments.show', compact('riskAssessment'));
    }


    public function edit($id)
    {
        if (auth()->user()->role !== 'it_security_analyst') {
            abort(403, 'Unauthorized action.');
        }

        $riskAssessment = RiskAssessment::with('asset')->findOrFail($id);

        // Get only assets in the same session
        $assets = Asset::where('session_id', $riskAssessment->session_id)
            ->orderBy('asset_name')
            ->get();

        return view('risk_assessments.edit', compact('riskAssessment', 'assets'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'it_security_analyst') {
            abort(403, 'Unauthorized action.');
        }

        $riskAssessment = RiskAssessment::findOrFail($id);

        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,asset_id',
            'threat_description' => 'required|string|max:1000',
            'vulnerability_description' => 'required|string|max:1000',
            'cve_reference' => 'nullable|string|max:50',
            'mitigation_plan' => 'nullable|string|max:2000',
            'likelihood' => 'required|integer|min:1|max:3',
            'impact' => 'required|integer|min:1|max:3',
            'status' => 'required|in:Open,In Progress,Resolved,Accepted',
        ]);

        // Dynamic scoring recalculation logic
        $score = $validated['likelihood'] * $validated['impact'];
        $validated['risk_score'] = $score;

        if ($score >= 7) {
            $validated['risk_classification'] = 'High';
        } elseif ($score >= 4) {
            $validated['risk_classification'] = 'Medium';
        } else {
            $validated['risk_classification'] = 'Low';
        }

        $riskAssessment->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Updated Risk Assessment for Asset id: ' . $riskAssessment->asset_id,
            'ip_address' => request()->ip()
        ]);

        return redirect()->route('assessment_sessions.show', $riskAssessment->session_id)
            ->with('success', 'Risk item parameters adjusted and metrics updated successfully.');
    }


    public function destroy(RiskAssessment $riskAssessment)
    {

        if (auth()->user()->role !== 'it_security_analyst') {
            abort(403, 'Unauthorized action. Only IT Security Analysts access this.');
        }
        $sessionId = $riskAssessment->session_id;
        $riskAssessment->delete();



        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Deleted Risk Assessment for Asset id: ' . $riskAssessment->asset_id,
            'ip_address' => request()->ip()
        ]);

        return redirect()->route('assessment_sessions.show', $sessionId)
            ->with('success', 'Risk Assessment deleted.');
    }
}
