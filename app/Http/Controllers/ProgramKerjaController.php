<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramKerjaController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramKerja::query();

        if ($request->filled('divisi') && $request->divisi !== 'Semua Divisi') {
            $query->where('divisi', $request->divisi);
        }

        if ($request->filled('status') && $request->status !== 'Semua Status LPJ/LAK') {
            $query->where('status_lpj', $request->status);
        }

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('kode', 'like', "%{$term}%")
                    ->orWhere('nama', 'like', "%{$term}%")
                    ->orWhere('pic', 'like', "%{$term}%");
            });
        }

        if ($request->get('sort') === 'nama') {
            $query->orderBy('nama');
        } else {
            $query->orderBy('tanggal_mulai');
        }

        $programs = $query->paginate(6)->withQueryString();
        $all = ProgramKerja::all();
        $total = $all->count();
        $running = $all->where('progres', '<', 100)->count();
        $approved = $all->where('status_lpj', 'Disahkan DPA (Paripurna)')->count();
        $budget = (float) $all->sum('pagu');
        $spent = $budget * .721;

        $divisions = [
            'Semua Divisi' => $total,
            'Keilmuan' => $all->where('divisi', 'Keilmuan')->count(),
            'PSDM' => $all->where('divisi', 'PSDM')->count(),
            'Pengmas' => $all->where('divisi', 'Pengmas')->count(),
            'Litbang' => $all->where('divisi', 'Litbang')->count(),
            'Humas' => $all->where('divisi', 'Humas')->count(),
            'Kestari / BPH' => $all->where('divisi', 'Kestari / BPH')->count(),
        ];

        return view('program-kerja.index', compact(
            'programs', 'total', 'running', 'approved', 'budget', 'spent', 'divisions'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['kode'] = $data['kode'] ?: 'PK-' . str_pad((string) (ProgramKerja::count() + 1), 3, '0', STR_PAD_LEFT);
        ProgramKerja::create($data);

        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramKerja $programKerja)
    {
        $programKerja->update($this->validated($request, $programKerja));
        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(ProgramKerja $programKerja)
    {
        $programKerja->delete();
        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil dihapus.');
    }

    private function validated(Request $request, ?ProgramKerja $program = null): array
    {
        return $request->validate([
            'kode' => ['nullable', 'string', 'max:20', Rule::unique('program_kerja', 'kode')->ignore($program?->id)],
            'nama' => ['required', 'string', 'max:160'],
            'divisi' => ['required', Rule::in(['Keilmuan', 'PSDM', 'Pengmas', 'Litbang', 'Humas', 'Kestari / BPH', 'PIT', 'MEDKOMINFO', 'ADVOKESMA'])],
            'pic' => ['required', 'string', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'tempat' => ['required', 'string', 'max:160'],
            'pagu' => ['required', 'numeric', 'min:0'],
            'progres' => ['required', 'integer', 'min:0', 'max:100'],
            'tahap' => ['required', 'string', 'max:100'],
            'status_lpj' => ['required', Rule::in(['Belum Terbit', 'Draft H-2 Acara', 'Tahap Proposal', 'Review Proposal', 'Review DPA', 'Disahkan DPA (Paripurna)'])],
        ]);
    }
}
