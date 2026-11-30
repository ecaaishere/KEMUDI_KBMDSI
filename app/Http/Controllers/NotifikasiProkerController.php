<?php

namespace App\Http\Controllers;

use App\Models\NotifikasiProker;
use Illuminate\Http\RedirectResponse;

class NotifikasiProkerController extends Controller
{
    /**
     * Membuka notifikasi dan mengarahkan pengguna
     * ke program kerja yang diperbarui.
     */
    public function show(NotifikasiProker $notifikasiProker): RedirectResponse
    {
        $notifikasiProker->update([
            'dibaca' => true,
        ]);

        $programKerja = $notifikasiProker->programKerja;

        if (!$programKerja) {
            return redirect()
                ->route('program-kerja.index')
                ->with('error', 'Program kerja tidak ditemukan.');
        }

        return redirect()->route('program-kerja.index', [
            'highlight' => $programKerja->id,
        ]) . '#proker-' . $programKerja->id;
    }

    /**
     * Menandai notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(
        NotifikasiProker $notifikasiProker
    ): RedirectResponse {
        $notifikasiProker->update([
            'dibaca' => true,
        ]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
