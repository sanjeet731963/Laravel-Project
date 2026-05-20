@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span>Student List</span>
            <div style="display: flex; gap: 10px;">
                <input type="text" placeholder="Search students..." style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; width: 250px;">
                <button class="btn btn-primary">+ Add Student</button>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Standard</th>
                        <th>School</th>
                        <th>Dropout Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->gender }}</td>
                            <td>{{ $student->age }}</td>
                            <td>{{ $student->standard }}</td>
                            <td>{{ $student->school->name }}</td>
                            <td>
                                @if($student->dropout_status == 'Active')
                                    <span class="badge badge-active">Active</span>
                                @else
                                    <span class="badge badge-dropped">Dropped Out</span>
                                @endif
                            </td>
                            <td>
                                <button style="background:none; border:none; color: #64748b; cursor:pointer; margin-right:5px;">✏️</button>
                                <button style="background:none; border:none; color: #ef4444; cursor:pointer;">🗑️</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Simple Pagination styling mock -->
        <div style="margin-top: 20px; display: flex; justify-content: center; gap: 5px;">
            {{ $students->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
