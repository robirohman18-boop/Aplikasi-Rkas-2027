<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AppNotification;
use App\Models\BudgetDetail;
use App\Models\FiscalYear;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $years = FiscalYear::orderByDesc('year')->get();
        $fy = $years->firstWhere('year', (int) $request->query('tahun'))
            ?? $years->firstWhere('is_active', true)
            ?? $years->first();

        $data = ['years' => $years, 'fy' => $fy];

        if (! $fy) {
            return view('dashboard.index', $data + ['empty' => true]);
        }

        // Rincian anggaran aktif pada RKAS tahun ini (kecuali yang ditolak)
        $details = fn () => BudgetDetail::query()->where('is_active', true)
            ->whereHas('plan', fn ($q) => $q->where('fiscal_year_id', $fy->id)->where('status', '!=', 'ditolak'));

        $totalBudget = (float) $details()->sum('amount');
        $totalActivities = $details()->distinct()->count('activity_id');

        $realized = (float) TransactionDetail::query()
            ->whereHas('transaction', fn ($q) => $q->valid()->where('fiscal_year_id', $fy->id))
            ->sum('amount');

        $remaining = $totalBudget - $realized;
        $pctReal = $totalBudget > 0 ? $realized / $totalBudget * 100 : 0;

        $recent = Activity::query()
            ->whereHas('budgetDetails', fn ($q) => $q->whereHas('plan', fn ($p) => $p->where('fiscal_year_id', $fy->id)))
            ->withSum(['budgetDetails as budget_sum' => fn ($q) => $q->where('is_active', true)], 'amount')
            ->withSum(['transactionDetails as real_sum' => fn ($q) => $q->whereHas('transaction', fn ($t) => $t->valid())], 'amount')
            ->orderByDesc('start_date')->limit(4)->get()
            ->each(function ($a) {
                $a->status_label = match (true) {
                    $a->real_sum >= $a->budget_sum && $a->budget_sum > 0 => ['Terealisasi', 'success'],
                    $a->real_sum > 0 => ['Dalam Proses', 'primary'],
                    default => ['Direncanakan', 'warning'],
                };
            });

        $perProgram = $details()->selectRaw('program_id, SUM(amount) as total')->groupBy('program_id')->with('program')->get();
        $perSource = $details()->selectRaw('funding_source_id, SUM(amount) as total')->groupBy('funding_source_id')->with('fundingSource')->get();

        $notes = AppNotification::where('school_id', $request->user()->school_id)->latest('created_at')->limit(3)->get();

        return view('dashboard.index', $data + [
            'empty' => false,
            'totalActivities' => $totalActivities, 'totalBudget' => $totalBudget,
            'realized' => $realized, 'remaining' => $remaining,
            'pctReal' => $pctReal, 'pctRemain' => $totalBudget > 0 ? 100 - $pctReal : 0,
            'recent' => $recent, 'notes' => $notes,
            'programChart' => ['labels' => $perProgram->map(fn ($r) => $r->program->name)->values(), 'values' => $perProgram->pluck('total')->map(fn ($v) => (float) $v)->values()],
            'sourceChart' => ['labels' => $perSource->map(fn ($r) => $r->fundingSource->name)->values(), 'values' => $perSource->pluck('total')->map(fn ($v) => (float) $v)->values()],
        ]);
    }
}
