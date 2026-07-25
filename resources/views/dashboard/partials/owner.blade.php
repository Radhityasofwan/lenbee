<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
 <!-- Total Programs -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition-shadow">
  <div class="flex items-center">
   <div class="p-3 bg-[#EDE6DC] rounded-lg">
    <svg class="w-6 h-6 text-[#8B7355]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
    </svg>
   </div>
   <div class="ml-4">
    <p class="text-sm font-semibold text-[#8B7355]">Total Program</p>
    <p class="text-2xl font-bold text-[#4A3728]">{{ $statistics['total_programs'] ?? 0 }}</p>
   </div>
  </div>
 </div>

 <!-- Total Students -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition-shadow">
  <div class="flex items-center">
   <div class="p-3 bg-[#EDE6DC] rounded-lg">
    <svg class="w-6 h-6 text-[#8BAA8B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
   </div>
   <div class="ml-4">
    <p class="text-sm font-semibold text-[#8B7355]">Total Siswa</p>
    <p class="text-2xl font-bold text-[#4A3728]">{{ $statistics['total_students'] ?? 0 }}</p>
   </div>
  </div>
 </div>

 <!-- Total Revenue -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition-shadow">
  <div class="flex items-center">
   <div class="p-3 bg-[#F5EEE5] rounded-lg">
    <svg class="w-6 h-6 text-[#C4A882]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
    </svg>
   </div>
   <div class="ml-4">
    <p class="text-sm font-semibold text-[#8B7355]">Total Pendapatan</p>
    <p class="text-2xl font-bold text-[#4A3728]">Rp {{ number_format($statistics['total_revenue'] ?? 0, 0, ',', '.') }}</p>
   </div>
  </div>
 </div>

 <!-- Pending Invoices -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition-shadow">
  <div class="flex items-center">
   <div class="p-3 bg-[#F5EEE5] rounded-lg">
    <svg class="w-6 h-6 text-[#C49A72]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
   </div>
   <div class="ml-4">
    <p class="text-sm font-semibold text-[#8B7355]">Invoice Pending</p>
    <p class="text-2xl font-bold text-[#4A3728]">{{ $statistics['pending_invoices'] ?? 0 }}</p>
   </div>
  </div>
 </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
 <!-- Quick Actions -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6">
  <h3 class="text-lg font-semibold text-[#4A3728] mb-4">Aksi Cepat</h3>
  <div class="space-y-3">
   <a href="{{ route('programs.create') }}" 
    class="flex items-center p-3 bg-[#F5F0EA] hover:bg-[#EDE6DC] rounded-lg transition-colors group">
    <div class="p-2 bg-[#EDE6DC] group-hover:bg-[#E0D8C8] rounded-lg mr-3">
     <svg class="w-4 h-4 text-[#8B7355]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
     </svg>
    </div>
    <span class="text-sm font-semibold text-[#6B5B4A]">Buat Program Baru</span>
   </a>

   <a href="{{ route('users.create') }}" 
    class="flex items-center p-3 bg-green-50 hover:bg-[#EDE6DC] rounded-lg transition-colors group">
    <div class="p-2 bg-[#EDE6DC] group-hover:bg-[#D4C4B0] rounded-lg mr-3">
     <svg class="w-4 h-4 text-[#8BAA8B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
     </svg>
    </div>
    <span class="text-sm font-semibold text-[#6B5B4A]">Tambah Pengguna</span>
   </a>

   <a href="{{ route('invoices.create') }}" 
    class="flex items-center p-3 bg-yellow-50 hover:bg-[#F5EEE5] rounded-lg transition-colors group">
    <div class="p-2 bg-[#F5EEE5] group-hover:bg-[#E8DFD0] rounded-lg mr-3">
     <svg class="w-4 h-4 text-[#C4A882]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
     </svg>
    </div>
    <span class="text-sm font-semibold text-[#6B5B4A]">Buat Invoice</span>
   </a>

   <a href="{{ route('schedules.create') }}" 
    class="flex items-center p-3 bg-[#F0EAE4] hover:bg-[#EDE6DC] rounded-lg transition-colors group">
    <div class="p-2 bg-[#F0EAE4] group-hover:bg-[#D4C4B0] rounded-lg mr-3">
     <svg class="w-4 h-4 text-[#B09EB0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
     </svg>
    </div>
    <span class="text-sm font-semibold text-[#6B5B4A]">Jadwalkan Sesi</span>
   </a>

   <a href="{{ route('certificates.create') }}" 
    class="flex items-center p-3 bg-yellow-50 hover:bg-[#F5EEE5] rounded-lg transition-colors group">
    <div class="p-2 bg-[#F5EEE5] group-hover:bg-[#E8DFD0] rounded-lg mr-3">
     <svg class="w-4 h-4 text-[#C4A882]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
     </svg>
    </div>
    <span class="text-sm font-semibold text-[#6B5B4A]">Buat Sertifikat</span>
   </a>
  </div>
 </div>

 <!-- Recent Activities -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6">
  <h3 class="text-lg font-semibold text-[#4A3728] mb-4">Aktivitas Terbaru</h3>
  <div class="space-y-4">
   @forelse($recentActivities ?? [] as $activity)
    <div class="flex items-start space-x-3">
     <div class="w-2 h-2 bg-[#F5F0EA]0 rounded-full mt-2"></div>
     <div class="flex-1 min-w-0">
      <p class="text-sm text-[#4A3728]">{{ $activity->description }}</p>
      <p class="text-xs text-[#B8A58A]">{{ $activity->created_at->diffForHumans() }}</p>
     </div>
    </div>
   @empty
    <p class="text-sm text-[#B8A58A] text-center py-4">Belum ada aktivitas terbaru</p>
   @endforelse
  </div>
 </div>

 <!-- Upcoming Schedules -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6">
  <h3 class="text-lg font-semibold text-[#4A3728] mb-4">Jadwal Mendatang</h3>
  <div class="space-y-4">
   @forelse($upcomingSchedules ?? [] as $schedule)
    <div class="border-l-4 border-[#C4A882] pl-4">
     <h4 class="text-sm font-semibold text-[#4A3728]">{{ $schedule->title }}</h4>
     <p class="text-xs text-[#B8A58A]">{{ $schedule->start_time->format('d M Y, H:i') }}</p>
     <p class="text-xs text-[#8B7355]">{{ $schedule->program?->title ?? 'Sesi Umum' }}</p>
    </div>
   @empty
    <p class="text-sm text-[#B8A58A] text-center py-4">Tidak ada jadwal mendatang</p>
   @endforelse
  </div>
 </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
 <!-- Revenue Chart -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6">
  <h3 class="text-lg font-semibold text-[#4A3728] mb-4">Pendapatan Bulanan</h3>
  <div class="h-64 flex items-center justify-center bg-[#F8F3EC] rounded-lg">
   <p class="text-[#B8A58A]">Grafik pendapatan akan ditampilkan di sini</p>
  </div>
 </div>

 <!-- Student Enrollment Chart -->
 <div class="bg-[#FEFCFA] rounded-2xl shadow-sm border border-[#E8DFD0] p-6">
  <h3 class="text-lg font-semibold text-[#4A3728] mb-4">Pendaftaran Siswa</h3>
  <div class="h-64 flex items-center justify-center bg-[#F8F3EC] rounded-lg">
   <p class="text-[#B8A58A]">Grafik pendaftaran akan ditampilkan di sini</p>
  </div>
 </div>
</div>

