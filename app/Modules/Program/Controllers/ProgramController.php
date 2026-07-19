<?php

namespace App\Modules\Program\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Modules\Program\Requests\StoreProgramRequest;
use App\Modules\Program\Requests\UpdateProgramRequest;
use App\Modules\Program\Services\ProgramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function __construct(
        private ProgramService $programService
    ) {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    /**
     * Display a listing of programs.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Program::class);

        $programs = $this->programService->getPaginatedPrograms($request);

        return view('programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new program.
     */
    public function create(): View
    {
        $this->authorize('create', Program::class);

        return view('programs.create');
    }

    /**
     * Store a newly created program.
     */
    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', Program::class);

        $program = $this->programService->createProgram($request->validated());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', 'Program berhasil dibuat.');
    }

    /**
     * Display the specified program.
     */
    public function show(Program $program): View
    {
        $this->authorize('view', $program);

        $program = $this->programService->getProgramWithDetails($program);

        return view('programs.show', compact('program'));
    }

    /**
     * Show the form for editing the program.
     */
    public function edit(Program $program): View
    {
        $this->authorize('update', $program);

        return view('programs.edit', compact('program'));
    }

    /**
     * Update the specified program.
     */
    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $this->authorize('update', $program);

        $this->programService->updateProgram($program, $request->validated());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * Remove the specified program.
     */
    public function destroy(Program $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        $this->programService->deleteProgram($program);

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    /**
     * Display program statistics.
     */
    public function statistics(Program $program): View
    {
        $this->authorize('viewStatistics', $program);

        $statistics = $this->programService->getProgramStatistics($program);

        return view('programs.statistics', compact('program', 'statistics'));
    }

    /**
     * Display enrolled students.
     */
    public function students(Program $program): View
    {
        $this->authorize('viewStudents', $program);

        $students = $this->programService->getEnrolledStudents($program);

        return view('programs.students', compact('program', 'students'));
    }

    /**
     * Enroll student in program.
     */
    public function enroll(Request $request, Program $program): RedirectResponse
    {
        $this->authorize('enroll', $program);

        $this->programService->enrollStudent($program, auth()->user());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', 'Berhasil mendaftar ke program.');
    }

    /**
     * Unenroll student from program.
     */
    public function unenroll(Request $request, Program $program): RedirectResponse
    {
        $this->authorize('enroll', $program);

        $this->programService->unenrollStudent($program, auth()->user());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', 'Berhasil keluar dari program.');
    }
}

