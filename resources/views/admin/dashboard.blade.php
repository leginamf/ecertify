@extends('admin.layout')

@section('title', 'Dashboard -  E-Certify')
@section('heading', 'Dashboard ')
@section('subheading', 'Ringkasan aktivitas pembuatan sertifikat dan pengguna sistem')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-5 shadow-sm border-t-4 border-t-[#7C4D2B] transition hover:shadow">
            <div class="text-xs font-semibold text-[#7C6659] uppercase tracking-wider">Total User</div>
            <div class="text-3xl font-bold text-[#241710] mt-2">{{ $stats['total_users'] }}</div>
        </div>

        <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-5 shadow-sm border-t-4 border-t-[#A47148] transition hover:shadow">
            <div class="text-xs font-semibold text-[#7C6659] uppercase tracking-wider">Total Kegiatan (Batch)</div>
            <div class="text-3xl font-bold text-[#241710] mt-2">{{ $stats['total_batches'] }}</div>
        </div>

        <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-5 shadow-sm border-t-4 border-t-[#C2956B] transition hover:shadow">
            <div class="text-xs font-semibold text-[#7C6659] uppercase tracking-wider">Total Sertifikat Terbit</div>
            <div class="text-3xl font-bold text-[#241710] mt-2">{{ $stats['total_certificates'] }}</div>
        </div>
    </div>

    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E6DCD0] bg-[#FDFBF8] flex items-center justify-between">
            <h2 class="font-semibold text-[#2B1D14]">5 Kegiatan Terbaru</h2>
            <a href="{{ route('admin.batches.index') }}" class="text-sm text-[#7C4D2B] hover:text-[#633B1F] hover:underline font-semibold">
                Lihat semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F7F1E9] text-[#6F5B4D] border-b border-[#E6DCD0]">
                    <tr>
                        <th class="py-3 px-4">Nama Kegiatan</th>
                        <th class="py-3 px-4">Organisasi</th>
                        <th class="py-3 px-4">Template</th>
                        <th class="py-3 px-4">Peserta</th>
                        <th class="py-3 px-4">Dibuat Oleh</th>
                        <th class="py-3 px-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($recentBatches as $batch)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $batch->event_name ?: '-' }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $batch->organization_name ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="wb-pill px-2.5 py-1 text-xs rounded-full bg-[#EFE5D8] text-[#633B1F] font-medium">
                                    {{ $batch->template }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#2B1D14]">{{ $batch->certificates_count }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $batch->user->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-[#8A7465]">{{ $batch->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-[#968172]">
                                Belum ada kegiatan yang tersimpan ke database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
