<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Total number of quotations
        $totalQuotations = Quotation::count();

        // Total amount of all quotations
        $totalAmount = Quotation::sum('total_amount');

        // Total payments received
        $totalPaymentsReceived = Payment::sum('amount') ?? 0;

        // Receivables (Total Amount - Total Payments)
        $receivables = $totalAmount - $totalPaymentsReceived;

        // Get target profit from session or use default
        $targetProfit = $request->session()->get('target_profit', 0);

        // Calculate profit progress percentage
        $profitProgress = $targetProfit > 0 ? min(($totalPaymentsReceived / $targetProfit) * 100, 100) : 0;

        // Get only pending projects for the calendar
        $calendarEvents = Quotation::where('status', 'pending')
            ->get()
            ->map(function ($q) {
                return [
                    'title' => $q->project_name,
                    'start' => $q->start_date,
                    // Add 1 day to end date so the last day is included
                    'end' => Carbon::parse($q->end_date)->addDay()->format('Y-m-d'),
                    'url' => route('quotations.show', $q->id),
                    'status' => $q->status,
                ];
            });

        return view('dashboard', compact('totalQuotations', 'totalAmount', 'totalPaymentsReceived', 'receivables', 'targetProfit', 'profitProgress', 'calendarEvents'));
    }

    public function updateTargetProfit(Request $request)
    {
        $validated = $request->validate([
            'target_profit' => 'required|numeric|min:0',
        ]);

        $request->session()->put('target_profit', $validated['target_profit']);

        return redirect()->route('dashboard')->with('success', 'Target profit updated successfully!');
    }
}
