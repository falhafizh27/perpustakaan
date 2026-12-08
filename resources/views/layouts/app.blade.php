<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f2">
    <title>@yield('title', 'Dashboard') · Ruang Baca</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #26352f;
            --muted: #829087;
            --green: #277b57;
            --green-dark: #1d6245;
            --green-pale: #e8f2ea;
            --canvas: #f5f7f2;
            --line: #e9eee8;
            --font-body: "DM Sans", sans-serif;
            --font-display: "Manrope", sans-serif;
        }
        body { min-height: 100vh; color: var(--ink); background: var(--canvas); font-family: var(--font-body); font-size: .92rem; }
        .navbar { background: rgba(255,255,255,.92); border-bottom: 1px solid var(--line); }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 13px; color: white; background: var(--green); font-size: 1.2rem; }
        .brand-name { color: var(--ink); font-family: var(--font-display); font-weight: 800; letter-spacing: -.055em; }
        .nav-link { margin: 0 .2rem; padding: .6rem .9rem !important; color: #78867d; font-weight: 600; }
        .nav-link.active, .nav-link:hover { color: var(--green); }
        .nav-link.active { background: var(--green-pale); border-radius: 10px; }
        .page-wrap { max-width: 1240px; }
        .eyebrow { color: var(--green); font-size: .72rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
        h1, h2, h3, h4, .display-font { font-family: var(--font-display); letter-spacing: -.05em; }
        .page-title { font-size: clamp(1.7rem, 3vw, 2.25rem); font-weight: 800; }
        .subtle { color: var(--muted); }
        .card { border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 7px 24px rgba(39, 61, 43, .035); }
        .stat-card { min-height: 150px; overflow: hidden; position: relative; }
        .stat-icon { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 14px; color: var(--green); background: var(--green-pale); font-size: 1.15rem; }
        .stat-value { font-family: var(--font-display); font-size: 2rem; font-weight: 800; letter-spacing: -.07em; }
        .stat-orb { position: absolute; right: -34px; bottom: -62px; width: 130px; height: 130px; border-radius: 50%; background: #f5f8f2; }
        .btn { border-radius: 10px; font-weight: 600; }
        .btn-success { --bs-btn-bg: var(--green); --bs-btn-border-color: var(--green); --bs-btn-hover-bg: var(--green-dark); --bs-btn-hover-border-color: var(--green-dark); --bs-btn-active-bg: var(--green-dark); --bs-btn-active-border-color: var(--green-dark); }
        .btn-light { border-color: var(--line); background: #fff; }
        .form-control, .form-select { min-height: 44px; border-color: #e3e9e2; border-radius: 10px; color: var(--ink); font-size: .9rem; }
        .form-control:focus, .form-select:focus { border-color: #76a98c; box-shadow: 0 0 0 .2rem rgba(39,123,87,.1); }
        .input-group-text { border-color: #e3e9e2; border-radius: 10px 0 0 10px; color: var(--muted); background: #fff; }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .table { --bs-table-bg: transparent; --bs-table-color: var(--ink); margin-bottom: 0; }
        .table thead th { padding: .8rem 1rem; border-bottom-color: var(--line); color: #8a968e; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; white-space: nowrap; }
        .table tbody td { padding: .9rem 1rem; border-bottom-color: #eff2ed; vertical-align: middle; }
        .table tbody tr:last-child td { border-bottom: 0; }
        .table-hover tbody tr:hover { --bs-table-bg-state: #fbfcfa; }
        .book-code { color: var(--green); font-size: .76rem; font-weight: 700; }
        .category-pill { display: inline-flex; border-radius: 999px; padding: .35rem .65rem; color: #59715e; background: #f0f3ed; font-size: .76rem; font-weight: 600; }
        .stock-pill { min-width: 40px; display: inline-block; border-radius: 8px; padding: .35rem .55rem; background: #f0f4ee; text-align: center; font-weight: 700; }
        .empty-state { padding: 3.5rem 1rem; text-align: center; }
        .empty-icon { display: grid; width: 58px; height: 58px; margin: 0 auto 1rem; place-items: center; border-radius: 18px; color: var(--green); background: var(--green-pale); font-size: 1.5rem; }
        .alert { border: 0; border-radius: 13px; }
        .form-label { margin-bottom: .45rem; color: #48574e; font-size: .84rem; font-weight: 700; }
        .footer { color: #9aa49c; font-size: .8rem; }
        .action-btn { width: 34px; height: 34px; display: inline-grid; place-items: center; border: 1px solid var(--line); border-radius: 9px; color: #708078; background: white; }
        .action-btn:hover { color: var(--green); border-color: #c6ddcc; background: #f7faf6; }
        @media (max-width: 767.98px) { .nav-link { margin: .15rem 0; } .table thead th, .table tbody td { padding-right: .7rem; padding-left: .7rem; } }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container page-wrap py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 me-lg-5" href="{{ route('dashboard') }}">
                <span class="brand-mark"><i class="bi bi-book-half"></i></span>
                <span class="brand-name">ruang<span style="color:var(--green)">baca</span></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav me-auto mt-3 mt-lg-0">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2 me-2"></i>Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><i class="bi bi-journal-bookmark me-2"></i>Koleksi Buku</a>
                </div>
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <span class="small subtle d-none d-sm-inline">Perpustakaan Digital</span>
                    <span class="brand-mark" style="width:34px;height:34px;border-radius:50%;font-size:.85rem"><i class="bi bi-person"></i></span>
                </div>
            </div>
        </div>
    </nav>

    <main class="container page-wrap py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="container page-wrap pb-4">
        <div class="footer border-top pt-3 d-flex justify-content-between flex-wrap gap-2">
            <span>© {{ date('Y') }} Ruang Baca · Sistem Informasi Perpustakaan</span>
            <span>Dibuat dengan <i class="bi bi-heart-fill text-success"></i> untuk literasi</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
