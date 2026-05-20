@extends('layouts.app')

@section('title', 'Dropout Analysis')

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; gap: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; overflow-x: auto;">
            <a href="#" style="text-decoration: none; color: var(--primary); font-weight: 600; border-bottom: 2px solid var(--primary); padding-bottom: 15px; margin-bottom: -16px;">School Wise</a>
            <a href="#" style="text-decoration: none; color: var(--gray); font-weight: 500;">Area Wise</a>
            <a href="#" style="text-decoration: none; color: var(--gray); font-weight: 500;">Gender Wise</a>
            <a href="#" style="text-decoration: none; color: var(--gray); font-weight: 500;">Caste Wise</a>
            <a href="#" style="text-decoration: none; color: var(--gray); font-weight: 500;">Age / Standard Wise</a>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div class="card-header">School Wise Dropout Rate</div>
            <div style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="analysisSchoolWiseChart"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Top 5 Schools With Highest Dropout</div>
            <table style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th>School Name</th>
                        <th>Dropout Rate (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>School B</td>
                        <td style="font-weight: 600; color: #dc2626;">38%</td>
                    </tr>
                    <tr>
                        <td>School D</td>
                        <td style="font-weight: 600; color: #dc2626;">35%</td>
                    </tr>
                    <tr>
                        <td>School A</td>
                        <td style="font-weight: 600; color: #f59e0b;">24%</td>
                    </tr>
                    <tr>
                        <td>School C</td>
                        <td style="font-weight: 600; color: #f59e0b;">20%</td>
                    </tr>
                    <tr>
                        <td>School E</td>
                        <td style="font-weight: 600; color: #16a34a;">10%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('analysisSchoolWiseChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['School A', 'School B', 'School C', 'School D', 'School E'],
            datasets: [{
                label: 'Dropout Rate (%)',
                data: [24, 38, 20, 35, 10],
                backgroundColor: ['#a855f7', '#a855f7', '#a855f7', '#a855f7', '#a855f7'],
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, max: 50 } },
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection
