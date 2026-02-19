<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\Payment;
use Carbon\Carbon;

class QuotationController extends Controller
{
    // Display all quotations
    public function index()
    {
        // Get paginated quotations
        $quotations = Quotation::latest()->paginate(10);

        // Count quotations by status
        $draftCount = Quotation::where('status', 'draft')->count();
        $pendingCount = Quotation::where('status', 'pending')->count();
        $approvedCount = Quotation::where('status', 'approved')->count();
        $rejectedCount = Quotation::where('status', 'rejected')->count();

        return view('quotations.index', compact(
            'quotations',
            'draftCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    // Show create form
    public function create()
    {
        // Generate quotation number
        $quotationNumber = $this->generateQuotationNumber();
        
        return view('quotations.create', compact('quotationNumber'));
    }

    // Store new quotation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'quotation_number' => 'required|string|unique:quotations,quotation_number|max:255',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,approved,rejected',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        Quotation::create($validated);

        return redirect()->route('quotations.index')
                         ->with('success', 'Quotation created successfully!');
    }

    // Show single quotation
    public function show(Quotation $quotation)
    {
        return view('quotations.show', compact('quotation'));
    }

    // Show edit form
    public function edit(Quotation $quotation)
    {
        return view('quotations.edit', compact('quotation'));
    }

    // Update quotation
    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,approved,rejected',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $quotation->update($validated);

        return redirect()->route('quotations.index')
                         ->with('success', 'Quotation updated successfully!');
    }

    // Delete quotation
    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('quotations.index')
                         ->with('success', 'Quotation deleted successfully!');
    }

    // Store payment for quotation
    public function storePayment(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|in:cash,check,credit_card,bank_transfer,online,other',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if payment doesn't exceed remaining amount
        if ($validated['amount'] > $quotation->remaining_amount) {
            return back()
                ->withErrors(['amount' => 'Payment amount cannot exceed remaining amount of ₱' . number_format($quotation->remaining_amount, 2)])
                ->withInput();
        }

        $validated['quotation_id'] = $quotation->id;
        Payment::create($validated);

        return redirect()->route('quotations.show', $quotation)
                         ->with('success', 'Payment recorded successfully!');
    }

    // Generate quotation number in format: Project-YYYYMM-XXX
    private function generateQuotationNumber()
    {
        $currentYearMonth = Carbon::now()->format('Ym'); // e.g., 202602
        $prefix = 'Project-' . $currentYearMonth;

        // Get the count of quotations for this month
        $count = Quotation::where('quotation_number', 'LIKE', $prefix . '%')->count();

        // Increment and format with leading zeros
        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return $prefix . '-' . $nextNumber;
    }
}
