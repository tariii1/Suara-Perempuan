@extends('app')

@section('content')

<!-- HOME PAGE -->
<section x-show="activeTab === 'home'" 
         x-transition:enter="transition ease-out duration-500" 
         x-transition:enter-start="opacity-0 translate-y-4" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         class="relative min-h-screen bg-gradient-to-b from-rose-50/40 via-white to-white overflow-hidden">

    <!-- Decorative blur -->
    <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-rose-200/30 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-indigo-200/30 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 pt-28 pb-32 text-center">

        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-white border border-rose-100 shadow-sm mb-10">
            <span class="w-2 h-2 bg-rose-500 rounded-full animate-pulse"></span>
            <span class="text-rose-600 font-black text-[11px] tracking-[0.2em] uppercase">
                Platform Aman & Terpercaya
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-5xl md:text-7xl font-black leading-[1.05] tracking-tight text-slate-900 mb-8">
            Suaramu adalah <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-600 via-fuchsia-600 to-indigo-600">
                Kekuatan Perubahan
            </span>
        </h1>

        <!-- Description -->
        <p class="max-w-2xl mx-auto text-lg md:text-xl text-slate-500 font-medium leading-relaxed mb-12">
            SuaraPerempuan menyediakan ruang aman, anonim, dan terlindungi untuk melaporkan kekerasan, pelecehan, dan diskriminasi.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
<!-- 
            <button @click="showModal = true"
                class="px-10 py-5 rounded-2xl bg-rose-600 text-white font-black text-lg shadow-lg shadow-rose-200 hover:bg-rose-700 hover:scale-105 transition-all active:scale-95 flex items-center gap-3">
                Buat Laporan
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button> -->
<!-- 
            <button @click="activeTab = 'tentang'"
                class="px-10 py-5 rounded-2xl bg-white border border-slate-200 text-slate-700 font-black text-lg hover:bg-slate-50 hover:scale-105 transition-all">
                Lihat Dashboard
            </button> -->

        </div>

        <!-- Feature Cards -->
        <div class="grid md:grid-cols-3 gap-8 mt-24 text-left">

            <div class="bg-white rounded-3xl p-10 shadow-sm border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6">
                    ⚡
                </div>
                <h3 class="text-xl font-black mb-2">Respon Cepat</h3>
                <p class="text-slate-500">Laporan diproses dalam waktu singkat oleh tim profesional.</p>
            </div>

            <div class="bg-white rounded-3xl p-10 shadow-sm border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                    🔒
                </div>
                <h3 class="text-xl font-black mb-2">Privasi Aman</h3>
                <p class="text-slate-500">Data pelapor dilindungi dengan sistem keamanan tinggi.</p>
            </div>

            <div class="bg-white rounded-3xl p-10 shadow-sm border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                    🤝
                </div>
                <h3 class="text-xl font-black mb-2">Pendampingan</h3>
                <p class="text-slate-500">Bantuan hukum & psikolog untuk korban.</p>
            </div>

        </div>

    </div>
</section>

@endsection