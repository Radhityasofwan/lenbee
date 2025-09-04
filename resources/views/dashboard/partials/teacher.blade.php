<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- My Programs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Program Saya</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['my_programs'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Total Students -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Siswa</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['total_students'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Pending Assignments -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tugas Belum Dinilai</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['pending_assignments'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Upcoming Schedules -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Jadwal Hari Ini</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['today_schedules'] ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Content -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('programs.create') }}" 
               class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                <div class="p-2 bg-blue-100 group-hover:bg-blue-200 rounded-lg mr-3">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Buat Program Baru</span>
            </a>

            <a href="{{ route('schedules.create') }}" 
               class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                <div class="p-2 bg-green-100 group-hover:bg-green-200 rounded-lg mr-3">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Jadwalkan Sesi</span>
            </a>

            <a href="{{ route('certificates.create') }}" 
               class="flex items-center p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors group">
                <div class="p-2 bg-yellow-100 group-hover:bg-yellow-200 rounded-lg mr-3">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Buat Sertifikat</span>
            </a>

            <a href="{{ route('schedules.calendar') }}" 
               class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
                <div class="p-2 bg-purple-100 group-hover:bg-purple-200 rounded-lg mr-3">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Lihat Kalender</span>
            </a>
        </div>
    </div>

    <!-- My Programs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Program Saya</h3>
            <a href="{{ route('programs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium">
                Lihat Semua
            </a>
        </div>
        
        <div class="space-y-3">
            @forelse($myPrograms ?? [] as $program)
                <div class="border border-gray-200 rounded-lg p-3 hover:border-indigo-300 transition-colors">
                    <h4 class="font-medium text-gray-900 text-sm mb-1">{{ $program->title }}</h4>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $program->students_count ?? 0 }} siswa</span>
                        <span>{{ $program->difficulty_display_name }}</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Belum ada program</p>
            @endforelse
        </div>
    </div>

    <!-- Pending Grading -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Perlu Dinilai</h3>
        <div class="space-y-3">
            @forelse($pendingGrading ?? [] as $submission)
                <div class="border-l-4 border-yellow-500 pl-3">
                    <h4 class="text-sm font-medium text-gray-900">{{ $submission->assignment->title }}</h4>
                    <p class="text-xs text-gray-500">{{ $submission->student->name }}</p>
                    <p class="text-xs text-yellow-600">{{ $submission->submitted_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Tidak ada tugas yang perlu dinilai</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Today's Schedule & Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Today's Schedule -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Hari Ini</h3>
        <div class="space-y-4">
            @forelse($todaySchedules ?? [] as $schedule)
                <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                    <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900">{{ $schedule->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $schedule->program?->title ?? 'Sesi Umum' }}</p>
                        <p class="text-sm text-indigo-600">
                            {{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }}
                        </p>
                    </div>
                    @if($schedule->type === 'online')
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                            Online
                        </span>
                    @endif
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-500">Tidak ada jadwal hari ini</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Student Performance Overview -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Performa Siswa</h3>
        <div class="space-y-4">
            @forelse($studentPerformance ?? [] as $performance)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $performance->student->name }}</p>
                        <p class="text-xs text-gray-500">{{ $performance->program->title }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-bold {{ $performance->average_score >= 80 ? 'text-green-600' : ($performance->average_score >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ number_format($performance->average_score, 1) }}
                        </span>
                        <p class="text-xs text-gray-500">Rata-rata</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Belum ada data performa</p>
            @endforelse
        </div>
    </div>
</div>

