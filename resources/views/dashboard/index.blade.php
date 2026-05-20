@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Statistics -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #e0f2fe; color: #0284c7;">🏫</div>
            <div class="stat-info">
                <span class="stat-value">{{ number_format($totalSchools) }}</span>
                <span class="stat-label">Total Schools</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #dcfce7; color: #16a34a;">👥</div>
            <div class="stat-info">
                <span class="stat-value">{{ number_format($totalStudents) }}</span>
                <span class="stat-label">Total Students</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #fee2e2; color: #dc2626;">📉</div>
            <div class="stat-info">
                <span class="stat-value">{{ number_format($dropouts) }}</span>
                <span class="stat-label">Dropout Students</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #f3e8ff; color: #9333ea;">📍</div>
            <div class="stat-info">
                <span class="stat-value">{{ number_format($criticalAreas) }}</span>
                <span class="stat-label">Critical Areas</span>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-2" style="margin-bottom: 24px;">
        <div class="card">
            <div class="card-header">School Wise Dropout Rate</div>
            <div style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="schoolWiseChart"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Gender Wise Dropout</div>
            <div style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="genderWiseChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-2">
        <div class="card">
            <div class="card-header">Age Wise Dropout Trend</div>
            <div style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="ageWiseChart"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Top Reasons for Dropout</div>
            <div style="padding: 20px 0;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="font-size:20px;">₹</span>
                        <span>Poverty</span>
                    </div>
                    <span style="font-weight:600;">35%</span>
                </div>
                <div style="width: 100%; background-color: #e2e8f0; height: 8px; border-radius: 4px; margin-bottom: 20px;">
                    <div style="width: 35%; background-color: #3b82f6; height: 100%; border-radius: 4px;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="font-size:20px;">🚶</span>
                        <span>Distance from School</span>
                    </div>
                    <span style="font-weight:600;">25%</span>
                </div>
                <div style="width: 100%; background-color: #e2e8f0; height: 8px; border-radius: 4px; margin-bottom: 20px;">
                    <div style="width: 25%; background-color: #f59e0b; height: 100%; border-radius: 4px;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="font-size:20px;">👨‍👩‍👧</span>
                        <span>Family Pressure</span>
                    </div>
                    <span style="font-weight:600;">20%</span>
                </div>
                <div style="width: 100%; background-color: #e2e8f0; height: 8px; border-radius: 4px; margin-bottom: 20px;">
                    <div style="width: 20%; background-color: #ef4444; height: 100%; border-radius: 4px;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // School Wise Bar Chart
    const schoolCtx = document.getElementById('schoolWiseChart').getContext('2d');
    new Chart(schoolCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($schoolWiseData['labels']) !!},
            datasets: [{
                label: 'Dropout %',
                data: {!! json_encode($schoolWiseData['data']) !!},
                backgroundColor: '#3b82f6',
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

    // Gender Wise Pie Chart
    const genderCtx = document.getElementById('genderWiseChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($genderWiseData['labels']) !!},
            datasets: [{
                data: {!! json_encode($genderWiseData['data']) !!},
                backgroundColor: ['#3b82f6', '#ec4899'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { position: 'right' } }
        }
    });

    // Age Wise Line Chart
    const ageCtx = document.getElementById('ageWiseChart').getContext('2d');
    new Chart(ageCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($ageWiseData['labels']) !!},
            datasets: [{
                label: 'Dropout Count',
                data: {!! json_encode($ageWiseData['data']) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } },
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection
