@extends('layouts.layout')
@section('content')

 <div class="container mt-5">
    <div class="card shadow">
         <div class="card-header ">
            <h4 class="mb-0">Edit Student</h4>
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
              <form method="POST" action="{{ route('students.update', $student->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                </div>
                <h5 class="mt-4 mb-3">Subjects & Marks</h5>
                <div id="subject-area">

                    @foreach($student->marks as $mark)
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <input type="text" name="subjects[]" class="form-control" value="{{ $mark->subject }}" required>
                        </div>
                         <div class="col-md-5">
                            <input type="number" name="marks[]" class="form-control" value="{{ $mark->marks }}" required>
                        </div>
                          <div class="col-md-2">
                            <button type="button"
                                    class="btn btn-danger w-100"
                                    onclick="this.closest('.row').remove()">
                                X
                            </button>
                         </div>
                    </div>
                 @endforeach
               </div>
                    <button type="button" class="btn btn-success" onclick="addRow()">+ Add More</button>
                <br><br>
                    <button type="submit" class="btn btn-secondary">Update</button>
            </form>
        </div>
    </div>

</div>

 @endsection
