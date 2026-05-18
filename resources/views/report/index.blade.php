@extends('app')

@section('content')

<div class="min-h-screen bg-slate-50 p-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900">Report Dashboard</h1>
            <p class="text-slate-500">Kelola laporan dengan cepat dan rapi</p>
        </div>

        <button onclick="openCreateModal()"
            class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-bold shadow">
            + Tambah Report
        </button>
    </div>

    <!-- STAT -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-slate-400 text-sm">Total</p>
            <h2 class="text-2xl font-bold">{{ $laporans->count() }}</h2>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-slate-400 text-sm">Pending</p>
            <h2 class="text-2xl font-bold text-yellow-500">
                {{ $laporans->where('status','Pending')->count() }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-slate-400 text-sm">Proses</p>
            <h2 class="text-2xl font-bold text-blue-500">
                {{ $laporans->where('status','PROSES')->count() }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-slate-400 text-sm">Selesai</p>
            <h2 class="text-2xl font-bold text-green-500">
                {{ $laporans->where('status','SELESAI')->count() }}
            </h2>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="p-4 text-left">Judul</th>
                    <th>Kategori</th>
                    <th>Urgensi</th>
                    <th>Status</th>
                    <th class="text-right p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($laporans as $laporan)
                <tr class="border-t hover:bg-slate-50">

                    <td class="p-4 font-semibold text-slate-800">
                        {{ $laporan->judul_laporan }}
                    </td>

                    <td>{{ $laporan->kategori }}</td>

                    <td>{{ $laporan->urgensi }}</td>

                    <td>
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $laporan->status == 'SELESAI' ? 'bg-green-100 text-green-600' :
                           ($laporan->status == 'PROSES' ? 'bg-blue-100 text-blue-600' :
                           'bg-yellow-100 text-yellow-600') }}">
                            {{ $laporan->status }}
                        </span>
                    </td>

                    <td class="p-4 text-right flex justify-end gap-2">

                        <!-- EDIT -->
                        <button
                            onclick="openEditModal(
                                {{ $laporan->id }},
                                '{{ $laporan->judul_laporan }}',
                                '{{ $laporan->kategori }}',
                                '{{ $laporan->urgensi }}',
                                `{{ $laporan->deskripsi }}`
                            )"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">
                            Edit
                        </button>

                        <!-- DELETE -->
                        <form action="{{ route('report.destroy', $laporan->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg"
                                onclick="return confirm('Hapus data ini?')">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>
    </div>
</div>

<!-- ================= CREATE MODAL ================= -->
<div id="createModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6">

        <h2 class="text-xl font-bold mb-4">Tambah Report</h2>

        <form action="{{ route('report.store') }}" method="POST" class="space-y-3">
            @csrf

            <input name="judul_laporan" placeholder="Judul"
                class="w-full border p-3 rounded-xl">

            <input name="kategori" placeholder="Kategori"
                class="w-full border p-3 rounded-xl">

            <input name="urgensi" placeholder="Urgensi"
                class="w-full border p-3 rounded-xl">

            <textarea name="deskripsi" placeholder="Deskripsi"
                class="w-full border p-3 rounded-xl"></textarea>

            <button class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-bold">
                Simpan
            </button>
        </form>

    </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6">

        <h2 class="text-xl font-bold mb-4">Edit Report</h2>

        <form id="editForm" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <input id="e_judul" name="judul_laporan"
                class="w-full border p-3 rounded-xl">

            <input id="e_kategori" name="kategori"
                class="w-full border p-3 rounded-xl">

            <input id="e_urgensi" name="urgensi"
                class="w-full border p-3 rounded-xl">

            <textarea id="e_deskripsi" name="deskripsi"
                class="w-full border p-3 rounded-xl"></textarea>

            <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl font-bold">
                Update
            </button>

        </form>

    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function openEditModal(id, judul, kategori, urgensi, deskripsi) {
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editForm').action = '/report/' + id;

    document.getElementById('e_judul').value = judul;
    document.getElementById('e_kategori').value = kategori;
    document.getElementById('e_urgensi').value = urgensi;
    document.getElementById('e_deskripsi').value = deskripsi;
}
</script>

@endsection 