<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getReportData($request);
        return view('admin.reports.index', $data);
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);
        $pdf = Pdf::loadView('admin.reports.pdf', $data);
        return $pdf->download('laporan-penjualan-' . $data['startDate'] . '-to-' . $data['endDate'] . '.pdf');
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);
        return Excel::download(
            new ReportExport($data),
            'laporan-penjualan-' . $data['startDate'] . '-to-' . $data['endDate'] . '.xlsx'
        );
    }

    /**
     * Helper to get common report data
     */
    private function getReportData(Request $request): array
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));

        $query = Order::whereBetween('created_at', [
            $startDate . ' 00:00:00',
            $endDate   . ' 23:59:59',
        ]);

        $totalOrders   = (clone $query)->count();
        $totalRevenue  = (clone $query)->where('payment_status', 'paid')->sum('total_price');
        $pendingOrders = (clone $query)->where('order_status', 'pending_payment')->count();
        $paidOrders    = (clone $query)->where('payment_status', 'paid')->count();

        // Produk terlaris berdasarkan order items
        $topProducts = OrderItem::selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate   . ' 23:59:59',
                ])->where('payment_status', 'paid');
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        return compact(
            'startDate',
            'endDate',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'paidOrders',
            'topProducts'
        );
    }
}

