@extends('layouts.app')

@section('title', 'Master Pegawai')

@section('content')
    <div class="page-header p-4 mb-4 d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <div>
            <h1 class="h4 fw-bold mb-1"><i class="bi bi-people me-2"></i>Master Pegawai</h1>
            <p class="mb-0 opacity-75 small">Sumber data pegawai yang dipakai untuk menyusun anggota tim.</p>
        </div>
        <span class="badge bg-light text-dark fs-6" id="jumlahPegawai">&ndash; pegawai</span>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="cari" placeholder="Cari nama, NIP, jabatan, atau unit...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:56px"></th>
                            <th>Nama / NIP</th>
                            <th>Jabatan</th>
                            <th>Unit</th>
                            <th class="text-center">L/P</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody id="tabelPegawai">
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2"></div> Memuat data pegawai&hellip;
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            let timer = null;

            function muatPegawai(keyword) {
                $.get(API + '/pegawai', { q: keyword || '' }, function (res) {
                    const data = res.data || [];
                    $('#jumlahPegawai').text(data.length + ' pegawai');

                    if (data.length === 0) {
                        $('#tabelPegawai').html('<tr><td colspan="6" class="text-center text-muted py-4">Pegawai tidak ditemukan.</td></tr>');
                        return;
                    }

                    $('#tabelPegawai').html(data.map(function (p) {
                        const badge = p.jenis_kelamin === 'L'
                            ? '<span class="badge bg-primary-subtle text-primary-emphasis">L</span>'
                            : '<span class="badge bg-danger-subtle text-danger-emphasis">P</span>';

                        return `
                            <tr>
                                <td><div class="avatar-bulat">${esc(p.inisial)}</div></td>
                                <td>
                                    <div class="fw-semibold">${esc(p.peg_nama)}</div>
                                    <div class="text-muted small">${esc(p.nip)}</div>
                                </td>
                                <td>${esc(p.jabatan)}</td>
                                <td><span class="badge bg-light text-dark">${esc(p.unit)}</span></td>
                                <td class="text-center">${badge}</td>
                                <td class="small text-muted">
                                    ${p.email ? '<div><i class="bi bi-envelope me-1"></i>' + esc(p.email) + '</div>' : ''}
                                    ${p.no_hp ? '<div><i class="bi bi-telephone me-1"></i>' + esc(p.no_hp) + '</div>' : ''}
                                </td>
                            </tr>`;
                    }).join(''));
                }).fail(function () {
                    $('#tabelPegawai').html('<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data pegawai.</td></tr>');
                });
            }

            // Pencarian server-side dengan jeda (debounce) agar tidak spam request.
            $('#cari').on('input', function () {
                clearTimeout(timer);
                const keyword = $(this).val();
                timer = setTimeout(function () {
                    muatPegawai(keyword);
                }, 350);
            });

            muatPegawai('');
        });
    </script>
@endpush
