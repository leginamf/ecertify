@extends('admin.layout')

@section('title', 'Detail Kegiatan - CMS E-Certify')
@section('heading', $batch->event_name ?: 'Detail Kegiatan #' . $batch->id)
@section('subheading', 'Detail data kegiatan (batch) dan daftar sertifikat peserta')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.batches.index') }}"
           class="text-sm font-semibold text-[#7C4D2B] hover:underline">
            ← Kembali ke Data Kegiatan
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.batches.edit', $batch) }}"
               class="wb-action-soft btn px-4 py-2 text-xs font-semibold rounded-lg bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                Edit Kegiatan
            </a>
            <form method="POST"
                  action="{{ route('admin.batches.destroy', $batch) }}"
                  onsubmit="return confirm('Hapus kegiatan {{ $batch->event_name ?: '#' . $batch->id }} beserta seluruh sertifikat di dalamnya?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                    Hapus Kegiatan
                </button>
            </form>
        </div>
    </div>

    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-6 shadow-sm mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Organisasi</div>
                <div class="mt-1 font-medium text-[#2B1D14]">{{ $batch->organization_name ?: '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Tanggal Kegiatan</div>
                <div class="mt-1 font-medium text-[#2B1D14]">{{ $batch->event_date ? $batch->event_date->format('d/m/Y') : '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Template</div>
                <div class="mt-1">
                    <span class="wb-pill px-2.5 py-1 text-xs rounded-full bg-[#EFE5D8] text-[#633B1F] font-medium">
                        {{ $batch->template }}
                    </span>
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Penandatangan</div>
                <div class="mt-1 font-medium text-[#2B1D14]">{{ $batch->signer_name ?: '-' }}</div>
                <div class="text-xs text-[#8A7465]">{{ $batch->signer_position ?: '' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Pembuat</div>
                <div class="mt-1 font-medium text-[#2B1D14]">{{ $batch->user->name ?? '-' }}</div>
                <div class="text-xs text-[#8A7465]">{{ $batch->user->email ?? '' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8A7465] uppercase">Total Sertifikat</div>
                <div class="mt-1 font-semibold text-[#7C4D2B]">{{ $batch->certificates->count() }} peserta</div>
            </div>
            @if ($batch->description)
                <div class="sm:col-span-3 pt-2 border-t border-[#F0E8DE]">
                    <div class="text-xs font-semibold text-[#8A7465] uppercase">Deskripsi</div>
                    <div class="mt-1 text-[#5C483B]">{{ $batch->description }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E6DCD0] bg-[#FDFBF8] flex items-center justify-between">
            <h2 class="font-semibold text-[#2B1D14]">Daftar Sertifikat Peserta</h2>
            <a href="{{ route('admin.batches.edit', $batch) }}" class="text-xs font-semibold text-[#7C4D2B] hover:underline">
                Kelola Peserta
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F7F1E9] text-[#6F5B4D] border-b border-[#E6DCD0]">
                    <tr>
                        <th class="py-3 px-4">No. Sertifikat</th>
                        <th class="py-3 px-4">Kode Verifikasi</th>
                        <th class="py-3 px-4">Nama Peserta</th>
                        <th class="py-3 px-4">Asal Instansi</th>
                        <th class="py-3 px-4">Unduhan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($batch->certificates as $cert)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 font-mono text-xs text-[#5C483B]">{{ $cert->certificate_number }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-[#7C4D2B] font-semibold">{{ $cert->verification_code }}</td>
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $cert->recipient_name }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">{{ $cert->institution ?: '-' }}</td>
                            <td class="py-3 px-4 text-[#2B1D14] font-medium">{{ $cert->download_count }}x</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.certificates.download', $cert) }}"
                                   class="wb-action-soft inline-block px-3 py-1.5 text-xs font-semibold rounded-md bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                                    Unduh PDF
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.certificates.destroy', $cert) }}"
                                      class="inline"
                                      onsubmit="return confirm('Hapus sertifikat milik {{ $cert->recipient_name }}?')">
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
                            <td colspan="6" class="py-8 px-4 text-center text-[#968172]">
                                Belum ada sertifikat pada kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
