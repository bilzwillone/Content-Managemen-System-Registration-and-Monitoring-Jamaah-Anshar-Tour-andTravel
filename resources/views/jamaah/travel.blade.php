
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Perjalanan - Anshar Travel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans antialiased">

<div class="flex min-h-screen">
    @include('partials.sidebar')

    <main class="min-w-0 flex-1 p-5 lg:p-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Header --}}
            <header>
                <h1 class="text-2xl font-bold text-gray-800">
                    Informasi Perjalanan
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap jadwal, penerbangan, hotel, kelompok,
                    dan persiapan perjalanan ibadah Anda.
                </p>
            </header>

            @forelse ($groups as $group)

                @php
                    $schedule = $group->schedule;
                    $preparation = $schedule?->departurePreparation;

                    // Ambil penempatan kamar khusus jamaah yang sedang login.
                    $roomAssignments = $preparation?->roomAssignments
                        ?->where('jamaah_id', $jamaah->id)
                        ?? collect();

                    $makkahRoom = $roomAssignments->firstWhere('city', 'makkah');
                    $madinahRoom = $roomAssignments->firstWhere('city', 'madinah');

                    $roomTypeLabels = [
                        'quad' => 'Quad (4 orang)',
                        'triple' => 'Triple (3 orang)',
                        'double' => 'Double (2 orang)',
                        'single' => 'Single (1 orang)',
                    ];

                    $preparationStatusLabels = [
                        'draft' => 'Draft',
                        'proses' => 'Dalam Proses',
                        'siap_berangkat' => 'Siap Berangkat',
                        'selesai' => 'Selesai',
                    ];
                @endphp

                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                    {{-- Identitas Kelompok --}}
                    <div class="bg-gray-900 px-6 py-5 text-white">

                        <div class="flex flex-wrap items-center justify-between gap-3">

                            <div>
                                <p class="text-xs text-gray-300">
                                    Kelompok Keberangkatan
                                </p>

                                <h2 class="mt-1 text-xl font-bold">
                                    {{ $group->name }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-300">
                                    {{ $schedule?->name ?? 'Jadwal belum tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Kode Kelompok: {{ $group->group_code ?? '-' }}
                                </p>
                            </div>

                            @if ($preparation)
                                @php
                                    $status = $preparationStatusLabels[$preparation->status]
                                        ?? ucfirst(str_replace('_', ' ', $preparation->status));
                                @endphp

                                <span class="rounded-full bg-yellow-400 px-4 py-2 text-xs font-bold text-gray-900">
                                    {{ $status }}
                                </span>
                            @else
                                <span class="rounded-full bg-gray-700 px-4 py-2 text-xs font-semibold text-white">
                                    Persiapan Belum Dibuat
                                </span>
                            @endif

                        </div>
                    </div>

                    {{-- Ringkasan Jadwal --}}
                    <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-3">

                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">
                                Tanggal Keberangkatan
                            </p>
                            <p class="mt-2 font-semibold text-gray-800">
                                {{ $schedule?->departure_date?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">
                                Tanggal Kepulangan
                            </p>
                            <p class="mt-2 font-semibold text-gray-800">
                                {{ $schedule?->return_date?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">
                                Maskapai
                            </p>
                            <p class="mt-2 font-semibold text-gray-800">
                                {{ $schedule?->airline ?? 'Belum tersedia' }}
                            </p>
                        </div>

                    </div>

                    {{-- Informasi Penerbangan --}}
                    <div class="border-t border-gray-100 p-6">

                        <h3 class="mb-4 font-semibold text-gray-800">
                            Informasi Penerbangan
                        </h3>

                        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                            {{-- Penerbangan Pergi --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <div class="mb-4 flex items-center gap-2">
                                    <span class="rounded-lg bg-yellow-100 p-2 text-yellow-800">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </span>

                                    <h4 class="font-semibold text-gray-800">
                                        Penerbangan Keberangkatan
                                    </h4>
                                </div>

                                <div class="space-y-3 text-sm">

                                    <div>
                                        <p class="text-gray-500">Nomor Penerbangan</p>
                                        <p class="mt-1 font-semibold text-gray-800">
                                            {{ $preparation?->departure_flight_number ?? 'Belum tersedia' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Bandara Keberangkatan</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->departure_airport ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Bandara Kedatangan</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->arrival_airport ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Waktu Keberangkatan</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->departure_at?->format('d M Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Waktu Kedatangan</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->arrival_at?->format('d M Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Penerbangan Pulang --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <div class="mb-4 flex items-center gap-2">
                                    <span class="rounded-lg bg-blue-100 p-2 text-blue-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 12H5m6 6-6-6 6-6" />
                                        </svg>
                                    </span>

                                    <h4 class="font-semibold text-gray-800">
                                        Penerbangan Kepulangan
                                    </h4>
                                </div>

                                <div class="space-y-3 text-sm">

                                    <div>
                                        <p class="text-gray-500">Nomor Penerbangan</p>
                                        <p class="mt-1 font-semibold text-gray-800">
                                            {{ $preparation?->return_flight_number ?? 'Belum tersedia' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Waktu Keberangkatan Pulang</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->return_departure_at?->format('d M Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-gray-500">Waktu Kedatangan Pulang</p>
                                        <p class="mt-1 font-medium text-gray-800">
                                            {{ $preparation?->return_arrival_at?->format('d M Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Informasi Hotel --}}
                    <div class="border-t border-gray-100 p-6">

                        <h3 class="mb-4 font-semibold text-gray-800">
                            Informasi Akomodasi Hotel
                        </h3>

                        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                            {{-- Hotel Makkah --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-800">
                                        Hotel Makkah
                                    </h4>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Akomodasi selama berada di Makkah
                                    </p>
                                </div>

                                <p class="font-medium text-gray-800">
                                    {{ $preparation?->makkah_hotel_name ?? 'Belum tersedia' }}
                                </p>

                                <p class="mt-2 whitespace-pre-line text-sm text-gray-500">
                                    {{ $preparation?->makkah_hotel_address ?: 'Alamat hotel belum tersedia.' }}
                                </p>

                                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-gray-100 pt-4">

                                    <div>
                                        <p class="text-xs text-gray-500">Check-in</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-800">
                                            {{ $preparation?->makkah_check_in?->format('d M Y') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Check-out</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-800">
                                            {{ $preparation?->makkah_check_out?->format('d M Y') ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Hotel Madinah --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-800">
                                        Hotel Madinah
                                    </h4>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Akomodasi selama berada di Madinah
                                    </p>
                                </div>

                                <p class="font-medium text-gray-800">
                                    {{ $preparation?->madinah_hotel_name ?? 'Belum tersedia' }}
                                </p>

                                <p class="mt-2 whitespace-pre-line text-sm text-gray-500">
                                    {{ $preparation?->madinah_hotel_address ?: 'Alamat hotel belum tersedia.' }}
                                </p>

                                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-gray-100 pt-4">

                                    <div>
                                        <p class="text-xs text-gray-500">Check-in</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-800">
                                            {{ $preparation?->madinah_check_in?->format('d M Y') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Check-out</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-800">
                                            {{ $preparation?->madinah_check_out?->format('d M Y') ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Pembagian Kamar --}}
                    <div class="border-t border-gray-100 p-6">

                        <h3 class="mb-1 font-semibold text-gray-800">
                            Informasi Pembagian Kamar
                        </h3>

                        <p class="mb-4 text-sm text-gray-500">
                            Informasi kamar pribadi Anda selama berada di Makkah dan Madinah.
                        </p>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                            {{-- Kamar Makkah --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <p class="text-sm font-semibold text-gray-800">
                                    Kamar Makkah
                                </p>

                                @if ($makkahRoom)

                                    <p class="mt-3 text-2xl font-bold text-gray-900">
                                        {{ $makkahRoom->room_number }}
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        Tipe:
                                        {{ $roomTypeLabels[$makkahRoom->room_type] ?? ucfirst($makkahRoom->room_type ?? '-') }}
                                    </p>

                                    @if ($makkahRoom->notes)
                                        <p class="mt-3 whitespace-pre-line text-xs text-gray-500">
                                            Catatan: {{ $makkahRoom->notes }}
                                        </p>
                                    @endif

                                @else

                                    <p class="mt-3 text-sm text-orange-600">
                                        Nomor kamar belum ditentukan.
                                    </p>

                                @endif

                            </div>

                            {{-- Kamar Madinah --}}
                            <div class="rounded-xl border border-gray-200 p-5">

                                <p class="text-sm font-semibold text-gray-800">
                                    Kamar Madinah
                                </p>

                                @if ($madinahRoom)

                                    <p class="mt-3 text-2xl font-bold text-gray-900">
                                        {{ $madinahRoom->room_number }}
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        Tipe:
                                        {{ $roomTypeLabels[$madinahRoom->room_type] ?? ucfirst($madinahRoom->room_type ?? '-') }}
                                    </p>

                                    @if ($madinahRoom->notes)
                                        <p class="mt-3 whitespace-pre-line text-xs text-gray-500">
                                            Catatan: {{ $madinahRoom->notes }}
                                        </p>
                                    @endif

                                @else

                                    <p class="mt-3 text-sm text-orange-600">
                                        Nomor kamar belum ditentukan.
                                    </p>

                                @endif

                            </div>

                        </div>
                    </div>

                    {{-- Kelompok dan Muthawif --}}
                    <div class="grid grid-cols-1 gap-5 border-t border-gray-100 p-6 lg:grid-cols-2">

                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Muthawif Pendamping
                            </h3>

                            @forelse ($group->muthawifs as $muthawif)
                                <div class="mt-3 rounded-lg bg-gray-50 p-3">
                                    <p class="font-medium text-gray-800">
                                        {{ $muthawif->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ ucfirst($muthawif->pivot->assignment_type ?? 'Muthawif') }}
                                    </p>
                                </div>
                            @empty
                                <p class="mt-2 text-sm text-gray-500">
                                    Muthawif belum ditentukan.
                                </p>
                            @endforelse
                        </div>

                        {{-- Manasik dan Briefing --}}
                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Jadwal Manasik dan Briefing
                            </h3>

                            <div class="mt-3 space-y-4">

                                <div class="rounded-lg bg-gray-50 p-4">
                                    <p class="text-sm font-semibold text-gray-800">
                                        Manasik
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ $preparation?->manasik_at?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Lokasi: {{ $preparation?->manasik_location ?? '-' }}
                                    </p>

                                    @if ($preparation?->manasik_notes)
                                        <p class="mt-2 whitespace-pre-line text-xs text-gray-500">
                                            {{ $preparation->manasik_notes }}
                                        </p>
                                    @endif
                                </div>

                                <div class="rounded-lg bg-gray-50 p-4">
                                    <p class="text-sm font-semibold text-gray-800">
                                        Briefing
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ $preparation?->briefing_at?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Lokasi: {{ $preparation?->briefing_location ?? '-' }}
                                    </p>

                                    @if ($preparation?->briefing_notes)
                                        <p class="mt-2 whitespace-pre-line text-xs text-gray-500">
                                            {{ $preparation->briefing_notes }}
                                        </p>
                                    @endif
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Transportasi dan Perlengkapan --}}
                    <div class="grid grid-cols-1 gap-5 border-t border-gray-100 p-6 lg:grid-cols-2">

                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Informasi Transportasi
                            </h3>

                            <p class="mt-3 whitespace-pre-line rounded-lg bg-gray-50 p-4 text-sm leading-6 text-gray-600">
                                {{ $preparation?->transportation_details ?: 'Informasi transportasi belum tersedia.' }}
                            </p>
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-800">
                                Informasi Perlengkapan
                            </h3>

                            <p class="mt-3 whitespace-pre-line rounded-lg bg-gray-50 p-4 text-sm leading-6 text-gray-600">
                                {{ $preparation?->equipment_notes ?: 'Informasi perlengkapan belum tersedia.' }}
                            </p>
                        </div>

                    </div>

                    {{-- Catatan Umum --}}
                    @if ($preparation?->notes)
                        <div class="border-t border-gray-100 p-6">
                            <h3 class="font-semibold text-gray-800">
                                Catatan Persiapan
                            </h3>

                            <p class="mt-3 whitespace-pre-line rounded-lg bg-yellow-50 p-4 text-sm leading-6 text-gray-700">
                                {{ $preparation->notes }}
                            </p>
                        </div>
                    @endif

                </section>

            @empty

                <div class="rounded-xl border border-gray-200 bg-white px-6 py-14 text-center shadow-sm">

                    <h2 class="font-semibold text-gray-800">
                        Belum Ada Kelompok Keberangkatan
                    </h2>

                    <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500">
                        Informasi perjalanan akan muncul setelah Karyawan
                        memasukkan Anda ke dalam kelompok keberangkatan.
                    </p>

                </div>

            @endforelse

        </div>
    </main>
</div>

</body>
</html>
