<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageBudget;
use App\Models\VillageBudgetItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BudgetController extends Controller
{
    public function index()
    {
        if (Session::get('admin_role') === 'operator') {
            return redirect()->route('admin.submissions.index')
                ->with('error', 'Akses dibatasi. Operator hanya memiliki wewenang untuk pelayanan surat.');
        }

        $budget = VillageBudget::getActiveBudget();
        $items = $budget->items;
        $totalAmount = (float) $items->sum('amount');

        // Color palette for charts
        $colors = [
            '#047857', // emerald-700
            '#0d9488', // teal-600
            '#f59e0b', // amber-500
            '#0284c7', // sky-600
            '#8b5cf6', // violet-500
            '#ec4899', // pink-500
            '#10b981', // emerald-500
            '#6366f1', // indigo-500
        ];

        $chartLabels = [];
        $chartData = [];
        $chartPercentages = [];
        $chartColors = [];

        foreach ($items as $idx => $item) {
            $chartLabels[] = $item->name;
            $chartData[] = (float) $item->amount;
            $chartPercentages[] = $item->percentage;
            $chartColors[] = $colors[$idx % count($colors)];
        }

        return view('admin.budgets.index', compact(
            'budget',
            'items',
            'totalAmount',
            'chartLabels',
            'chartData',
            'chartPercentages',
            'chartColors'
        ));
    }

    public function updateSettings(Request $request)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'year'        => 'required|integer|min:2020|max:2035',
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
        ], [
            'year.required'  => 'Tahun anggaran wajib diisi.',
            'title.required' => 'Judul laporan transparansi wajib diisi.',
        ]);

        $budget = VillageBudget::getActiveBudget();
        $budget->update([
            'year'        => $request->year,
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Pengaturan Anggaran APBDes berhasil diperbarui!');
    }

    public function storeItem(Request $request)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Clean amount from formatting (e.g. "Rp 1.144.000.000" or "1.144.000.000" -> "1144000000")
        $rawAmount = preg_replace('/[^\d]/', '', (string)$request->amount);

        $request->merge(['cleaned_amount' => $rawAmount]);

        $request->validate([
            'name'           => 'required|string|max:200',
            'cleaned_amount' => 'required|numeric|min:1',
            'description'    => 'nullable|string|max:500',
        ], [
            'name.required'           => 'Nama alokasi dana wajib diisi.',
            'cleaned_amount.required' => 'Jumlah dana wajib diisi dan harus berupa angka positif.',
            'cleaned_amount.min'      => 'Jumlah dana minimal Rp 1.',
        ]);

        $budget = VillageBudget::getActiveBudget();

        $budget->items()->create([
            'name'        => trim($request->name),
            'amount'      => (float) $rawAmount,
            'description' => trim($request->description),
            'order_num'   => $budget->items()->count() + 1,
        ]);

        $budget->recalculatePercentages();

        return back()->with('success', 'Pos Dana Desa berhasil ditambahkan! Persentase otomatis terhitung.');
    }

    public function updateItem(Request $request, VillageBudgetItem $item)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $rawAmount = preg_replace('/[^\d]/', '', (string)$request->amount);
        $request->merge(['cleaned_amount' => $rawAmount]);

        $request->validate([
            'name'           => 'required|string|max:200',
            'cleaned_amount' => 'required|numeric|min:1',
            'description'    => 'nullable|string|max:500',
        ], [
            'name.required'           => 'Nama alokasi dana wajib diisi.',
            'cleaned_amount.required' => 'Jumlah dana wajib diisi dan harus berupa angka positif.',
            'cleaned_amount.min'      => 'Jumlah dana minimal Rp 1.',
        ]);

        $item->update([
            'name'        => trim($request->name),
            'amount'      => (float) $rawAmount,
            'description' => trim($request->description),
        ]);

        $item->budget->recalculatePercentages();

        return back()->with('success', 'Pos Dana Desa berhasil diperbarui! Persentase otomatis disesuaikan.');
    }

    public function destroyItem(VillageBudgetItem $item)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $budget = $item->budget;
        $item->delete();

        $budget->recalculatePercentages();

        return back()->with('success', 'Pos Dana Desa berhasil dihapus. Persentase pos lain otomatis diperbarui.');
    }
}
