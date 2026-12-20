<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') · Gestion des Etudiants</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    /* The original V2 look (top navbar, plain Bootstrap), cleaned up. */
    body { background: #fff; }
    .navbar-brand { font-weight: 600; }
    .navbar .nav-link.active { font-weight: 600; color: var(--bs-primary) !important; border-bottom: 2px solid var(--bs-primary); }
    .page-title { font-weight: 600; }
    .card { border-radius: .375rem; }
    .card-header { background: var(--bs-tertiary-bg); font-weight: 600; }
    .table thead th { white-space: nowrap; }
    .stat-icon { width: 42px; height: 42px; border-radius: .375rem; display: grid; place-items: center; font-size: 1.2rem; }
    .avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; display: inline-grid; place-items: center; font-weight: 600; font-size: .75rem; background: var(--bs-secondary-bg); color: var(--bs-secondary-color); flex-shrink: 0; }
    .note { min-width: 3.2rem; font-variant-numeric: tabular-nums; }
    @media print { .navbar, .no-print, footer { display: none !important; } }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
  @php
    $links = [
      ['dashboard', 'Dashboard', 'dashboard'],
      ['etudiants.index', 'Etudiants', 'etudiants.*'],
      ['filieres.index', 'Filieres', 'filieres.*'],
      ['inscriptions.index', 'Inscriptions', 'inscriptions.*'],
      ['modules.index', 'Modules', 'modules.*'],
      ['efms.index', 'Efms', 'efms.*'],
    ];
  @endphp

  <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}"><i class="bi bi-mortarboard-fill text-primary me-1"></i>Gestion des Etudiants</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          @foreach ($links as [$route, $label, $pattern])
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
          </li>
          @endforeach
        </ul>
        <div class="dropdown">
          <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('ui', 'modern') }}"><i class="bi bi-layout-sidebar me-2"></i>Switch to modern UI</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log out</button></form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4 flex-grow-1">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show no-print">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @yield('content')
  </main>

  <footer class="border-top py-3 text-center small text-secondary">Gestion des Etudiants · PFE</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('submit', (e) => { const m = e.target.dataset.confirm; if (m && !confirm(m)) e.preventDefault(); });
    document.addEventListener('change', (e) => {
      const i = e.target; if (i.dataset.preview && i.files[0]) { const img = document.getElementById(i.dataset.preview); img.src = URL.createObjectURL(i.files[0]); img.classList.remove('d-none'); }
    });
  </script>
</body>

</html>
