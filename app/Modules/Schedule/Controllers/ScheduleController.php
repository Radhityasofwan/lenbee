<?php

namespace App\Modules\Schedule\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Program;
use App\Modules\Schedule\Requests\StoreScheduleRequest;
use App\Modules\Schedule\Requests\UpdateScheduleRequest;
use App\Modules\Schedule\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        private ScheduleService $scheduleService
    ) {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    /**
     * Display a listing of schedules.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);

        $schedules = $this->scheduleService->getPaginatedSchedules($request);

        return view('schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new schedule.
     */
    public function create(): View
    {
        $this->authorize('create', Schedule::class);

        $programs = $this->scheduleService->getAvailablePrograms();
        $students = $this->scheduleService->getAvailableStudents();

        return view('schedules.create', compact('programs', 'students'));
    }

    /**
     * Store a newly created schedule.
     */
    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $this->authorize('create', Schedule::class);

        $schedule = $this->scheduleService->createSchedule($request->validated());

        return redirect()
            ->route('schedules.show', $schedule)
            ->with('success', 'Jadwal berhasil dibuat.');
    }

    /**
     * Display the specified schedule.
     */
    public function show(Schedule $schedule): View
    {
        $this->authorize('view', $schedule);

        $schedule = $this->scheduleService->getScheduleWithDetails($schedule);

        return view('schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the schedule.
     */
    public function edit(Schedule $schedule): View
    {
        $this->authorize('update', $schedule);

        $programs = $this->scheduleService->getAvailablePrograms();
        $students = $this->scheduleService->getAvailableStudents();

        return view('schedules.edit', compact('schedule', 'programs', 'students'));
    }

    /**
     * Update the specified schedule.
     */
    public function update(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $this->scheduleService->updateSchedule($schedule, $request->validated());

        return redirect()
            ->route('schedules.show', $schedule)
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified schedule.
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);

        $this->scheduleService->deleteSchedule($schedule);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Join a schedule session.
     */
    public function join(Schedule $schedule): RedirectResponse
    {
        $this->authorize('join', $schedule);

        $result = $this->scheduleService->joinSchedule($schedule, auth()->user());

        if ($result['success']) {
            return redirect($result['redirect_url'] ?? route('schedules.show', $schedule))
                ->with('success', $result['message']);
        }

        return redirect()
            ->route('schedules.show', $schedule)
            ->with('error', $result['message']);
    }

    /**
     * Book a private session.
     */
    public function book(Schedule $schedule): RedirectResponse
    {
        $this->authorize('bookPrivateSession', $schedule);

        $this->scheduleService->bookPrivateSession($schedule, auth()->user());

        return redirect()
            ->route('schedules.show', $schedule)
            ->with('success', 'Sesi privat berhasil dibooking.');
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Schedule $schedule): RedirectResponse
    {
        $this->authorize('cancelBooking', $schedule);

        $this->scheduleService->cancelBooking($schedule);

        return redirect()
            ->route('schedules.show', $schedule)
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Display attendance for a schedule.
     */
    public function attendance(Schedule $schedule): View
    {
        $this->authorize('viewAttendance', $schedule);

        $attendances = $this->scheduleService->getScheduleAttendances($schedule);

        return view('schedules.attendance', compact('schedule', 'attendances'));
    }

    /**
     * Record attendance.
     */
    public function recordAttendance(Request $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('recordAttendance', $schedule);

        $request->validate([
            'attendances' => ['required', 'array'],
            'attendances.*.student_id' => ['required', 'exists:users,id'],
            'attendances.*.status' => ['required', 'in:present,absent,late'],
        ]);

        $this->scheduleService->recordAttendances($schedule, $request->attendances);

        return redirect()
            ->route('schedules.attendance', $schedule)
            ->with('success', 'Absensi berhasil dicatat.');
    }

    /**
     * Display calendar view.
     */
    public function calendar(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);

        $schedules = $this->scheduleService->getCalendarSchedules($request);

        return view('schedules.calendar', compact('schedules'));
    }

    /**
     * Get calendar events (AJAX).
     */
    public function calendarEvents(Request $request)
    {
        $this->authorize('viewAny', Schedule::class);

        return response()->json($this->scheduleService->getCalendarEvents($request));
    }

    /**
     * Export schedule data.
     */
    public function export(Request $request)
    {
        $this->authorize('export', Schedule::class);

        return $this->scheduleService->exportScheduleData($request);
    }
}

