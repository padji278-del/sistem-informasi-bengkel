<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('service.vehicle.customer')
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $services = Service::with('vehicle.customer')
            ->whereDoesntHave('transaction')
            ->get();

        return view('transactions.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id|unique:transactions,service_id',
            'invoice_number' => 'required|string|max:255|unique:transactions,invoice_number',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => ['required', Rule::in(['tunai', 'transfer', 'qris'])],
            'transaction_date' => 'required|date',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        $total = (float) $service->service_cost;
        $paid = (float) $validated['paid_amount'];

        Transaction::create([
            'service_id' => $service->id,
            'invoice_number' => $validated['invoice_number'],
            'total_amount' => $total,
            'paid_amount' => $paid,
            'change_amount' => max(0, $paid - $total),
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paid >= $total ? 'lunas' : 'belum_lunas',
            'transaction_date' => $validated['transaction_date'],
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => ['required', Rule::in(['tunai', 'transfer', 'qris'])],
            'transaction_date' => 'required|date',
        ]);

        $paid = (float) $validated['paid_amount'];
        $total = (float) $transaction->total_amount;

        $transaction->update([
            'paid_amount' => $paid,
            'change_amount' => max(0, $paid - $total),
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paid >= $total ? 'lunas' : 'belum_lunas',
            'transaction_date' => $validated['transaction_date'],
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
