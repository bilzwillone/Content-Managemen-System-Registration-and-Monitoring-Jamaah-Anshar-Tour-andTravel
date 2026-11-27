
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Karyawan - Anshar Travel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-x-hidden bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        @include('partials.sidebar')

        <main class="min-w-0 flex-1 px-4 py-5 sm:px-5 lg:px-7">
            <div class="w-full max-w-none space-y-6">

                {{-- STATISTIK UTAMA --}}
                <section>
                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-gray-900">
                            Ringkasan Operasional
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Gambaran aktivitas pengelolaan calon jamaah.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                        {{-- TOTAL PROSPEK --}}
                        <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FDD52E] bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">
                                    Total Calon Jamaah
                                </p>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-50 text-lg text-yellow-700">
                                    ♙
                                </span>
                            </div>

                            <p class="mt-4 text-3xl font-bold text-gray-900">
                                {{ number_format($totalProspects) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                Seluruh prospek aktif
                            </p>
                        </div>

                        {{-- PROSPEK BARU --}}
                        <div class="rounded-2xl border border-gray-200 border-t-4 border-t-blue-500 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">
                                    Prospek Baru
                                </p>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-600">
                                    +
                                </span>
                            </div>

                            <p class="mt-4 text-3xl font-bold text-gray-900">
                                {{ number_format($newProspects) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                Menunggu tindak lanjut
                            </p>
                        </div>

                        {{-- FOLLOW-UP HARI INI --}}
                        <div class="rounded-2xl border border-gray-200 border-t-4 border-t-orange-400 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">
                                    Follow-up Hari Ini
                                </p>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-lg text-orange-600">
                                    ↗
                                </span>
                            </div>

                            <p class="mt-4 text-3xl font-bold text-gray-900">
                                {{ number_format($followUpsToday) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                Aktivitas komunikasi hari ini
                            </p>
                        </div>

                        {{-- TOTAL JAMAAH --}}
                        <div class="rounded-2xl border border-gray-200 border-t-4 border-t-green-500 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">
                                    Jamaah Terdaftar
                                </p>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-lg text-green-600">
                                    ✓
                                </span>
                            </div>

                            <p class="mt-4 text-3xl font-bold text-gray-900">
                                {{ number_format($totalJamaahs) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                Hasil konversi calon jamaah
                            </p>
                        </div>

                    </div>
                </section>

                {{-- GRAFIK DAN STATUS PROSPEK --}}
                <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                    {{-- GRAFIK PENDAFTARAN --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm xl:col-span-2">

                        <div class="mb-6">
                            <h2 class="font-bold text-gray-900">
                                Perkembangan Calon Jamaah
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Jumlah prospek baru selama enam bulan terakhir.
                            </p>
                        </div>

                        @php
                            $maxRegistration = max(
                                collect($registrationChart)->max('total') ?? 0,
                                1
                            );
                        @endphp

                        <div class="flex h-56 items-end justify-between gap-3 border-b border-gray-200 pb-2">

                            @foreach ($registrationChart as $item)
                                @php
                                    $height = $item['total'] > 0
                                        ? max(5, ($item['total'] / $maxRegistration) * 100)
                                        : 0;
                                @endphp

                                <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">

                                    <span class="text-xs font-semibold text-gray-600">
                                        {{ $item['total'] > 0 ? $item['total'] : '' }}
                                    </span>

                                    <div class="flex h-full w-full items-end justify-center">
                                        <div
                                            class="w-full max-w-10 rounded-t-md bg-[#FDD52E] transition hover:bg-[#FFB22C]"
                                            style="height: {{ $height }}%">
                                        </div>
                                    </div>

                                    <span class="text-xs text-gray-500">
                                        {{ $item['month'] }}
                                    </span>

                                </div>
                            @endforeach

                        </div>

                        <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                            <span class="h-3 w-3 rounded-sm bg-[#FDD52E]"></span>
                            Jumlah calon jamaah
                        </div>
                    </div>

                    {{-- STATUS PROSPEK --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                        <div class="mb-5">
                            <h2 class="font-bold text-gray-900">
                                Status Calon Jamaah
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Distribusi status prospek saat ini.
                            </p>
                        </div>

                        @php
                            $statusLabels = [
                                'baru' => 'Baru',
                                'dihubungi' => 'Dihubungi',
                                'follow_up' => 'Follow-up',
                                'tertarik' => 'Tertarik',
                                'mendaftar' => 'Mendaftar',
                                'tidak_tertarik' => 'Tidak Tertarik',
                            ];

                            $statusColors = [
                                'baru' => 'bg-blue-500',
                                'dihubungi' => 'bg-indigo-500',
                                'follow_up' => 'bg-orange-400',
                                'tertarik' => 'bg-green-500',
                                'mendaftar' => 'bg-[#FDD52E]',
                                'tidak_tertarik' => 'bg-gray-400',
                            ];
                        @endphp

                        <div class="space-y-4">

                            @foreach ($statusLabels as $key => $label)
                                @php
                                    $totalStatus = $prospectStatusSummary[$key] ?? 0;

                                    $percentage = $totalProspects > 0
                                        ? ($totalStatus / $totalProspects) * 100
                                        : 0;
                                @endphp

                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <span class="text-sm text-gray-600">
                                            {{ $label }}
                                        </span>

                                        <span class="text-sm font-semibold text-gray-800">
                                            {{ $totalStatus }}
                                        </span>
                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full {{ $statusColors[$key] }}"
                                            style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <p class="text-xs text-gray-500">
                                Total seluruh calon jamaah
                            </p>
                            <p class="mt-1 text-2xl font-bold text-gray-900">
                                {{ number_format($totalProspects) }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- TUGAS FOLLOW-UP --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-gray-900">
                                Jadwal Follow-up
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Daftar calon jamaah yang perlu ditindaklanjuti.
                            </p>
                        </div>

                        <a href="{{ route('karyawan.prospects.index') }}"
                            class="text-sm font-semibold text-gray-700 hover:text-[#B88600]">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="space-y-3">

                        @forelse ($followUpTasks as $task)
                            @php
                                $isOverdue = $task->next_follow_up_at->lt(now());
                                $isToday = $task->next_follow_up_at->isToday();
                            @endphp

                            <div class="flex flex-col gap-3 rounded-xl border border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between">

                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-semibold text-gray-900">
                                        {{ $task->name }}
                                    </h3>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $task->phone }}
                                        <span class="mx-1">•</span>
                                        PIC: {{ $task->pic->name ?? 'Belum ditentukan' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="rounded-lg px-3 py-2 text-xs font-medium
                                        {{ $isOverdue ? 'bg-red-50 text-red-600' : ($isToday ? 'bg-orange-50 text-orange-600' : 'bg-blue-50 text-blue-600') }}">
                                        @if ($isOverdue)
                                            Terlambat
                                        @elseif ($isToday)
                                            Hari Ini
                                        @else
                                            {{ $task->next_follow_up_at->translatedFormat('d M Y H:i') }}
                                        @endif
                                    </span>

                                    <a href="{{ route('karyawan.prospects.show', $task) }}"
                                        class="rounded-lg bg-[#171717] px-3 py-2 text-xs font-semibold text-white transition hover:bg-gray-700">
                                        Lihat
                                    </a>

                                </div>
                            </div>

                        @empty
                            <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada jadwal follow-up.
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Jadwal tindak lanjut calon jamaah akan muncul di sini.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </section>

                {{-- AKTIVITAS DAN PROSPEK TERBARU --}}
                <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                    {{-- AKTIVITAS FOLLOW-UP --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                        <div class="mb-5">
                            <h2 class="font-bold text-gray-900">
                                Aktivitas Follow-up Terbaru
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Riwayat komunikasi dengan calon jamaah.
                            </p>
                        </div>

                        <div class="space-y-4">

                            @forelse ($recentFollowUps as $activity)
                                <div class="flex gap-3 border-b border-gray-100 pb-4 last:border-0 last:pb-0">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-yellow-50 text-sm font-bold text-yellow-700">
                                        {{ strtoupper(substr($activity->channel, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $activity->prospect->name ?? 'Prospek dihapus' }}
                                            </p>

                                            <span class="text-xs text-gray-400">
                                                {{ $activity->activity_at->translatedFormat('d M Y H:i') }}
                                            </span>
                                        </div>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ ucfirst($activity->channel) }}
                                            · {{ $activity->user->name ?? 'Pengguna tidak tersedia' }}
                                        </p>

                                        <p class="mt-2 text-sm leading-5 text-gray-600">
                                            {{ \Illuminate\Support\Str::limit($activity->summary, 90) }}
                                        </p>
                                    </div>

                                </div>

                            @empty
                                <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                                    <p class="text-sm text-gray-500">
                                        Belum ada aktivitas follow-up.
                                    </p>
                                </div>
                            @endforelse

                        </div>
                    </div>

                    {{-- CALON JAMAAH TERBARU --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                        <div class="mb-5 flex items-center justify-between gap-2">
                            <div>
                                <h2 class="font-bold text-gray-900">
                                    Calon Jamaah Terbaru
                                </h2>
                                <p class="mt-1 text-sm text-gray-500">
                                    Data prospek yang baru ditambahkan.
                                </p>
                            </div>

                            <a href="{{ route('karyawan.prospects.index') }}"
                                class="text-xs font-semibold text-gray-700 hover:text-[#B88600]">
                                Lihat Semua →
                            </a>
                        </div>

                        <div class="space-y-4">

                            @forelse ($recentProspects as $prospect)

                                @php
                                    $statusLabel = [
                                        'baru' => 'Baru',
                                        'dihubungi' => 'Dihubungi',
                                        'follow_up' => 'Follow-up',
                                        'tertarik' => 'Tertarik',
                                        'mendaftar' => 'Mendaftar',
                                        'tidak_tertarik' => 'Tidak Tertarik',
                                    ];

                                    $statusClass = [
                                        'baru' => 'bg-blue-50 text-blue-700',
                                        'dihubungi' => 'bg-indigo-50 text-indigo-700',
                                        'follow_up' => 'bg-orange-50 text-orange-700',
                                        'tertarik' => 'bg-green-50 text-green-700',
                                        'mendaftar' => 'bg-yellow-50 text-yellow-800',
                                        'tidak_tertarik' => 'bg-gray-100 text-gray-600',
                                    ];
                                @endphp

                                <div class="flex items-center justify-between gap-3 border-b border-gray-100 pb-4 last:border-0 last:pb-0">

                                    <div class="min-w-0">
                                        <a href="{{ route('karyawan.prospects.show', $prospect) }}"
                                            class="truncate text-sm font-semibold text-gray-900 hover:text-yellow-700">
                                            {{ $prospect->name }}
                                        </a>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $prospect->phone }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $prospect->package->name ?? 'Belum memilih paket' }}
                                        </p>
                                    </div>

                                    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass[$prospect->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $statusLabel[$prospect->status] ?? ucfirst($prospect->status) }}
                                    </span>

                                </div>

                            @empty
                                <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                                    <p class="text-sm text-gray-500">
                                        Belum ada data calon jamaah.
                                    </p>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </section>

                {{-- JADWAL KEBERANGKATAN --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-gray-900">
                                Jadwal Keberangkatan Terdekat
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Jadwal perjalanan yang sudah dipublikasikan.
                            </p>
                        </div>

                        <span class="rounded-lg bg-yellow-50 px-3 py-2 text-xs font-semibold text-yellow-800">
                            {{ $totalUpcomingSchedules }} Jadwal Mendatang
                        </span>
                    </div>

                    <div class="space-y-3">

                        @forelse ($upcomingSchedules as $schedule)

                            <div class="flex flex-col gap-3 rounded-xl border border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h3 class="text-sm font-semibold text-gray-900">
                                        {{ $schedule->name }}
                                    </h3>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Berangkat:
                                        {{ $schedule->departure_date->translatedFormat('d F Y') }}
                                    </p>

                                    @if ($schedule->return_date)
                                        <p class="mt-1 text-xs text-gray-400">
                                            Pulang:
                                            {{ $schedule->return_date->translatedFormat('d F Y') }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700">
                                        {{ $schedule->groups_count }} Grup
                                    </span>

                                    <span class="rounded-lg bg-green-50 px-3 py-2 text-xs font-medium text-green-700">
                                        {{ $schedule->available_seats }} Kursi Tersedia
                                    </span>

                                </div>
                            </div>

                        @empty
                            <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                                <p class="text-sm text-gray-500">
                                    Belum ada jadwal keberangkatan mendatang.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </section>

                {{-- FOOTER --}}
                <footer class="border-t border-gray-200 pt-5 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Anshar Travel Management System.
                </footer>

            </div>
        </main>
    </div>

</body>
</html>
