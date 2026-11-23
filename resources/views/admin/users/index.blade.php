@extends('admin.layout')

@section('title', 'Pengguna & Kuota - CMS E-Certify')
@section('heading', 'Pengguna & Kuota')
@section('subheading', 'Pantau akun terdaftar, jumlah sertifikat terbit, dan reset kuota gratis')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Total Sertifikat</th>
                        <th class="py-3 px-4">Kuota Gratis Terpakai</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $user->email }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs rounded-full font-medium {{ $user->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-3 px-4">{{ $user->certificates_count }}</td>
                            <td class="py-3 px-4">{{ $user->free_certificates_used }} / 5</td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST"
                                      action="{{ route('admin.users.reset-quota', $user) }}"
                                      class="inline"
                                      onsubmit="return confirm('Reset kuota gratis {{ $user->name }} menjadi 0?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium rounded-md bg-amber-50 text-amber-700 hover:bg-amber-100 transition">
                                        Reset Kuota
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-slate-400">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection