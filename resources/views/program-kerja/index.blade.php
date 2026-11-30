<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Program Kerja | KEMUDI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('program-kerja.index') }}"><span class="brand-mark">✿</span><span><b>KEMUDI</b><small>Kabinet Imag(in)era 2026/2027</small></span></a>
        <div class="nav-label">NAVIGASI UTAMA</div>
        <nav class="main-nav">
            <a href="#" class="nav-link"><span class="nav-icon">▦</span>Dashboard</a>
            <a href="{{ route('program-kerja.index') }}" class="nav-link active"><span class="nav-icon">▣</span>Manajemen Proker <b class="nav-count">{{ $total }}</b></a>
            <a href="#" class="nav-link"><span class="nav-icon">▤</span>Kas &amp; Keuangan</a>
            <a href="#" class="nav-link"><span class="nav-icon">♧</span>Pengajuan LPJ / LAK</a>
            <a href="#" class="nav-link"><span class="nav-icon">♙</span>Halaman Profil</a>
        </nav>
        <div class="sidebar-user"><div class="avatar">JP</div><span><b>Jason Pratama</b><small>Bendahara 1 BPH</small></span></div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="mobile-menu" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
            <form class="global-search" action="{{ route('program-kerja.index') }}"><span>⌕</span><input name="q" placeholder="Cari program kerja, bukti kegiatan..." value="{{ request('q') }}"></form>
            <div class="top-actions"><button class="bell" aria-label="Notifikasi">♧<i></i></button><div class="user-mini"><div class="avatar small">JP</div><b>Jason Pratama</b></div></div>
        </header>

        <div class="content">
            <div class="breadcrumb">KEMUDI <span>›</span> <b>Manajemen Program Kerja</b></div>
            <div class="page-heading">
                <div><h1>Manajemen Program Kerja</h1><p>Pusat kendali eksekusi kegiatan, sinkronisasi progres panitia, monitoring birokrasi persetujuan DPA, serta transparansi penyerapan anggaran tahun kerja berjalan.</p></div>
                <div class="heading-actions"><button class="btn btn-outline" onclick="window.print()">⇩ <span>Ekspor Rekap (XLS / PDF)</span></button><button class="btn btn-primary" onclick="openCreate()">＋ <span>Tambah Proker Baru</span></button></div>
            </div>

            @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert-error">{{ $errors->first() }}</div>@endif

            <section class="stats-grid">
                <article class="stat-card"><div class="stat-top"><span>TOTAL PROGRAM KERJA</span><i class="stat-icon blue">▦</i></div><strong>{{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</strong><small><em class="dot green-dot"></em> 100% Terverifikasi Draf DPA</small></article>
                <article class="stat-card"><div class="stat-top"><span>SEDANG BERJALAN</span><i class="stat-icon cyan">◷</i></div><strong>{{ str_pad($running, 2, '0', STR_PAD_LEFT) }}</strong><small><b class="cyan-text">Fase Aktif:</b> {{ $running }} Persiapan / Lapangan</small></article>
                <article class="stat-card"><div class="stat-top"><span>TERLEWAT / DISAHKAN</span><i class="stat-icon mint">✓</i></div><strong>{{ str_pad($approved, 2, '0', STR_PAD_LEFT) }}</strong><small><b class="green-text">Paripurna DPA:</b> {{ $approved }} Terevaluasi</small></article>
                <article class="stat-card"><div class="stat-top"><span>PAGU TERSERAP</span><i class="stat-icon lime">◷</i></div><strong>{{ $budget > 0 ? number_format($spent / $budget * 100, 1) : '0.0' }}%</strong><small>Rp {{ number_format($spent,0,',','.') }} / {{ number_format($budget,0,',','.') }} <b class="green-text float-right">Buku Kas ↗</b></small></article>
            </section>

            <section class="sop-banner"><div class="shield">♢</div><div class="sop-copy"><div><b>Kepatuhan Standar Operasional Prosedur (SOP) LPJ/LAK</b><span class="pill-dark">TELITI &amp; TEPAT</span></div><p>Sesuai ketetapan Kongres DPA KBMDSI FILKOM UB Bab IV Pasal 12, seluruh kepanitiaan pelaksana wajib melampirkan berkas fisik &amp; digital LPJ maksimal 14 hari kalender pasca hari terakhir acara untuk menjamin pencairan termin berikutnya.</p></div><div class="sop-actions"><button class="btn btn-glass">Baca SOP Lengkap</button><button class="btn btn-white" onclick="openCreate()">Unggah Draft LPJ</button></div></section>

            <section class="table-panel">
                <div class="division-tabs">
                    @foreach($divisions as $name => $count)
                        <a class="division-tab {{ (request('divisi','Semua Divisi') === $name) ? 'selected' : '' }}" href="{{ route('program-kerja.index', array_merge(request()->except('page'), ['divisi'=>$name])) }}">{{ $name }} <span>({{ $count }})</span></a>
                    @endforeach
                </div>
                <form class="table-tools" method="GET" action="{{ route('program-kerja.index') }}">
                    <input type="hidden" name="divisi" value="{{ request('divisi','Semua Divisi') }}">
                    <label class="table-search"><span>⌕</span><input name="q" placeholder="Cari kode, nama proker, atau PIC..." value="{{ request('q') }}"></label>
                    <div class="tool-selects"><select name="status" onchange="this.form.submit()"><option>Semua Status LPJ/LAK</option>@foreach(['Belum Terbit','Draft H-2 Acara','Tahap Proposal','Review Proposal','Review DPA','Disahkan DPA (Paripurna)'] as $s)<option {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select><select name="sort" onchange="this.form.submit()"><option value="jadwal">Urutkan: Jadwal Terdekat</option><option value="nama" {{ request('sort')==='nama'?'selected':'' }}>Urutkan: Nama</option></select><button class="btn btn-filter">Cari</button></div>
                </form>
                <div class="table-wrap"><table><thead><tr><th>KODE &amp; NAMA PROGRAM</th><th>DIVISI &amp; PIC</th><th>JADWAL &amp; TEMPAT</th><th>PROGRES EKSEKUSI</th><th>STATUS LPJ / LAK</th><th>AKSI</th></tr></thead>
                <tbody>
                @forelse($programs as $program)
                    <tr>
                        <td><div class="program-cell"><span class="initial">{{ strtoupper(substr($program->divisi,0,2)) }}</span><span><b>{{ $program->nama }}</b><small>{{ $program->kode }} <span class="budget-label">Pagu: Rp {{ number_format($program->pagu,0,',','.') }}</span></small></span></div></td>
                        <td><b>{{ strtoupper($program->divisi) }}</b><small>{{ $program->pic }}</small></td>
                        <td><b>{{ $program->tanggal_mulai->format('d') }} – {{ $program->tanggal_selesai->format('d M Y') }}</b><small>{{ $program->tempat }}</small></td>
                        <td><b>{{ $program->progres }}% - {{ $program->tahap }}</b><div class="progress"><span style="width:{{ $program->progres }}%"></span></div></td>
                        <td><span class="status status-{{ $program->status_lpj === 'Disahkan DPA (Paripurna)' ? 'approved' : ($program->status_lpj === 'Review DPA' ? 'review' : ($program->status_lpj === 'Tahap Proposal' ? 'proposal' : 'draft')) }}">{{ $program->status_lpj }}</span></td>
                        <td><div class="row-actions"><button title="Edit" onclick='openEdit(@json($program))'>↗</button><form method="POST" action="{{ route('program-kerja.destroy',$program) }}" onsubmit="return confirm('Hapus program kerja ini?')">@csrf @method('DELETE')<button title="Hapus">×</button></form></div></td>
                    </tr>
                @empty<tr><td colspan="6" class="empty-state">Belum ada program kerja yang sesuai dengan filter.</td></tr>@endforelse
                </tbody></table></div>
                <div class="table-footer"><span>Menampilkan <b>{{ $programs->count() }}</b> dari <b>{{ $programs->total() }}</b> program kerja terdaftar</span>{{ $programs->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
            </section>
        </div>
    </main>
</div>

<div class="modal-backdrop" id="programModal" aria-hidden="true"><div class="modal">
    <div class="modal-head"><div><h2 id="modalTitle">Tambah Program Kerja</h2><p>Lengkapi informasi program kerja di bawah ini.</p></div><button type="button" class="modal-close" onclick="closeModal()">×</button></div>
    <form id="programForm" method="POST" action="{{ route('program-kerja.store') }}">
        @csrf <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="form-grid">
            <label>Kode Program<input name="kode" id="f_kode" placeholder="Contoh: KL-01"></label>
            <label>Nama Program Kerja<input name="nama" id="f_nama" required></label>
            <label>Divisi<select name="divisi" id="f_divisi" required>@foreach(['Keilmuan','PSDM','Pengmas','Litbang','Humas','Kestari / BPH','PIT','MEDKOMINFO','ADVOKESMA'] as $d)<option>{{ $d }}</option>@endforeach</select></label>
            <label>Penanggung Jawab (PIC)<input name="pic" id="f_pic" required></label>
            <label>Tanggal Mulai<input type="date" name="tanggal_mulai" id="f_mulai" required></label>
            <label>Tanggal Selesai<input type="date" name="tanggal_selesai" id="f_selesai" required></label>
            <label>Tempat<input name="tempat" id="f_tempat" required></label>
            <label>Pagu Anggaran (Rp)<input type="number" min="0" name="pagu" id="f_pagu" required></label>
            <label>Progres (%)<input type="number" min="0" max="100" name="progres" id="f_progres" value="0" required></label>
            <label>Tahap Eksekusi<input name="tahap" id="f_tahap" value="Persiapan" required></label>
            <label class="full">Status LPJ / LAK<select name="status_lpj" id="f_status">@foreach(['Belum Terbit','Draft H-2 Acara','Tahap Proposal','Review Proposal','Review DPA','Disahkan DPA (Paripurna)'] as $s)<option>{{ $s }}</option>@endforeach</select></label>
        </div>
        <div class="modal-actions"><button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button><button class="btn btn-primary" type="submit">Simpan Program Kerja</button></div>
    </form>
</div></div>
<script>
const baseUrl = @json(url('/manajemen-proker'));
function openCreate(){
 const form=document.getElementById('programForm'); form.action=baseUrl;
 document.getElementById('formMethod').value='POST'; document.getElementById('modalTitle').textContent='Tambah Program Kerja';
 form.reset(); document.getElementById('f_progres').value=0; document.getElementById('f_tahap').value='Persiapan';
 showModal();
}
function openEdit(p){
 const form=document.getElementById('programForm'); form.action=baseUrl+'/'+p.id;
 document.getElementById('formMethod').value='PUT'; document.getElementById('modalTitle').textContent='Edit Program Kerja';
 const values={kode:p.kode,nama:p.nama,divisi:p.divisi,pic:p.pic,tanggal_mulai:p.tanggal_mulai,tanggal_selesai:p.tanggal_selesai,tempat:p.tempat,pagu:p.pagu,progres:p.progres,tahap:p.tahap,status_lpj:p.status_lpj};
 Object.entries(values).forEach(([key,value])=>{const el=document.getElementById('f_'+({tanggal_mulai:'mulai',tanggal_selesai:'selesai'}[key]||key)); if(el)el.value=value??'';});
 showModal();
}
function showModal(){document.getElementById('programModal').classList.add('open');document.body.classList.add('modal-open');}
function closeModal(){document.getElementById('programModal').classList.remove('open');document.body.classList.remove('modal-open');}
document.getElementById('programModal').addEventListener('click',e=>{if(e.target.id==='programModal')closeModal();});
</script>
</body></html>
