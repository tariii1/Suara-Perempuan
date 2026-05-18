@extends('app')

@section('content')

<div class="p-10">

    <form action="{{ route('report.store') }}" method="POST">

        @csrf

        <input type="text"
            name="judul_laporan"
            placeholder="Judul Laporan">

        <select name="kategori">
            <option value="KDRT">KDRT</option>
            <option value="Pelecehan">Pelecehan</option>
        </select>

        <select name="urgensi">
            <option value="Rendah">Rendah</option>
            <option value="Sedang">Sedang</option>
            <option value="Tinggi">Tinggi</option>
        </select>

        <textarea name="deskripsi"></textarea>

        <button type="submit">
            Simpan
        </button>

    </form>

</div>

@endsection