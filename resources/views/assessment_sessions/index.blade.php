<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Sessions - CRAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Include the Navbar Partial -->
    @include('partials.navbar')

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Assessment Sessions</h2>
            @if(Auth::check() && Auth::user()->role === 'it_security_analyst')
            <a href="{{ route('assessment_sessions.create') }}" class="btn btn-primary">
                + Create New Session
            </a>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Session Name</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sessions as $session)
                                <tr>
                                    <td>{{ $session->session_id }}</td>
                                    <td class="fw-bold">{{ $session->session_name }}</td>
                                    <td>
                                        @if($session->status == 'Ongoing')
                                            <span class="badge bg-warning text-dark">Ongoing</span>
                                        @elseif($session->status == 'Completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-secondary">Archived</span>
                                        @endif
                                    </td>
                                    <td>{{ $session->start_date ? $session->start_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $session->end_date ? $session->end_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $session->creator ? $session->creator->username : 'Unknown' }}</td>
                                    <td>
                                        <!-- Action Link to Procedural Session View -->
                                        <a href="{{ route('assessment_sessions.show', $session->session_id) }}" class="btn btn-sm btn-info text-white me-1">View Details</a>
                                        @if(Auth::user()->role === 'it_security_analyst')
                                        <form action="{{ route('assessment_sessions.destroy', $session->session_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this session? All linked assessments will also be deleted!');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No assessment sessions created yet.</td>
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
