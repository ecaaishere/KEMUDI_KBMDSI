<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Program Kerja | KEMUDI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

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
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* NOTIFICATION DROPDOWN */
        .notification-wrapper {
            position: relative;
        }

        .bell {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid #e8edf2;
            border-radius: 50%;
            background: #fff;
            color: #52647e;
            font-size: 20px;
            cursor: pointer;
        }

        .bell:hover {
            background: #f3f7f5;
            color: #145a35;
        }

        .bell i {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 9px;
            height: 9px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #ef4444;
        }

        .bell-count {
            position: absolute;
            top: -5px;
            right: -7px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 20px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            line-height: 17px;
            text-align: center;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 14px);
            right: 0;
            z-index: 1500;
            width: 350px;
            max-width: calc(100vw - 24px);
            max-height: 430px;
            overflow-y: auto;
            border: 1px solid #e7edf0;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 12px 35px rgba(0,0,0,.14);
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 16px;
            border-bottom: 1px solid #edf0f2;
        }

        .notification-header strong {
            color: #24352d;
            font-size: 14px;
        }

        .notification-header span {
            color: #145a35;
            font-size: 11px;
            font-weight: 700;
        }

        .notification-item {
            display: flex;
            gap: 11px;
            padding: 14px 16px;
            border-bottom: 1px solid #f0f2f3;
            color: inherit;
            text-decoration: none;
            transition: background .2s;
        }

        .notification-item:hover {
            background: #f6faf7;
        }

        .notification-item.unread {
            background: #f1f8f3;
        }

        .notification-avatar {
            display: flex;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e0f0e5;
            color: #145a35;
            font-size: 13px;
            font-weight: 700;
        }

        .notification-content {
            min-width: 0;
            flex: 1;
        }

        .notification-content strong {
            display: block;
            color: #263b30;
            font-size: 12px;
        }

        .notification-content small {
            display: block;
            margin-top: 3px;
            color: #8a9690;
            font-size: 10px;
        }

        .notification-content p {
            margin: 7px 0;
            color: #56645c;
            font-size: 11px;
            line-height: 1.5;
        }

        .notification-progress {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #145a35;
            font-size: 11px;
            font-weight: 700;
        }

        .notification-empty {
            padding: 30px 15px;
            color: #87938c;
            font-size: 12px;
            text-align: center;
        }

        .notification-highlight {
            background: #e8f7ec !important;
            outline: 2px solid #65b879;
            outline-offset: -2px;
            animation: notificationPulse 2s ease-in-out;
        }

        @keyframes notificationPulse {
            0%, 100% { background: #e8f7ec; }
            50% { background: #c9efd3; }
        }

        @media (max-width: 480px) {
            .notification-dropdown {
                right: -65px;
            }
        }
    </style>
</head>

<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">

        <a class="brand" href="{{ route('program-kerja.index') }}">
            <img src="{{ asset('images/image 7.png') }}"
                 class="brand-logo"
                 alt="Logo KEMUDI">
            <span>
                <b>KEMUDI</b>
                <small>Kabinet Imaginera 2026/2027</small>
            </span>
        </a>

        <div class="nav-label">NAVIGASI UTAMA</div>

        <nav class="main-nav">
            <a href="#" class="nav-link">
                <span class="nav-icon">▦</span>Dashboard
            </a>

            <a href="{{ route('program-kerja.index') }}" class="nav-link active">
                <span class="nav-icon">▣</span>Manajemen Proker
                <b class="nav-count">{{ $total }}</b>
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">▤</span>Kas &amp; Keuangan
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">♧</span>Pengajuan LPJ / LAK
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">♙</span>Halaman Profil
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="avatar">JP</div>
            <span>
                <b>Jason Pratama</b>
                <small>Bendahara 1 BPH</small>
            </span>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="mobile-menu"
                onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>

            <form class="global-search" action="{{ route('program-kerja.index') }}">
                <span>⌕</span>
                <input name="q"
                    placeholder="Cari program kerja, bukti kegiatan..."
                    value="{{ request('q') }}">
            </form>

            <div class="top-actions">
                <div class="notification-wrapper">
                    <button
                        type="button"
                        class="bell"
                        id="notificationBell"
                        aria-label="Buka notifikasi"
                        aria-expanded="false"
                        aria-controls="notificationDropdown"
                        onclick="toggleNotifications()">
                        <svg width="21" height="21" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        @if(($jumlahBelumDibaca ?? 0) > 0)
                            <i></i>
                            <span class="bell-count">
                                {{ $jumlahBelumDibaca > 99 ? '99+' : $jumlahBelumDibaca }}
                            </span>
                        @endif
                    </button>

                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <strong>Notifikasi</strong>
                            <span>{{ $jumlahBelumDibaca ?? 0 }} belum dibaca</span>
                        </div>

                        @forelse(($notifikasis ?? collect()) as $notif)
                            <a href="{{ route('notifikasi.show', $notif) }}"
                               class="notification-item {{ !$notif->dibaca ? 'unread' : '' }}">
                                <div class="notification-avatar">
                                    {{ strtoupper(substr($notif->pelaku_nama, 0, 1)) }}
                                </div>

                                <div class="notification-content">
                                    <strong>{{ $notif->pelaku_nama }}</strong>
                                    <small>
                                        {{ $notif->divisi }}
                                        · {{ $notif->created_at->diffForHumans() }}
                                    </small>
                                    <p>{{ $notif->pesan }}</p>

                                    <div class="notification-progress">
                                        @if(!is_null($notif->progres_sebelum))
                                            {{ $notif->progres_sebelum }}%
                                            <span>→</span>
                                        @endif
                                        {{ $notif->progres_sesudah }}%
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="notification-empty">
                                <div style="font-size:25px;margin-bottom:8px;">♧</div>
                                Belum ada notifikasi pembaruan proker.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="user-mini">
                    <div class="avatar small">JP</div>
                    <b>Jason Pratama</b>
                </div>
            </div>
        </header>

        <div class="content">
            <div class="breadcrumb">
                KEMUDI <span>›</span>
                <b>Manajemen Program Kerja</b>
            </div>

            <div class="page-heading">
                <div>
                    <h1>Manajemen Program Kerja</h1>
                    <p>Pusat kendali eksekusi kegiatan, sinkronisasi progres panitia, monitoring birokrasi persetujuan DPA, serta transparansi penyerapan anggaran tahun kerja berjalan.</p>
                </div>

                <div class="heading-actions">
                    <button class="btn btn-outline" onclick="window.print()">
                        ⇩ <span>Ekspor Rekap (XLS / PDF)</span>
                    </button>
                    <button class="btn btn-primary" onclick="openCreate()">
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
                    <strong>{{ $budget > 0 ? number_format($spent / $budget * 100, 1) : '0.0' }}%</strong>
                    <small>
                        Rp {{ number_format($spent,0,',','.') }} /
                        {{ number_format($budget,0,',','.') }}
                        <b class="green-text float-right">Buku Kas ↗</b>
                    </small>
                </article>
            </section>

            <section class="sop-banner">
                <div class="shield">♢</div>
                <div class="sop-copy">
                    <div>
                        <b>Kepatuhan Standar Operasional Prosedur (SOP) LPJ/LAK</b>
                        <span class="pill-dark">TELITI &amp; TEPAT</span>
                    </div>
                    <p>Sesuai ketetapan Kongres DPA KBMDSI FILKOM UB Bab IV Pasal 12, seluruh kepanitiaan pelaksana wajib melampirkan berkas fisik &amp; digital LPJ maksimal 14 hari kalender pasca hari terakhir acara untuk menjamin pencairan termin berikutnya.</p>
                </div>
                <div class="sop-actions">
                    <button type="button" class="btn btn-glass" onclick="openSopModal()">Baca SOP Lengkap</button>
                    <button class="btn btn-white" onclick="openCreate()">Unggah Draft LPJ</button>
                </div>
            </section>

            <section class="table-panel">
                <div class="division-tabs">
                    @foreach($divisions as $name => $count)
                        <a class="division-tab {{ (request('divisi','Semua Divisi') === $name) ? 'selected' : '' }}"
                           href="{{ route('program-kerja.index', array_merge(request()->except('page'), ['divisi'=>$name])) }}">
                            {{ $name }} <span>({{ $count }})</span>
                        </a>
                    @endforeach
                </div>

                <form class="table-tools" method="GET" action="{{ route('program-kerja.index') }}">
                    <input type="hidden" name="divisi" value="{{ request('divisi','Semua Divisi') }}">

                    <label class="table-search">
                        <span>⌕</span>
                        <input name="q"
                            placeholder="Cari kode, nama proker, atau PIC..."
                            value="{{ request('q') }}">
                    </label>

                    <div class="tool-selects">
                        <select name="status" onchange="this.form.submit()">
                            <option>Semua Status LPJ/LAK</option>
                            @foreach(['Belum Terbit','Draft H-2 Acara','Tahap Proposal','Review Proposal','Review DPA','Disahkan DPA (Paripurna)'] as $s)
                                <option {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
                            @endforeach
                        </select>

                        <select name="sort" onchange="this.form.submit()">
                            <option value="jadwal">Urutkan: Jadwal Terdekat</option>
                            <option value="nama" {{ request('sort')==='nama'?'selected':'' }}>Urutkan: Nama</option>
                        </select>

                        <button class="btn btn-filter">Cari</button>
                    </div>
                </form>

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
                                class="{{ (string) request('highlight') === (string) $program->id ? 'notification-highlight' : '' }}">
                                <td>
                                    <div class="program-cell">
                                        <span class="initial">{{ strtoupper(substr($program->divisi,0,2)) }}</span>
                                        <span>
                                            <b>{{ $program->nama }}</b>
                                            <small>
                                                {{ $program->kode }}
                                                <span class="budget-label">Pagu: Rp {{ number_format($program->pagu,0,',','.') }}</span>
                                            </small>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <b>{{ strtoupper($program->divisi) }}</b>
                                    <small>{{ $program->pic }}</small>
                                </td>

                                <td>
                                    <b>{{ $program->tanggal_mulai->format('d') }} – {{ $program->tanggal_selesai->format('d M Y') }}</b>
                                    <small>{{ $program->tempat }}</small>
                                </td>

                                <td>
                                    <b>{{ $program->progres }}% - {{ $program->tahap }}</b>
                                    <div class="progress">
                                        <span style="width:{{ $program->progres }}%"></span>
                                    </div>
                                </td>

                                <td>
                                    <span class="status status-{{ $program->status_lpj === 'Disahkan DPA (Paripurna)' ? 'approved' : ($program->status_lpj === 'Review DPA' ? 'review' : ($program->status_lpj === 'Tahap Proposal' ? 'proposal' : 'draft')) }}">
                                        {{ $program->status_lpj }}
                                    </span>
                                </td>

                                <td>
                                    <div class="row-actions">
                                        <button title="Edit" onclick='openEdit(@json($program))'>↗</button>
                                        <form method="POST"
                                            action="{{ route('program-kerja.destroy',$program) }}"
                                            onsubmit="return confirm('Hapus program kerja ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button title="Hapus">×</button>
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

                <!-- PAGINATION -->
                <div class="table-footer">
                    <span class="pagination-info">
                        Menampilkan
                        <b>{{ $programs->firstItem() ?? 0 }}</b>–<b>{{ $programs->lastItem() ?? 0 }}</b>
                        dari <b>{{ $programs->total() }}</b> program kerja terdaftar
                    </span>

                    @if ($programs->hasPages())
                        <nav class="custom-pagination" aria-label="Navigasi halaman">
                            <ul class="pagination">
                                <li class="{{ $programs->onFirstPage() ? 'disabled' : '' }}">
                                    @if ($programs->onFirstPage())
                                        <span class="page-link">‹</span>
                                    @else
                                        <a class="page-link" href="{{ $programs->appends(request()->query())->previousPageUrl() }}">‹</a>
                                    @endif
                                </li>

                                @foreach ($programs->getUrlRange(1, $programs->lastPage()) as $page => $url)
                                    <li class="{{ $programs->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $programs->appends(request()->query())->url($page) }}">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endforeach

                                <li class="{{ $programs->hasMorePages() ? '' : 'disabled' }}">
                                    @if ($programs->hasMorePages())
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
    </main>
</div>

<!-- MODAL TAMBAH / EDIT PROGRAM KERJA -->
<div class="modal-backdrop" id="programModal" aria-hidden="true">
    <div class="modal">
        <div class="modal-head">
            <div>
                <h2 id="modalTitle">Tambah Program Kerja</h2>
                <p>Lengkapi informasi program kerja di bawah ini.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeModal()">×</button>

        </div>

        <form id="programForm" method="POST" action="{{ route('program-kerja.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-grid">
                <label>Kode Program<input name="kode" id="f_kode" placeholder="Contoh: KL-01"></label>
                <label>Nama Program Kerja<input name="nama" id="f_nama" required></label>

                <label>Divisi
                    <select name="divisi" id="f_divisi" required>
                        @foreach(['Keilmuan','PSDM','Pengmas','Litbang','Humas','Kestari / BPH','PIT','MEDKOMINFO','ADVOKESMA'] as $d)
                            <option>{{ $d }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Penanggung Jawab (PIC)<input name="pic" id="f_pic" required></label>
                <label>Tanggal Mulai<input type="date" name="tanggal_mulai" id="f_mulai" required></label>
                <label>Tanggal Selesai<input type="date" name="tanggal_selesai" id="f_selesai" required></label>
                <label>Tempat<input name="tempat" id="f_tempat" required></label>
                <label>Pagu Anggaran (Rp)<input type="number" min="0" name="pagu" id="f_pagu" required></label>
                <label>Progres (%)<input type="number" min="0" max="100" name="progres" id="f_progres" value="0" required></label>
                <label>Tahap Eksekusi<input name="tahap" id="f_tahap" value="Persiapan" required></label>

                <label class="full">Status LPJ / LAK
                    <select name="status_lpj" id="f_status">
                        @foreach(['Belum Terbit','Draft H-2 Acara','Tahap Proposal','Review Proposal','Review DPA','Disahkan DPA (Paripurna)'] as $s)
                            <option>{{ $s }}</option>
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

<!-- MODAL SOP & LAYANAN SEKRETARIS KBMDSI -->
<div class="sop-modal-backdrop" id="sopModal" aria-hidden="true">
    <section class="sop-modal" role="dialog" aria-modal="true" aria-labelledby="sopModalTitle">

        <div class="sop-modal-header">
            <div class="sop-modal-title" id="sopModalTitle">
                <span>◉</span>
                <span>SOP &amp; Layanan Sekretaris KBMDSI</span>
            </div>
            <button type="button" class="sop-modal-close" onclick="closeSopModal()" aria-label="Tutup">&times;</button>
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
const baseUrl = @json(url('/manajemen-proker'));

/* DROPDOWN NOTIFIKASI */
function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    const bell = document.getElementById('notificationBell');

    if (!dropdown || !bell) return;

    dropdown.classList.toggle('show');
    bell.setAttribute(
        'aria-expanded',
        dropdown.classList.contains('show') ? 'true' : 'false'
    );
}

document.addEventListener('click', function(event) {
    const wrapper = document.querySelector('.notification-wrapper');
    const dropdown = document.getElementById('notificationDropdown');
    const bell = document.getElementById('notificationBell');

    if (wrapper && dropdown && bell && !wrapper.contains(event.target)) {
        dropdown.classList.remove('show');
        bell.setAttribute('aria-expanded', 'false');
    }
});

/* Sorot dan gulir ke proker dari notifikasi */
document.addEventListener('DOMContentLoaded', function() {
    const highlightedRow = document.querySelector('.notification-highlight');

    if (highlightedRow) {
        highlightedRow.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});

/* FUNGSI MODAL SOP */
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

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeSopModal();
    }
});

/* FUNGSI TAMBAH PROGRAM KERJA */
function openCreate(){
    const form = document.getElementById('programForm');
    form.action = baseUrl;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').textContent = 'Tambah Program Kerja';
    form.reset();
    document.getElementById('f_progres').value = 0;
    document.getElementById('f_tahap').value = 'Persiapan';
    showModal();
}

/* FUNGSI EDIT PROGRAM KERJA */
function openEdit(p){
    const form = document.getElementById('programForm');
    form.action = baseUrl + '/' + p.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('modalTitle').textContent = 'Edit Program Kerja';

    const values = {
        kode:p.kode,
        nama:p.nama,
        divisi:p.divisi,
        pic:p.pic,
        tanggal_mulai:p.tanggal_mulai,
        tanggal_selesai:p.tanggal_selesai,
        tempat:p.tempat,
        pagu:p.pagu,
        progres:p.progres,
        tahap:p.tahap,
        status_lpj:p.status_lpj
    };

    Object.entries(values).forEach(([key,value])=>{
        const el = document.getElementById('f_' + ({tanggal_mulai:'mulai',tanggal_selesai:'selesai'}[key] || key));
        if(el) el.value = value ?? '';
    });

    showModal();
}

function showModal(){
    document.getElementById('programModal').classList.add('open');
    document.body.classList.add('modal-open');
}

function closeModal(){
    document.getElementById('programModal').classList.remove('open');
    document.body.classList.remove('modal-open');
}

document.getElementById('programModal').addEventListener('click',e=>{
    if(e.target.id === 'programModal') closeModal();
});
</script>
</body>
</html>
