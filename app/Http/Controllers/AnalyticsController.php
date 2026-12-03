<?php

namespace App\Http\Controllers;

use App\Models\TransactionItem;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $range = in_array($request->query('range'), ['7', '30']) ? (int) $request->query('range') : 7;
        $user = $request->user();
        $from = now()->subDays($range - 1)->startOfDay();
        $prevFrom = $from->copy()->subDays($range);

        $base = $user->transactions()->where('created_at', '>=', $from);

        // omzet per hari (hari kosong tetap ditampilkan)
        $daily = (clone $base)
            ->selectRaw('DATE(created_at) as d, SUM(total) as revenue, COUNT(*) as trx')
            ->groupBy('d')->get()->keyBy('d');

        $days = collect();
        for ($i = 0; $i < $range; $i++) {
            $date = $from->copy()->addDays($i);
            $row = $daily->get($date->toDateString());
            $days->push([
                'label' => $date->format('d/m'),
                'day' => $date->copy()->locale('id')->translatedFormat('l'),
                'revenue' => (int) ($row->revenue ?? 0),
                'trx' => (int) ($row->trx ?? 0),
            ]);
        }

        $revenue = $days->sum('revenue');
        $count = $days->sum('trx');
        $avg = $count > 0 ? (int) round($revenue / $count) : 0;

        $prevRevenue = (int) $user->transactions()
            ->where('created_at', '>=', $prevFrom)->where('created_at', '<', $from)->sum('total');

        // menu terlaris
        $menus = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.user_id', $user->id)
            ->where('transactions.created_at', '>=', $from)
            ->selectRaw('menu_name, SUM(qty) as qty, SUM(subtotal) as revenue')
            ->groupBy('menu_name')->orderByDesc('qty')->get();
        $totalQty = (int) $menus->sum('qty');
        $topMenus = $menus->take(5);

        // jam ramai
        $hourRows = (clone $base)->selectRaw('HOUR(created_at) as h, COUNT(*) as trx')
            ->groupBy('h')->pluck('trx', 'h');
        $hours = collect(range(0, 23))->map(fn ($h) => ['h' => $h, 'trx' => (int) ($hourRows[$h] ?? 0)]);

        // insight otomatis (berbasis aturan)
        $insights = [];
        if ($revenue > 0) {
            $peakDay = $days->sortByDesc('revenue')->first();
            $insights[] = "Omzet tertinggi di hari {$peakDay['day']} ({$peakDay['label']}): Rp "
                . number_format($peakDay['revenue'], 0, ',', '.') . '.';

            $peakHour = $hours->sortByDesc('trx')->first();
            $insights[] = sprintf('Jam paling ramai sekitar %02d.00-%02d.00. Pastikan stok dan tenaga cukup di jam ini.',
                $peakHour['h'], $peakHour['h'] + 1);

            $best = $menus->first();
            if ($best && $totalQty > 0) {
                $pct = round($best->qty / $totalQty * 100);
                $insights[] = "{$best->menu_name} paling laris: {$pct}% dari semua porsi terjual.";
            }

            if ($prevRevenue > 0) {
                $change = round(($revenue - $prevRevenue) / $prevRevenue * 100);
                $insights[] = $change >= 0
                    ? "Omzet naik {$change}% dibanding {$range} hari sebelumnya."
                    : 'Omzet turun ' . abs($change) . "% dibanding {$range} hari sebelumnya. Pertimbangkan promo di hari sepi.";
            }
        }

        return view('analytics.index', compact(
            'range', 'days', 'revenue', 'count', 'avg', 'topMenus', 'totalQty', 'hours', 'insights'
        ));
    }
}