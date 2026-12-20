@php
    $romanMonths = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];
    $currentStatus = Request::get('status', '');
@endphp

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px; padding-right: 24px;">
            <div>
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
            @if(session('wa_url'))
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if(session('wa_auto_sent'))
                        <span class="badge text-bg-success px-2 py-2">
                            <i class="fab fa-whatsapp me-1"></i> Terkirim Otomatis
                        </span>
                    @endif
                    <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="btn btn-sm btn-light fw-bold" style="color: #15803d; border: 1px solid #86efac;">
                        <i class="fab fa-whatsapp me-1" style="font-size: 15px;"></i>
                        {{ session('wa_auto_sent') ? 'Buka WA Web' : 'Kirim Notifikasi WA ke ' . session('wa_nama', 'Pemohon') }}
                    </a>
                </div>
            @endif
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title"><i class="fas fa-file-signature mr-2" style="color: #d97706;"></i>{{ $pageTitle }}</h3>
            <small class="text-muted d-block mt-1">Tinjau data diri, perihal, dan keterangan pemohon terlebih dahulu sebelum menyetujui (Approve) surat.</small>
        </div>
        <span class="badge bg-light border px-3 py-2 text-muted" style="font-size: 12px;">
            <i class="fas fa-arrows-alt-h mr-1"></i> Tabel dapat digeser ke samping
        </span>
    </div>

    {{-- FILTER & PENCARIAN 3 STATUS --}}
    <div class="card-header bg-light">
        <form action="{{ route($indexRoute) }}" method="GET">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-2 mb-lg-0">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari berdasarkan NIK atau Nama pemohon...">
                    </div>
                </div>
                <div class="col-lg-5 mb-2 mb-lg-0">
                    <div class="d-flex flex-wrap" style="gap: 6px;">
                        <input type="radio" class="btn-check" name="status" id="stFilterAll" value="" {{ $currentStatus === '' ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="btn btn-sm {{ $currentStatus === '' ? 'btn-primary' : 'btn-outline-secondary' }} mb-0" for="stFilterAll">Semua</label>

                        <input type="radio" class="btn-check" name="status" id="stFilterPending" value="Pending" {{ $currentStatus === 'Pending' ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="btn btn-sm {{ $currentStatus === 'Pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }} mb-0" for="stFilterPending">
                            <i class="fas fa-clock me-1"></i> Pending
                        </label>

                        <input type="radio" class="btn-check" name="status" id="stFilterApprove" value="Approve" {{ $currentStatus === 'Approve' ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="btn btn-sm {{ $currentStatus === 'Approve' ? 'btn-success' : 'btn-outline-success' }} mb-0" for="stFilterApprove">
                            <i class="fas fa-check me-1"></i> Approve
                        </label>

                        <input type="radio" class="btn-check" name="status" id="stFilterCancel" value="Cancel" {{ $currentStatus === 'Cancel' ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="btn btn-sm {{ $currentStatus === 'Cancel' ? 'btn-danger' : 'btn-outline-danger' }} mb-0" for="stFilterCancel">
                            <i class="fas fa-times me-1"></i> Cancel
                        </label>
                    </div>
                </div>
                <div class="col-lg-2 text-lg-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword') || Request::filled('status'))
                        <a href="{{ route($indexRoute) }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- TABEL DENGAN HORIZONTAL SCROLL --}}
    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No Surat</th>
                        <th>NIK</th>
                        <th>No. KK</th>
                        <th>Nama Pemohon</th>
                        @if(!empty($showBidangUsaha))
                            <th>Bidang Usaha</th>
                        @endif
                        <th>Perihal / Permohonan</th>
                        <th>No. WhatsApp</th>
                        <th>Status</th>
                        <th>Pembuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $idx => $row)
                        @php
                            $tglBuat = $row->created_at ? \Carbon\Carbon::parse($row->created_at) : now();
                            $blnRom = $romanMonths[(int) $tglBuat->format('n')] ?? 'I';
                            $noUrut = !empty($row->no_surat) ? str_pad(preg_replace('/\D/', '', (string) $row->no_surat) ?: $row->no_surat, 3, '0', STR_PAD_LEFT) : '---';
                            $nomorLengkap = "{$kodeSurat}/{$noUrut}/{$blnRom}/" . $tglBuat->format('Y');

                            $st = $row->status ?? 'Pending';
                            $stClass = $st === 'Approve' ? 'status-approve' : ($st === 'Cancel' ? 'status-cancel' : 'status-pending');
                            $stIcon = $st === 'Approve' ? 'fa-check-circle' : ($st === 'Cancel' ? 'fa-times-circle' : 'fa-clock');
                            $stLabel = $st === 'Approve' ? 'Approve' : ($st === 'Cancel' ? 'Cancel' : 'Pending');

                            $hpRaw = preg_replace('/\D/', '', (string) ($row->no_hp ?? ''));
                            $hpWa = str_starts_with($hpRaw, '0')
                                ? '62' . substr($hpRaw, 1)
                                : (str_starts_with($hpRaw, '8') ? '62' . $hpRaw : $hpRaw);

                            $waCatatan = trim((string) ($row->catatan_admin ?? ''));
                            $waPerihal = trim((string) ($row->permohonan ?: '-'));
                            $waJenis = $row->pilihsurat ?: $pageTitle;

                            if ($st === 'Approve') {
                                $waLines = [
                                    "Yth. Bapak/Ibu {$row->nama},",
                                    '',
                                    "Pengajuan *{$waJenis}* Anda melalui portal SIDESA Desa Mancagar telah *DISETUJUI (APPROVE)*.",
                                    '',
                                    "Nomor Surat : {$nomorLengkap}",
                                    "Perihal     : {$waPerihal}",
                                ];
                                if ($waCatatan !== '') {
                                    $waLines[] = "Catatan     : {$waCatatan}";
                                }
                                $waLines[] = '';
                                $waLines[] = 'Silakan datang ke Balai Desa Mancagar pada jam pelayanan (Senin-Jumat, 08.00-15.00 WIB) dengan membawa KTP/KK asli untuk pengambilan surat.';
                                $waLines[] = '';
                                $waLines[] = 'Terima kasih.';
                                $waLines[] = 'Pemerintah Desa Mancagar';
                            } elseif ($st === 'Cancel') {
                                $waAlasan = $waCatatan !== '' ? $waCatatan : 'Data atau keterangan pengajuan belum sesuai / perlu dilengkapi.';
                                $waLines = [
                                    "Yth. Bapak/Ibu {$row->nama},",
                                    '',
                                    "Mohon maaf, pengajuan *{$waJenis}* Anda melalui portal SIDESA Desa Mancagar saat ini *DITOLAK / DIBATALKAN (CANCEL)*.",
                                    '',
                                    "Perihal : {$waPerihal}",
                                    "Alasan / Catatan : {$waAlasan}",
                                    '',
                                    'Silakan perbaiki atau lengkapi data Anda lalu ajukan kembali melalui portal SIDESA, atau hubungi Kantor Balai Desa Mancagar pada jam kerja.',
                                    '',
                                    'Terima kasih.',
                                    'Pemerintah Desa Mancagar',
                                ];
                            } else {
                                $waLines = [
                                    "Yth. Bapak/Ibu {$row->nama},",
                                    '',
                                    "Pengajuan *{$waJenis}* Anda melalui portal SIDESA Desa Mancagar saat ini berstatus *PENDING (MENUNGGU PENINJAUAN)*.",
                                    '',
                                    "Perihal : {$waPerihal}",
                                ];
                                if ($waCatatan !== '') {
                                    $waLines[] = "Catatan : {$waCatatan}";
                                }
                                $waLines[] = '';
                                $waLines[] = 'Kami akan menghubungi Anda kembali setelah proses verifikasi oleh perangkat desa selesai.';
                                $waLines[] = '';
                                $waLines[] = 'Terima kasih.';
                                $waLines[] = 'Pemerintah Desa Mancagar';
                            }
                            $waRowUrl = $hpWa !== '' ? 'https://wa.me/' . $hpWa . '?text=' . rawurlencode(implode("\n", $waLines)) : null;

                            $jkRaw = strtoupper(trim((string) ($row->jenis_kelamin ?? '')));
                            $jkLabel = in_array($jkRaw, ['L', 'LK', 'LAKI-LAKI']) ? 'Laki-laki' : (in_array($jkRaw, ['P', 'PR', 'PEREMPUAN']) ? 'Perempuan' : ($row->jenis_kelamin ?: '-'));
                            $tglLahir = !empty($row->tanggal_lahir) ? \Carbon\Carbon::parse($row->tanggal_lahir)->locale('id')->isoFormat('D MMMM Y') : '-';
                        @endphp
                        <tr>
                            <td class="text-center">{{ ($items->firstItem() ?? 1) + $idx }}</td>
                            <td>
                                <span class="font-weight-bold text-dark">{{ $nomorLengkap }}</span>
                                <small class="d-block text-muted">{{ $tglBuat->locale('id')->isoFormat('D MMM Y') }}</small>
                            </td>
                            <td><span class="sidesa-id-num">{{ $row->nik ?: '-' }}</span></td>
                            <td><span class="sidesa-id-num">{{ $row->no_kk ?: '-' }}</span></td>
                            <td>
                                <span class="font-weight-bold text-dark">{{ $row->nama }}</span>
                                @if(!$row->is_read)
                                    <span class="badge text-bg-danger ms-1">Baru</span>
                                @endif
                            </td>
                            @if(!empty($showBidangUsaha))
                                <td>{{ ($row->bidang_usaha && $row->bidang_usaha !== '0') ? $row->bidang_usaha : '-' }}</td>
                            @endif
                            <td class="wrap-cell">{{ $row->permohonan ?: '-' }}</td>
                            <td>
                                @if($waRowUrl)
                                    <a href="{{ $waRowUrl }}" target="_blank" class="sidesa-wa-btn" title="Kirim pesan WhatsApp sesuai status surat ini">
                                        <i class="fab fa-whatsapp"></i> {{ $row->no_hp }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $stClass }}">
                                    <i class="fas {{ $stIcon }}"></i> {{ $stLabel }}
                                </span>
                                @if(!empty($row->catatan_admin))
                                    <small class="d-block text-muted mt-1" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;" title="{{ $row->catatan_admin }}">
                                        <i class="far fa-comment-dots"></i> {{ $row->catatan_admin }}
                                    </small>
                                @endif
                            </td>
                            <td>{{ $row->user->name ?? ($row->user->level ?? $row->nama) }}</td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <button type="button"
                                            class="btn {{ $st === 'Approve' ? 'btn-outline-primary' : 'btn-amber' }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#reviewModal{{ $modalPrefix }}{{ $row->id }}"
                                            title="Tinjau data diri, perihal & ubah status">
                                        <i class="fas fa-clipboard-check"></i> Tinjau
                                    </button>

                                    @if($st === 'Approve')
                                        <a href="{{ route($cetakRoute, $row->id) }}" target="_blank" class="btn btn-success" title="Cetak Surat PDF">
                                            <i class="fas fa-print"></i> Cetak
                                        </a>
                                    @endif

                                    @if(!empty($editRoute))
                                        <a href="{{ route($editRoute, $row->id) }}" class="btn btn-info" title="Edit Data Surat">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    @endif

                                    <form action="{{ route($deleteRoute, $row->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus pengajuan surat atas nama {{ addslashes($row->nama) }}?')" class="btn btn-danger" title="Hapus Data">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ !empty($showBidangUsaha) ? 11 : 10 }}" class="text-center text-muted py-5">
                                <i class="far fa-folder-open fa-2x mb-2 d-block"></i>
                                Tidak ada data pengajuan surat yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($items->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

{{-- MODAL PENINJAUAN SURAT (DI LUAR TABLE AGAR HTML VALID) --}}
@foreach($items as $row)
    @php
        $tglBuat = $row->created_at ? \Carbon\Carbon::parse($row->created_at) : now();
        $blnRom = $romanMonths[(int) $tglBuat->format('n')] ?? 'I';
        $noUrut = !empty($row->no_surat) ? str_pad(preg_replace('/\D/', '', (string) $row->no_surat) ?: $row->no_surat, 3, '0', STR_PAD_LEFT) : 'Otomatis saat Approve';
        $st = $row->status ?? 'Pending';
        $jkRaw = strtoupper(trim((string) ($row->jenis_kelamin ?? '')));
        $jkLabel = in_array($jkRaw, ['L', 'LK', 'LAKI-LAKI']) ? 'Laki-laki' : (in_array($jkRaw, ['P', 'PR', 'PEREMPUAN']) ? 'Perempuan' : ($row->jenis_kelamin ?: '-'));
        $tglLahir = !empty($row->tanggal_lahir) ? \Carbon\Carbon::parse($row->tanggal_lahir)->locale('id')->isoFormat('D MMMM Y') : '-';
        $isAlreadyApproved = ($st === 'Approve');
    @endphp
    <div class="modal fade" id="reviewModal{{ $modalPrefix }}{{ $row->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: #1b365d; color: #ffffff;">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0">
                            <i class="fas fa-clipboard-check mr-2" style="color: #fbbf24;"></i>Peninjauan &amp; Verifikasi Surat
                        </h5>
                        <small style="color: rgba(241,245,249,0.85);">{{ $pageTitle }} &mdash; {{ $row->nama }}</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form action="{{ route($updateRoute, $row->id) }}" method="POST" class="review-surat-form" data-modal-id="{{ $modalPrefix }}{{ $row->id }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                        {{-- 1. DATA DIRI PEMOHON --}}
                        <div class="review-section-title">
                            <i class="fas fa-id-card"></i> 1. Data Diri Pemohon
                        </div>
                        <div class="review-info-grid">
                            <div class="review-info-item">
                                <small>Nama Lengkap</small>
                                <span>{{ $row->nama ?: '-' }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>NIK</small>
                                <span>{{ $row->nik ?: '-' }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Nomor KK</small>
                                <span>{{ $row->no_kk ?: '-' }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Jenis Kelamin</small>
                                <span>{{ $jkLabel }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Tempat / Tanggal Lahir</small>
                                <span>{{ ucwords(strtolower($row->tempat_lahir ?: '-')) }}, {{ $tglLahir }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Status Perkawinan</small>
                                <span>{{ $row->status_penduduk ?: '-' }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Pekerjaan</small>
                                <span>{{ $row->pekerjaan ?: '-' }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>No. Handphone / WhatsApp</small>
                                <span>{{ $row->no_hp ?: '-' }}</span>
                            </div>
                            <div class="review-info-item" style="grid-column: 1 / -1;">
                                <small>Alamat Lengkap</small>
                                <span>Dusun {{ ucwords(strtolower($row->dusun ?: '-')) }} RT {{ $row->rt ?: '01' }} / RW {{ $row->rw ?: '01' }}, Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan</span>
                            </div>
                        </div>

                        {{-- 2. PERIHAL & KETERANGAN SURAT --}}
                        <div class="review-section-title">
                            <i class="fas fa-file-alt"></i> 2. Perihal &amp; Keterangan Surat
                        </div>
                        <div class="review-info-grid">
                            <div class="review-info-item">
                                <small>Jenis Surat</small>
                                <span>{{ $row->pilihsurat ?: $pageTitle }}</span>
                            </div>
                            <div class="review-info-item">
                                <small>Nomor Surat</small>
                                <span>{{ !empty($row->no_surat) ? "{$kodeSurat}/{$noUrut}/{$blnRom}/" . $tglBuat->format('Y') : 'Akan terbit otomatis saat Approve' }}</span>
                            </div>
                            @if(!empty($showBidangUsaha))
                                <div class="review-info-item">
                                    <small>Bidang Usaha</small>
                                    <span>{{ ($row->bidang_usaha && $row->bidang_usaha !== '0') ? $row->bidang_usaha : '-' }}</span>
                                </div>
                            @endif
                            <div class="review-info-item">
                                <small>Tanggal Pengajuan</small>
                                <span>{{ $tglBuat->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                            </div>
                            <div class="review-info-item" style="grid-column: 1 / -1;">
                                <small>Perihal / Keterangan Permohonan</small>
                                <span>{{ $row->permohonan ?: '-' }}</span>
                            </div>
                        </div>

                        {{-- 3. CHECKLIST PENINJAUAN WAJIB --}}
                        <div class="review-section-title">
                            <i class="fas fa-tasks"></i> 3. Checklist Verifikasi Admin (Wajib untuk Approve)
                        </div>
                        <div class="review-check-box">
                            <label class="review-check-item">
                                <input type="checkbox" name="cek_data_diri" value="1" class="review-chk" {{ $isAlreadyApproved ? 'checked' : '' }}>
                                <span><strong>Data Diri Pemohon Benar</strong> &mdash; NIK, Nama, TTL, pekerjaan, dan alamat sudah sesuai dengan data kependudukan desa.</span>
                            </label>
                            <label class="review-check-item">
                                <input type="checkbox" name="cek_perihal" value="1" class="review-chk" {{ $isAlreadyApproved ? 'checked' : '' }}>
                                <span><strong>Perihal Surat Sesuai</strong> &mdash; Jenis surat dan maksud permohonan pemohon sudah tepat.</span>
                            </label>
                            <label class="review-check-item">
                                <input type="checkbox" name="cek_keterangan" value="1" class="review-chk" {{ $isAlreadyApproved ? 'checked' : '' }}>
                                <span><strong>Keterangan Surat Lengkap &amp; Valid</strong> &mdash; Seluruh keterangan isi surat telah diperiksa dan layak untuk diterbitkan.</span>
                            </label>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">Catatan Admin (Opsional / Alasan jika Pending atau Cancel)</label>
                            <textarea name="catatan_admin" class="form-control" rows="2" placeholder="Contoh: Data sesuai & siap dicetak, atau tuliskan alasan jika ditolak/perlu perbaikan...">{{ $row->catatan_admin }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer d-flex flex-wrap justify-content-between align-items-center bg-light" style="gap: 8px;">
                        <small class="text-muted review-hint-text">
                            <i class="fas fa-info-circle text-warning mr-1"></i>
                            Centang ketiga poin verifikasi di atas untuk mengaktifkan tombol <strong>Approve</strong>.
                        </small>
                        <div class="d-flex flex-wrap" style="gap: 6px;">
                            <button type="submit" name="status" value="Pending" class="btn btn-sm btn-warning text-dark font-weight-bold">
                                <i class="fas fa-clock mr-1"></i> Pending
                            </button>
                            <button type="submit" name="status" value="Cancel" class="btn btn-sm btn-danger" onclick="return confirm('Tetapkan status surat ini menjadi Cancel (Ditolak)?')">
                                <i class="fas fa-times-circle mr-1"></i> Cancel
                            </button>
                            <button type="submit" name="status" value="Approve" class="btn btn-sm btn-success btn-approve-submit" {{ $isAlreadyApproved ? '' : 'disabled' }}>
                                <i class="fas fa-check-circle mr-1"></i> Approve Surat
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.review-surat-form').forEach(function (form) {
        var checkboxes = form.querySelectorAll('.review-chk');
        var approveBtn = form.querySelector('.btn-approve-submit');
        var hintText = form.querySelector('.review-hint-text');

        function syncApproveState() {
            var allChecked = true;
            checkboxes.forEach(function (cb) {
                if (!cb.checked) allChecked = false;
            });
            if (approveBtn) {
                approveBtn.disabled = !allChecked;
            }
            if (hintText) {
                hintText.innerHTML = allChecked
                    ? '<i class="fas fa-check-circle text-success mr-1"></i> Semua poin peninjauan terpenuhi. Surat siap di-<strong>Approve</strong>.'
                    : '<i class="fas fa-info-circle text-warning mr-1"></i> Centang ketiga poin verifikasi di atas untuk mengaktifkan tombol <strong>Approve</strong>.';
            }
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', syncApproveState);
        });
        syncApproveState();
    });
});
</script>
@endpush
