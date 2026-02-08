@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page_title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- Total Members -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-neutral-500 mb-1">{{ $stats['total_members'] }}</h3>
        <p class="text-sm text-neutral-400">Total Jemaat</p>
    </div>

    <!-- Upcoming Events -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-neutral-500 mb-1">{{ $stats['upcoming_events'] }}</h3>
        <p class="text-sm text-neutral-400">Event Mendatang</p>
    </div>

    <!-- Total Sermons -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                </svg>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-neutral-500 mb-1">{{ $stats['total_sermons'] }}</h3>
        <p class="text-sm text-neutral-400">Total Khotbah</p>
    </div>

    <!-- Pending Forms -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-neutral-500 mb-1">{{ $stats['pending_forms'] }}</h3>
        <p class="text-sm text-neutral-400">Form Menunggu</p>
    </div>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Upcoming Events -->
    <div class="card">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-500">Event Mendatang (7 Hari)</h3>
                <a href="#" class="text-sm text-primary-500 hover:text-primary-600">Lihat Semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($upcomingEvents->count() > 0)
                <div class="space-y-4">
                    @foreach($upcomingEvents as $event)
                    <div class="flex items-start space-x-3">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-neutral-500 truncate">{{ $event->title }}</p>
                            <p class="text-xs text-neutral-400">{{ $event->formatted_date_time }}</p>
                            <p class="text-xs text-neutral-400">📍 {{ $event->location }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Belum Ada Event" 
                    message="Tidak ada event dalam 7 hari ke depan."
                />
            @endif
        </div>
    </div>

    <!-- Recent Form Submissions -->
    <div class="card">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-500">Form Submission Terbaru</h3>
                <a href="#" class="text-sm text-primary-500 hover:text-primary-600">Lihat Semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($recentForms->count() > 0)
                <div class="space-y-4">
                    @foreach($recentForms as $form)
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-neutral-200 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-semibold text-neutral-500">
                                    {{ substr($form->user->name, 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-neutral-500">{{ $form->user->name }}</p>
                                <p class="text-xs text-neutral-400">{{ $form->form_type_text }}</p>
                                <p class="text-xs text-neutral-300">{{ $form->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if($form->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($form->status === 'approved') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $form->status_text }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Belum Ada Form" 
                    message="Belum ada form submission terbaru."
                />
            @endif
        </div>
    </div>
</div>

<!-- Additional Info Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Birthday This Week -->
    <div class="card">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-500">🎂 Ulang Tahun Minggu Ini</h3>
                <span class="px-2 py-1 bg-primary-100 text-primary-500 text-xs font-semibold rounded-full">
                    {{ $birthdayUsers->count() }}
                </span>
            </div>
        </div>
        <div class="p-6">
            @if($birthdayUsers->count() > 0)
                <div class="space-y-3">
                    @foreach($birthdayUsers as $user)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-semibold text-primary-500">
                                    {{ substr($user->name, 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-neutral-500">{{ $user->name }}</p>
                                <p class="text-xs text-neutral-400">
                                    {{ $user->birth_day }} {{ \Carbon\Carbon::create()->month($user->birth_month)->format('F') }}
                                </p>
                            </div>
                        </div>
                        <a href="tel:{{ $user->phone_number }}" class="text-primary-500 hover:text-primary-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </a>
                    </div>
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Tidak Ada Ulang Tahun" 
                    message="Tidak ada jemaat yang berulang tahun minggu ini."
                />
            @endif
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="card">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-500">Pendaftaran Terbaru</h3>
                <a href="#" class="text-sm text-primary-500 hover:text-primary-600">Lihat Semua</a>
            </div>
        </div>
        <div class="p-6">
            @if($recentUsers->count() > 0)
                <div class="space-y-3">
                    @foreach($recentUsers as $user)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-neutral-200 rounded-full flex items-center justify-center">
                                <span class="text-sm font-semibold text-neutral-500">
                                    {{ substr($user->name, 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-neutral-500">{{ $user->name }}</p>
                                <p class="text-xs text-neutral-400">{{ $user->email }}</p>
                                <p class="text-xs text-neutral-300">{{ $user->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($user->role === 'admin')
                        <span class="px-2 py-1 bg-primary-100 text-primary-500 text-xs font-semibold rounded-full">
                            Admin
                        </span>
                        @endif
                    </div>
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Belum Ada Pendaftaran" 
                    message="Belum ada pendaftaran user baru dalam 30 hari terakhir."
                />
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8">
    <h3 class="text-lg font-semibold text-neutral-500 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Tambah Event</p>
        </a>

        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Tambah Khotbah</p>
        </a>

        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Tambah Renungan</p>
        </a>

        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Kelola Jemaat</p>
        </a>

        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Kirim Notifikasi</p>
        </a>

        <a href="#" class="card p-4 hover:shadow-lg transition text-center">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500">Review Form</p>
        </a>
    </div>
</div>
@endsection