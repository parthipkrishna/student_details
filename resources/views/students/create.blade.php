@extends('layouts.layout')
@section('content')

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header  text-black">
            <h4 class="mb-0">Create Student</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <script>
                    alert(`Please fix the following errors:\n\n{!! implode("\n", $errors->all()) !!}`);
                </script>
            @endif
            @if (session('error'))
                <script>
                    alert("{{ session('error') }}");
                </script>
            @endif
            <form method="POST" action="{{ route('students.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control">
                </div>
                <h5 class="mt-4 mb-3">Subjects & Marks</h5>
                <div id="subject-area">
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <input type="text" name="subjects[]" class="form-control" placeholder="Subject">
                        </div>
                        <div class="col-md-5">
                            <input type="number" name="marks[]" class="form-control" placeholder="Marks">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-secondary w-100" onclick="addRow()">
                                +
                            </button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Save</button>
            </form>
        </div>
    </div>

</div>
@endsection
