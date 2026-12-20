<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') · Gestion des Etudiants</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --bs-body-font-family: 'Inter', system-ui, sans-serif; --bs-primary: #4f46e5; --bs-primary-rgb: 79, 70, 229; --bs-body-bg: #f6f7fb; --bs-link-color: #4f46e5; --bs-link-color-rgb: 79, 70, 229; --bs-link-hover-color: #4338ca; --bs-link-hover-color-rgb: 67, 56, 202; }
    .progress-bar { background-color: #4f46e5; }
    .btn-primary { --bs-btn-bg: #4f46e5; --bs-btn-border-color: #4f46e5; --bs-btn-hover-bg: #4338ca; --bs-btn-hover-border-color: #4338ca; --bs-btn-active-bg: #3730a3; }
    .sidebar { width: 250px; background: #0f172a; min-height: 100vh; position: fixed; inset: 0 auto 0 0; z-index: 1030; }
    .sidebar .nav-link { color: #94a3b8; border-radius: .5rem; padding: .55rem .9rem; font-weight: 500; display: flex; gap: .7rem; align-items: center; }
    .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.06); }
    .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.12); }
    .brand-icon { width: 38px; height: 38px; background: #4f46e5; border-radius: .6rem; display: grid; place-items: center; color: #fff; font-size: 1.2rem; }
    .content { margin-left: 250px; }
    .card { border: 1px solid #e5e7eb; border-radius: .9rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .card-header { background: #fff; border-bottom: 1px solid #eef0f4; padding: 1rem 1.25rem; font-weight: 600; border-radius: .9rem .9rem 0 0 !important; }
    .table > :not(caption) > * > * { padding: .8rem 1rem; }
    .table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: #64748b; background: #f8fafc; font-weight: 600; }
    .stat-icon { width: 48px; height: 48px; border-radius: .75rem; display: grid; place-items: center; font-size: 1.35rem; }
    .avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; display: inline-grid; place-items: center; font-weight: 600; font-size: .8rem; background: #e0e7ff; color: #4338ca; flex-shrink: 0; }
    .note { min-width: 3.4rem; font-variant-numeric: tabular-nums; }
    .page-title { font-weight: 700; letter-spacing: -.02em; }
    @media (max-width: 991.98px) { .sidebar { transform: translateX(-100%); transition: transform .2s; } .sidebar.show { transform: none; } .content { margin-left: 0; } }
    @media print { .sidebar, .no-print { display: none !important; } .content { margin-left: 0; } }
  </style>
</head>

<body>
  @php
    $links = [
      ['dashboard', 'Dashboard', 'bi-grid-1x2', 'dashboard'],
      ['etudiants.index', 'Etudiants', 'bi-people', 'etudiants.*'],
      ['filieres.index', 'Filieres', 'bi-mortarboard', 'filieres.*'],
      ['inscriptions.index', 'Inscriptions', 'bi-journal-check', 'inscriptions.*'],
      ['modules.index', 'Modules', 'bi-book', 'modules.*'],
      ['efms.index', 'Notes EFM', 'bi-clipboard-data', 'efms.*'],
    ];
  @endphp

  <aside class="sidebar d-flex flex-column p-3" id="sidebar">
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-4 px-2 pt-1">
      <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
      <span class="lh-sm"><span class="d-block text-white fw-semibold">Gestion des Etudiants</span><small class="text-secondary">Administration</small></span>
    </a>
    <nav class="nav flex-column gap-1">
      @foreach ($links as [$route, $label, $icon, $pattern])
        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }}"></i>{{ $label }}</a>
      @endforeach
    </nav>
    <a href="{{ route('ui', 'classic') }}" class="nav-link mt-auto mb-2 small"><i class="bi bi-layout-text-window"></i>Switch to classic UI</a>
    <div class="border-top border-secondary border-opacity-25 pt-3 d-flex align-items-center gap-2 px-2">
      <span class="avatar" style="background:rgba(255,255,255,.1);color:#fff">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <div class="flex-grow-1 small text-truncate"><div class="text-white">{{ auth()->user()->name }}</div><div class="text-secondary text-truncate">{{ auth()->user()->email }}</div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-link text-secondary" title="Log out"><i class="bi bi-box-arrow-right fs-5"></i></button></form>
    </div>
  </aside>

  <div class="content">
    <nav class="navbar bg-white border-bottom d-lg-none no-print">
      <div class="container-fluid">
        <button class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
        <span class="fw-semibold">Gestion des Etudiants</span>
      </div>
    </nav>

    <main class="container-fluid px-4 py-4" style="max-width: 1280px">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
          <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('submit', (e) => { const m = e.target.dataset.confirm; if (m && !confirm(m)) e.preventDefault(); });
    document.addEventListener('change', (e) => {
      const i = e.target; if (i.dataset.preview && i.files[0]) { const img = document.getElementById(i.dataset.preview); img.src = URL.createObjectURL(i.files[0]); img.classList.remove('d-none'); }
    });
  </script>
</body>

</html>
