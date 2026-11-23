@extends('admin.layout')

@section('title', 'Dashboard -  E-Certify')
@section('heading', 'Dashboard ')
@section('subheading', 'Ringkasan aktivitas pembuatan sertifikat dan pengguna sistem')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Total User</div>
            <div class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_users'] }}</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Total Kegiatan (Batch)</div>
            <div class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_batches'] }}</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Total Sertifikat Terbit</div>
            <div class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_certificates'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">5 Kegiatan Terbaru</h2>
            <a href="{{ route('admin.batches.index') }}" class="text-sm text-amber-600 hover:underline font-medium">
                Lihat semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Nama Kegiatan</th>
                        <th class="py-3 px-4">Organisasi</th>
                        <th class="py-3 px-4">Template</th>
                        <th class="py-3 px-4">Peserta</th>
                        <th class="py-3 px-4">Dibuat Oleh</th>
                        <th class="py-3 px-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentBatches as $batch)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $batch->event_name ?: '-' }}</td>
                            <td class="py-3 px-4">{{ $batch->organization_name ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-700 font-medium">
                                    {{ $batch->template }}
                                </span>
                            </td>
                            <td class="py-3 px-4">{{ $batch->certificates_count }}</td>
                            <td class="py-3 px-4">{{ $batch->user->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $batch->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-slate-400">
                                Belum ada kegiatan yang tersimpan ke database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection