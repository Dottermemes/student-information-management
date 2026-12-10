<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\School;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $students = Student::with('school')->orderBy('created_at', 'desc')->paginate(10);
        return view('student.index', ["students" => $students]);
    }
    public function display(Student $students){
        $students->load('school');
        return view('student.display', ["students"=> $students]);
    }
    public function create(){
        $schools = School::all();
        return view('student.create', ["school" => $schools]);
    }
    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|integer|min:0|max:100',
            'info' => 'required|string|min:20|max:255',
            'school_id' => 'required|exists:schools,id',
        ]);

        Student::create($validated);
        return redirect()->route('student.index')->with('success', 'Student Created!');
    }
    public function destroy(Student $students){
        $students->delete();

        return redirect()->route('student.index')->with('success', 'Student Deleted!');
    }
}
