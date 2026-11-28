
@php
    $schedule = $schedule ?? null;

    $selectedPackageId = old(
        'package_id',
        $schedule?->package_id
    );

    $packageData = $packages->mapWithKeys(function ($package) {
        return [
            $package->id => [
                'name' => $package->name,
                'departure_date' => $package->departure_date?->format('Y-m-d'),
                'duration_days' => (int) $package->duration_days,
                'airline' => $package->airline ?? '-',
            ]
        ];
    });
@endphp

{{-- INFORMASI PERJALANAN --}}
<div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
    <div class="border-b border-gray-100 px-5 py-4">
        <h3 class="font-semibold text-gray-900">Informasi Perjalanan</h3>
        <p class="mt-1 text-xs text-gray-500">
            Pilih paket umroh. Informasi perjalanan akan diambil otomatis dari data paket.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 p-5">

        {{-- PILIH PAKET --}}
        <div>
            <label for="package_id" class="mb-2 block text-sm font-medium text-gray-700">
                Paket Umroh <span class="text-red-500">*</span>
            </label>

            <select
                name="package_id"
                id="package_id"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-100"
            >
                <option value="">Pilih Paket Umroh</option>

                @foreach ($packages as $package)
                    <option
                        value="{{ $package->id }}"
                        @selected((string) $selectedPackageId === (string) $package->id)
                    >
                        {{ $package->name }}
                    </option>
                @endforeach
            </select>

            @error('package_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @if ($packages->isEmpty())
                <p class="mt-2 text-sm text-red-600">
                    Belum ada paket yang dapat dijadwalkan. Periksa tanggal, durasi, dan jadwal paket yang sudah tersedia.
                </p>
            @endif
        </div>

        {{-- INFORMASI OTOMATIS --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Nama Paket
                </label>
                <input
                    type="text"
                    id="package_name_display"
                    readonly
                    placeholder="Otomatis dari paket"
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Maskapai
                </label>
                <input
                    type="text"
                    id="airline_display"
                    readonly
                    placeholder="Otomatis dari paket"
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Keberangkatan
                </label>
                <input
                    type="text"
                    id="departure_display"
                    readonly
                    placeholder="Otomatis dari paket"
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Kepulangan
                </label>
                <input
                    type="text"
                    id="return_display"
                    readonly
                    placeholder="Dihitung otomatis"
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Durasi Perjalanan
                </label>
                <input
                    type="text"
                    id="duration_display"
                    readonly
                    placeholder="Otomatis dari paket"
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600"
                >
            </div>
            <div>
                <label for="type" class="mb-2 block text-sm font-medium text-gray-700">
                    Jenis Perjalanan <span class="text-red-500">*</span>
                </label>

                <select
                    name="type"
                    id="type"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-100"
                >
                    <option
                        value="umrah"
                        @selected(old('type', $schedule?->type ?? 'umrah') === 'umrah')
                    >
                        Umroh
                    </option>

                    <option
                        value="tour"
                        @selected(old('type', $schedule?->type) === 'tour')
                    >
                        Tour & Wisata
                    </option>
                </select>

                @error('type')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- KAPASITAS PESERTA --}}
<div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
    <div class="border-b border-gray-100 px-5 py-4">
        <h3 class="font-semibold text-gray-900">Kapasitas Peserta</h3>
        <p class="mt-1 text-xs text-gray-500">
            Tentukan jumlah maksimal jamaah untuk jadwal keberangkatan ini.
        </p>
    </div>

    <div class="p-5">
        <div>
            <label for="total_seats" class="mb-2 block text-sm font-medium text-gray-700">
                Total Kursi <span class="text-red-500">*</span>
            </label>

            <input
                type="number"
                name="total_seats"
                id="total_seats"
                min="1"
                max="100000"
                required
                value="{{ old('total_seats', $schedule?->total_seats ?? 30) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-100"
            >

            @error('total_seats')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4 rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
            <strong>Informasi:</strong>
            Kursi terisi akan dihitung dari data jamaah yang sudah terdaftar pada paket ini.
            Admin hanya perlu menentukan total kapasitas kursi.
        </div>
    </div>
</div>

{{-- DESKRIPSI --}}
<div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
    <div class="border-b border-gray-100 px-5 py-4">
        <h3 class="font-semibold text-gray-900">Deskripsi Perjalanan</h3>
        <p class="mt-1 text-xs text-gray-500">
            Informasi tambahan mengenai jadwal perjalanan.
        </p>
    </div>

    <div class="p-5">
        <textarea
            name="description"
            rows="4"
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-100"
            placeholder="Masukkan deskripsi tambahan..."
        >{{ old('description', $schedule?->description) }}</textarea>

        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- PUBLIKASI --}}
