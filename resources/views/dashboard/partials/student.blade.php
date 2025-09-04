<!-- Progress Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Enrolled Programs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Program Diikuti</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['enrolled_programs'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Completed Assignments -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tugas Selesai</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['completed_assignments'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Average Score -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Rata-rata Nilai</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($statistics['average_score'] ?? 0, 1) }}</p>
            </div>
        </div>
    </div>

    <!-- Certificates Earned -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Sertifikat</p>
                <p class="text-2xl font-bold text-gray-900">{{ $statistics['certificates_earned'] ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Current Programs -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Program Saya</h3>
            <a href="{{ route('student.programs') }}" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium">
                Lihat Semua
            </a>
        </div>
        
        <div class="space-y-4">
            @forelse($enrolledPrograms ?? [] as $program)
                <div class="border border-gray-200 rounded-lg p-4 hover:border-indigo-300 transition-colors">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900 mb-1">{{ $program->title }}</h4>
                            <p class="text-sm text-gray-600 mb-2">{{ Str::limit($program->description, 100) }}</p>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>Guru: {{ $program->user->name }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $program->difficulty_display_name }}</span>
                            </div>
                        </div>
                        <div class="ml-4 text-right">
                            <div class="text-sm font-medium text-gray-900">{{ $program->progress ?? 0 }}%</div>
                            <div class="w-20 bg-gray-200 rounded-full h-2 mt-1">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $program->progress ?? 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <p class="text-gray-500">Anda belum mengikuti program apapun</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Assignments -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tugas Mendatang</h3>
        <div class="space-y-4">
            @forelse($upcomingAssignments ?? [] as $assignment)
                <div class="border-l-4 border-red-500 pl-4">
                    <h4 class="text-sm font-medium text-gray-900">{{ $assignment->title }}</h4>
                    <p class="text-xs text-gray-500">{{ $assignment->program->title }}</p>
                    <p class="text-xs text-red-600 font-medium">
                        Deadline: {{ $assignment->due_date->format('d M Y') }}
                    </p>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Tidak ada tugas mendatang</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Additional Sections -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Scores -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Nilai Terbaru</h3>
        <div class="space-y-3">
            @forelse($recentScores ?? [] as $score)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $score->assignment->title }}</p>
                        <p class="text-xs text-gray-500">{{ $score->program->title }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-bold {{ $score->score >= 80 ? 'text-green-600' : ($score->score >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $score->score }}
                        </span>
                        <p class="text-xs text-gray-500">{{ $score->created_at->format('d M') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Belum ada nilai</p>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Schedules -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Mendatang</h3>
        <div class="space-y-4">
            @forelse($upcomingSchedules ?? [] as $schedule)
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h4 class="text-sm font-medium text-gray-900">{{ $schedule->title }}</h4>
                    <p class="text-xs text-gray-500">{{ $schedule->program?->title ?? 'Sesi Umum' }}</p>
                    <p class="text-xs text-indigo-600 font-medium">
                        {{ $schedule->start_time->format('d M Y, H:i') }}
                    </p>
                    @if($schedule->type === 'online')
                        <span class="inline-block mt-1 px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                            Online
                        </span>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Tidak ada jadwal mendatang</p>
            @endforelse
        </div>
    </div>
</div>

