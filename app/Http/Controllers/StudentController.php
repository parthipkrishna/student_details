<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class StudentController extends Controller
{
    
    public function index()
    {
        $students = Student::with('marks')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'subjects.*' => 'required',
            'marks.*' => 'required|numeric'
        ]);

        try {
            DB::beginTransaction();

            Log::info('Creating new student', [
                'name' => $request->name,
                'subjects' => $request->subjects,
                'marks' => $request->marks
            ]);

            $student = Student::create([
                'name' => $request->name
            ]);

            foreach ($request->subjects as $i => $subject) {
                Mark::create([
                    'student_id' => $student->id,
                    'subject' => $subject,
                    'marks' => $request->marks[$i]
                ]);
            }

            DB::commit();

            Log::info('Student created successfully', [
                'student_id' => $student->id
            ]);

            return redirect()
                ->route('students.index')
                ->with('success', 'Student added successfully!');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error while creating student', [
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong! Try again.')
                ->withInput();
        }
    }
     public function edit($id)
    {
        $student = Student::with('marks')->findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required',
            'subjects.*' => 'required',
            'marks.*'    => 'required|numeric'
        ]);

        try {
            DB::beginTransaction();

            Log::info('Updating student.', [
                'student_id' => $id,
                'name'       => $request->name,
                'subjects'   => $request->subjects,
                'marks'      => $request->marks
            ]);

            $student = Student::findOrFail($id);
            $student->update([
                'name' => $request->name
            ]);

            Log::info('Student basic info updated', [
                'student_id' => $student->id
            ]);

            Mark::where('student_id', $id)->delete();
            Log::info('Old marks deleted', [
                'student_id' => $id
            ]);

            foreach ($request->subjects as $i => $subject) {
                Mark::create([
                    'student_id' => $id,
                    'subject'    => $subject,
                    'marks'      => $request->marks[$i]
                ]);
            }

            Log::info('New marks added', [
                'student_id' => $id
            ]);

            DB::commit();

            Log::info('Student updated successfully!', [
                'student_id' => $id
            ]);

            return redirect()
                ->route('students.index')
                ->with('success', 'Student updated successfully!');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error updating student', [
                'student_id'    => $id,
                'error_message' => $e->getMessage(),
                'trace'         => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Update failed! Please try again.')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('students.index')->with('success', 'Deleted!');
    }
}
