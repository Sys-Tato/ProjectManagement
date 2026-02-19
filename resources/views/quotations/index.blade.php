@extends('layouts.app')

@section('title', 'Quotations')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Page Header with New Quotation Button -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Quotations</h1>
            <p class="text-gray-600 mt-2">Manage all your quotations</p>
        </div>
        <a href="{{ route('quotations.create') }}" class="bg-red-500 hover:bg-red-600 text-white font-medium px-6 py-3 rounded-lg shadow-lg transition duration-200 flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>New Quotation</span>
        </a>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Draft Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Draft</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $draftCount ?? 0 }}</p>
                </div>
                <div class="bg-gray-100 rounded-full p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Pending</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $pendingCount ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01" />
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Approved Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Approved</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $approvedCount ?? 0 }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Rejected Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Rejected</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $rejectedCount ?? 0 }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quotation Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-slate-900">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Quotation #</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Project Name</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Duration</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Total Amount</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($quotations as $quotation)
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $quotation->quotation_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $quotation->project_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            @if($quotation->start_date && $quotation->end_date)
                                {{ \Carbon\Carbon::parse($quotation->start_date)->format('M d, Y') }} – {{ \Carbon\Carbon::parse($quotation->end_date)->format('M d, Y') }}
                            @else
                                <span class="italic text-gray-400">Not set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₱{{ number_format($quotation->total_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$quotation->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($quotation->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <!-- View Box -->
                                <a href="{{ route('quotations.show', $quotation) }}" class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 hover:bg-blue-200 text-blue-600 hover:text-blue-900 rounded-lg transition duration-200" title="View quotation">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                
                                <!-- Payment Box -->
                                <button type="button" onclick="openPaymentModal('{{ $quotation->id }}', '{{ $quotation->quotation_number }}', {{ $quotation->remaining_amount }})" class="inline-flex items-center justify-center w-9 h-9 bg-green-100 hover:bg-green-200 text-green-600 hover:text-green-900 rounded-lg transition duration-200" title="Record payment">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                                
                                <!-- Edit Box -->
                                <a href="{{ route('quotations.edit', $quotation) }}" class="inline-flex items-center justify-center w-9 h-9 bg-indigo-100 hover:bg-indigo-200 text-indigo-600 hover:text-indigo-900 rounded-lg transition duration-200" title="Edit quotation">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                
                                <!-- Delete Box -->
                                <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this quotation?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-9 h-9 bg-red-100 hover:bg-red-200 text-red-600 hover:text-red-900 rounded-lg transition duration-200" title="Delete quotation">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">No quotations found</p>
                            <p class="text-gray-400 mt-2">Get started by creating your first quotation</p>
                            <a href="{{ route('quotations.create') }}" class="mt-4 inline-block bg-red-500 hover:bg-red-600 text-white font-medium px-6 py-2 rounded-lg transition duration-200">
                                Create Quotation
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($quotations->hasPages())
        <div class="mt-6">{{ $quotations->links() }}</div>
    @endif
</div>

<!-- Payment Modal -->
<div id="paymentIndexModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target === this) closePaymentModal()">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="bg-slate-900 px-6 py-4 rounded-t-lg">
            <h3 class="text-xl font-bold text-white">Record Payment</h3>
        </div>

        <!-- Modal Body -->
        <form id="paymentForm" action="{{ route('quotations.storePayment', 0) }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" id="quotation_id" name="quotation_id">

            <!-- Quotation Number Display -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quotation</label>
                <div class="bg-gray-100 px-4 py-2 rounded-lg text-sm text-gray-800">
                    <span id="quotation_display">-</span>
                </div>
            </div>

            <!-- Amount Input -->
            <div class="mb-4">
                <label for="modal_amount" class="block text-sm font-medium text-gray-700 mb-1">
                    Amount Received <span class="text-red-600">*</span>
                </label>
                <input type="number" id="modal_amount" name="amount" step="0.01" placeholder="0.00" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <small class="text-gray-500 mt-1 block">Max: <span id="max_amount">0.00</span></small>
            </div>

            <!-- Payment Date -->
            <div class="mb-4">
                <label for="modal_payment_date" class="block text-sm font-medium text-gray-700 mb-1">
                    Payment Date <span class="text-red-600">*</span>
                </label>
                <input type="date" id="modal_payment_date" name="payment_date" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>

            <!-- Payment Mode -->
            <div class="mb-4">
                <label for="modal_payment_mode" class="block text-sm font-medium text-gray-700 mb-1">
                    Payment Mode <span class="text-red-600">*</span>
                </label>
                <select id="modal_payment_mode" name="payment_mode" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">-- Select Mode --</option>
                    <option value="cash">Cash</option>
                    <option value="check">Check</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="online">Online Payment</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label for="modal_notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea id="modal_notes" name="notes" rows="3" placeholder="Optional notes about this payment"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"></textarea>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3">
                <button type="button" onclick="closePaymentModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg transition duration-200">
                    Record Payment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openPaymentModal(quotationId, quotationNumber, remainingAmount) {
    document.getElementById('quotation_id').value = quotationId;
    document.getElementById('quotation_display').textContent = quotationNumber;
    document.getElementById('modal_amount').max = remainingAmount.toFixed(2);
    document.getElementById('max_amount').textContent = remainingAmount.toFixed(2);
    document.getElementById('modal_payment_date').value = new Date().toISOString().split('T')[0];
    
    // Update form action with correct quotation ID
    const form = document.getElementById('paymentForm');
    form.action = `/quotations/${quotationId}/payments`;
    
    document.getElementById('paymentIndexModal').classList.remove('hidden');
}

function closePaymentModal() {
    document.getElementById('paymentIndexModal').classList.add('hidden');
    document.getElementById('paymentForm').reset();
}

// Close modal when pressing Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closePaymentModal();
    }
});
</script>
@endsection
