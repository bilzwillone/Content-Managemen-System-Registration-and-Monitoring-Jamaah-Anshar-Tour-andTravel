{{-- SECTION KONTAK PUBLIK Anshar TRAVEL --}}
@php
    $contactData = data_get($section->content, 'contact', []);
    $whatsappDigits = preg_replace('/\D+/', '', (string) ($contactData['whatsapp'] ?? ''));
    $phoneDigits = preg_replace('/[^0-9+]/', '', (string) ($contactData['phone'] ?? ''));
    $contactDescription = data_get($section->content, 'description')
        ?: 'Isi formulir berikut agar tim Anshar Travel dapat membantu memberikan informasi perjalanan yang Anda butuhkan.';
@endphp

<section class="bg-slate-50 px-5 py-14 md:py-18 lg:py-20">
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-start gap-10 lg:grid-cols-2 lg:gap-16">

        {{-- FORM KONSULTASI --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
            <div class="mb-7">
                <p class="text-sm font-semibold text-amber-700">Konsultasi Gratis</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                    Ceritakan Rencana Perjalanan Anda
                </h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">
                    {{ $contactDescription }}
                </p>
            </div>

            @if ($whatsappDigits)
                <form
                    id="anshar-contact-form-{{ $section->id }}"
                    data-whatsapp-number="{{ $whatsappDigits }}"
                    class="space-y-5"
                >
                    <div>
                        <label for="contact-name-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                            Nama lengkap <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="contact-name-{{ $section->id }}"
                            name="customer_name"
                            type="text"
                            autocomplete="name"
                            required
                            maxlength="120"
                            placeholder="Masukkan nama Anda"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                        >
                    </div>

                    <div>
                        <label for="contact-whatsapp-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="contact-whatsapp-{{ $section->id }}"
                            name="customer_whatsapp"
                            type="tel"
                            autocomplete="tel"
                            inputmode="tel"
                            required
                            maxlength="30"
                            placeholder="Contoh: 08xxxxxxxxxx"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                        >
                    </div>

                    <div>
                        <label for="contact-package-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                            Paket yang diminati
                        </label>
                        <input
                            id="contact-package-{{ $section->id }}"
                            name="package_interest"
                            type="text"
                            maxlength="150"
                            placeholder="Nama paket atau jenis perjalanan yang diminati"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                        >
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact-city-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                                Kota keberangkatan
                            </label>
                            <input
                                id="contact-city-{{ $section->id }}"
                                name="departure_city"
                                type="text"
                                maxlength="100"
                                placeholder="Contoh: Padang"
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                            >
                        </div>

                        <div>
                            <label for="contact-participants-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                                Jumlah peserta
                            </label>
                            <input
                                id="contact-participants-{{ $section->id }}"
                                name="participants"
                                type="number"
                                min="1"
                                max="100"
                                value="1"
                                inputmode="numeric"
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="contact-notes-{{ $section->id }}" class="mb-2 block text-sm font-medium text-slate-700">
                            Pesan tambahan
                        </label>
                        <textarea
                            id="contact-notes-{{ $section->id }}"
                            name="notes"
                            rows="3"
                            maxlength="1000"
                            placeholder="Tuliskan pertanyaan atau informasi tambahan (opsional)"
                            class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-100"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-400 px-5 py-3.5 text-sm font-semibold text-slate-900 transition hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
                    >
                        Kirim dan Hubungi Kami
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </button>

                    <p class="text-center text-xs leading-5 text-slate-500">
                        Setelah formulir dikirim, WhatsApp akan terbuka dengan ringkasan konsultasi Anda.
                    </p>
                </form>
            @else
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-4 text-sm leading-6 text-amber-900">
                    Nomor WhatsApp Anshar Travel belum tersedia. Silakan hubungi pengelola website untuk melengkapi informasi kontak.
                </div>
            @endif
        </div>

        {{-- INFORMASI KONTAK --}}
        <div class="pt-1 lg:pt-3">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-amber-700">
                {{ $section->subtitle ?: 'Hubungi Tim Kami' }}
            </p>
            <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 md:text-3xl">
                Kami Senang Membantu Anda
            </h2>
            <p class="mt-3 max-w-xl text-sm leading-7 text-slate-600">
                Silakan gunakan informasi berikut untuk menghubungi Anshar Travel secara langsung.
            </p>

            <div class="mt-7 divide-y divide-slate-200 border-y border-slate-200">
                @if (!empty($contactData['whatsapp']))
                    <a
                        href="https://wa.me/{{ $whatsappDigits }}?text={{ rawurlencode('Assalamu alaikum, saya ingin mendapatkan informasi mengenai layanan Anshar Travel.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-start gap-4 py-5 transition hover:bg-white"
                    >
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.6 0 .29 5.31.29 11.84c0 2.09.55 4.13 1.6 5.93L0 24l6.39-1.68a11.8 11.8 0 0 0 5.74 1.46h.01c6.53 0 11.84-5.31 11.84-11.84 0-3.17-1.23-6.15-3.46-8.46ZM12.14 21.77a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.79 1 1.01-3.7-.24-.38a9.88 9.88 0 1 1 8.42 4.67Z" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-900">WhatsApp</span>
                            <span class="mt-1 block break-words text-sm text-slate-600">{{ $contactData['whatsapp'] }}</span>
                            <span class="mt-2 inline-block text-xs font-semibold text-emerald-700">Kirim pesan</span>
                        </span>
                    </a>
                @endif

                @if (!empty($contactData['phone']))
                    <a href="tel:{{ $phoneDigits }}" class="flex items-start gap-4 py-5 transition hover:bg-white">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72l.45 2.7a2 2 0 0 1-.57 1.72L7.1 10.03a16 16 0 0 0 6 6l1.89-1.89a2 2 0 0 1 1.72-.57l2.7.45A2 2 0 0 1 22 16.92Z" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-900">Telepon</span>
                            <span class="mt-1 block break-words text-sm text-slate-600">{{ $contactData['phone'] }}</span>
                        </span>
                    </a>
                @endif

                @if (!empty($contactData['email']))
                    <a href="mailto:{{ $contactData['email'] }}" class="flex items-start gap-4 py-5 transition hover:bg-white">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-900">Email</span>
                            <span class="mt-1 block break-all text-sm text-slate-600">{{ $contactData['email'] }}</span>
                        </span>
                    </a>
                @endif

                @if (!empty($contactData['office_hours']))
                    <div class="flex items-start gap-4 py-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-violet-50 text-violet-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-900">Jam Operasional</span>
                            <span class="mt-1 block whitespace-pre-line text-sm leading-6 text-slate-600">{{ $contactData['office_hours'] }}</span>
                        </span>
                    </div>
                @endif

                @if (!empty($contactData['address']) || !empty($contactData['maps_url']))
                    <div class="flex items-start gap-4 py-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-900">Alamat Kantor</span>
                            @if (!empty($contactData['address']))
                                <span class="mt-1 block whitespace-pre-line text-sm leading-6 text-slate-600">{{ $contactData['address'] }}</span>
                            @endif
                            @if (!empty($contactData['maps_url']))
                                <a href="{{ $contactData['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-xs font-semibold text-amber-700 hover:text-amber-800">
                                    Lihat lokasi di Google Maps
                                </a>
                            @endif
                        </span>
                    </div>
                @endif
            </div>

            @if (!empty($contactData['instagram']) || !empty($contactData['facebook']) || !empty($contactData['website']))
                <div class="mt-6">
                    <p class="text-sm font-semibold text-slate-900">Media Sosial dan Website</p>
                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm">
                        @if (!empty($contactData['instagram']))
                            <a href="{{ $contactData['instagram'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-600 hover:text-amber-700">Instagram</a>
                        @endif
                        @if (!empty($contactData['facebook']))
                            <a href="{{ $contactData['facebook'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-600 hover:text-amber-700">Facebook</a>
                        @endif
                        @if (!empty($contactData['website']))
                            <a href="{{ $contactData['website'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-600 hover:text-amber-700">Website</a>
                        @endif
                    </div>
                </div>
            @endif

            @if (empty(array_filter($contactData)))
                <p class="mt-6 text-sm leading-6 text-slate-500">
                    Informasi kontak belum dilengkapi. Silakan lengkapi melalui menu Kelola Section.
                </p>
            @endif
        </div>
    </div>
</section>

@if ($whatsappDigits)
    <script>
        (() => {
            const form = document.getElementById('anshar-contact-form-{{ $section->id }}');
            if (!form) return;

            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const formData = new FormData(form);
                const getValue = (key) => String(formData.get(key) || '').trim();

                const message = [
                    'Assalamu alaikum, saya ingin berkonsultasi dengan Anshar Travel.',
                    '',
                    `Nama lengkap: ${getValue('customer_name')}`,
                    `Nomor WhatsApp: ${getValue('customer_whatsapp')}`,
                    `Paket yang diminati: ${getValue('package_interest') || '-'}`,
                    `Kota keberangkatan: ${getValue('departure_city') || '-'}`,
                    `Jumlah peserta: ${getValue('participants') || '1'}`,
                    `Pesan tambahan: ${getValue('notes') || '-'}`
                ].join('\n');

                const whatsappNumber = form.dataset.whatsappNumber;
                if (!whatsappNumber) return;

                const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            });
        })();
    </script>
@endif
