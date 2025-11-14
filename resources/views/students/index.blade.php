@extends('layouts.layout')
@section('content')

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-black">Student List  with their marks</h2>
        <a href="{{ route('students.create') }}" class="btn btn-secondary">
             Add Student
        </a>
    </div>
     <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th width="150">Action</th>
                    </tr>
                    </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->name }}</td>

                            <td>
                                @forelse($student->marks as $mark)
                                    {{ $mark->subject }}<br>
                                @empty
                                    <span class="text-muted">No subjects</span>
                                @endforelse
                            </td>

                            <td>
                                @forelse($student->marks as $mark)
                                    {{ $mark->marks }}<br>
                                @empty
                                    <span class="text-muted">--</span>
                                @endforelse
                            </td>

                            <td>
                                <a href="{{ route('students.edit', $student->id) }}" class="mx-2">Edit</a>

                                <a href="{{ route('students.destroy', $student->id) }}"
                                onclick="event.preventDefault(); document.getElementById('delete-form-{{ $student->id }}').submit();">
                                    Delete
                                </a>

                                <form id="delete-form-{{ $student->id }}" action="{{ route('students.destroy', $student->id) }}"
                                    method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No students available</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection