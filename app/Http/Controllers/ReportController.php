<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $transactions = Transaction::with('service.vehicle.customer')
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('transaction_date', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('transaction_date', '<=', $endDate);
            })
            ->latest('transaction_date')
            ->get();

        $totalPendapatan = $transactions->sum('paid_amount');

        $jumlahTransaksi = $transactions->count();

        $jumlahServis = Service::when($startDate, function ($query) use ($startDate) {
                $query->whereDate('service_date', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('service_date', '<=', $endDate);
            })
            ->count();

        return view('reports.index', compact(
            'transactions',
            'totalPendapatan',
            'jumlahTransaksi',
            'jumlahServis',
            'startDate',
            'endDate'
        ));
    }
}
