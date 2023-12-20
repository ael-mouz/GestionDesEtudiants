<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in · Gestion des Etudiants</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
    .hero { background: radial-gradient(circle at 20% 20%, rgba(99,102,241,.45), transparent 45%), radial-gradient(circle at 80% 90%, rgba(14,165,233,.3), transparent 40%), #0f172a; }
    .btn-primary { --bs-btn-bg: #4f46e5; --bs-btn-border-color: #4f46e5; --bs-btn-hover-bg: #4338ca; --bs-btn-hover-border-color: #4338ca; }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row min-vh-100">
      <div class="col-lg-6 hero d-none d-lg-flex flex-column justify-content-between p-5 text-white">
        <div class="d-flex align-items-center gap-2 fw-semibold"><i class="bi bi-mortarboard-fill fs-3 text-primary-emphasis"></i>Gestion des Etudiants</div>
        <div>
          <h2 class="display-6 fw-semibold">Students, filieres and EFM notes in one place.</h2>
          <p class="text-white-50 mt-3 col-9">Enroll students, record exam notes and print each filiere's PV with weighted averages and rankings.</p>
        </div>
        <small class="text-white-50">PFE project</small>
      </div>
      <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
        <div style="width: 100%; max-width: 380px">
          <h1 class="h3 fw-bold mb-1">Sign in</h1>
          <p class="text-secondary mb-4">Enter your account details to continue.</p>
          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" required autofocus>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-control form-control-lg" required>
            </div>
            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button class="btn btn-primary btn-lg w-100">Sign in</button>
          </form>
          @if (config('app.demo_hint'))
          <div class="alert alert-light border small mt-4 mb-0">Demo account: <strong>admin@example.com</strong> / <strong>password</strong></div>
          @endif
        </div>
      </div>
    </div>
  </div>
</body>

</html>