<div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
    <div class="border-b border-gray-100 px-5 py-4">
        <h3 class="font-semibold text-gray-900">Pengaturan Publikasi</h3>
    </div>

    <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2">
        <div>
            <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                Status Publikasi <span class="text-red-500">*</span>
            </label>

            <select
                name="status"
                id="status"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
            >
                <option value="draft" @selected(old('status', $schedule?->status ?? 'draft') === 'draft')>
                    Draft
                </option>
                <option value="published" @selected(old('status', $schedule?->status) === 'published')>
                    Published
                </option>
            </select>

            @error('status')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-2 block text-sm font-medium text-gray-700">
                Urutan Tampilan
            </label>

            <input
                type="number"
                name="sort_order"
                id="sort_order"
                min="0"
                value="{{ old('sort_order', $schedule?->sort_order ?? $nextSortOrder ?? 0) }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
            >
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-3 text-sm text-gray-700">
                <input
                    type="checkbox"
                    name="is_visible"
                    value="1"
                    @checked(old('is_visible', $schedule?->is_visible ?? true))
                    class="rounded border-gray-300 text-yellow-500 focus:ring-yellow-400"
                >
                Tampilkan jadwal pada website
            </label>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const packages = @json($packageData);

    const packageSelect = document.getElementById('package_id');

    const nameDisplay = document.getElementById('package_name_display');
    const airlineDisplay = document.getElementById('airline_display');
    const departureDisplay = document.getElementById('departure_display');
    const returnDisplay = document.getElementById('return_display');
    const durationDisplay = document.getElementById('duration_display');

    function formatDate(dateString) {
        if (!dateString) return '-';

        const parts = dateString.split('-');
        const date = new Date(
            Number(parts[0]),
            Number(parts[1]) - 1,
            Number(parts[2])
        );

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
    }

    function updatePackageInformation() {
        const selectedId = packageSelect.value;
        const selectedPackage = packages[selectedId];

        if (!selectedPackage) {
            nameDisplay.value = '';
            airlineDisplay.value = '';
            departureDisplay.value = '';
            returnDisplay.value = '';
            durationDisplay.value = '';
            return;
        }

        nameDisplay.value = selectedPackage.name;
        airlineDisplay.value = selectedPackage.airline || '-';

        departureDisplay.value = formatDate(
            selectedPackage.departure_date
        );

        const duration = Number(selectedPackage.duration_days);

        durationDisplay.value = duration + ' Hari';

        if (selectedPackage.departure_date && duration > 0) {
            const parts = selectedPackage.departure_date.split('-');

            const returnDate = new Date(
                Number(parts[0]),
                Number(parts[1]) - 1,
                Number(parts[2])
            );

            returnDate.setDate(returnDate.getDate() + duration - 1);

            const returnDateString = [
                returnDate.getFullYear(),
                String(returnDate.getMonth() + 1).padStart(2, '0'),
                String(returnDate.getDate()).padStart(2, '0')
            ].join('-');

            returnDisplay.value = formatDate(returnDateString);
        } else {
            returnDisplay.value = '-';
        }
    }

    packageSelect.addEventListener('change', updatePackageInformation);

    // Menampilkan data paket saat halaman edit dibuka.
    updatePackageInformation();
});
</script>
