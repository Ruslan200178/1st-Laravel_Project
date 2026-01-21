<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

     //add a new student
public function addStudent(Request $request)
{
    Student::create($request->all());

    return redirect('show-student')->with('success', 'Student added successfully');
}



    //View all students
public function index()
    {
        $students = Student::all();
        return view('show_student', compact('students'));
    }

//edit student
public function edit($id)
{
    $student = Student::find($id);
    return view('edit_student', compact('student'));
}


    //update edited student
 public function update(Request $request, $id)
{
    $student = Student::find($id);
    $student->update($request->all());
    return redirect()->route('show_student');
}



//delete student
public function destroy($id)
{
    Student::destroy($id);
    return redirect()->route('show_student');
}


}