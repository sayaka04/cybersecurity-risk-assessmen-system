<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CRAS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for beautiful security indicators -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <!-- Include the Navbar Partial -->
    @include('partials.navbar')

    <div class="container pb-5">
        
        <!-- Welcome Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h1 class="fw-bold text-dark mb-1">Security Dashboard</h1>
                <p class="text-muted mb-0">System Monitoring & Cybersecurity Risk Analytics</p>
            </div>
            <div>
                <span class="badge bg-secondary p-2"><i class="fa-solid fa-clock me-1"></i> System Status: Secure</span>
            </div>
        </div>

        <!-- 1. METRIC SUMMARY ROW -->
        <div class="row g-4 mb-4">
            <!-- Total Assets -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                            <i class="fa-solid fa-laptop-code fa-2xl"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Registered Assets</h6>
                            <h2 class="fw-black mb-0">{{ $totalAssets }}</h2>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-2">
                        <a href="{{ route('assets.index') }}" class="text-decoration-none text-primary small">View inventory &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Ongoing Sessions -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3 text-warning">
                            <i class="fa-solid fa-folder-open fa-2xl"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Active Audit Sessions</h6>
                            <h2 class="fw-black mb-0">{{ $activeSessions }}</h2>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-2">
                        <a href="{{ route('assessment_sessions.index') }}" class="text-decoration-none text-warning small">View audit schedules &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Total Risks Evaluated -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3 text-danger">
                            <i class="fa-solid fa-shield-virus fa-2xl"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Identified Vulnerabilities</h6>
                            <h2 class="fw-black mb-0">{{ $totalRisksAssessed }}</h2>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-2">
                        <a href="{{ route('risk_assessments.index') }}" class="text-decoration-none text-danger small">View risk database &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. ANALYTICS & REMEDIATION PROGRESS -->
        <div class="row g-4 mb-4">
            
            <!-- Risk Level Classification Distribution -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Risk Distribution (Severity Breakdown)</h5>
                    </div>
                    <div class="card-body">
                        @if($totalRisksAssessed > 0)
                            <!-- Progress charts modeling low/mid/high -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1 small fw-bold">
                                    <span class="text-danger">🔴 High Severity Risks (Score 7-9)</span>
                                    <span>{{ $highRisksCount }} / {{ $totalRisksAssessed }}</span>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ ($highRisksCount / $totalRisksAssessed) * 100 }}%"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1 small fw-bold">
                                    <span class="text-warning text-dark">🟡 Medium Severity Risks (Score 4-6)</span>
                                    <span>{{ $mediumRisksCount }} / {{ $totalRisksAssessed }}</span>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($mediumRisksCount / $totalRisksAssessed) * 100 }}%"></div>
                                </div>
                            </div>

                            <div class="mb-1">
                                <div class="d-flex justify-content-between mb-1 small fw-bold">
                                    <span class="text-success">🟢 Low Severity Risks (Score 1-3)</span>
                                    <span>{{ $lowRisksCount }} / {{ $totalRisksAssessed }}</span>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($lowRisksCount / $totalRisksAssessed) * 100 }}%"></div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa-solid fa-chart-simple fa-3x mb-3 text-secondary"></i>
                                <p class="mb-0">Assessments must be added to view severity distributions.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Remediation Progress -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-gauge-high me-2 text-primary"></i>Remediation Progress</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <div class="row align-items-center">
                            <div class="col-md-5 text-center mb-3 mb-md-0">
                                <!-- Circular progress tracker using pure HTML inline SVG -->
                                <div class="position-relative d-inline-block">
                                    <svg class="progress-ring" width="120" height="120">
                                        <circle class="progress-ring__circle" stroke="#e9ecef" stroke-width="12" fill="transparent" r="50" cx="60" cy="60"/>
                                        <circle class="progress-ring__circle" stroke="#198754" stroke-width="12" fill="transparent" r="50" cx="60" cy="60" 
                                            stroke-dasharray="314.159" 
                                            stroke-dashoffset="{{ 314.159 - (314.159 * $remediationRate) / 100 }}" />
                                    </svg>
                                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                                        <h3 class="fw-bold mb-0">{{ $remediationRate }}%</h3>
                                        <small class="text-muted small">Fixed</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <h6 class="fw-bold mb-3">Remediation Statuses:</h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="fa-regular fa-circle-check text-success me-1"></i> Resolved / Fixed:</span>
                                    <strong>{{ $resolvedCount }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="fa-regular fa-circle-play text-info me-1"></i> Mitigation In Progress:</span>
                                    <strong>{{ $inProgressCount }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="fa-regular fa-circle-question text-danger me-1"></i> Open & Unresolved:</span>
                                    <strong>{{ $openRisksCount }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fa-regular fa-eye text-secondary me-1"></i> Accepted (Risks Logged):</span>
                                    <strong>{{ $acceptedCount }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. CRITICAL ALERTS & RECENT RISKS -->
        <div class="row g-4">
            <!-- Critical High Risk Unresolved Vulnerabilities -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-danger text-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Critical Security Alarms</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Asset</th>
                                        <th>Threat</th>
                                        <th>Score</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($criticalRisks as $risk)
                                        <tr>
                                            <td><span class="fw-bold text-dark">{{ $risk->asset->asset_name ?? 'N/A' }}</span></td>
                                            <td><small>{{ Str::limit($risk->threat_description, 35) }}</small></td>
                                            <td><span class="badge bg-danger">Critical: {{ $risk->risk_score }}</span></td>
                                            <td>
                                                <a href="{{ route('risk_assessments.show', $risk->assessment_id) }}" class="btn btn-sm btn-outline-danger">Remediate</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                <i class="fa-solid fa-circle-check text-success fa-2x mb-2"></i>
                                                <p class="mb-0">Awesome! No active high severity threats logged.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Assessments Log -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-list-check me-2"></i>Recent Activity Feed</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Asset</th>
                                        <th>Risk level</th>
                                        <th>Status</th>
                                        <th>Recorded On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentAssessments as $recent)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">{{ $recent->asset->asset_name ?? 'N/A' }}</span>
                                                <br><small class="text-muted">{{ $recent->session->session_name ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                @if($recent->risk_classification == 'Low')
                                                    <span class="badge bg-success">Low ({{ $recent->risk_score }})</span>
                                                @elseif($recent->risk_classification == 'Medium')
                                                    <span class="badge bg-warning text-dark">Medium ({{ $recent->risk_score }})</span>
                                                @else
                                                    <span class="badge bg-danger">High ({{ $recent->risk_score }})</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $recent->status }}</span>
                                            </td>
                                            <td><small class="text-muted">{{ \Carbon\Carbon::parse($recent->assessment_date)->diffForHumans() }}</small></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No activities assessed yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>