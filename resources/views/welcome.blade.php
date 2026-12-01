<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kas & Keuangan KBMDSI IMAGINERA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('kas.index') }}">
            <img src="{{ asset('images/logo-kemudi.png') }}"
                alt="Logo KEMUDI"
                class="brand-logo"
                style="width:32px;height:32px;object-fit:contain;flex-shrink:0;">
            <span><strong>KEMUDI</strong><small>Kabinet Imaginera 2026/2027</small></span>
        </a>
        <div class="nav-label">NAVIGASI UTAMA</div>
        <nav class="side-nav">
            <a href="#dashboard"><span class="nav-icon">▦</span>Dashboard</a>
            <a href="#proker"><span class="nav-icon">▢</span>Manajemen Proker <em>12</em></a>
            <a class="active" href="{{ route('kas.index') }}"><span class="nav-icon">▱</span>Kas & Keuangan</a>
            <a href="#pengajuan"><span class="nav-icon">▤</span>Pengajuan LPJ / LAK</a>
            <a href="#profil"><span class="nav-icon">♙</span>Halaman Profil</a>
        </nav>
        <div class="sidebar-user"><div class="avatar">JP</div><span><b>Jason Pratama</b><small>Bendahara 1 BPH</small></span></div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="mobile-menu" id="mobileMenu" aria-label="Buka navigasi">☰</button>
            <form class="search-box" method="GET" action="{{ route('kas.index') }}"><span>⌕</span><input name="search" value="{{ $search }}" placeholder="Cari program kerja, bukti kas..."></form>
            <div class="top-actions"><button class="bell" aria-label="Notifikasi">♧<i></i></button><div class="top-user"><div class="avatar small">JP</div><b>Jason Pratama</b></div></div>
        </header>

        <div class="page-content">
            <div class="page-heading">
                <div class="heading-copy"><div class="breadcrumb">KEMUDI <span>›</span> <b>Kas & Keuangan</b></div><h1>Kas, Iuran & Keuangan KBMDSI IMAGINERA</h1><p>Transparansi Keuangan Departemen Sistem Informasi Kabinet Imaginera periode<br class="desktop-only"> kepengurusan 2026/2027.</p></div>
                <div class="heading-actions"><a href="#proker" class="btn btn-light">← Ke Manajemen Proker</a><form method="GET" action="{{ route('kas.index') }}" class="period-form"><select name="period" aria-label="Pilih periode" onchange="this.form.submit()"><option value="2026-05" @selected($period==='2026-05')>Periode: Mei 2026</option><option value="2026-06" @selected($period==='2026-06')>Periode: Juni 2026</option><option value="2026-07" @selected($period==='2026-07')>Periode: Juli 2026</option><option value="2026-08" @selected($period==='2026-08')>Periode: Agustus 2026</option><option value="2026-09" @selected($period==='2026-09')>Periode: September 2026</option><option value="2026-10" @selected($period==='2026-10')>Periode: Oktober 2026</option><option value="2026-11" @selected($period==='2026-11')>Periode: November 2026</option><option value="2026-12" @selected($period==='2026-12')>Periode: Desember 2026</option><option value="all" @selected($period==='all')>Semua Periode</option></select></form><button class="btn btn-primary" id="addTransaction">＋ Input Transaksi</button></div>
            </div>

            @if(session('success'))<div class="flash-success">✓ {{ session('success') }}</div>@endif
            @if($errors->any())<div class="flash-error">{{ $errors->first() }}</div>@endif

            <section class="summary-grid">
                <article class="summary-card"><div class="eyebrow">TOTAL PEMASUKAN (INFLOW)</div><div class="summary-value">Rp {{ number_format($income, 0, ',', '.') }}</div><div class="summary-lines"><div><span>Iuran Kas Pengurus</span><b>Rp {{ number_format(min($income, 2460000), 0, ',', '.') }}</b></div><div><span>Sponsorship & Danus</span><b>Rp {{ number_format(max(0, $income - 2460000), 0, ',', '.') }}</b></div></div></article>
                <article class="summary-card"><div class="eyebrow">TOTAL PENGELUARAN (OUTFLOW)</div><div class="summary-value">Rp {{ number_format($expense, 0, ',', '.') }}</div><div class="summary-lines"><div><span>Operasional & ATK</span><b>Rp {{ number_format(min($expense, 420000), 0, ',', '.') }}</b></div><div><span>Konsumsi Rapat Pleno</span><b>Rp {{ number_format(max(0, $expense - 420000), 0, ',', '.') }}</b></div></div></article>
                <article class="summary-card balance-card"><div class="eyebrow">SALDO KAS ORGANISASI</div><div class="summary-value">Rp {{ number_format($income - $expense, 0, ',', '.') }}</div><div class="balance-meta"><span>Giro Mandiri (KBMDSI)</span><b>Rasio {{ $income > 0 ? number_format(($income-$expense)/$income*100, 1, ',', '.') : '0,0' }}% Aman</b></div><div class="progress"><span style="width:{{ $income > 0 ? max(0,min(100,($income-$expense)/$income*100)) : 0 }}%"></span></div></article>
            </section>

            <section class="content-grid">
                <div class="left-column">
                    <article class="panel transactions-panel">
                        <div class="panel-head"><div><h2>Buku Mutasi Kas Terkini</h2><p>Daftar arus kas masuk & keluar KBMDSI</p></div><div class="filter-tabs"><a class="{{ $type===''?'selected':'' }}" href="{{ route('kas.index', ['period'=>$period,'search'=>$search]) }}">Semua ({{ $transactions->count() }})</a><a class="{{ $type==='in'?'selected':'' }}" href="{{ route('kas.index', ['period'=>$period,'type'=>'in','search'=>$search]) }}">Masuk (+{{ $transactions->where('type','in')->count() }})</a><a class="{{ $type==='out'?'selected':'' }}" href="{{ route('kas.index', ['period'=>$period,'type'=>'out','search'=>$search]) }}">Keluar (-{{ $transactions->where('type','out')->count() }})</a></div></div>
                        <div class="table-wrap"><table><thead><tr><th>TANGGAL</th><th>DESKRIPSI & PIHAK TERKAIT</th><th>JENIS</th><th class="amount-col">NOMINAL</th><th class="action-col">AKSI</th></tr></thead><tbody>
                        @forelse($transactions as $transaction)
                            <tr><td class="date-cell">{{ $transaction->date->translatedFormat('d F Y') }}</td><td class="description-cell"><strong>{{ $transaction->description }}</strong><small>{{ $transaction->related_party ?: '—' }}</small></td><td><span class="type-pill {{ $transaction->type==='in'?'pill-in':'pill-out' }}">{{ $transaction->type==='in'?'Masuk':'Keluar' }}</span></td><td class="amount {{ $transaction->type==='in'?'positive':'negative' }}">{{ $transaction->type==='in'?'+':'−' }} Rp {{ number_format($transaction->amount,0,',','.') }}</td><td><div class="row-actions"><button type="button" class="edit-btn" data-transaction='@json($transaction)'>Edit</button><form method="POST" action="{{ route('kas.destroy',$transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="delete-btn" type="submit" aria-label="Hapus transaksi">×</button></form></div></td></tr>
                        @empty<tr><td colspan="5" class="empty-state">Belum ada transaksi untuk periode ini. Klik <b>Input Transaksi</b> untuk menambahkan data.</td></tr>@endforelse
                        </tbody></table></div>
                    </article>
                    <article class="panel chart-panel"><div class="chart-heading"><div><h2>Komparasi Arus Kas Mingguan ({{ $period==='all'?'Semua Periode':\Carbon\Carbon::createFromFormat('Y-m',$period)->translatedFormat('F Y') }})</h2><p>Inflow vs Outflow per 7 hari kalender</p></div><div class="legend"><span><i class="legend-in"></i> Inflow</span><span><i class="legend-out"></i> Outflow</span></div></div>
                        @php($maxChart = max(1, $weekly->max(fn($w)=>max($w['in'],$w['out']))))
                        <div class="bar-chart">@foreach($weekly as $week)<div class="bar-group"><div class="bars"><span class="bar inflow" style="height:{{ max(2, $week['in']/$maxChart*100) }}%" title="Inflow Rp {{ number_format($week['in'],0,',','.') }}"></span><span class="bar outflow" style="height:{{ max(2, $week['out']/$maxChart*100) }}%" title="Outflow Rp {{ number_format($week['out'],0,',','.') }}"></span></div><small>{{ $week['label'] }}</small></div>@endforeach</div>
                    </article>
                </div>
                <aside class="right-column">
                    <article class="panel dues-panel"><div class="dues-heading"><div><h2>Iuran Pengurus</h2><p>Target: <b>Rp 60.000 / pengurus.</b></p></div><span class="month-tag">MEI 2026</span></div><div class="dues-progress"><div class="dues-count"><b>41 / 50 Pengurus</b><strong>82%</strong></div><div class="progress"><span style="width:82%"></span></div><div class="dues-foot"><span>Terkumpul: <b>Rp 2.46M</b></span><span>Sisa: <b>Rp 540K</b></span></div></div><div class="member-list"><div><b>Rani Pratama</b><span class="paid">✓ Lunas</span></div><div><b>Luna Arabela</b><span class="paid">✓ Lunas</span></div><div><b>Bagas Raditya</b><span class="unpaid">Belum</span></div></div></article>
                    <article class="panel qris-panel"><div class="qris-card"><div><h3>QRIS KBMDSI</h3><p>BCA, GoPay, OVO, Mandiri</p></div><div class="fake-qr" aria-label="Ilustrasi QRIS"><div class="finder one"></div><div class="finder two"></div><div class="finder three"></div><div class="qr-dots"></div><span>✓</span></div></div></article>
                </aside>
            </section>
        </div>
    </main>
