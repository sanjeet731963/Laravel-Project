@extends('layouts.app')

@section('title', 'Interventions')

@section('content')
    <div class="card">
        <div class="card-header">Intervention Analysis</div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Problem Area</th>
                        <th>Observation</th>
                        <th>Suggested Intervention</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($interventions as $intervention)
                        <tr>
                            <td style="color: #0f172a; font-weight: 500;">{{ $intervention->problem_area }}</td>
                            <td style="color: #64748b;">{{ $intervention->observation }}</td>
                            <td>{{ $intervention->suggested_intervention }}</td>
                            <td>
                                <button class="btn btn-primary" style="font-size: 0.8rem; padding: 6px 12px;">View</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
