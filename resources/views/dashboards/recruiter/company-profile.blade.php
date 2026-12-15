@extends('layouts.app')

@section('title', 'Company Profile')
@section('page-title', 'Recruiter & Company Profile')

@section('content')
<div class="space-y-6">
    @if($company)
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if($company->logo_path)
                    <img src="{{ route('companies.logo', $company) }}" alt="Company Logo" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                @endif
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase">Company Verification Status</p>
                    <div class="mt-1 flex items-center gap-2">
                        <x-status-badge :status="$company->verification_status" />
                        @if($company->is_suspended)
                            <x-status-badge status="suspended" />
                        @endif
                    </div>
                    @if($company->verification_remarks)
                        <p class="text-xs text-slate-600 mt-1"><strong>Remarks:</strong> {{ $company->verification_remarks }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('recruiter.company.update') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Recruiter Contact Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Recruiter Name *</label>
                    <input type="text" name="recruiter_name" value="{{ old('recruiter_name', $user->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Account Email</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Contact Number</label>
                    <input type="text" name="recruiter_phone" value="{{ old('recruiter_phone', $user->phone) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Company Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Company Name *</label>
                    <input type="text" name="name" value="{{ old('name', $company?->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Official Company Email *</label>
                    <input type="email" name="email" value="{{ old('email', $company?->email) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Company Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $company?->phone) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Website</label>
                    <input type="url" name="website" value="{{ old('website', $company?->website) }}" placeholder="https://example.com"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Industry</label>
                    <input type="text" name="industry" value="{{ old('industry', $company?->industry) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Company Size</label>
                    <select name="company_size" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        <option value="">Select size</option>
                        @foreach(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'] as $size)
                            <option value="{{ $size }}" @selected(old('company_size', $company?->company_size) === $size)>{{ $size }} Employees</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Company Logo (JPG, PNG, WEBP max 2MB)</label>
                    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $company?->description) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Address</label>
                    <input type="text" name="address" value="{{ old('address', $company?->address) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $company?->city) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $company?->state) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Country</label>
                    <input type="text" name="country" value="{{ old('country', $company?->country) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $company?->pincode) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                Save Company Profile
            </button>
        </div>
    </form>
</div>
@endsection
