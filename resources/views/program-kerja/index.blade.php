
@extends('layouts.app')

@section('title', 'Manajemen Program Kerja')

{{-- MEMUAT CSS KHUSUS HALAMAN MANAJEMEN PROKER --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

<style>
    /* POP-UP SOP SEKRETARIS KBMDSI */
    .sop-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 30, 23, 0.48);
    }

    .sop-modal-backdrop.open {
        display: flex;
    }

    .sop-modal {
        width: 100%;
        max-width: 380px;
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 18px 50px rgba(0, 0, 0, 0.22);
        animation: sopModalAppear 0.2s ease-out;
    }

    @keyframes sopModalAppear {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sop-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 17px;
        color: #fff;
        background: #07543a;
    }

    .sop-modal-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        font-weight: 700;
    }

    .sop-modal-close {
        flex: 0 0 auto;
        border: 0;
        padding: 0 2px;
        color: #fff;
        background: transparent;
        font-size: 23px;
        line-height: 1;
        cursor: pointer;
    }

    .sop-modal-content {
        padding: 16px;
    }

    .sop-operational-box {
        padding: 13px;
        border: 1px solid #d5eadb;
        border-radius: 11px;
        background: #f0faf4;
    }

    .sop-section-title {
        margin: 0 0 11px;
        color: #24563e;
        font-size: 12px;
        font-weight: 700;
    }

    .sop-hours-grid,
    .sop-contact-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .sop-hour-card {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 10px;
        border: 1px solid #e7eee8;
        background: #fff;
    }

    .sop-hour-card strong {
        color: #354c3e;
        font-size: 10px;
    }

    .sop-hour-card span {
        color: #43815c;
        font-size: 10px;
    }

    .sop-contact-section {
        margin-top: 17px;
    }

    .sop-contact-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
        padding: 10px;
        border-radius: 10px;
        background: #f1f4ef;
    }

    .sop-contact-role {
        padding: 5px 7px;
        border-radius: 5px;
        color: #23643e;
        background: #dcefe0;
        font-size: 9px;
        font-weight: 700;
    }

    .sop-contact-card strong {
        color: #334638;
        font-size: 10px;
        line-height: 1.4;
    }

    .sop-contact-card a {
        color: #52745c;
        font-size: 9px;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .sop-contact-card a:hover {
        text-decoration: underline;
    }

    .sop-note {
        margin: 14px 0;
        color: #65746a;
        font-size: 10px;
        line-height: 1.6;
    }

    .sop-modal-footer {
        display: flex;
        justify-content: flex-end;
    }

    .sop-modal-footer button {
        border: 0;
        padding: 9px 22px;
        color: #fff;
        background: #145a35;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .sop-modal-footer button:hover {
        background: #073e2b;
    }

    body.sop-modal-open {
        overflow: hidden;
    }

    /* PENYESUAIAN LAYOUT BERSAMA */
    .content {
        width: 100%;
        max-width: 100%;
    }

    /* MODAL TAMBAH / EDIT PROGRAM KERJA */
    #programModal.modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2100;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 30, 23, 0.55);
        overflow-y: auto;
    }

    #programModal.modal-backdrop.open {
        display: flex;
    }

    #programModal .modal {
        width: 100%;
        max-width: 650px;
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        background: white;
        border-radius: 14px;
    }

    #programModal {
    pointer-events: none;
}

#programModal.open {
    pointer-events: auto;
}

#programModal .modal {
    position: relative;
    z-index: 1;
    pointer-events: auto;
}

#programModal input,
#programModal select,
#programModal button {
    pointer-events: auto;
}

    body.modal-open {
        overflow: hidden;
    }

        @media (max-width: 768px) {
            .page-heading {
                flex-wrap: wrap;
            }

            .heading-actions {
                flex-wrap: wrap;
            }

            .table-wrap {
                overflow-x: auto;
            }
        }

        @media (max-width: 400px) {
            .sop-modal-content {
                padding: 12px;
            }

            .sop-contact-grid,
            .sop-hours-grid {
                gap: 6px;
            }

            .sop-contact-card {
                padding: 8px;
            }
        }
    </style>

