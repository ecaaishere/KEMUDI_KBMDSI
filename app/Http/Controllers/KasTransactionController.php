<?php

namespace App\Http\Controllers;

use App\Models\KasTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KasTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = KasTransaction::query();
        $period = $request->string('period')->toString() ?: '2026-05';
        if ($period !== 'all' && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) $period = '2026-05';
        $type = $request->string('type')->toString();
        $search = $request->string('search')->toString();

        if ($period !== 'all') {
            [$year, $month] = array_pad(explode('-', $period), 2, null);
            if (ctype_digit((string) $year) && ctype_digit((string) $month) && (int) $month >= 1 && (int) $month <= 12) {
                $query->whereYear('date', $year)->whereMonth('date', $month);
            }
        }
        if (in_array($type, ['in', 'out'], true)) $query->where('type', $type);
        if ($search !== '') $query->where(fn ($q) => $q->where('description', 'like', "%{$search}%")->orWhere('related_party', 'like', "%{$search}%"));

        $transactions = (clone $query)->latest('date')->latest('id')->get();
        $income = (int) KasTransaction::where('type', 'in')->sum('amount');
        $expense = (int) KasTransaction::where('type', 'out')->sum('amount');
        $periodIncome = (int) $transactions->where('type', 'in')->sum('amount');
        $periodExpense = (int) $transactions->where('type', 'out')->sum('amount');

        $weekly = collect(range(1, 4))->map(function ($week) use ($period) {
            if ($period === 'all') return ['label' => "Minggu {$week}", 'in' => 0, 'out' => 0];
            [$year, $month] = array_pad(explode('-', $period), 2, '01');
            $start = sprintf('%04d-%02d-%02d', $year, $month, 1 + (($week - 1) * 7));
            $end = sprintf('%04d-%02d-%02d', $year, $month, min(31, $week * 7));
            return ['label' => "Minggu {$week}", 'in' => (int) KasTransaction::whereBetween('date', [$start, $end])->where('type', 'in')->sum('amount'), 'out' => (int) KasTransaction::whereBetween('date', [$start, $end])->where('type', 'out')->sum('amount')];
        });

        return view('welcome', compact('transactions', 'income', 'expense', 'periodIncome', 'periodExpense', 'period', 'type', 'search', 'weekly'));
    }

    public function store(Request $request): RedirectResponse
    {
        KasTransaction::create($this->validated($request));
        return back()->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, KasTransaction $transaction): RedirectResponse
    {
        $transaction->update($this->validated($request));
        return back()->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(KasTransaction $transaction): RedirectResponse
    {
        $transaction->delete();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:160'],
            'related_party' => ['nullable', 'string', 'max:160'],
            'type' => ['required', 'in:in,out'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ]);
    }
}
