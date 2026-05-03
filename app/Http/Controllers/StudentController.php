<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Majors;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // 1. Tampilan Daftar Mahasiswa
    public function index()
    {
        $students = Student::with('majors')->get();
        return view('students.index', compact('students'));
    }

    // 2. Tampilan Form Tambah
    public function create()
    {
        $majors = Majors::all(); 
        return view('students.create', compact('majors'));
    }

    // 3. Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'student_id_number' => 'required|unique:students,student_id_number',
            'email' => 'required|email',
            'phone_number' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'majors' => 'required', // Ini mengambil nilai major_id dari form
            'status' => 'required',
        ]);

        Student::create([
            'name' => $request->name,
            'student_id_number' => $request->student_id_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'major_id' => $request->majors, // Pastikan kolom di DB adalah major_id
            'status' => $request->status,
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    // 4. Tampilan Detail
    public function show(string $id)
    {
        $student = Student::with('majors')->findOrFail($id);
        return view('students.show', compact('student'));
    }

    // 5. Tampilan Form Edit
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        $majors = Majors::all();
        return view('students.edit', compact('student', 'majors'));
    }

    // 6. Proses Update
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'student_id_number' => 'required|unique:students,student_id_number,'.$id,
            'majors' => 'required',
        ]);

        $student->update([
            'name' => $request->name,
            'student_id_number' => $request->student_id_number,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'major_id' => $request->majors,
            'status' => $request->status,
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // 7. Proses Hapus
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}