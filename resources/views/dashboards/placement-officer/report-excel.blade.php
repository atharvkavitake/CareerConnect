<html>
<head><meta charset="UTF-8"></head>
<body>
<table border="1">
    <tr><th colspan="5">CareerConnect Placement Summary</th></tr>
    <tr><td>Total Registered</td><td>{{ $totalRegistered }}</td><td>Eligible</td><td>{{ $eligibleStudents }}</td><td>Placed: {{ $placedStudents }} ({{ $placementPercentage }}%)</td></tr>
    <tr><td>Average Package</td><td>{{ number_format($averagePackage, 2, '.', '') }}</td><td>Highest Package</td><td colspan="2">{{ number_format($highestPackage, 2, '.', '') }}</td></tr>
</table>
<br>
<table border="1">
    <tr><th>Department</th><th>Total</th><th>Eligible</th><th>Placed</th><th>Placement %</th></tr>
    @foreach($departmentStats as $row)
        @php $pct = $row->eligible_count > 0 ? round(($row->placed_count / $row->eligible_count) * 100, 1) : 0; @endphp
        <tr>
            <td>{{ $row->department_name }}</td>
            <td>{{ $row->total_students }}</td>
            <td>{{ $row->eligible_count }}</td>
            <td>{{ $row->placed_count }}</td>
            <td>{{ $pct }}%</td>
        </tr>
    @endforeach
</table>
<br>
<table border="1">
    <tr><th>Company</th><th>Jobs</th><th>Applications</th><th>Offers</th><th>Accepted</th><th>Highest Package</th></tr>
    @foreach($companyStats as $comp)
        <tr>
            <td>{{ $comp->name }}</td>
            <td>{{ $comp->jobs_count }}</td>
            <td>{{ $comp->applications_count }}</td>
            <td>{{ $comp->total_offers_count }}</td>
            <td>{{ $comp->accepted_offers_count }}</td>
            <td>{{ number_format((float)($comp->max_package ?? 0), 2, '.', '') }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
