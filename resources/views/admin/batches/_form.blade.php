@if ($errors->any())
    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $isEdit = isset($batch);
    $initialParticipants = old('participants');
    if (!is_array($initialParticipants)) {
        if ($isEdit && $batch->certificates->count() > 0) {
            $initialParticipants = $batch->certificates->map(fn ($cert) => [
                'id' => $cert->id,
                'certificate_number' => $cert->certificate_number,
                'name' => $cert->recipient_name,
                'institution' => $cert->institution,
            ])->values()->all();
        } else {
            $initialParticipants = $isEdit ? [] : [['name' => '', 'institution' => '']];
        }
    }
@endphp

@if ($isEdit)
    <input type="hidden" name="sync_participants" value="1">
@endif

<div class="space-y-6">
    <!-- Informasi Kegiatan -->
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-6 shadow-sm">
        <h2 class="font-semibold text-[#2B1D14] text-base mb-4">Informasi Kegiatan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="event_name" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Nama Kegiatan <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="event_name"
                       name="event_name"
                       value="{{ old('event_name', $batch->event_name ?? '') }}"
                       placeholder="Contoh: Seminar Nasional Teknologi"
                       required>
            </div>

            <div>
                <label for="organization_name" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Organisasi / Penyelenggara
                </label>
                <input type="text"
                       id="organization_name"
                       name="organization_name"
                       value="{{ old('organization_name', $batch->organization_name ?? '') }}"
                       placeholder="Contoh: Politeknik Mardira Indonesia">
            </div>

            <div>
                <label for="event_date" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Tanggal Kegiatan
                </label>
                <input type="date"
                       id="event_date"
                       name="event_date"
                       value="{{ old('event_date', isset($batch?->event_date) ? $batch->event_date->format('Y-m-d') : '') }}">
            </div>

            <div>
                <label for="template" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Template Sertifikat <span class="text-rose-600">*</span>
                </label>
                <select id="template" name="template" required>
                    @foreach ($templateOptions as $slug => $label)
                        <option value="{{ $slug }}" {{ old('template', $batch->template ?? '') === $slug ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="user_id" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Pembuat (Akun User) <span class="text-rose-600">*</span>
                </label>
                <select id="user_id" name="user_id" required>
                    @foreach ($users as $usr)
                        <option value="{{ $usr->id }}" {{ (int) old('user_id', $batch->user_id ?? auth()->id()) === (int) $usr->id ? 'selected' : '' }}>
                            {{ $usr->name }} ({{ $usr->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Deskripsi Kegiatan
                </label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          placeholder="Deskripsi singkat yang tampil di sertifikat...">{{ old('description', $batch->description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <!-- Data Penandatangan -->
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-6 shadow-sm">
        <h2 class="font-semibold text-[#2B1D14] text-base mb-4">Data Penandatangan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="signer_name" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Nama Penandatangan
                </label>
                <input type="text"
                       id="signer_name"
                       name="signer_name"
                       value="{{ old('signer_name', $batch->signer_name ?? '') }}"
                       placeholder="Contoh: Dr. Budi Santoso, M.T.">
            </div>

            <div>
                <label for="signer_position" class="block text-xs font-semibold text-[#6F5B4D] mb-1">
                    Jabatan Penandatangan
                </label>
                <input type="text"
                       id="signer_position"
                       name="signer_position"
                       value="{{ old('signer_position', $batch->signer_position ?? '') }}"
                       placeholder="Contoh: Ketua Pelaksana">
            </div>
        </div>
    </div>

    <!-- Daftar Peserta / Sertifikat -->
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-semibold text-[#2B1D14] text-base">Daftar Peserta (Sertifikat)</h2>
                <p class="text-xs text-[#735E50] mt-0.5">Tambahkan, ubah, atau hapus peserta yang terdaftar pada kegiatan ini.</p>
            </div>
            <button type="button"
                    id="add-batch-participant"
                    class="wb-action-soft px-3.5 py-2 text-xs font-semibold rounded-lg bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                + Tambah Peserta
            </button>
        </div>

        <div id="batch-participants-list" class="space-y-3">
            @forelse ($initialParticipants as $idx => $row)
                <div class="p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DCD0]" data-batch-participant>
                    <input type="hidden"
                           name="participants[{{ $idx }}][id]"
                           value="{{ $row['id'] ?? '' }}"
                           data-field="id">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#2B1D14]" data-participant-label>Peserta {{ $idx + 1 }}</span>
                            @if (!empty($row['certificate_number']))
                                <span class="px-2 py-0.5 text-xs font-mono rounded-full bg-[#EFE5D8] text-[#633B1F]">
                                    {{ $row['certificate_number'] }}
                                </span>
                            @endif
                        </div>
                        <button type="button"
                                class="px-2.5 py-1 text-xs font-semibold rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 transition"
                                data-remove-batch-participant>
                            Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <input type="text"
                                   name="participants[{{ $idx }}][name]"
                                   value="{{ $row['name'] ?? '' }}"
                                   placeholder="Nama Peserta"
                                   data-field="name">
                        </div>
                        <div>
                            <input type="text"
                                   name="participants[{{ $idx }}][institution]"
                                   value="{{ $row['institution'] ?? '' }}"
                                   placeholder="Asal Instansi"
                                   data-field="institution">
                        </div>
                    </div>
                </div>
            @empty
                <p id="empty-participants-hint" class="text-xs text-[#968172] py-2">
                    Belum ada peserta di kegiatan ini. Klik "+ Tambah Peserta" untuk menambahkan.
                </p>
            @endforelse
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.batches.index') }}"
           class="btn px-4 py-2.5 text-sm font-semibold rounded-lg bg-[#EFE5D8] text-[#5C483B] hover:bg-[#E3D2BE] transition">
            Batal
        </a>
        <button type="submit"
                class="wb-btn-primary px-5 py-2.5 text-sm font-semibold bg-[#7C4D2B] text-white rounded-lg hover:bg-[#633B1F] transition">
            {{ $submitLabel ?? 'Simpan Kegiatan' }}
        </button>
    </div>
</div>

<script>
    (function () {
        const list = document.getElementById('batch-participants-list');
        const addBtn = document.getElementById('add-batch-participant');
        if (!list || !addBtn) return;

        function reindexParticipants() {
            const rows = list.querySelectorAll('[data-batch-participant]');
            const emptyHint = document.getElementById('empty-participants-hint');
            if (emptyHint) {
                emptyHint.style.display = rows.length ? 'none' : 'block';
            }

            rows.forEach((row, index) => {
                const label = row.querySelector('[data-participant-label]');
                const idInput = row.querySelector('[data-field="id"]');
                const nameInput = row.querySelector('[data-field="name"]');
                const instInput = row.querySelector('[data-field="institution"]');

                if (label) label.textContent = `Peserta ${index + 1}`;
                if (idInput) idInput.name = `participants[${index}][id]`;
                if (nameInput) nameInput.name = `participants[${index}][name]`;
                if (instInput) instInput.name = `participants[${index}][institution]`;
            });
        }

        addBtn.addEventListener('click', function () {
            const index = list.querySelectorAll('[data-batch-participant]').length;
            const wrapper = document.createElement('div');
            wrapper.className = 'p-4 rounded-xl bg-[#FAF7F2] border border-[#E6DCD0]';
            wrapper.setAttribute('data-batch-participant', '');
            wrapper.innerHTML = `
                <input type="hidden" name="participants[${index}][id]" value="" data-field="id">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-[#2B1D14]" data-participant-label>Peserta ${index + 1}</span>
                    <button type="button"
                            class="px-2.5 py-1 text-xs font-semibold rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 transition"
                            data-remove-batch-participant>
                        Hapus
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <input type="text" name="participants[${index}][name]" placeholder="Nama Peserta" data-field="name">
                    </div>
                    <div>
                        <input type="text" name="participants[${index}][institution]" placeholder="Asal Instansi" data-field="institution">
                    </div>
                </div>
            `;
            list.appendChild(wrapper);
            reindexParticipants();
        });

        list.addEventListener('click', function (event) {
            const btn = event.target.closest('[data-remove-batch-participant]');
            if (!btn) return;
            btn.closest('[data-batch-participant]').remove();
            reindexParticipants();
        });

        reindexParticipants();
    })();
</script>
