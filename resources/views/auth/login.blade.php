
<x-guest-layout>
    <div class="min-h-screen bg-white flex items-center justify-center p-4 sm:p-8">

        <div class="grid w-full max-w-6xl overflow-hidden rounded-xl border border-gray-200 bg-white lg:min-h-[650px] lg:grid-cols-2">

            {{-- BAGIAN KIRI: LOGIN --}}
            <section class="flex flex-col justify-between p-7 sm:p-12 lg:p-14">

                {{-- LOGO --}}
                <a href="{{ url('/') }}" class="flex w-fit items-center gap-3">
                    <img
                        src="{{ asset('images/Anshar-travel-logo.png') }}"
                        alt="Anshar Travel"
                        class="h-11 w-auto object-contain"
                    >

                    <div>
                        <p class="text-base font-bold tracking-wide text-[#171717]">
                            Anshar TRAVEL
                        </p>
                        <p class="text-[10px] tracking-[0.18em] text-gray-500">
                            MANAGEMENT SYSTEM
                        </p>
                    </div>
                </a>

                {{-- FORM --}}
                <div class="mx-auto w-full max-w-md py-14 lg:py-10">

                    <div class="mb-8">
                        <p class="mb-2 text-sm font-medium text-[#B88600]">
                            Selamat datang kembali
                        </p>

                        <h1 class="text-3xl font-bold text-[#171717]">
                            Masuk ke akun
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Silakan masuk menggunakan email dan password Anda.
                        </p>
                    </div>

                    <x-auth-session-status
                        class="mb-5"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- EMAIL --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                                Email
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"
                                class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-[#E5B800] focus:ring-2 focus:ring-[#FDD52E]/30 @error('email') border-red-500 @enderror"
                            >

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- PASSWORD --}}
                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <label for="password" class="text-sm font-medium text-gray-700">
                                    Password
                                </label>

                                @if (Route::has('password.request'))
                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-xs font-medium text-[#A47B00] hover:underline"
                                    >
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-[#E5B800] focus:ring-2 focus:ring-[#FDD52E]/30 @error('password') border-red-500 @enderror"
                            >

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- REMEMBER ME --}}
                        <div>
                            <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                                <input
                                    id="remember_me"
                                    name="remember"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-[#D6A900] focus:ring-[#FDD52E]"
                                >
                                Ingat saya
                            </label>
                        </div>

                        {{-- TOMBOL LOGIN --}}
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-[#FDD52E] px-4 py-3 text-sm font-semibold text-[#171717] transition hover:bg-[#F0C51D] focus:outline-none focus:ring-2 focus:ring-[#FDD52E] focus:ring-offset-2"
                        >
                            Masuk
                        </button>
                    </form>
                </div>

                {{-- FOOTER --}}
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} Anshar Travel. All rights reserved.
                </p>

            </section>

            {{-- BAGIAN KANAN: FOTO MASJID --}}
            <section class="relative hidden min-h-[650px] bg-gray-100 lg:block">

                <img
                    src="{{ asset('images/32.jpeg') }}"
                    alt="Masjidil Haram"
                    class="absolute inset-0 h-full w-full object-cover"
                >

            </section>

        </div>
    </div>
</x-guest-layout>
