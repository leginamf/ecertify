@extends('admin.layout')

@section('title', 'Data Kegiatan - CMS E-Certify')
@section('heading', 'Data Kegiatan (Batch)')
@section('subheading', 'Kelola kumpulan sertifikat berdasarkan unggahan Excel dan input kegiatan')

@section('content')
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#E6DCD0] bg-[#FDFBF8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('admin.batches.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kegiatan, organisasi, penandatangan..."
                       class="w-full sm:w-80 px-3.5 py-2 text-sm border border-[#D6C7B7] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#A47148]">
                <button type="submit"
                        class="wb-btn-primary px-4 py-2 text-sm font-semibold bg-[#7C4D2B] text-white rounded-lg hover:bg-[#633B1F] transition">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('admin.batches.index') }}" class="text-sm text-[#7C4D2B] hover:underline px-2 font-medium">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.batches.create') }}"
               class="wb-btn-primary btn px-4 py-2 text-sm font-semibold bg-[#7C4D2B] text-white rounded-lg hover:bg-[#633B1F] transition whitespace-nowrap">
                + Tambah Kegiatan
            </a>
        </div>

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
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($batches as $batch)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 text-[#8A7465] font-medium">#{{ $batch->id }}</td>
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">
                                <a href="{{ route('admin.batches.show', $batch) }}" class="hover:text-[#7C4D2B] hover:underline">
                                    {{ $batch->event_name ?: '-' }}
                                </a>
                            </td>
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
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.batches.show', $batch) }}"
                                   class="inline-block px-2.5 py-1.5 text-xs font-semibold rounded-md bg-[#F6F0E8] text-[#5C483B] hover:bg-[#EFE5D8] transition">
                                    Detail
                                </a>
                                <a href="{{ route('admin.batches.edit', $batch) }}"
                                   class="wb-action-soft inline-block px-2.5 py-1.5 text-xs font-semibold rounded-md bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                                    Edit
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.batches.destroy', $batch) }}"
                                      class="inline"
                                      onsubmit="return confirm('Hapus kegiatan {{ $batch->event_name ?: '#' . $batch->id }} beserta seluruh sertifikat di dalamnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1.5 text-xs font-semibold rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 px-4 text-center text-[#968172]">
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
