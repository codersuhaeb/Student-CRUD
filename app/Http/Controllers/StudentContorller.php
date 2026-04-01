<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentContorller extends Controller
{
    public function index()
    {
        $sutdents = Student::all();
        return view('component.dashbord', ['students' => $sutdents]);
    }
    public function create()
    {
        return view('component.create');
    }
    public function createStudent(Request $request)
    {
        Student::createStudent($request);
        return redirect('/')->with('message', 'Student created successfully');
    }
    public function edit($id)
    {
        $student = Student::find($id);
        return view('component.edit', ['student' => $student]);
    }
    public function updateStudent(Request $request, $id)
    {
        Student::updateStudent($request, $id);
        return redirect('/')->with('message', 'Student updated successfully');
    }
    public function deleteStudent($id)
    {
        Student::deleteStudent($id);
        return redirect('/')->with('message', 'Student deleted successfully');
    }


    public function problemSovle()
    {
        return view('component.ProblemSovle');
    }
}