
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')
@php
    $maxRegistration = collect($registrationChart)->max('total') ?: 1;

    $checklistProgress = $totalChecklist > 0
        ? round((($totalChecklist - $incompleteChecklist) / $totalChecklist) * 100)
        : 0;
@endphp

<div class="space-y-8">

    {{-- RINGKASAN OPERASIONAL --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-900">Ringkasan Operasional</h2>
            <p class="mt-1 text-sm text-gray-500">
                Informasi utama aktivitas jamaah dan keberangkatan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL JAMAAH --}}
            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FFB22C] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Jamaah</p>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-50 text-[#D99A00]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h3m6-7a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 10-6 0" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($totalJamaahs) }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Seluruh jamaah terdaftar</p>
            </div>

            {{-- JADWAL MENDATANG --}}
            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-blue-500 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Jadwal Mendatang</p>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($upcomingSchedules) }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Jadwal dengan tanggal keberangkatan mendatang</p>
            </div>

            {{-- PEMBAYARAN PENDING --}}
            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-orange-400 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Pembayaran Pending</p>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($pendingPayments) }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Pembayaran menunggu penyelesaian</p>
            </div>

            {{-- DOKUMEN BELUM TERVERIFIKASI --}}
            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-red-400 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Dokumen Belum Terverifikasi</p>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($unverifiedDocuments) }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Dokumen yang belum terverifikasi</p>
            </div>

        </div>
    </section>

    {{-- GRAFIK DAN RINGKASAN DOKUMEN --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- GRAFIK PENDAFTARAN --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="mb-6">
                <h2 class="font-bold text-gray-900">Statistik Pendaftaran Jamaah</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Jumlah pendaftaran setiap bulan pada tahun {{ now()->year }}.
                </p>
            </div>

            <div class="flex h-56 items-end justify-between gap-2 border-b border-gray-200 pb-2">
                @foreach ($registrationChart as $item)
                    @php
                        $barHeight = $item['total'] > 0
                            ? max(5, ($item['total'] / $maxRegistration) * 100)
                            : 0;
                    @endphp

                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-gray-600">
                            {{ $item['total'] > 0 ? $item['total'] : '' }}
                        </span>

                        <div class="flex h-full w-full items-end justify-center">
                            <div
                                class="w-full max-w-8 rounded-t-md bg-[#FDD52E] transition-all duration-300 hover:bg-[#FFB22C]"
                                style="height: {{ $barHeight }}%">
                            </div>
                        </div>

                        <span class="text-[10px] text-gray-500 sm:text-xs">
                            {{ $item['month'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RINGKASAN DOKUMEN --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="font-bold text-gray-900">Status Dokumen Jamaah</h2>
                <p class="mt-1 text-sm text-gray-500">Ringkasan kondisi dokumen.</p>
            </div>

            <div class="space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm text-gray-600">Terverifikasi</span>
                        <span class="text-sm font-semibold text-green-600">
                            {{ number_format($documentSummary['verified']) }}
                        </span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-green-500"
                            style="width: {{ $documentSummary['total'] > 0 ? ($documentSummary['verified'] / $documentSummary['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm text-gray-600">Menunggu Verifikasi</span>
                        <span class="text-sm font-semibold text-yellow-600">
                            {{ number_format($documentSummary['waiting']) }}
                        </span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-yellow-400"
                            style="width: {{ $documentSummary['total'] > 0 ? ($documentSummary['waiting'] / $documentSummary['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm text-gray-600">Perlu Perbaikan</span>
                        <span class="text-sm font-semibold text-red-600">
                            {{ number_format($documentSummary['revision']) }}
                        </span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-red-500"
                            style="width: {{ $documentSummary['total'] > 0 ? ($documentSummary['revision'] / $documentSummary['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm text-gray-600">Belum Diupload</span>
                        <span class="text-sm font-semibold text-gray-500">
                            {{ number_format($documentSummary['not_uploaded']) }}
                        </span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-gray-400"
                            style="width: {{ $documentSummary['total'] > 0 ? ($documentSummary['not_uploaded'] / $documentSummary['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 border-t border-gray-100 pt-4">
                <p class="text-xs text-gray-500">Total data dokumen</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">
                    {{ number_format($documentSummary['total']) }}
                </p>
            </div>
        </div>
    </section>

    {{-- JADWAL DAN CHECKLIST --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- JADWAL KEBERANGKATAN --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-gray-900">Jadwal Keberangkatan Terdekat</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar jadwal yang akan datang.</p>
                </div>
            </div>

            @forelse ($nearestSchedules as $schedule)
                <div class="flex flex-col gap-3 border-b border-gray-100 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">
                            {{ $schedule->name }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Keberangkatan:
                            {{ \Carbon\Carbon::parse($schedule->departure_date)->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="rounded-lg bg-yellow-50 px-3 py-2 text-xs font-medium text-yellow-700">
                            {{ $schedule->groups_count }} Grup
                        </span>
                    </div>
                </div>
            @empty
                <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                    <p class="text-sm text-gray-500">Belum ada jadwal keberangkatan mendatang.</p>
                </div>
            @endforelse
        </div>

        {{-- CHECKLIST --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-gray-900">Checklist Keberangkatan</h2>
            <p class="mt-1 text-sm text-gray-500">Ringkasan persiapan jamaah.</p>

            <div class="mt-6 flex items-center justify-center">
                <div class="relative flex h-36 w-36 items-center justify-center rounded-full"
                    style="background: conic-gradient(#FDD52E {{ $checklistProgress }}%, #F3F4F6 0)">
                    <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-3xl font-bold text-gray-900">{{ $checklistProgress }}%</span>
                        <span class="text-xs text-gray-500">Selesai</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Checklist selesai</span>
                    <span class="font-semibold text-green-600">
                        {{ number_format($totalChecklist - $incompleteChecklist) }}
                    </span>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Belum selesai</span>
                    <span class="font-semibold text-orange-500">
                        {{ number_format($incompleteChecklist) }}
                    </span>
                </div>

                <div class="flex items-center justify-between border-t border-gray-100 pt-3 text-sm">
                    <span class="font-medium text-gray-700">Total checklist</span>
                    <span class="font-bold text-gray-900">
                        {{ number_format($totalChecklist) }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- PEMBAYARAN TERBARU --}}
    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="font-bold text-gray-900">Aktivitas Pembayaran Terbaru</h2>
            <p class="mt-1 text-sm text-gray-500">Lima data pembayaran terakhir.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left">
                <thead>
                    <tr class="border-b border-gray-100 text-xs uppercase tracking-wide text-gray-500">
                        <th class="px-4 py-3 font-semibold">Nama Jamaah</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Jumlah</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentPayments as $payment)
                        <tr>
                            <td class="px-4 py-4 text-sm font-medium text-gray-800">
                                {{ $payment->jamaah->name ?? 'Jamaah tidak ditemukan' }}
                            </td>

                            <td class="px-4 py-4 text-sm text-gray-500">
                                {{ $payment->created_at?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-sm font-semibold text-gray-800">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4">
                                @if ($payment->status === 'paid')
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Lunas
                                    </span>
                                @else
                                    <span class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                Belum ada aktivitas pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- RINGKASAN WEBSITE --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-900">Ringkasan Website</h2>
            <p class="mt-1 text-sm text-gray-500">
                Ikhtisar konten yang dikelola melalui panel Admin.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FFB22C] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Halaman Website</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ $websiteStats['pages'] }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Total halaman website</p>
            </div>

            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FFB22C] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Paket Umroh</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ $websiteStats['packages'] }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Total paket terdaftar</p>
            </div>

            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FFB22C] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Testimoni</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ $websiteStats['testimonials'] }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Total testimoni jamaah</p>
            </div>

            <div class="rounded-2xl border border-gray-200 border-t-4 border-t-[#FFB22C] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Galeri Foto</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">
                    {{ $websiteStats['galleries'] }}
                </p>
                <p class="mt-2 text-xs text-gray-400">Total dokumentasi foto</p>
            </div>

        </div>
    </section>

</div>
@endsection
