<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'SuperWeb' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
    <style>
        body::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="bg-[#EDF1D6] font-sans">
    <nav class="navbar flex justify-between items-center bg-[#609966] shadow-md">
        <div class="nav-left flex items-center gap-8">
            <span class="logo font-bold text-white text-lg">SuperWeb</span>
            <ul class="nav-links flex gap-6">
                <li><a href="/dashboard" class="{{ request()->is('dashboard') ? 'bg-[#90B67C] text-white' : 'text-white hover:bg-[#90B67C] hover:text-white' }}">Dashboard</a></li>
                <li><a href="/koordinator" class="{{ request()->is('koordinator*') ? 'bg-[#90B67C] text-white' : 'text-white hover:bg-[#90B67C] hover:text-white' }}">Koordinator</a></li>
                <li><a href="/relawan" class="{{ request()->is('relawan*') ? 'bg-[#90B67C] text-white' : 'text-white hover:bg-[#90B67C] hover:text-white' }}">Relawan</a></li>
                <li><a href="/suara" class="{{ request()->is('suara*') ? 'bg-[#90B67C] text-white' : 'text-white hover:bg-[#90B67C] hover:text-white' }}">Suara</a></li>
                <li><a href="/kampanye" class="{{ request()->is('kampanye*') ? 'bg-[#90B67C] text-white' : 'text-white hover:bg-[#90B67C] hover:text-white' }}">Kampanye</a></li>
            </ul>
        </div>

        <div class="nav-right flex items-center gap-5">
            <input type="text" placeholder="Search..." class="search-bar rounded-full px-4 py-2 w-60 border border-transparent focus:border-white focus:ring-2 focus:ring-white focus:outline-none transition-all duration-200">
            <div class="nav-icon" style="--icon-color: #4da6ff; --icon-hover-color: #80c1ff;">
                <i class="fa-regular fa-comment"></i>
            </div>

            <div class="nav-icon" style="--icon-color: #f5d742; --icon-hover-color: #fff59d;">
                <i class="fa-regular fa-bell"></i>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-icon" style="--icon-color: #f06565; --icon-hover-color: #ff9a9a;">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>

            <img src="https://i.pravatar.cc/40" class="avatar w-10 h-10 rounded-full hover:ring-2 hover:ring-white transition-all duration-200 cursor-pointer">
        </div>
    </nav>
    
    <main class="p-6">
        @yield('content')
    </main>
</body>
</html>
