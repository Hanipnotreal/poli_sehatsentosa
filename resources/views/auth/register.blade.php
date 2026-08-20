@extends('layouts.app')

@section('title', 'Daftar — Poliklinik Sehat Sentosa')

@section('content')

    <section class="min-h-[calc(100vh-70px)] flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">

            <!-- Card Glass -->
            <div class="auth-card glass rounded-3xl shadow-2xl shadow-teal-900/10 px-8 py-10 sm:px-10">

                <!-- Logo kecil -->
                <div class="flex justify-center mb-6">
                    <img src="{{ asset('images/logo-sehatsentosa.png') }}" alt="Logo Poliklinik Sehat Sentosa" class="w-11 h-11 object-contain">
                </div>

                <h1 class="text-2xl font-bold text-slate-800 text-center tracking-tight">Buat Akun Baru</h1>
                <p class="mt-2 text-sm text-slate-500 text-center">
                    Daftar untuk mulai membuat janji temu dengan dokter kami.
                </p>

                <form method="POST" action="{{ route('register.post') }}" class="mt-8 space-y-5">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="auth-field">
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Nama lengkap Anda"
                            required
                            class="w-full px-4 py-3 rounded-xl bg-white/60 border border-white/70 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-400 focus:bg-white/90 transition-all"
                        >
                    </div>

                    <!-- Email -->
                    <div class="auth-field">
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            required
                            class="w-full px-4 py-3 rounded-xl bg-white/60 border border-white/70 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-400 focus:bg-white/90 transition-all"
                        >
                    </div>

                    <!-- Password -->
                    <div class="auth-field">
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                            class="w-full px-4 py-3 rounded-xl bg-white/60 border border-white/70 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-400 focus:bg-white/90 transition-all"
                        >
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="auth-field">
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Konfirmasi Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required
                            class="w-full px-4 py-3 rounded-xl bg-white/60 border border-white/70 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-400 focus:bg-white/90 transition-all"
                        >
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="auth-field w-full py-3.5 bg-gradient-to-r from-teal-500 to-teal-600 text-white text-sm font-semibold rounded-xl hover:shadow-xl hover:shadow-teal-600/30 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                        Daftar
                    </button>
                </form>

                <p class="auth-field mt-8 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:text-teal-700">
                        Masuk di sini
                    </a>
                </p>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} Poliklinik Sehat Sentosa. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.gsap) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('.auth-card', { opacity: 0, y: 40, scale: 0.96, duration: 0.7 })
            .from('.auth-field', { opacity: 0, y: 15, duration: 0.5, stagger: 0.06 }, '-=0.3');
    }
});
</script>
@endpush