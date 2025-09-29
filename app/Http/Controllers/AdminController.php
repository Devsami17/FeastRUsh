<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\order_item;
use App\Models\menu_item;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Date ranges
        $todayStart = Carbon::today();
        $todayEnd   = Carbon::today()->endOfDay();

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd   = Carbon::now()->endOfMonth();

        $yearStart  = Carbon::now()->startOfYear();
        $yearEnd    = Carbon::now()->endOfYear();

        // Sales totals
        $todaySales = Order::whereBetween('created_at', [$todayStart, $todayEnd])
                            ->sum('total_amount');

        $monthSales = Order::whereBetween('created_at', [$monthStart, $monthEnd])
                            ->sum('total_amount');

        $yearSales = Order::whereBetween('created_at', [$yearStart, $yearEnd])
                            ->sum('total_amount');

        // Top items (requires relations in OrderItem model)
        $topToday = order_item::select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function($q) use ($todayStart, $todayEnd) {
                $q->whereBetween('created_at', [$todayStart, $todayEnd]);
            })
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->with('menu_item')
            ->limit(5)
            ->get();

        $topMonth = Order_Item::select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('created_at', [$monthStart, $monthEnd]);
            })
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->with('menu_item')
            ->limit(5)
            ->get();

        $topYear = Order_Item::select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function($q) use ($yearStart, $yearEnd) {
                $q->whereBetween('created_at', [$yearStart, $yearEnd]);
            })
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->with('menu_item')
            ->limit(10)
            ->get();

        // Orders count
        $ordersToday = Order::whereBetween('created_at', [$todayStart, $todayEnd])->count();
        $ordersMonth = Order::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $ordersYear  = Order::whereBetween('created_at', [$yearStart, $yearEnd])->count();

        return view('admindashboard', compact(
            'todaySales','monthSales','yearSales',
            'topToday','topMonth','topYear',
            'ordersToday','ordersMonth','ordersYear'
        ));
    }
public function getSalesData(Request $request, $filter = null)
{
    $query = Order::query();
    $start = null;
    $end = null;

    // Case 1: Custom date range
    if ($request->start_date && $request->end_date) {
        $start = Carbon::parse($request->start_date)->startOfDay();
        $end   = Carbon::parse($request->end_date)->endOfDay();

        $rawData = $query->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
                        ->whereBetween('created_at', [$start, $end])
                        ->groupBy('date')
                        ->orderBy('date')
                        ->pluck('total', 'date');
    }
    // Case 2: Predefined filters
    elseif ($filter === '7days') {
        $start = now()->subDays(6)->startOfDay();
        $end   = now()->endOfDay();

        $rawData = $query->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
                        ->whereBetween('created_at', [$start, $end])
                        ->groupBy('date')
                        ->orderBy('date')
                        ->pluck('total', 'date');
    }
    elseif ($filter === 'month') {
        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();

        $rawData = $query->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
                        ->whereBetween('created_at', [$start, $end])
                        ->groupBy('date')
                        ->orderBy('date')
                        ->pluck('total', 'date');
    }
    else { // year
        $start = now()->startOfYear();
        $end   = now()->endOfYear();

        $rawData = $query->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_amount) as total')
                        ->whereBetween('created_at', [$start, $end])
                        ->groupBy('month')
                        ->orderBy('month')
                        ->pluck('total', 'month');

        // For year we return as-is
        return response()->json(
            $rawData->map(fn($total, $month) => [
                'month' => $month,
                'total' => $total
            ])->values()
        );
    }

    // --- Fill missing dates with 0 ---
$period = new \DatePeriod(
    $start,
    new \DateInterval('P1D'),
    $end->addDay() // ensures inclusion of last day only
);


    $data = [];
    foreach ($period as $date) {
        $formatted = $date->format('Y-m-d');
        $data[] = [
            'date'  => $formatted,
            'total' => $rawData[$formatted] ?? 0
        ];
    }

    return response()->json($data);
}




    public function getTopItems($filter)
    {
        if ($filter === 'today') {
            $items = order_item::select('menu_item_id', DB::raw('SUM(quantity) as qty'))
                ->whereDate('created_at', now()->toDateString())
                ->groupBy('menu_item_id')
                ->with('menu_item')
                ->orderByDesc('qty')
                ->limit(5)
                ->get();
        } elseif ($filter === 'month') {
            $items = order_item::select('menu_item_id', DB::raw('SUM(quantity) as qty'))
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->groupBy('menu_item_id')
                ->with('menu_item')
                ->orderByDesc('qty')
                ->limit(5)
                ->get();
        } else { // year
            $items = order_item::select('menu_item_id', DB::raw('SUM(quantity) as qty'))
                ->whereYear('created_at', now()->year)
                ->groupBy('menu_item_id')
                ->with('menu_item')
                ->orderByDesc('qty')
                ->limit(5)
                ->get();
        }

        return response()->json($items);
    }

}
