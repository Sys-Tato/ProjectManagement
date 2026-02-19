@extends('layouts.app')

@section('title', 'View Quotation')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('quotations.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Quotation #{{ $quotation->quotation_number }}</h1>
                    <p class="text-gray-600 text-sm mt-1">View quotation details and payment history</p>
                </div>
            </div>
            @if($quotation->remaining_amount >= 0)
                <button type="button" onclick="document.getElementById('paymentModal').classList.remove('hidden')" class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg shadow-md transition duration-200 flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Record Payment</span>
                </button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <!-- Status Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <p class="text-sm font-medium text-gray-600 uppercase tracking-wide mb-2">Status</p>
            @php
                $statusColors = [
                    'draft' => 'bg-gray-100 text-gray-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'approved' => 'bg-green-100 text-green-800',
                    'rejected' => 'bg-red-100 text-red-800',
                ];
            @endphp
            <span class="px-4 py-2 inline-flex text-sm leading-5 font-bold rounded-full {{ $statusColors[$quotation->status] ?? 'bg-gray-100 text-gray-800' }}">
                {{ ucfirst($quotation->status) }}
            </span>
        </div>

        <!-- Total Amount Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <p class="text-sm font-medium text-gray-600 uppercase tracking-wide mb-2">Total Amount</p>
            <p class="text-3xl font-bold text-gray-900">₱{{ number_format($quotation->total_amount, 2) }}</p>
        </div>

        <!-- Payments Received Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <p class="text-sm font-medium text-gray-600 uppercase tracking-wide mb-2">Payments Received</p>
            <p class="text-3xl font-bold text-green-600">₱{{ number_format($quotation->total_payments, 2) }}</p>
        </div>

        <!-- Remaining Amount Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <p class="text-sm font-medium text-gray-600 uppercase tracking-wide mb-2">Remaining Amount</p>
            <p class="text-3xl font-bold {{ $quotation->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">₱{{ number_format($quotation->remaining_amount, 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-10">
        <div class="space-y-10">

            <!-- Project Information -->
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-6">Project Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Project Name
                        </label>
                        <p class="text-lg text-gray-900 font-medium">{{ $quotation->project_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Customer Email
                        </label>
                        @if($quotation->customer_email)
                            <a href="mailto:{{ $quotation->customer_email }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                {{ $quotation->customer_email }}
                            </a>
                        @else
                            <p class="text-gray-500 italic">Not provided</p>
                        @endif
                    </div>
                </div>

                <!-- Project Duration -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Project Start Date
                        </label>
                        @if($quotation->start_date)
                            <p class="text-lg text-gray-900">{{ \Carbon\Carbon::parse($quotation->start_date)->format('F d, Y') }}</p>
                        @else
                            <p class="text-gray-500 italic">Not set</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Project End Date
                        </label>
                        @if($quotation->end_date)
                            <p class="text-lg text-gray-900">{{ \Carbon\Carbon::parse($quotation->end_date)->format('F d, Y') }}</p>
                        @else
                            <p class="text-gray-500 italic">Not set</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quotation Details -->
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-6">Quotation Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Quotation Number
                        </label>
                        <p class="text-lg text-gray-900 font-mono font-semibold">{{ $quotation->quotation_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Total Amount
                        </label>
                        <p class="text-lg text-gray-900 font-semibold">₱{{ number_format($quotation->total_amount, 2) }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Status
                        </label>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$quotation->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($quotation->status) }}
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Description / Notes
                    </label>
                    @if($quotation->description)
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $quotation->description }}</p>
                    @else
                        <p class="text-gray-500 italic">No description provided</p>
                    @endif
                </div>
            </div>

            <!-- Payment History -->
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-6">Payment History</h2>
                @if($quotation->payments()->exists())
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Payment Mode</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($quotation->payments()->orderBy('payment_date', 'desc')->get() as $payment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $payment->payment_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-green-600">₱{{ number_format($payment->amount, 2) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $payment->payment_mode) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-500 font-medium">No payments recorded yet</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-end space-x-4 mt-10 pt-8 border-t border-gray-200">
            <a href="{{ route('quotations.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">Back to List</a>
            <a href="{{ route('quotations.edit', $quotation) }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-md transition duration-200 flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Record Payment</h3>
                <button onclick="document.getElementById('paymentModal').classList.add('hidden')" class="text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <form action="{{ route('quotations.storePayment', $quotation) }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">
                    Payment Amount <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-500 font-medium">₱</span>
                    <input type="number" name="amount" id="amount" step="0.01" min="0" max="{{ $quotation->remaining_amount }}"
                        class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('amount') border-red-500 @enderror"
                        placeholder="0.00" required>
                </div>
                @if($quotation->remaining_amount > 0)
                    <p class="mt-1 text-xs text-gray-500">Maximum: ₱{{ number_format($quotation->remaining_amount, 2) }}</p>
                @else
                    <p class="mt-1 text-xs text-red-600">No remaining amount to pay</p>
                @endif
                @error('amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="payment_date" class="block text-sm font-semibold text-gray-700 mb-2">
                    Payment Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('payment_date') border-red-500 @enderror" required>
                @error('payment_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="payment_mode" class="block text-sm font-semibold text-gray-700 mb-2">
                    Payment Mode <span class="text-red-500">*</span>
                </label>
                <select name="payment_mode" id="payment_mode"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('payment_mode') border-red-500 @enderror" required>
                    <option value="">Select payment mode</option>
                    <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="check" {{ old('payment_mode') == 'check' ? 'selected' : '' }}>Check</option>
                    <option value="credit_card" {{ old('payment_mode') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                    <option value="bank_transfer" {{ old('payment_mode') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="online" {{ old('payment_mode') == 'online' ? 'selected' : '' }}>Online Payment</option>
                    <option value="other" {{ old('payment_mode') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('payment_mode')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                    Notes
                </label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('notes') border-red-500 @enderror"
                    placeholder="Add any payment notes (optional)...">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-3 pt-4">
                <button type="button" onclick="document.getElementById('paymentModal').classList.add('hidden')" 
                    class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">
                    Cancel
                </button>
                <button type="submit" 
                    class="flex-1 px-4 py-3 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg transition duration-200">
                    Record Payment
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