<div class="content proker-page">

    <div class="breadcrumb">
        KEMUDI <span>›</span>
        <b>Manajemen Program Kerja</b>
    </div>

    <div class="page-heading">
        <div>
            <h1>Manajemen Program Kerja</h1>
            <p>
                Pusat kendali eksekusi kegiatan, sinkronisasi progres panitia,
                monitoring birokrasi persetujuan DPA, serta transparansi
                penyerapan anggaran tahun kerja berjalan.
            </p>
        </div>

        <div class="heading-actions">
            <button class="btn btn-outline" onclick="window.print()">
                ⇩ <span>Ekspor Rekap (XLS / PDF)</span>
            </button>

            <button type="button" class="btn btn-primary" onclick="openCreate()">
                ＋ <span>Tambah Proker Baru</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- KARTU STATISTIK --}}
    <section class="stats-grid">
        <article class="stat-card">
            <div class="stat-top">
                <span>TOTAL PROGRAM KERJA</span>
                <i class="stat-icon blue">▦</i>
            </div>
            <strong>{{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</strong>
            <small><em class="dot green-dot"></em> 100% Terverifikasi Draf DPA</small>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>SEDANG BERJALAN</span>
                <i class="stat-icon cyan">◷</i>
            </div>
            <strong>{{ str_pad($running, 2, '0', STR_PAD_LEFT) }}</strong>
            <small><b class="cyan-text">Fase Aktif:</b> {{ $running }} Persiapan / Lapangan</small>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>TERLEWAT / DISAHKAN</span>
                <i class="stat-icon mint">✓</i>
            </div>
            <strong>{{ str_pad($approved, 2, '0', STR_PAD_LEFT) }}</strong>
            <small><b class="green-text">Paripurna DPA:</b> {{ $approved }} Terevaluasi</small>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>PAGU TERSERAP</span>
                <i class="stat-icon lime">◷</i>
            </div>
            <strong>
                {{ $budget > 0 ? number_format($spent / $budget * 100, 1) : '0.0' }}%
            </strong>
            <small>
                Rp {{ number_format($spent, 0, ',', '.') }} /
                {{ number_format($budget, 0, ',', '.') }}
                <b class="green-text float-right">Buku Kas ↗</b>
            </small>
        </article>
    </section>

    {{-- BANNER SOP --}}
    <section class="sop-banner">
        <div class="shield">♢</div>

        <div class="sop-copy">
            <div>
                <b>Kepatuhan Standar Operasional Prosedur (SOP) LPJ/LAK</b>
                <span class="pill-dark">TELITI &amp; TEPAT</span>
            </div>

            <p>
                Sesuai ketetapan Kongres DPA KBMDSI FILKOM UB Bab IV Pasal 12,
                seluruh kepanitiaan pelaksana wajib melampirkan berkas fisik
                &amp; digital LPJ maksimal 14 hari kalender pasca hari terakhir
                acara untuk menjamin pencairan termin berikutnya.
            </p>
        </div>

        <div class="sop-actions">
            <button type="button" class="btn btn-glass" onclick="openSopModal()">
                Baca SOP Lengkap
            </button>

            <button class="btn btn-white" onclick="openCreate()">
                Unggah Draft LPJ
            </button>
        </div>
    </section>

    {{-- TABEL PROGRAM KERJA --}}
    <section class="table-panel">

        <div class="division-tabs">
            @foreach($divisions as $name => $count)
                <a
                    class="division-tab {{ request('divisi', 'Semua Divisi') === $name ? 'selected' : '' }}"
                    href="{{ route('program-kerja.index', array_merge(request()->except('page'), ['divisi' => $name])) }}"
                >
                    {{ $name }} <span>({{ $count }})</span>
                </a>
            @endforeach
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <form class="table-tools" method="GET" action="{{ route('program-kerja.index') }}">
            <input type="hidden" name="divisi" value="{{ request('divisi', 'Semua Divisi') }}">

            <label class="table-search">
                <span>⌕</span>
                <input
                    name="q"
                    placeholder="Cari kode, nama proker, atau PIC..."
                    value="{{ request('q') }}"
                >
            </label>

            <div class="tool-selects">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status LPJ/LAK</option>

                    @foreach(['Belum Terbit', 'Draft H-2 Acara', 'Tahap Proposal', 'Review Proposal', 'Review DPA', 'Disahkan DPA (Paripurna)'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                            {{ $s }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" onchange="this.form.submit()">
                    <option value="jadwal" {{ request('sort', 'jadwal') === 'jadwal' ? 'selected' : '' }}>
                        Urutkan: Jadwal Terdekat
                    </option>
                    <option value="nama" {{ request('sort') === 'nama' ? 'selected' : '' }}>
                        Urutkan: Nama
                    </option>
                </select>

                <button class="btn btn-filter" type="submit">Cari</button>
            </div>
        </form>

        {{-- ISI TABEL --}}
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>KODE &amp; NAMA PROGRAM</th>
                        <th>DIVISI &amp; PIC</th>
                        <th>JADWAL &amp; TEMPAT</th>
                        <th>PROGRES EKSEKUSI</th>
                        <th>STATUS LPJ / LAK</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($programs as $program)
                        <tr
                            id="proker-{{ $program->id }}"
                            class="{{ (string) request('highlight') === (string) $program->id ? 'notification-highlight' : '' }}"
                        >
                            <td>
                                <div class="program-cell">
                                    <span class="initial">{{ strtoupper(substr($program->divisi, 0, 2)) }}</span>

                                    <span>
                                        <b>{{ $program->nama }}</b>
                                        <small>
                                            {{ $program->kode }}
                                            <span class="budget-label">
                                                Pagu: Rp {{ number_format($program->pagu, 0, ',', '.') }}
                                            </span>
                                        </small>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <b>{{ strtoupper($program->divisi) }}</b>
                                <small>{{ $program->pic }}</small>
                            </td>

                            <td>
                                <b>
                                    {{ $program->tanggal_mulai->format('d') }}
                                    – {{ $program->tanggal_selesai->format('d M Y') }}
                                </b>
                                <small>{{ $program->tempat }}</small>
                            </td>

                            <td>
                                <b>{{ $program->progres }}% - {{ $program->tahap }}</b>
                                <div class="progress">
                                    <span style="width: {{ $program->progres }}%"></span>
                                </div>
                            </td>

                            <td>
                                <span class="status status-{{ $program->status_lpj === 'Disahkan DPA (Paripurna)' ? 'approved' : ($program->status_lpj === 'Review DPA' ? 'review' : ($program->status_lpj === 'Tahap Proposal' ? 'proposal' : 'draft')) }}">
                                    {{ $program->status_lpj }}
                                </span>
                            </td>

                            <td>
                                <div class="row-actions">
                                    <button type="button" title="Edit" onclick='openEdit(@json($program))'>↗</button>

                                    <form
                                        method="POST"
                                        action="{{ route('program-kerja.destroy', $program) }}"
                                        onsubmit="return confirm('Hapus program kerja ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus">×</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada program kerja yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="table-footer">
            <span class="pagination-info">
                Menampilkan
                <b>{{ $programs->firstItem() ?? 0 }}</b>–<b>{{ $programs->lastItem() ?? 0 }}</b>
                dari <b>{{ $programs->total() }}</b> program kerja terdaftar
            </span>

            @if($programs->hasPages())
                <nav class="custom-pagination" aria-label="Navigasi halaman">
                    <ul class="pagination">
                        <li class="{{ $programs->onFirstPage() ? 'disabled' : '' }}">
                            @if($programs->onFirstPage())
                                <span class="page-link">‹</span>
                            @else
                                <a class="page-link" href="{{ $programs->appends(request()->query())->previousPageUrl() }}">‹</a>
                            @endif
                        </li>

                        @foreach($programs->getUrlRange(1, $programs->lastPage()) as $page => $url)
                            <li class="{{ $programs->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link" href="{{ $programs->appends(request()->query())->url($page) }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endforeach

                        <li class="{{ $programs->hasMorePages() ? '' : 'disabled' }}">
                            @if($programs->hasMorePages())
                                <a class="page-link" href="{{ $programs->appends(request()->query())->nextPageUrl() }}">›</a>
                            @else
                                <span class="page-link">›</span>
                            @endif
                        </li>
                    </ul>
                </nav>
            @endif
        </div>
    </section>
</div>

{{-- MODAL TAMBAH / EDIT PROGRAM KERJA --}}
<div class="modal-backdrop" id="programModal" aria-hidden="true">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-head">
            <div>
                <h2 id="modalTitle">Tambah Program Kerja</h2>
                <p>Lengkapi informasi program kerja di bawah ini.</p>
            </div>

            <button type="button" class="modal-close" onclick="closeModal()">×</button>
        </div>

        <form id="programForm" method="POST" action="{{ route('program-kerja.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="">
            <div class="form-grid">
                <label>Kode Program
                    <input name="kode" id="f_kode" placeholder="Contoh: KL-01">
                </label>

                <label>Nama Program Kerja
                    <input name="nama" id="f_nama" required>
                </label>

                <label>Divisi
                    <select name="divisi" id="f_divisi" required>
                        @foreach(['Keilmuan', 'PSDM', 'Pengmas', 'Litbang', 'Humas', 'Kestari / BPH', 'PIT', 'MEDKOMINFO', 'ADVOKESMA'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Penanggung Jawab (PIC)
                    <input name="pic" id="f_pic" required>
                </label>

                <label>Tanggal Mulai
                    <input type="date" name="tanggal_mulai" id="f_mulai" required>
                </label>

                <label>Tanggal Selesai
                    <input type="date" name="tanggal_selesai" id="f_selesai" required>
                </label>

                <label>Tempat
                    <input name="tempat" id="f_tempat" required>
                </label>

                <label>Pagu Anggaran (Rp)
                    <input type="number" min="0" name="pagu" id="f_pagu" required>
                </label>

                <label>Progres (%)
                    <input type="number" min="0" max="100" name="progres" id="f_progres" value="0" required>
                </label>

                <label>Tahap Eksekusi
                    <input name="tahap" id="f_tahap" value="Persiapan" required>
                </label>

                <label class="full">Status LPJ / LAK
                    <select name="status_lpj" id="f_status">
                        @foreach(['Belum Terbit', 'Draft H-2 Acara', 'Tahap Proposal', 'Review Proposal', 'Review DPA', 'Disahkan DPA (Paripurna)'] as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button>
                <button class="btn btn-primary" type="submit">Simpan Program Kerja</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL SOP --}}
<div class="sop-modal-backdrop" id="sopModal" aria-hidden="true">
    <section class="sop-modal" role="dialog" aria-modal="true" aria-labelledby="sopModalTitle">

        <div class="sop-modal-header">
            <div class="sop-modal-title" id="sopModalTitle">
                <span>◉</span>
                <span>SOP &amp; Layanan Sekretaris KBMDSI</span>
            </div>

            <button
                type="button"
                class="sop-modal-close"
                onclick="closeSopModal()"
                aria-label="Tutup"
            >&times;</button>
        </div>

        <div class="sop-modal-content">
            <section class="sop-operational-box">
                <h3 class="sop-section-title">◷ &nbsp;Jam Operasional Sekretaris KBMDSI</h3>

                <div class="sop-hours-grid">
                    <div class="sop-hour-card">
                        <strong>Senin – Sabtu</strong>
                        <span>08.00 – 20.00 WIB</span>
                    </div>

                    <div class="sop-hour-card">
                        <strong>Minggu</strong>
                        <span>12.00 – 18.00 WIB</span>
                    </div>
                </div>
            </section>

            <section class="sop-contact-section">
                <h3 class="sop-section-title">♧ &nbsp;Narahubung Resmi Sekretaris</h3>

                <div class="sop-contact-grid">
                    <div class="sop-contact-card">
                        <span class="sop-contact-role">Sekretaris 1</span>
                        <strong>Nadira Putri Maharani</strong>
                        <a href="tel:+6281234897210">☎ &nbsp;+62 812-3489-7210</a>
                    </div>

                    <div class="sop-contact-card">
                        <span class="sop-contact-role">Sekretaris 2</span>
                        <strong>Bagas Pratama Wijaya</strong>
                        <a href="tel:+6285790416382">☎ &nbsp;+62 857-9041-6382</a>
                    </div>
                </div>
            </section>

            <p class="sop-note">
                Berkas LPJ / LAK yang masuk di luar jam operasional akan diproses
                dan diverifikasi pada jam layanan berikutnya.
            </p>

            <div class="sop-modal-footer">
                <button type="button" onclick="closeSopModal()">Tutup</button>
            </div>
        </div>
    </section>
</div>

<script>
/*
|--------------------------------------------------------------------------
| URL DASAR CRUD
|--------------------------------------------------------------------------
| Mengikuti URI route program-kerja yang digunakan pada aplikasi.
*/
const baseUrl = @json(url('/manajemen-proker'));

/* MODAL SOP */
function openSopModal() {
    const modal = document.getElementById('sopModal');

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('sop-modal-open');
}

function closeSopModal() {
    const modal = document.getElementById('sopModal');

    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('sop-modal-open');
}

document.getElementById('sopModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeSopModal();
    }
});

/* TAMBAH PROGRAM KERJA */
function openCreate() {
    const form = document.getElementById('programForm');

    form.action = baseUrl;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').textContent = 'Tambah Program Kerja';

    form.reset();

    document.getElementById('f_progres').value = 0;
    document.getElementById('f_tahap').value = 'Persiapan';

    showModal();
}

/* EDIT PROGRAM KERJA */
function openEdit(p) {
    const form = document.getElementById('programForm');

    form.action = baseUrl + '/' + p.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('modalTitle').textContent = 'Edit Program Kerja';

    const values = {
        kode: p.kode,
        nama: p.nama,
        divisi: p.divisi,
        pic: p.pic,
        tanggal_mulai: p.tanggal_mulai,
        tanggal_selesai: p.tanggal_selesai,
        tempat: p.tempat,
        pagu: p.pagu,
        progres: p.progres,
        tahap: p.tahap,
        status_lpj: p.status_lpj
    };

    Object.entries(values).forEach(([key, value]) => {
        const fieldName = {
            tanggal_mulai: 'mulai',
            tanggal_selesai: 'selesai',
            status_lpj: 'status'
        }[key] || key;

        const element = document.getElementById('f_' + fieldName);

        if (element) {
            element.value = value ?? '';
        }
    });

    showModal();
}

/* TAMPILKAN MODAL PROGRAM */
function showModal() {
    const modal = document.getElementById('programModal');

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');

    // Hindari fokus otomatis ke input tanggal
    document.activeElement.blur();
}

/* TUTUP MODAL PROGRAM */
function closeModal() {
    document.getElementById('programModal').classList.remove('open');
    document.getElementById('programModal').setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
}

document.getElementById('programModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeModal();
    }
});

/* TUTUP MODAL DENGAN TOMBOL ESC */
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
        closeSopModal();
    }
});

/* SOROT PROKER DARI NOTIFIKASI */
document.addEventListener('DOMContentLoaded', function() {
    const highlightedRow = document.querySelector('.notification-highlight');

    if (highlightedRow) {
        highlightedRow.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});
</script>

@endsection
