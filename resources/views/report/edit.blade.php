@extends('app')

@section('content')

<div class="p-10">

    <form action="{{ route('report.update', $laporan->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input type="text"
            name="judul_laporan"
            value="{{ $laporan->judul_laporan }}">

        <textarea name="deskripsi">{{ $laporan->deskripsi }}</textarea>

        <select name="status">
            <option value="Menunggu">Menunggu</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select>

        <button type="submit">
            Update
        </button>

    </form>

</div>

@endsection