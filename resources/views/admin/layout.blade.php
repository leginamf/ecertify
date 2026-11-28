<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS E-Certify')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    :root {
        --bg-page: #FAF7F2;
        --bg-surface: #FFFFFF;
        --bg-soft: #F6F0E8;
        --bg-accent-soft: #EFE5D8;
        --border-subtle: #E6DCD0;
        --border-input: #D6C7B7;
        --text-primary: #2B1D14;
        --text-secondary: #6F5B4D;
        --text-muted: #968172;
        --brand: #7C4D2B;
        --brand-hover: #633B1F;
        --brand-dark: #4B2B15;
    }

    *, *::before, *::after { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: var(--bg-page);
        color: var(--text-primary);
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

    .admin-sidebar {
        width: 100%;
        background-color: var(--bg-surface);
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-subtle);
        box-shadow: 0 4px 20px rgba(62, 39, 25, 0.04);
    }
    @media (min-width: 768px) {
        .md\:flex-row { flex-direction: row; }
        .md\:w-64 { width: 16rem; }
        .admin-sidebar {
            width: 16rem;
            flex-shrink: 0;
            border-bottom: 0;
            border-right: 1px solid var(--border-subtle);
        }
    }

    .bg-white { background-color: #FFFFFF; }
    .text-white { color: #FFFFFF; }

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
    .mb-8 { margin-bottom: 2rem; }

    .space-y-1 > * + * { margin-top: 0.25rem; }
    .space-y-2 > * + * { margin-top: 0.5rem; }
    .space-y-4 > * + * { margin-top: 1rem; }
    .space-y-6 > * + * { margin-top: 1.5rem; }

    .border { border: 1px solid var(--border-subtle); }
    .border-t { border-top: 1px solid var(--border-subtle); }
    .border-b { border-bottom: 1px solid var(--border-subtle); }

    .rounded { border-radius: 0.25rem; }
    .rounded-md { border-radius: 0.375rem; }
    .rounded-lg { border-radius: 0.5rem; }
    .rounded-xl { border-radius: 0.75rem; }
    .rounded-2xl { border-radius: 1rem; }
    .rounded-full { border-radius: 9999px; }

    .shadow-sm { box-shadow: 0 2px 10px rgba(62, 39, 25, 0.04); }
    .shadow { box-shadow: 0 6px 20px rgba(62, 39, 25, 0.06); }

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
        .sm\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .lg\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .lg\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    .overflow-x-auto { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 0.75rem 1rem; border-bottom: 1px solid #EFE7DD; text-align: left; }
    th {
        background-color: #F7F1E9;
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    tbody tr { transition: background-color 0.15s ease; }
    tbody tr:hover { background-color: #FCF9F4; }

    /* Form & Tombol */
    input[type="text"], input[type="email"], input[type="password"],
    input[type="number"], input[type="date"], input[type="file"],
    select, textarea {
        width: 100%;
        padding: 0.55rem 0.85rem;
        border: 1px solid var(--border-input);
        border-radius: 0.5rem;
        background-color: #FFFFFF;
        color: var(--text-primary);
        font-size: 0.875rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus,
    input[type="number"]:focus, input[type="date"]:focus, select:focus, textarea:focus {
        outline: none;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px var(--bg-accent-soft);
    }
    button, .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.95rem;
        border-radius: 0.5rem;
        border: 1px solid transparent;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    /* Sidebar Navigation */
    .admin-nav-link {
        display: block;
        padding: 0.65rem 0.9rem;
        border-radius: 0.6rem;
        color: #5C483B;
        font-size: 0.875rem;
        font-weight: 500;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
    }
    .admin-nav-link:hover {
        background-color: var(--bg-soft);
        color: var(--brand-dark);
        transform: translateX(2px);
    }
    .admin-nav-link--active {
        background-color: var(--brand);
        color: #FFFFFF !important;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(124, 77, 43, 0.22);
    }
    .admin-nav-link--active:hover {
        background-color: var(--brand-hover);
        color: #FFFFFF !important;
        transform: none;
    }

    /* White-Brown Component Helpers */
    .wb-card {
        background-color: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 0.9rem;
        box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04);
    }
    .wb-btn-primary {
        background-color: var(--brand);
        color: #FFFFFF;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(124, 77, 43, 0.18);
    }
    .wb-btn-primary:hover {
        background-color: var(--brand-hover);
    }
    .wb-pill {
        background-color: var(--bg-accent-soft);
        color: var(--brand-hover);
    }
    .wb-action-soft {
        background-color: var(--bg-accent-soft);
        color: var(--brand-hover);
    }
    .wb-action-soft:hover {
        background-color: #E3D2BE;
    }
    .wb-link {
        color: var(--brand);
        font-weight: 600;
    }
    .wb-link:hover {
        color: var(--brand-dark);
        text-decoration: underline;
    }
</style>
</head>
<body class="bg-[#FAF7F2] text-[#2B1D14] antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="admin-sidebar w-full md:w-64 flex-shrink-0 flex flex-col justify-between">
            <div>
                <div class="px-6 py-5 border-b border-[#E6DCD0] bg-[#FDFBF8]">
                    <div class="text-lg font-bold tracking-wide text-[#7C4D2B]">E-CERTIFY</div>
                    <p class="text-xs text-[#8A7465] mt-0.5 font-medium">Panel Administrasi</p>
                </div>

                <nav class="px-4 py-5 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-link--active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.batches.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.batches.*') ? 'admin-nav-link--active' : '' }}">
                        Data Kegiatan (Batch)
                    </a>
                    <a href="{{ route('admin.certificates.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.certificates.*') ? 'admin-nav-link--active' : '' }}">
                        Data Sertifikat
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'admin-nav-link--active' : '' }}">
                        Pengguna & Kuota
                    </a>
                    <a href="{{ route('admin.templates.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.templates.*') ? 'admin-nav-link--active' : '' }}">
                        Template Sertifikat
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-[#E6DCD0] bg-[#FDFBF8] text-xs space-y-2">
                <div class="text-[#2B1D14] font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="flex items-center justify-between gap-2 pt-1">
                    <a href="{{ route('home') }}" class="text-[#7C4D2B] font-semibold hover:underline">Halaman User</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 transition">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8">
            <div class="max-w-6xl mx-auto">
                <div class="mb-6 pb-4 border-b border-[#EAE1D6]">
                    <h1 class="text-2xl font-bold text-[#241710] tracking-tight">@yield('heading', 'Dashboard')</h1>
                    <p class="text-sm text-[#735E50] mt-1">@yield('subheading', '')</p>
                </div>

                @if (session('success'))
                    <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
