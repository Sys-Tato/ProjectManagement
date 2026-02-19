@extends('layouts.app')

@section('title', 'Edit Quotation')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('quotations.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Quotation #{{ $quotation->quotation_number }}</h1>
                <p class="text-gray-600 text-sm mt-1">Update the quotation details below</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-10">
        <form action="{{ route('quotations.update', $quotation) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-10">

                <!-- Project Information -->
                <div>
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Project Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="project_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Project Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="project_name" id="project_name" value="{{ old('project_name', $quotation->project_name) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200 @error('project_name') border-red-500 @enderror"
                                placeholder="Enter project name" required>
                            @error('project_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Customer Email
                            </label>
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', $quotation->customer_email) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200 @error('customer_email') border-red-500 @enderror"
                                placeholder="customer@example.com">
                            @error('customer_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Project Duration -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Project Start Date
                            </label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $quotation->start_date ? $quotation->start_date->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Project End Date
                            </label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $quotation->end_date ? $quotation->end_date->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>
                </div>

                <!-- Quotation Details -->
                <div>
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Quotation Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label for="quotation_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                Quotation Number
                            </label>
                            <input type="text" name="quotation_number" id="quotation_number" value="{{ $quotation->quotation_number }}"
                                class="w-full px-4 py-3 border border-gray-300 bg-gray-50 rounded-lg text-gray-600 cursor-not-allowed" readonly>
                            <p class="mt-1 text-xs text-gray-500">This cannot be changed</p>
                        </div>

                        <div>
                            <label for="total_amount" class="block text-sm font-semibold text-gray-700 mb-2">
                                Total Amount <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-500 font-medium">₱</span>
                                <input type="number" name="total_amount" id="total_amount" value="{{ old('total_amount', $quotation->total_amount) }}" step="0.01" min="0"
                                    class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200 @error('total_amount') border-red-500 @enderror"
                                    placeholder="0.00" required>
                            </div>
                            @error('total_amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200 @error('status') border-red-500 @enderror">
                                <option value="draft" {{ old('status', $quotation->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="pending" {{ old('status', $quotation->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $quotation->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $quotation->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Description / Notes
                        </label>
                        <textarea name="description" id="description" rows="5"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200 @error('description') border-red-500 @enderror"
                            placeholder="Add any additional notes or description for this quotation...">{{ old('description', $quotation->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 mt-10 pt-8 border-t border-gray-200">
                <a href="{{ route('quotations.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg shadow-md transition duration-200 flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Update Quotation</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
