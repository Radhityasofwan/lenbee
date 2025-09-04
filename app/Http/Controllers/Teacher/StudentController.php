<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar semua siswa yang terdaftar di tenant guru.
     */
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $query = User::where('tenant_id', $tenantId)->where('role', 'student');

        // Fitur pencarian sederhana
        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $students = $query->orderBy('name')->paginate(20);

        return view('teacher.students.index', compact('students'));
    }

    /**
     * Menampilkan detail seorang siswa beserta data akademiknya.
     */
    public function show(User $student)
    {
        // Pastikan siswa berada di tenant yang sama dengan guru dan perannya adalah siswa
        if ($student->tenant_id !== Auth::user()->tenant_id || !$student->isStudent()) {
            abort(404);
        }

        // Eager load data yang relevan untuk ditampilkan di view
        $student->load([
            'assignmentSubmissions' => function ($query) {
                // Ambil 5 submission terbaru, beserta relasi assignment-nya
                $query->with('assignment:id,title')->latest('submitted_at')->limit(5);
            },
            'scores' => function ($query) {
                // Ambil semua skor beserta relasi program-nya
                $query->with('program:id,title');
            },
        ]);

        // Mengambil daftar program unik yang pernah diikuti siswa (berdasarkan skor yang ada)
        $enrolledPrograms = $student->scores->pluck('program')->unique()->whereNotNull();

        return view('teacher.students.show', compact('student', 'enrolledPrograms'));
    }
}
