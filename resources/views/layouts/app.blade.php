<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') &middot; SIMANTAP</title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --simantap-teal: #0d6e6e;
            --simantap-teal-dark: #0a4f4f;
            --simantap-blue: #1177b3;
            --simantap-soft: #f4f9fb;
        }
        body { background-color: var(--simantap-soft); font-family: "Segoe UI", system-ui, sans-serif; }

        .navbar-simantap {
            background: linear-gradient(90deg, var(--simantap-teal-dark), var(--simantap-teal) 55%, var(--simantap-blue));
        }
        .navbar-simantap .navbar-brand { font-weight: 700; letter-spacing: .4px; }
        .navbar-simantap .nav-link { color: rgba(255,255,255,.82); font-weight: 500; }
        .navbar-simantap .nav-link:hover,
        .navbar-simantap .nav-link.active { color: #fff; }

        .page-header {
            background: linear-gradient(120deg, var(--simantap-teal), var(--simantap-blue));
            color: #fff; border-radius: 1rem;
        }

        .card { border: 0; border-radius: .9rem; box-shadow: 0 6px 20px rgba(13,110,110,.08); }
        .card-team { transition: transform .15s ease, box-shadow .15s ease; }
        .card-team:hover { transform: translateY(-3px); box-shadow: 0 12px 26px rgba(13,110,110,.16); }

        .avatar-bulat {
            width: 38px; height: 38px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: .8rem; color: #fff;
            background: var(--simantap-teal); flex: 0 0 auto;
        }
        .badge-ketua { background: #ffc107; color: #4a3a00; font-weight: 600; }
        .badge-anggota { background: #e7f3f3; color: var(--simantap-teal-dark); font-weight: 600; }

        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color: var(--simantap-teal-dark); }
        .stat-icon { font-size: 2.1rem; color: var(--simantap-teal); }

        .pilih-pegawai { max-height: 340px; overflow-y: auto; }
        .baris-pegawai.terpilih { background: #eef8f8; }
        .kode-tim { font-family: ui-monospace, Consolas, monospace; color: var(--simantap-teal); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-simantap navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                <i class="bi bi-hospital me-1"></i> SIMANTAP
                <small class="d-block fw-normal" style="font-size:.68rem; line-height:1;">RSUD Cengkareng</small>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tim.*') ? 'active' : '' }}" href="{{ route('tim.index') }}">
                            <i class="bi bi-diagram-3 me-1"></i> Data Tim
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}" href="{{ route('pegawai.index') }}">
                            <i class="bi bi-people me-1"></i> Master Pegawai
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="text-center text-muted py-4 small">
        SIMANTAP &mdash; Sistem Informasi Manajemen Tim &amp; Pegawai &cdot; RSUD Cengkareng &copy; {{ date('Y') }}
    </footer>

    <!-- Container toast untuk notifikasi -->
    <div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer" style="z-index: 1090;"></div>

    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap bundle (termasuk Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Basis URL API dan helper AJAX yang dipakai bersama seluruh halaman.
        const API = "{{ url('/api') }}";

        // Notifikasi singkat (toast) untuk pesan sukses / gagal.
        function toast(pesan, tipe = 'success') {
            const warna = { success: 'text-bg-success', danger: 'text-bg-danger', warning: 'text-bg-warning', info: 'text-bg-info' };
            const ikon  = { success: 'bi-check-circle', danger: 'bi-x-circle', warning: 'bi-exclamation-triangle', info: 'bi-info-circle' };
            const $body = $('<div>').addClass('toast-body')
                .append($('<i>').addClass(`bi ${ikon[tipe] || 'bi-info-circle'} me-2`), document.createTextNode(pesan));
            const $el = $('<div>').addClass(`toast align-items-center ${warna[tipe] || 'text-bg-dark'} border-0`).attr('role', 'alert')
                .append($('<div>').addClass('d-flex')
                    .append($body, $('<button>').addClass('btn-close btn-close-white me-2 m-auto')
                        .attr({ type: 'button', 'data-bs-dismiss': 'toast', 'aria-label': 'Tutup' })));
            $('#toastContainer').append($el);
            const t = new bootstrap.Toast($el[0], { delay: 3500 });
            t.show();
            $el.on('hidden.bs.toast', () => $el.remove());
        }

        // Escape teks agar aman ditampilkan sebagai HTML.
        function esc(teks) {
            return $('<div>').text(teks ?? '').html();
        }
    </script>

    @stack('scripts')
</body>
</html>
