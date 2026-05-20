@extends('layouts.app')

@section('title', 'Schools')

@section('content')
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span>Schools List</span>
            <button class="btn btn-primary">+ Add School</button>
        </div>
        
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>School Name</th>
                        <th>Area</th>
                        <th>Category</th>
                        <th>Total Students</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schools as $school)
                        <tr>
                            <td>{{ $school->id }}</td>
                            <td>{{ $school->name }}</td>
                            <td>{{ $school->area }}</td>
                            <td>{{ $school->category }}</td>
                            <td>{{ $school->students->count() }}</td>
                            <td>
                                <button class="btn btn-primary" style="font-size: 0.8rem; padding: 6px 12px;">View Details</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
