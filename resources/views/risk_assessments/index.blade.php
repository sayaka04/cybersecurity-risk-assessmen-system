<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Risk Assessments - CRAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Include the Navbar Partial -->
    @include('partials.navbar')

    <div class="container">
                @if(Auth::user() && Auth::user()->role === 'it_security_analyst')

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>All Risk Assessments</h2>
            <a href="{{ route('risk_assessments.create') }}" class="btn btn-primary">+ New Assessment</a>
        </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Session</th>
                                <th>Asset</th>
                                <th>Threat</th>
                                <th>Score</th>
                                <th>Classification</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assessments as $assessment)
                                <tr>
                                    <td><a href="{{ route('assessment_sessions.show', $assessment->session_id) }}"><small>{{ $assessment->session->session_name ?? 'N/A' }}</small></a></td>
                                    <td class="fw-bold">{{ $assessment->asset->asset_name ?? 'N/A' }}</td>
                                    <td>{{ $assessment->threat_description }}</td>
                                    <td><strong>{{ $assessment->risk_score }}</strong></td>
                                    <td>
                                        @if($assessment->risk_classification == 'Low')
                                            <span class="badge bg-success">LOW</span>
                                        @elseif($assessment->risk_classification == 'Medium')
                                            <span class="badge bg-warning text-dark">MEDIUM</span>
                                        @else
                                            <span class="badge bg-danger">HIGH</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('risk_assessments.show', $assessment->assessment_id) }}" class="btn btn-sm btn-info text-white">View</a>
                                        @if(Auth::user()->role === 'it_security_analyst')
                                        <form action="{{ route('risk_assessments.destroy', $assessment->assessment_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this assessment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No assessments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>