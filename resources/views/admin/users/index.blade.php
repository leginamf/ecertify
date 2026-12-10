@extends('admin.layout')

@section('title', 'Pengguna & Kuota - CMS E-Certify')
@section('heading', 'Pengguna & Kuota')
@section('subheading', 'Pantau akun terdaftar, jumlah sertifikat terbit, dan reset kuota gratis')

@section('content')
    <div class="wb-card bg-white rounded-xl border border-[#E6DCD0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F7F1E9] text-[#6F5B4D] border-b border-[#E6DCD0]">
                    <tr>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Total Sertifikat</th>
                        <th class="py-3 px-4">Kuota Gratis Terpakai</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8DE]">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[#FCF9F4] transition">
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-[#6F5B4D]">{{ $user->email }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs rounded-full font-semibold {{ $user->role === 'admin' ? 'bg-[#7C4D2B] text-white' : 'bg-[#EFE5D8] text-[#633B1F]' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-[#2B1D14]">{{ $user->certificates_count }}</td>
                            <td class="py-3 px-4 text-[#5C483B]">
                                {{ $user->free_certificates_used }} / {{ $user->free_quota_limit ?? 5 }}
                                @if (($user->paid_quota ?? 0) > 0)
                                    <span class="ml-1 text-xs font-semibold text-[#7C4D2B]">(+{{ $user->paid_quota }} berbayar)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST"
                                      action="{{ route('admin.users.reset-quota', $user) }}"
                                      class="inline"
                                      onsubmit="return confirm('Reset kuota gratis {{ $user->name }} menjadi 0?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="wb-action-soft px-3 py-1.5 text-xs font-semibold rounded-md bg-[#EFE5D8] text-[#633B1F] hover:bg-[#E3D2BE] transition">
                                        Reset Kuota
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-[#968172]">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-[#E6DCD0] bg-[#FDFBF8]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
