@extends('admin.layout')

@section('title', 'Data Kegiatan - CMS E-Certify')
@section('heading', 'Data Kegiatan (Batch)')
@section('subheading', 'Daftar kumpulan sertifikat berdasarkan unggahan Excel dan form kegiatan user')

@section('content')
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F7F1E9] text-[#6F5B4D] border-b border-[#E6DCD0]">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Organisasi</th>
                        <th class="py-3 px-4">Penandatangan</th>
                        <th class="py-3 px-4">Template</th>
                        <th class="py-3 px-4">Jumlah Peserta</th>
                        <th class="py-3 px-4">Pembuat</th>
                        <th class="py-3 px-4">Waktu Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($batches as $batch)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 text-[#8A7465] font-medium">#{{ $batch->id }}</td>
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $batch->event_name ?: '-' }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $batch->organization_name ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="text-[#2B1D14] font-medium">{{ $batch->signer_name ?: '-' }}</div>
                                <div class="text-xs text-[#8A7465]">{{ $batch->signer_position }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="wb-pill px-2.5 py-1 text-xs rounded-full bg-[#EFE5D8] text-[#633B1F] font-medium">
                                    {{ $batch->template }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#2B1D14]">{{ $batch->certificates_count }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $batch->user->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-[#8A7465]">{{ $batch->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-[#968172]">
                                Belum ada data kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($batches->hasPages())
            <div class="px-6 py-4 border-t border-[#E6DCD0] bg-[#FDFBF8]">
                {{ $batches->links() }}
            </div>
        @endif
    </div>
@endsection
