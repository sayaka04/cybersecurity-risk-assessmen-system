<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CRAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: system-ui, -apple-system, sans-serif; }
        .card { border-radius: 8px; transition: transform 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important; }
    </style>
</head>
<body>

    @include('partials.navbar')

    <div class="container pb-5">
        
        <div class="bg-dark text-white p-4 p-md-5 rounded shadow-sm mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-md-8">
                    <span class="badge bg-danger text-uppercase fw-bold mb-2 px-3 py-1">Internal Protection Log</span>
                    <h1 class="display-5 fw-bold mb-2">Cybersecurity Risk Assessment System (CRAS)</h1>
                    <p class="lead text-white-50 mb-4 mb-md-0">Identify infrastructure architectural vulnerabilities, model exploit tracking metrics, and map enterprise compliance roadmaps seamlessly.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('assessment_sessions.index') }}" class="btn btn-warning btn-lg fw-bold text-dark px-4 py-3 shadow-sm card-hover">
                        <i class="fa-solid fa-folder-tree me-2"></i> Open Audit Ledger
                    </a>
                </div>
            </div>
            <div class="position-absolute opacity-10 end-0 bottom-0 text-white" style="font-size: 16rem; transform: translate(15%, 25%); line-height:1; pointer-events: none;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card card-hover shadow-sm border-0 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded p-3 mb-3">
                                <i class="fa-solid fa-cubes-stacked fa-xl"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Hardware & Asset Nodes</h4>
                            <p class="text-muted small">Catalog system hardware instances, server arrays, workspace parameters, and network components inside scope channels.</p>
                        </div>
                        <div class="mt-3">
                            <span class="text-primary small fw-bold">Managed Asset Inventory Registry &rarr;</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-hover shadow-sm border-0 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded p-3 mb-3">
                                <i class="fa-solid fa-list-check fa-xl"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Assessment Timeline Log</h4>
                            <p class="text-muted small">Initiate independent risk logging sessions, record live vulnerability details, isolate vector mechanics, and compile status tracking records.</p>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('assessment_sessions.index') }}" class="text-danger small fw-bold text-decoration-none">Open Active Threat Trackers &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-hover shadow-sm border-0 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded p-3 mb-3">
                                <i class="fa-solid fa-print fa-xl"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Compliance Ledger Exports</h4>
                            <p class="text-muted small">Generate real-time summaries containing detailed mitigation logs, severity trends, and remediation progress breakdowns ready for review.</p>
                        </div>
                        <div class="mt-3">
                            <span class="text-success small fw-bold">Enterprise PDF Compiler Ready &rarr;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 bg-light p-3 shadow-none">
            <div class="d-flex align-items-start gap-3">
                <div class="text-secondary mt-1"><i class="fa-solid fa-circle-info fa-lg"></i></div>
                <div>
                    <strong class="text-dark d-block mb-1">Functional Access Permission Context Overview</strong>
                    <p class="text-muted small mb-0">
                        <span class="badge bg-dark me-1 font-monospace">IT SECURITY ANALYST:</span> Holds operational authorization to create, modify, configure vectors, and clear assessment trackers. <br>
                        <span class="badge bg-secondary me-1 font-monospace ms-md-2 mt-1 mt-md-0">ORGANIZATION MANAGER:</span> Holds visibility privileges for high-level audit evaluations and report generations.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>