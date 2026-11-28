@extends('admin.layout')

@section('title', 'Template Sertifikat - CMS E-Certify')
@section('heading', 'Template Sertifikat')
@section('subheading', 'Upload desain template sertifikat agar dapat dipilih oleh user sesuai event')

@section('content')
    @if ($errors->any())
        <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Upload Template -->
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-6 shadow-sm mb-8">
        <h2 class="font-semibold text-[#2B1D14] mb-4">Upload Template Baru</h2>
        <form method="POST"
              action="{{ route('admin.templates.store') }}"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-[#6F5B4D] mb-1">Nama Template</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Seminar Nasional Klasik"
                       required
                       class="w-full px-3.5 py-2 text-sm border border-[#D6C7B7] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#A47148]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#6F5B4D] mb-1">Kategori / Jenis Event</label>
                <input type="text"
                       name="category"
                       value="{{ old('category') }}"
                       placeholder="Contoh: Seminar, Workshop, Panitia"
                       class="w-full px-3.5 py-2 text-sm border border-[#D6C7B7] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#A47148]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#6F5B4D] mb-1">File Gambar Template (PNG/JPG/WEBP)</label>
                <input type="file"
                       name="template_image"
                       accept=".png,.jpg,.jpeg,.webp"
                       required
                       class="w-full text-sm text-[#6F5B4D] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFE5D8] file:text-[#633B1F] hover:file:bg-[#E3D2BE]">
            </div>

            <div class="md:col-span-3 flex justify-end">
                <button type="submit"
                        class="wb-btn-primary px-5 py-2.5 text-sm font-semibold bg-[#7C4D2B] text-white rounded-lg hover:bg-[#633B1F] transition">
                    Upload Template
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Template -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($templates as $tpl)
            <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden flex flex-col justify-between transition hover:shadow">
                <div>
                    <div class="aspect-video bg-[#F6F0E8] overflow-hidden border-b border-[#E6DCD0]">
                        <img src="{{ asset('storage/' . $tpl->image_path) }}"
                             alt="{{ $tpl->name }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-semibold text-[#2B1D14] truncate">{{ $tpl->name }}</h3>
                            <span class="px-2.5 py-0.5 text-xs rounded-full font-semibold {{ $tpl->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-[#EFE5D8] text-[#6F5B4D]' }}">
                                {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-xs text-[#6F5B4D] mt-1">Kategori: {{ $tpl->category ?: 'Umum' }}</p>
                        <p class="text-xs font-mono text-[#968172] mt-0.5">Slug: {{ $tpl->slug }}</p>
                    </div>
                </div>

                <div class="px-4 py-3 bg-[#FDFBF8] border-t border-[#EFE7DD] flex items-center justify-between gap-2">
                    <form method="POST" action="{{ route('admin.templates.toggle', $tpl) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="text-xs font-semibold text-[#7C4D2B] hover:underline">
                            {{ $tpl->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.templates.destroy', $tpl) }}"
                          onsubmit="return confirm('Hapus template {{ $tpl->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs font-semibold text-rose-600 hover:underline">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full wb-card bg-white rounded-xl border border-[#E6DCD0] p-8 text-center text-[#968172] text-sm">
                Belum ada template yang diupload oleh admin.
            </div>
        @endforelse
    </div>

    @if ($templates->hasPages())
        <div class="mt-6">
            {{ $templates->links() }}
        </div>
    @endif
@endsection
