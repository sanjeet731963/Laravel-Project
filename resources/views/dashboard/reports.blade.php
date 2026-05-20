@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="grid grid-4" style="margin-bottom: 24px;">
        <div class="card" style="text-align: center; padding: 30px 20px;">
            <div style="font-size: 32px; margin-bottom: 15px; color: #3b82f6;">📄</div>
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">School Wise Report</h3>
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 20px;">Detailed report of each school</p>
            <button class="btn btn-primary" style="width: 100%; justify-content: center;">Generate Report</button>
        </div>
        <div class="card" style="text-align: center; padding: 30px 20px;">
            <div style="font-size: 32px; margin-bottom: 15px; color: #10b981;">🌍</div>
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">Area Wise Report</h3>
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 20px;">Rural / Urban / District</p>
            <button class="btn btn-success" style="width: 100%; justify-content: center;">Generate Report</button>
        </div>
        <div class="card" style="text-align: center; padding: 30px 20px;">
            <div style="font-size: 32px; margin-bottom: 15px; color: #8b5cf6;">🚻</div>
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">Gender Wise Report</h3>
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 20px;">Male vs Female dropout</p>
            <button class="btn" style="background-color: #8b5cf6; color: white; width: 100%; justify-content: center;">Generate Report</button>
        </div>
        <div class="card" style="text-align: center; padding: 30px 20px;">
            <div style="font-size: 32px; margin-bottom: 15px; color: #f59e0b;">👥</div>
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">Caste Wise Report</h3>
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 20px;">Category-wise dropout analysis</p>
            <button class="btn btn-warning" style="width: 100%; justify-content: center;">Generate Report</button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Recent Generated Reports</div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Report Name</th>
                        <th>Type</th>
                        <th>Generated On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>School Wise Report</td>
                        <td>School</td>
                        <td>01 May 2026</td>
                        <td><a href="#" style="color: var(--primary-light); text-decoration: none; font-weight: 500;">Download</a></td>
                    </tr>
                    <tr>
                        <td>Area Wise Report</td>
                        <td>Area</td>
                        <td>30 Apr 2026</td>
                        <td><a href="#" style="color: var(--primary-light); text-decoration: none; font-weight: 500;">Download</a></td>
                    </tr>
                    <tr>
                        <td>Gender Wise Report</td>
                        <td>Gender</td>
                        <td>29 Apr 2026</td>
                        <td><a href="#" style="color: var(--primary-light); text-decoration: none; font-weight: 500;">Download</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
