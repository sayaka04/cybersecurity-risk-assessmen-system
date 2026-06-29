<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('assessment_sessions.index') }}">
            CRAS System
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            @if(Auth::check() && in_array(Auth::user()->role, ['administrator', 'it_security_analyst', 'organization_manager']))
            <!-- Left Side -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dashboard') || Request::is('/') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                @if(Auth::user()->role === 'administrator')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users.index') }}">
                        Accounts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('audit_logs.index') }}">
                        Audit Logs
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('assets.index') }}">
                        Assets
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('assessment_sessions.index') }}">
                        Sessions
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('risk_assessments.index') }}">
                        All Risks
                    </a>
                </li>
            </ul>
            @endif

            <!-- Right Side -->
            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            {{ Auth::user()->name }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button class="btn btn-link nav-link border-0">
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>


                    {{-- @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endif --}}

                @endauth

            </ul>

        </div>
    </div>
</nav>