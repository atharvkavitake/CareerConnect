<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->role?->slug === 'recruiter', 403);

        $user = auth()->user();
        $company = $user->company;

        return view('dashboards.recruiter.company-profile', compact('company', 'user'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->role?->slug === 'recruiter', 403);

        $user = auth()->user();
        $company = $user->company;

        $validated = $request->validate([
            'recruiter_name' => ['required', 'string', 'max:255'],
            'recruiter_phone' => ['nullable', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('companies', 'email')->ignore($company?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'company_size' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:3000'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:15'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update([
            'name' => $validated['recruiter_name'],
            'phone' => $validated['recruiter_phone'] ?? $user->phone,
        ]);

        unset($validated['recruiter_name'], $validated['recruiter_phone'], $validated['logo']);

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('company-logos', 'local');
            if ($company?->logo_path) {
                Storage::disk('local')->delete($company->logo_path);
            }
            $validated['logo_path'] = $newLogo;
        }

        if ($company) {
            $company->update($validated);
        } else {
            $validated['verification_status'] = 'pending';
            $company = Company::create($validated);
            $user->company()->associate($company);
            $user->save();
        }

        return redirect()
            ->route('recruiter.company.edit')
            ->with('success', 'Company and recruiter profile saved successfully!');
    }

    public function logo(Company $company)
    {
        abort_unless(
            $company->logo_path && Storage::disk('local')->exists($company->logo_path),
            404
        );

        $headers = str_ends_with(strtolower($company->logo_path), '.svg')
            ? ['Content-Type' => 'image/svg+xml']
            : [];

        return Storage::disk('local')->response($company->logo_path, null, $headers);
    }
}
