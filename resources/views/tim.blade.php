@extends('layouts.app')

@section('title', 'Data Tim')

@section('content')
    <div class="page-header p-4 mb-4 d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <div>
            <h1 class="h4 fw-bold mb-1"><i class="bi bi-diagram-3 me-2"></i>Data Tim</h1>
            <p class="mb-0 opacity-75 small">Kelola tim kerja beserta susunan anggotanya.</p>
        </div>
        <button class="btn btn-light fw-semibold" id="btnTambahTim">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tim
        </button>
    </div>

    <div id="loadingTim" class="text-center text-muted py-5">
        <div class="spinner-border spinner-border-sm me-2"></div> Memuat data tim&hellip;
    </div>

    <div id="kosongTim" class="text-center py-5" style="display:none">
        <i class="bi bi-inboxes" style="font-size:3rem; color:#c7d2d2;"></i>
        <p class="text-muted mt-3 mb-0">Belum ada tim. Klik <strong>Tambah Tim</strong> untuk membuat yang pertama.</p>
    </div>

    <div id="daftarTim" class="row g-3"></div>

    {{-- Modal tambah tim --}}
    <div class="modal fade" id="modalTim" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form id="formTim">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Tim</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="alertForm" class="alert alert-danger d-none"></div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">Kode Tim <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode_tim" placeholder="Contoh: TIM-SIMRS">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Nama Tim <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="tim_name" placeholder="Contoh: Tim Peningkatan Mutu">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Tanggal Dibentuk</label>
                                <input type="date" class="form-control" name="tanggal_dibentuk">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Deskripsi</label>
                                <input type="text" class="form-control" name="deskripsi" placeholder="Tujuan / keterangan singkat tim">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">
                                Pilih Anggota <span class="text-danger">*</span>
                                <small class="text-muted d-block">Tentukan tepat satu orang sebagai Ketua.</small>
                            </label>
                            <span class="badge bg-light text-dark" id="jumlahTerpilih">0 dipilih</span>
                        </div>

                        <input type="text" class="form-control form-control-sm mb-2" id="cariPegawai"
                               placeholder="Cari nama / NIP / unit...">

                        <div class="border rounded pilih-pegawai" id="daftarPegawai">
                            <div class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2"></div> Memuat pegawai&hellip;
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success" id="btnSimpanTim">
                            <i class="bi bi-save me-1"></i> Simpan Tim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            let semuaPegawai = [];
            let semuaTim = [];
            const modalTim = new bootstrap.Modal(document.getElementById('modalTim'));

            // ---------- Daftar Tim ----------
            function muatTim() {
                $('#loadingTim').show();
                $('#daftarTim, #kosongTim').hide();

                $.get(API + '/tim', function (res) {
                    $('#loadingTim').hide();
                    const tim = res.data || [];
                    semuaTim = tim;

                    if (tim.length === 0) {
                        $('#kosongTim').show();
                        return;
                    }

                    $('#daftarTim').html(tim.map(kartuTim).join('')).show();
                }).fail(function () {
                    $('#loadingTim').hide();
                    toast('Gagal memuat data tim.', 'danger');
                });
            }

            // Bangun kartu satu tim.
            function kartuTim(t) {
                const ketua = t.ketua
                    ? `<span class="badge badge-ketua"><i class="bi bi-star-fill me-1"></i>${esc(t.ketua.peg_nama)}</span>`
                    : '<span class="badge bg-secondary">Ketua belum ditentukan</span>';

                const anggota = (t.anggota || []).map(function (a) {
                    return `<span class="badge badge-anggota">${esc(a.peg_nama)}</span>`;
                }).join(' ');

                return `
                    <div class="col-lg-6">
                        <div class="card card-team h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="kode-tim small fw-semibold">${esc(t.kode_tim)}</div>
                                        <h5 class="fw-bold mb-1">${esc(t.tim_name)}</h5>
                                    </div>
                                    <button class="btn btn-sm btn-outline-danger" data-action="delete-team" data-id="${t.tim_id}" aria-label="Hapus tim">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <p class="text-muted small mb-3">${esc(t.deskripsi || 'Tanpa deskripsi.')}</p>
                                <div class="mb-2">
                                    <span class="text-muted small">Ketua:</span> ${ketua}
                                </div>
                                <div class="mb-3">
                                    <span class="text-muted small d-block mb-1">Anggota (${t.jumlah_anggota} orang):</span>
                                    ${anggota || '<span class="text-muted small">-</span>'}
                                </div>
                                <div class="text-muted" style="font-size:.75rem">
                                    <i class="bi bi-calendar3 me-1"></i>Dibentuk: ${esc(t.tanggal_dibentuk_label || '-')}
                                </div>
                            </div>
                        </div>
                    </div>`;
            }

            // ---------- Hapus Tim ----------
            $('#daftarTim').on('click', '[data-action="delete-team"]', function () {
                const id = $(this).data('id');
                const tim = semuaTim.find(function (item) { return item.tim_id === id; });
                const nama = tim ? tim.tim_name : 'ini';

                if (!confirm('Hapus tim "' + nama + '"? Tindakan ini tidak dapat dibatalkan.')) {
                    return;
                }

                $.ajax({ url: API + '/tim/' + id, type: 'DELETE', dataType: 'json' })
                    .done(function (res) {
                        toast(res.message || 'Tim berhasil dihapus.');
                        muatTim();
                    })
                    .fail(function (xhr) {
                        const res = xhr.responseJSON || {};
                        toast(res.message || 'Gagal menghapus tim.', 'danger');
                    });
            });

            // ---------- Master Pegawai (picker) ----------
            function muatPegawai() {
                $.get(API + '/pegawai', function (res) {
                    semuaPegawai = res.data || [];
                    renderPegawai('');
                }).fail(function () {
                    $('#daftarPegawai').html('<div class="text-center text-danger py-4">Gagal memuat pegawai.</div>');
                });
            }

            function renderPegawai(keyword) {
                const kunci = (keyword || '').toLowerCase();
                const data = semuaPegawai.filter(function (p) {
                    return !kunci
                        || (p.peg_nama || '').toLowerCase().includes(kunci)
                        || (p.nip || '').includes(kunci)
                        || (p.unit || '').toLowerCase().includes(kunci);
                });

                if (data.length === 0) {
                    $('#daftarPegawai').html('<div class="text-center text-muted py-4">Pegawai tidak ditemukan.</div>');
                    return;
                }

                $('#daftarPegawai').html(data.map(function (p) {
                    return `
                        <div class="baris-pegawai d-flex align-items-center gap-2 px-2 py-2 border-bottom" data-id="${p.peg_id}">
                            <input class="form-check-input mt-0 cek-pegawai" type="checkbox">
                            <div class="avatar-bulat">${esc(p.inisial)}</div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">${esc(p.peg_nama)}</div>
                                <div class="text-muted" style="font-size:.72rem">${esc(p.jabatan)} &middot; ${esc(p.unit)}</div>
                            </div>
                            <select class="form-select form-select-sm select-peran d-none" style="width:112px">
                                <option value="Anggota">Anggota</option>
                                <option value="Ketua">Ketua</option>
                            </select>
                        </div>`;
                }).join(''));
            }

            // ---------- Interaksi picker ----------
            $('#cariPegawai').on('input', function () {
                renderPegawai($(this).val());
            });

            // Centang pegawai -> tampilkan pilihan peran.
            $('#daftarPegawai').on('change', '.cek-pegawai', function () {
                const $baris = $(this).closest('.baris-pegawai');
                $baris.toggleClass('terpilih', this.checked);
                $baris.find('.select-peran').toggleClass('d-none', !this.checked);
                hitungTerpilih();
            });

            // Hanya boleh ada satu ketua.
            $('#daftarPegawai').on('change', '.select-peran', function () {
                if ($(this).val() === 'Ketua') {
                    $('#daftarPegawai .select-peran').not(this).val('Anggota');
                }
            });

            function hitungTerpilih() {
                $('#jumlahTerpilih').text($('#daftarPegawai .cek-pegawai:checked').length + ' dipilih');
            }

            function kumpulkanAnggota() {
                const anggota = [];
                $('#daftarPegawai .baris-pegawai').each(function () {
                    if ($(this).find('.cek-pegawai').is(':checked')) {
                        anggota.push({
                            peg_id: parseInt($(this).data('id'), 10),
                            peran: $(this).find('.select-peran').val(),
                        });
                    }
                });
                return anggota;
            }

            // ---------- Buka & reset modal ----------
            $('#btnTambahTim').on('click', function () {
                $('#formTim')[0].reset();
                $('#alertForm').addClass('d-none');
                $('#cariPegawai').val('');
                renderPegawai('');
                hitungTerpilih();
                modalTim.show();
            });

            // ---------- Simpan tim ----------
            $('#formTim').on('submit', function (e) {
                e.preventDefault();

                const anggota = kumpulkanAnggota();
                const $alert = $('#alertForm').addClass('d-none').html('');

                // Validasi ringan di sisi klien sebelum dikirim ke API.
                if (anggota.length === 0) {
                    $alert.removeClass('d-none').html('Minimal pilih satu anggota tim.');
                    return;
                }
                if (anggota.filter(a => a.peran === 'Ketua').length !== 1) {
                    $alert.removeClass('d-none').html('Tim harus memiliki tepat satu anggota dengan peran Ketua.');
                    return;
                }

                const payload = {
                    kode_tim: $('[name=kode_tim]').val(),
                    tim_name: $('[name=tim_name]').val(),
                    tanggal_dibentuk: $('[name=tanggal_dibentuk]').val() || null,
                    deskripsi: $('[name=deskripsi]').val() || null,
                    anggota: anggota,
                };

                const $btn = $('#btnSimpanTim').prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

                $.ajax({
                    url: API + '/tim',
                    type: 'POST',
                    contentType: 'application/json',
                    dataType: 'json',
                    data: JSON.stringify(payload),
                })
                    .done(function (res) {
                        toast(res.message || 'Tim berhasil dibuat.');
                        modalTim.hide();
                        muatTim();
                    })
                    .fail(function (xhr) {
                        const res = xhr.responseJSON || {};
                        const message = res.errors
                            ? Object.values(res.errors).flat().join(' ')
                            : (res.message || 'Gagal menyimpan tim.');
                        $alert.removeClass('d-none').text(message);
                    })
                    .always(function () {
                        $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Simpan Tim');
                    });
            });

            // ---------- Muat awal ----------
            muatPegawai();
            muatTim();
        });
    </script>
@endpush
