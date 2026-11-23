@extends('admin.layout')

@section('title', 'Data Sertifikat - CMS E-Certify')
@section('heading', 'Data Sertifikat')
@section('subheading', 'Kelola seluruh sertifikat peserta, unduh ulang PDF, atau hapus data')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('admin.certificates.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama peserta, instansi, nomor..."
                       class="w-full sm:w-80 px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400">
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('admin.certificates.index') }}" class="text-sm text-slate-500 hover:underline px-2">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">No. Sertifikat</th>
                        <th class="py-3 px-4">Kode Verifikasi</th>
                        <th class="py-3 px-4">Nama Peserta</th>
                        <th class="py-3 px-4">Asal Instansi</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Unduhan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($certificates as $cert)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-mono text-xs text-slate-700">{{ $cert->certificate_number }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-amber-700">{{ $cert->verification_code }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $cert->recipient_name }}</td>
                            <td class="py-3 px-4">{{ $cert->institution ?: '-' }}</td>
                            <td class="py-3 px-4">{{ $cert->batch->event_name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $cert->download_count }}x</td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.certificates.download', $cert) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                    Unduh PDF
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.certificates.destroy', $cert) }}"
                                      class="inline"
                                      onsubmit="return confirm('Hapus data sertifikat milik {{ $cert->recipient_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-slate-400">
                                Tidak ada data sertifikat ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($certificates->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>
@endsection