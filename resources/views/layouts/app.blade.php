<!DOCTYPE html>
<html>
<head>
    <title>NutriCare</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 bg-white h-screen p-5 shadow overflow-y-auto">
        <h2 class="text-xl font-bold mb-6 text-blue-600">NutriCare</h2>

        <nav class="space-y-2">
            <!-- Master Data Section -->
            <div class="mb-6">
                <h3 class="text-xs font-bold text-gray-500 uppercase mb-3 px-2">Data Dasar</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="/pasien"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('pasien*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            👤 Pasien
                        </a>
                    </li>
                    <li>
                        <a href="/resep"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('resep*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            🍽️ Resep Makanan
                        </a>
                    </li>
                    <li>
                        <a href="/alergi"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('alergi*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            ⚠️ Alergi
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Jenis Diet Section -->
            <div class="mb-6">
                <h3 class="text-xs font-bold text-gray-500 uppercase mb-3 px-2">Diet Management</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="/diet-pasien"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('diet-pasien*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            🏥 Diet Pasien
                        </a>
                    </li>
                    <li>
                        <a href="/aturan-diet"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('aturan-diet*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            📋 Aturan Diet
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Analysis Section -->
            <div class="mb-6">
                <h3 class="text-xs font-bold text-gray-500 uppercase mb-3 px-2">Analisis</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="/rekomendasi"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('rekomendasi*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            🎯 Rekomendasi Menu
                        </a>
                    </li>
                    <li>
                        <a href="/kebutuhan-dapur"
                           class="block px-3 py-2 rounded-lg transition {{ request()->is('kebutuhan-dapur*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'hover:bg-gray-50' }}">
                            📦 Kebutuhan Dapur
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-6">
        @yield('content')
    </div>

</div>

</body>
</html>