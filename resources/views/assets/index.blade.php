<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management - CRAS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Include the Navbar Partial -->
    @include('partials.navbar')

    <div class="container">
        @if(Auth::user() && Auth::user()->role === 'it_security_analyst')
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Asset Management</h2>
            <a href="{{ route('assets.create') }}" class="btn btn-primary">
                + Register New Asset
            </a>
        </div>
        @endif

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
                                <th>Assessment Session</th>
                                <th>Asset Name</th>
                                <th>Type</th>
                                <th>Managed By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                                <tr>
                                    <td>{{ $asset->asset_id }}</td>
                                    <td class="fw-bold">{{ $asset->assessmentSession ? $asset->assessmentSession->session_name : 'Unknown' }}</td>
                                    <td class="fw-bold">{{ $asset->asset_name }}</td>
                                    <td><span class="badge bg-secondary">{{ $asset->asset_type }}</span></td>
                                    <td>{{ $asset->manager ? $asset->manager->username : 'Unknown' }}</td>
                                    <td>
                                        <form action="{{ route('assets.destroy', $asset->asset_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this asset?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No assets registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>