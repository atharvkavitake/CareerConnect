<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Placement Report | CareerConnect</title>
    <x-theme-boot />
    @vite(['resources/css/dashboard.css'])
</head>
<body class="bg-white text-slate-900 p-8 max-w-5xl mx-auto">
    <div class="flex items-center justify-between border-b border-slate-300 pb-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold">CareerConnect &mdash; Campus Placement Report</h1>
            <p class="text-xs text-slate-500">Generated on {{ now()->format('d M Y, h:i A') }}</p>
        </div>
        <button onclick="window.print()" class="no-print px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">
            Print / Save as PDF
        </button>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-8 text-sm">
        <div class="border border-slate-200 rounded-lg p-3">
            <p class="text-xs text-slate-500">Registered Students</p>
            <p class="text-xl font-bold">{{ $totalRegistered }}</p>
        </div>
        <div class="border border-slate-200 rounded-lg p-3">
            <p class="text-xs text-slate-500">Placed / Eligible</p>
            <p class="text-xl font-bold">{{ $placedStudents }} / {{ $eligibleStudents }}</p>
        </div>
        <div class="border border-slate-200 rounded-lg p-3">
            <p class="text-xs text-slate-500">Placement %</p>
            <p class="text-xl font-bold">{{ $placementPercentage }}%</p>
        </div>
        <div class="border border-slate-200 rounded-lg p-3">
            <p class="text-xs text-slate-500">Highest / Avg Package</p>
            <p class="text-base font-bold">&#8377;{{ number_format($highestPackage) }} / &#8377;{{ number_format($averagePackage) }}</p>
        </div>
    </div>

    <h2 class="text-base font-bold mb-2">Department-Wise Breakdown</h2>
    <table class="w-full text-left text-xs border border-slate-300 mb-6">
        <thead class="bg-slate-100">
            <tr>
                <th class="p-2 border">Department</th>
                <th class="p-2 border">Total</th>
                <th class="p-2 border">Eligible</th>
                <th class="p-2 border">Placed</th>
                <th class="p-2 border">Placement %</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departmentStats as $row)
                @php $pct = $row->eligible_count > 0 ? round(($row->placed_count / $row->eligible_count) * 100, 1) : 0; @endphp
                <tr>
                    <td class="p-2 border">{{ $row->department_name }}</td>
                    <td class="p-2 border">{{ $row->total_students }}</td>
                    <td class="p-2 border">{{ $row->eligible_count }}</td>
                    <td class="p-2 border">{{ $row->placed_count }}</td>
                    <td class="p-2 border">{{ $pct }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="text-base font-bold mb-2">Company-Wise Breakdown</h2>
    <table class="w-full text-left text-xs border border-slate-300">
        <thead class="bg-slate-100">
            <tr>
                <th class="p-2 border">Company</th>
                <th class="p-2 border">Jobs</th>
                <th class="p-2 border">Applications</th>
                <th class="p-2 border">Offers</th>
                <th class="p-2 border">Accepted</th>
                <th class="p-2 border">Highest Package</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companyStats as $comp)
                <tr>
                    <td class="p-2 border">{{ $comp->name }}</td>
                    <td class="p-2 border">{{ $comp->jobs_count }}</td>
                    <td class="p-2 border">{{ $comp->applications_count }}</td>
                    <td class="p-2 border">{{ $comp->total_offers_count }}</td>
                    <td class="p-2 border">{{ $comp->accepted_offers_count }}</td>
                    <td class="p-2 border">&#8377;{{ number_format((float)($comp->max_package ?? 0), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
