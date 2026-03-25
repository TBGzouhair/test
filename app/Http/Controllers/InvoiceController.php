<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil semua invoice yang dimiliki oleh customer yang login
        $invoices = Invoice::where('user_id', Auth::id())->with('order')->get();

        return view('customer.invoice.index', compact('invoices'));
    }

    public function detail($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pastikan invoice milik user yang sedang login
        $invoice = Invoice::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('order')
            ->firstOrFail();

        return view('customer.invoice.detail', compact('invoice'));
    }

    public function markAsCompleted($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }


        $invoice = Invoice::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($invoice->status !== 'pending') {
            return redirect()->route('customer.invoice.index')->with('error', 'Invoice sudah diproses.');
        }


        $invoice->update(['status' => 'completed']);

        return redirect()->route('customer.invoice.index')->with('success', 'Invoice berhasil diselesaikan.');
    }
}