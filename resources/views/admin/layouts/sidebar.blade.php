<aside class="w-64 bg-gray-900 text-white">
    <div class="p-6">
        <h2 class="text-2xl font-bold">Marmaris Tours</h2>
        <p class="text-sm text-gray-400">Admin Panel</p>
    </div>
    
    <nav class="mt-6">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>📊 Dashboard</span>
        </a>
        
        <a href="{{ route('admin.tours.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.tours.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>🎫 Turlar</span>
        </a>
        
        <a href="{{ route('admin.categories.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>📁 Kategoriler</span>
        </a>
        
        <a href="{{ route('admin.bookings.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>📝 Rezervasyonlar</span>
        </a>
        
        <a href="{{ route('admin.pages.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.pages.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>📄 Sayfalar</span>
        </a>
        
        <a href="{{ route('admin.languages.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.languages.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>🌍 Diller</span>
        </a>
        
        <a href="{{ route('admin.settings.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.settings.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
            <span>⚙️ Ayarlar</span>
        </a>
    </nav>
</aside>