</div>

<div class="modal-backdrop" id="transactionModal" aria-hidden="true"><section class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle"><div class="modal-head"><div><h2 id="modalTitle">Input Transaksi</h2><p>Lengkapi informasi transaksi kas organisasi.</p></div><button type="button" class="modal-close" id="closeModal" aria-label="Tutup">×</button></div><form id="transactionForm" method="POST" action="{{ route('kas.store') }}">@csrf<div id="methodField"></div><div class="form-grid"><label>Tanggal<input type="date" name="date" id="dateInput" required value="{{ now()->format('Y-m-d') }}"></label><label>Jenis transaksi<select name="type" id="typeInput" required><option value="in">Masuk (Inflow)</option><option value="out">Keluar (Outflow)</option></select></label><label class="full">Deskripsi<input type="text" name="description" id="descriptionInput" maxlength="160" placeholder="Contoh: Dana sponsorship Bank Mandiri" required></label><label class="full">Pihak terkait / keterangan<input type="text" name="related_party" id="relatedInput" maxlength="160" placeholder="Contoh: Termin 1 TechExpo KBMDSI"></label><label class="full">Nominal (Rp)<input type="number" name="amount" id="amountInput" min="1" step="1" placeholder="2500000" required></label></div><div class="modal-actions"><button type="button" class="btn btn-light" id="cancelModal">Batal</button><button type="submit" class="btn btn-primary" id="saveTransaction">Simpan Transaksi</button></div></form></section></div>
</body>
</html>
