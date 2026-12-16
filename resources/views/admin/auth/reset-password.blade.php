@extends('admin.layouts.fullscreen-layout')

@section('page_title', 'Reset Password')
@section('content')
    <div class="relative z-1 bg-white p-6 sm:p-0 dark:bg-gray-900">
        <div class="relative flex h-screen w-full flex-col justify-center sm:p-0 lg:flex-row dark:bg-gray-900">
            <div class="flex w-full flex-1 flex-col lg:w-1/2">
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center">
                    <div class="mb-5">
                        <h1 class="text-title-sm sm:text-title-md mb-2 font-semibold text-gray-800 dark:text-white/90">
                            Reset Password
                        </h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Masukkan kode OTP 6 digit dari email dan password baru Anda.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 rounded-xl border border-emerald-500 bg-emerald-50 p-4 text-sm text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/15 dark:text-emerald-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-red-500 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-300">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Email <span class="text-error-500">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $email) }}" required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Kode OTP (6 Digit) <span class="text-error-500">*</span>
                            </label>
                            <input type="text" name="otp" inputmode="numeric" maxlength="6" value="{{ old('otp') }}" required
                                placeholder="123456"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 font-mono text-sm tracking-widest text-gray-800 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Password Baru <span class="text-error-500">*</span>
                            </label>
                            <input type="password" name="password" required placeholder="Minimal 8 karakter"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Konfirmasi Password Baru <span class="text-error-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <button type="submit"
                            class="bg-brand-500 hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                            Simpan Password Baru
                        </button>
                    </form>

                    <div class="mt-4 text-sm text-gray-700 dark:text-gray-400">
                        <a href="{{ route('login') }}" class="text-brand-500 hover:text-brand-600 font-semibold">Kembali ke Sign In</a>
                    </div>
                </div>
            </div>

            <div class="bg-[#052B35] relative hidden h-full w-full items-center lg:grid lg:w-1/2">
                <div class="z-1 flex items-center justify-center">
                    <x-common.common-grid-shape />
                    <div class="flex max-w-xs flex-col items-center">
                        <div class="mb-4 block">
                            <img src="/images/front-end/logo2.png" alt="Logo" />
                        </div>
                        <p class="text-center text-gray-400 dark:text-white/60">
                            Admin Company Profile<br>PT FASTLOG ERA MANDIRI
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
