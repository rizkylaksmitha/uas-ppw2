@extends('base')
@section('title','Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')
@section('content')
    <section class="p-4 bg-white rounded-lg min-h-[50vh]">
        <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Data Pegawai</h1>
        
        <div class="mx-auto max-w-screen-xl">
            @if(session('success'))
                <div class="mb-4 flex items-center p-4 text-green-800 rounded-lg bg-green-50 border border-green-300 shadow-sm">
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            <div class="mb-4 p-3 bg-gray-50 border-l-4 border-blue-500 rounded-r-md">
                <p class="text-sm text-gray-700 font-semibold">
                    Total Pegawai Terdaftar: <span class="text-blue-600 text-lg ml-1">{{ $jumlahPegawai ?? 0 }}</span> orang
                </p>
            </div>

            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('pegawai.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                    Tambah Pegawai
                </a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">No</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($data as $k => $d)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $d->nama }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $d->email }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex">
                                    <a href="{{ route('pegawai.edit', $d->id) }}" class="border border-gray-300 px-3 py-1 text-blue-600 hover:bg-blue-50 rounded-l-md text-xs">Edit</a>
                                    <form action="{{ route('pegawai.destroy', $d->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="border border-l-0 border-gray-300 px-3 py-1 text-red-600 hover:bg-red-50 rounded-r-md text-xs" onclick="return confirm('Hapus data ini?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada data pegawai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $data->links() }}
            </div>
        </div>
    </section>
@endsection