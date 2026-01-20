@extends('layout')

@section('title', 'Student List')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student List</h2>
        <x-action-btn href="{{ route('students.create') }}" type="dark">
            + Add New Student
        </x-action-btn>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->course }}</td>
                        <td>{{ $student->year_level }}</td>
                        <td class="text-end">
                            
                            <x-action-btn href="#" type="info">View</x-action-btn>
                            <x-action-btn href="#" type="warning">Edit</x-action-btn>
                            <x-action-btn href="#" type="danger">Delete</x-action-btn>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            No students found. Click "Add New Student" to create one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection