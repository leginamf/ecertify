<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS E-Certify')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: #f1f5f9;
        color: #1e293b;
        line-height: 1.5;
    }
    a { color: inherit; text-decoration: none; }
    button, input, select, textarea { font-family: inherit; }

    /* Layout utama & Sidebar */
    .min-h-screen { min-height: 100vh; }
    .w-full { width: 100%; }
    .flex { display: flex; }
    .flex-col { flex-direction: column; }
    .flex-1 { flex: 1 1 0%; }
    .flex-shrink-0 { flex-shrink: 0; }
    .flex-wrap { flex-wrap: wrap; }
    .items-center { align-items: center; }
    .items-start { align-items: flex-start; }
    .justify-between { justify-content: space-between; }
    .justify-center { justify-content: center; }
    .gap-2 { gap: 0.5rem; }
    .gap-3 { gap: 0.75rem; }
    .gap-4 { gap: 1rem; }
    .gap-6 { gap: 1.5rem; }

    aside {
        width: 100%;
        background-color: #0f172a;
        color: #ffffff;
    }
    @media (min-width: 768px) {
        .md\:flex-row { flex-direction: row; }
        .md\:w-64 { width: 16rem; }
        aside { width: 16rem; flex-shrink: 0; }
    }

    .bg-slate-900 { background-color: #0f172a; }
    .bg-slate-800 { background-color: #1e293b; }
    .bg-slate-100 { background-color: #f1f5f9; }
    .bg-slate-50 { background-color: #f8fafc; }
    .bg-white { background-color: #ffffff; }
    .text-white { color: #ffffff; }
    .text-slate-800 { color: #1e293b; }
    .text-slate-700 { color: #334155; }
    .text-slate-600 { color: #475569; }
    .text-slate-500 { color: #64748b; }
    .text-slate-400 { color: #94a3b8; }
    .text-amber-400 { color: #fbbf24; }
    .text-blue-600 { color: #2563eb; }
    .text-emerald-700, .text-green-700 { color: #15803d; }
    .text-red-700 { color: #b91c1c; }

    .bg-blue-600 { background-color: #2563eb; color: #ffffff; }
    .bg-blue-600:hover { background-color: #1d4ed8; }
    .bg-emerald-600, .bg-green-600 { background-color: #059669; color: #ffffff; }
    .bg-red-600 { background-color: #dc2626; color: #ffffff; }
    .bg-emerald-100, .bg-green-100 { background-color: #dcfce7; }
    .bg-red-100 { background-color: #fee2e2; }
    .bg-amber-100 { background-color: #fef3c7; }
    .bg-blue-100 { background-color: #dbeafe; }

    /* Spacing, Border & Radius */
    .p-2 { padding: 0.5rem; }
    .p-3 { padding: 0.75rem; }
    .p-4 { padding: 1rem; }
    .p-5 { padding: 1.25rem; }
    .p-6 { padding: 1.5rem; }
    .px-3 { padding-left: 0.75rem; padding-right: 0.75rem; }
    .px-4 { padding-left: 1rem; padding-right: 1rem; }
    .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
    .py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
    .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
    .py-2\.5 { padding-top: 0.625rem; padding-bottom: 0.625rem; }
    .py-3 { padding-top: 0.75rem; padding-bottom: 0.75rem; }
    .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
    .py-5 { padding-top: 1.25rem; padding-bottom: 1.25rem; }

    .m-0 { margin: 0; }
    .mt-1 { margin-top: 0.25rem; }
    .mt-2 { margin-top: 0.5rem; }
    .mt-4 { margin-top: 1rem; }
    .mt-6 { margin-top: 1.5rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    .mb-3 { margin-bottom: 0.75rem; }
    .mb-4 { margin-bottom: 1rem; }
    .mb-6 { margin-bottom: 1.5rem; }

    .space-y-1 > * + * { margin-top: 0.25rem; }
    .space-y-2 > * + * { margin-top: 0.5rem; }
    .space-y-4 > * + * { margin-top: 1rem; }
    .space-y-6 > * + * { margin-top: 1.5rem; }

    .border { border: 1px solid #e2e8f0; }
    .border-t { border-top: 1px solid #e2e8f0; }
    .border-b { border-bottom: 1px solid #e2e8f0; }
    .border-slate-800 { border-color: #1e293b; }
    .border-slate-200 { border-color: #e2e8f0; }

    .rounded { border-radius: 0.25rem; }
    .rounded-md { border-radius: 0.375rem; }
    .rounded-lg { border-radius: 0.5rem; }
    .rounded-xl { border-radius: 0.75rem; }
    .rounded-full { border-radius: 9999px; }

    .shadow-sm { box-shadow: 0 1px 2px 0 rgba(15, 23, 42, 0.05); }
    .shadow { box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.1); }

    /* Typography */
    .text-xs { font-size: 0.75rem; line-height: 1rem; }
    .text-sm { font-size: 0.875rem; line-height: 1.25rem; }
    .text-base { font-size: 1rem; line-height: 1.5rem; }
    .text-lg { font-size: 1.125rem; line-height: 1.75rem; }
    .text-xl { font-size: 1.25rem; line-height: 1.75rem; }
    .text-2xl { font-size: 1.5rem; line-height: 2rem; }
    .text-3xl { font-size: 1.875rem; line-height: 2.25rem; }
    .font-medium { font-weight: 500; }
    .font-semibold { font-weight: 600; }
    .font-bold { font-weight: 700; }
    .uppercase { text-transform: uppercase; }
    .tracking-wide { letter-spacing: 0.025em; }
    .tracking-wider { letter-spacing: 0.05em; }
    .text-left { text-align: left; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }

    /* Grid & Tabel */
    .grid { display: grid; gap: 1rem; }
    .grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
    @media (min-width: 640px) {
        .sm\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .lg\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .lg\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    .overflow-x-auto { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 0.65rem 0.85rem; border-bottom: 1px solid #e2e8f0; text-align: left; }
    th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    tbody tr:hover { background-color: #f8fafc; }

    /* Form & Tombol */
    input[type="text"], input[type="email"], input[type="password"],
    input[type="number"], input[type="date"], input[type="file"],
    select, textarea {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 0.875rem;
    }
    button, .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.9rem;
        border-radius: 0.5rem;
        border: 1px solid transparent;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
    }
    aside nav a {
        display: block;
        padding: 0.6rem 0.85rem;
        border-radius: 0.5rem;
        color: #cbd5e1;
        font-size: 0.875rem;
    }
    aside nav a:hover {
        background-color: #1e293b;
        color: #ffffff;
    }
</style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-slate-900 text-white flex-shrink-0 flex flex-col justify-between">
            <div>
                <div class="px-6 py-5 border-b border-slate-800">
                    <div class="text-lg font-bold tracking-wide text-amber-400">E-CERTIFY</div>
                    <p class="text-xs text-slate-400 mt-0.5">Panel Administrasi</p>
                </div>

                <nav class="px-4 py-5 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.batches.index') }}"
                       class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.batches.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Data Kegiatan (Batch)
                    </a>
                    <a href="{{ route('admin.certificates.index') }}"
                       class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.certificates.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Data Sertifikat
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Pengguna & Kuota
                    </a>
                    <a href="{{ route('admin.templates.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.templates.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Template Sertifikat
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800 text-xs space-y-2">
                <div class="text-slate-300 font-medium truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="flex items-center justify-between gap-2 pt-1">
                    <a href="{{ route('home') }}" class="text-amber-400 hover:underline">Halaman User</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-rose-400 hover:underline">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8">
            <div class="max-w-6xl mx-auto">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">@yield('heading', 'Dashboard')</h1>
                    <p class="text-sm text-slate-500 mt-0.5">@yield('subheading', '')</p>
                </div>

                @if (session('success'))
                    <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>