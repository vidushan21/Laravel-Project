<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\student;
use App\models\user;
use Illuminate\Support\Facades\Hash;

class studentController extends Controller
{
    public function student()
    {
        return view('student');
    }


    public function addstudents()
    {
        return view('addstudents');
    }

    public function StoreStudentDetails(Request $request)
    {
        $data = new student;

        $data->studentName = $request->studentName;
        $data->NIC = $request->NIC;
        $data->age = $request->age;
        $data->DOB = $request->DOB;
        $data->address = $request->address;
        $data->phone = $request->phone;
        $data->email = $request->email;

        $data->save();


        $user = new User;
        $user->name = $request->studentName;
        $user->email = $request->email;
        $user->password = Hash::make("password");
        $user->save();

        return redirect()->back();
    }


    function manageStudents(){

        $data = student::all();
        //dd($data);
        return view('manage_studnets')->with('data' , $data);


    }

    function delete_students($id){
        $data = student::find($id);
        $data->delete();
        return redirect()->back()->with('delete',"student has been successfully deleted.");


    }
    public function index()
    {
        $data = Student::all();
        return view('manage_studnets', compact('data'));
    }

    public function edit($id)
    {
        $student = Student::find($id);
        return view('edit_student', compact('student'));
    }
    
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        $student->studentName = $request->studentName;
        $student->email = $request->email;
        $student->NIC = $request->NIC;
        $student->address = $request->address;
        $student->save();

        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }
    public function destroy($id)
    {
        $student = Student::find($id);
        $student->delete();

        return redirect()->route('students.index')->with('delete', 'Student deleted successfully');
    }
}
    

