@extends('admin.layout')

@section('title', 'Data Kegiatan - CMS E-Certify')
@section('heading', 'Data Kegiatan (Batch)')
@section('subheading', 'Daftar kumpulan sertifikat berdasarkan unggahan Excel dan form kegiatan user')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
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
                <tbody class="divide-y divide-slate-100">
                    @forelse ($batches as $batch)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 text-slate-500">#{{ $batch->id }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $batch->event_name ?: '-' }}</td>
                            <td class="py-3 px-4">{{ $batch->organization_name ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <div>{{ $batch->signer_name ?: '-' }}</div>
                                <div class="text-xs text-slate-400">{{ $batch->signer_position }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-700 font-medium">
                                    {{ $batch->template }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold">{{ $batch->certificates_count }}</td>
                            <td class="py-3 px-4">{{ $batch->user->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $batch->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-slate-400">
                                Belum ada data kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($batches->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $batches->links() }}
            </div>
        @endif
    </div>
@endsection