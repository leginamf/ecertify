@extends('admin.layout')

@section('title', 'Data Sertifikat - CMS E-Certify')
@section('heading', 'Data Sertifikat')
@section('subheading', 'Kelola seluruh sertifikat peserta, unduh ulang PDF, atau hapus data')

@section('content')
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#E6DCD0] bg-[#FDFBF8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('admin.certificates.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama peserta, instansi, nomor..."
                       class="w-full sm:w-80 px-3.5 py-2 text-sm border border-[#D6C7B7] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#A47148]">
                <button type="submit"
                        class="wb-btn-primary px-4 py-2 text-sm font-semibold bg-[#7C4D2B] text-white rounded-lg hover:bg-[#633B1F] transition">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('admin.certificates.index') }}" class="text-sm text-[#7C4D2B] hover:underline px-2 font-medium">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F7F1E9] text-[#6F5B4D] border-b border-[#E6DCD0]">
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
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($certificates as $cert)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 font-mono text-xs text-[#5C483B]">{{ $cert->certificate_number }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-[#7C4D2B] font-semibold">{{ $cert->verification_code }}</td>
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $cert->recipient_name }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $cert->institution ?: '-' }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $cert->batch->event_name ?? '-' }}</td>
                            <td class="py-3 px-4 text-[#2B1D14] font-medium">{{ $cert->download_count }}x</td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.certificates.download', $cert) }}"
                                   class="wb-action-soft inline-block px-3 py-1.5 text-xs font-semibold rounded-md bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                                    Unduh PDF
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.certificates.destroy', $cert) }}"
                                      class="inline"
                                      onsubmit="return confirm('Hapus data sertifikat milik {{ $cert->recipient_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-[#968172]">
                                Tidak ada data sertifikat ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($certificates->hasPages())
            <div class="px-6 py-4 border-t border-[#E6DCD0] bg-[#FDFBF8]">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>
@endsection
