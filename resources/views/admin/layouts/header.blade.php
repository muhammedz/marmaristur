<header class="bg-white shadow-sm">
    <div class="flex items-center justify-between px-6 py-4">
        <h1 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
        
        <div class="flex items-center space-x-4">
            <span class="text-gray-600">{{ auth()->user()->name }}</span>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-800">
                    Çıkış Yap
                </button>
            </form>
        </div>
    </div>
</header>
