@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="page-header p-4 p-md-5 mb-4">
        <h1 class="h3 fw-bold mb-2"><i class="bi bi-hospital me-2"></i>SIMANTAP</h1>
        <p class="mb-0 opacity-75">
            Sistem Informasi Manajemen Tim &amp; Pegawai &mdash; RSUD Cengkareng
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Pegawai</div>
                        <div class="stat-value" id="statPegawai">&ndash;</div>
                    </div>
                    <i class="bi bi-people stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Tim</div>
                        <div class="stat-value" id="statTim">&ndash;</div>
                    </div>
                    <i class="bi bi-diagram-3 stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Penugasan Tim</div>
                        <div class="stat-value" id="statUnit">&ndash;</div>
                    </div>
                    <i class="bi bi-building stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-success"></i>Selamat Datang</h5>
                    <p class="text-muted mb-3">
                        Aplikasi ini dipakai untuk menyusun dan mengelola <strong>tim kerja</strong> berdasarkan
                        data master pegawai RSUD Cengkareng. Seluruh proses pengelolaan dilakukan melalui
                        satu halaman terpadu yang ringan dan cepat.
                    </p>
                    <ol class="text-muted mb-0 ps-3">
                        <li>Kelola <strong>Master Pegawai</strong> sebagai sumber data anggota tim.</li>
                        <li>Buka <strong>Data Tim</strong> untuk menyusun tim baru dari daftar pegawai.</li>
                        <li>Tentukan satu orang sebagai <span class="badge badge-ketua">Ketua</span> dan sisanya sebagai
                            <span class="badge badge-anggota">Anggota</span>.</li>
                        <li>Daftar tim dapat ditampilkan dan dihapus langsung dari halaman tersebut.</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-success"></i>Tim Terbaru</h5>
                    <div id="timTerbaru">
                        <div class="text-center text-muted py-4">
                            <div class="spinner-border spinner-border-sm me-2"></div> Memuat data&hellip;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            // Ambil ringkasan pegawai untuk statistik beranda.
            $.get(API + '/pegawai', function (res) {
                const pegawai = res.data || [];
                $('#statPegawai').text(pegawai.length);
            }).fail(function () {
                $('#statPegawai').text('—');
                toast('Gagal memuat ringkasan pegawai.', 'danger');
            });

            // Ambil data tim untuk statistik dan daftar tim terbaru.
            $.get(API + '/tim', function (res) {
                const tim = res.data || [];
                $('#statTim').text(tim.length);

                if (tim.length === 0) {
                    $('#timTerbaru').html('<p class="text-muted mb-0">Belum ada tim yang dibuat.</p>');
                    return;
                }

                const html = tim.slice(0, 5).map(function (t) {
                    return `
                        <div class="d-flex justify-content-between align-items-start border-bottom py-2">
                            <div>
                                <div class="fw-semibold">${esc(t.tim_name)}</div>
                                <div class="text-muted small">${t.jumlah_anggota} anggota</div>
                            </div>
                            <span class="badge bg-light text-dark">${t.jumlah_anggota} orang</span>
                        </div>`;
                }).join('');

                $('#timTerbaru').html(html);
                $('#statUnit').text(tim.reduce((jumlah, item) => jumlah + item.jumlah_anggota, 0));
            }).fail(function () {
                $('#statTim, #statUnit').text('—');
                $('#timTerbaru').html('<p class="text-danger mb-0">Gagal memuat data tim.</p>');
                toast('Gagal memuat ringkasan tim.', 'danger');
            });
        });
    </script>
@endpush
