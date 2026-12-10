<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Rules\ValidStudentName;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return view('students', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => ['required', 'min:3', 'max:30', new ValidStudentName],
                'email' => 'required|email|unique:students,email',
            ],
            [
                'name.required' => 'Please enter the student name.',
                'name.min' => 'Name must contain at least 3 characters.',
                'name.max' => 'Name cannot exceed 30 characters.',
                'email.required' => 'Please enter the student email.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email is already registered.',
            ]
        );

        Student::create($request->all());

        return redirect('/students');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect('/students');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('edit-student', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age
        ]);

        return redirect('/students');
    }
}
