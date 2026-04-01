<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    private static $student;
    static public function createStudent($request)
    {
        self::$student = new Student();
        self::$student->name = $request->name;
        self::$student->email = $request->email;
        self::$student->phone = $request->phone;
        self::$student->department = $request->department;
        self::$student->save();
    }
    static public function updateStudent($request, $id)
    {
        self::$student = Student::find($id);
        self::$student->name = $request->name;
        self::$student->email = $request->email;
        self::$student->phone = $request->phone;
        self::$student->department = $request->department;
        self::$student->save();
    }
    static public function deleteStudent($id)
    {
        self::$student = Student::find($id);
        self::$student->delete();
    }
    protected $fillable = [
        'name',
        'email',
        'phone',
        'department'
    ];
}