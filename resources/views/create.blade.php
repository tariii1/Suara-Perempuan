@extends('app')

@section('content')

<div class="p-10">
    <div class="bg-white p-10 rounded-3xl shadow">

        <h1 class="text-3xl font-black mb-8">
            Tambah Laporan
        </h1>

        <form action="{{ route('report.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label>Judul Laporan</label>
                <input type="text"
                       name="judul_laporan"
                       class="w-full border p-4 rounded-xl">
            </div>

            <div class="mb-5">
                <label>Kategori</label>

                <select name="kategori"
                        class="w-full border p-4 rounded-xl">
                    <option value="KDRT">KDRT</option>
                    <option value="Pelecehan">Pelecehan</option>
                    <option value="Diskriminasi">Diskriminasi</option>
                </select>
            </div>

            <div class="mb-5">
                <label>Urgensi</label>

                <select name="urgensi"
                        class="w-full border p-4 rounded-xl">
                    <option value="Rendah">Rendah</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Tinggi">Tinggi</option>
                </select>
            </div>

            <div class="mb-5">
                <label>Deskripsi</label>

                <textarea name="deskripsi"
                          class="w-full border p-4 rounded-xl"
                          rows="5"></textarea>
            </div>

            <button class="bg-rose-500 text-white px-8 py-4 rounded-2xl">
                Simpan
            </button>
        </form>

    </div>
</div>

@endsection