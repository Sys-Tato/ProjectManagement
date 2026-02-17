<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total number of quotations
        $totalQuotations = Quotation::count();

        // Total amount of all quotations
        $totalAmount = Quotation::sum('total_amount');

        // Get approved projects for the calendar
        $calendarEvents = Quotation::where('status', 'approved')
            ->get()
            ->map(function ($q) {
                return [
                    'title' => $q->project_name,
                    'start' => $q->start_date,
                    // Add 1 day to end date so the last day is included
                    'end' => Carbon::parse($q->end_date)->addDay()->format('Y-m-d'),
                    'url' => route('quotations.show', $q->id),
                ];
            });

        return view('dashboard', compact('totalQuotations', 'totalAmount', 'calendarEvents'));
    }
}
