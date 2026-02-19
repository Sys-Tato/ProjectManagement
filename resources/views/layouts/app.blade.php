<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen flex">
    <!-- SIDEBAR - FIXED -->
    <aside class="w-72 bg-slate-900 shadow-2xl flex flex-col fixed h-screen">
        
        <!-- Brand -->
        <div class="p-8 border-b border-slate-800">
            <div class="flex items-center">
                <span class="text-2xl font-bold text-white tracking-wide">
                    DealDraft
                </span>
            </div>
        </div>
        <!-- Navigation -->
        <nav class="flex-1 p-6 overflow-y-auto">
            <a href="/dashboard" class="group flex items-center space-x-4 px-5 py-4 text-slate-300 hover:text-white transition duration-200 mb-3 relative rounded-lg hover:bg-slate-800">
                <div class="absolute left-0 w-1 h-10 bg-red-500 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:text-red-500 transition duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="font-medium text-base">Dashboard</span>
            </a>
            <a href="{{ route('quotations.index') }}" class="group flex items-center space-x-4 px-5 py-4 text-slate-300 hover:text-white transition duration-200 mb-3 relative rounded-lg hover:bg-slate-800">
                <div class="absolute left-0 w-1 h-10 bg-red-500 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:text-red-500 transition duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="font-medium text-base">Quotations</span>
            </a>
        </nav>
        <!-- Footer -->
        <div class="p-6 border-t border-slate-800">
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="group flex items-center space-x-4 px-5 py-4 text-slate-400 hover:text-white transition duration-200 cursor-pointer relative w-full rounded-lg hover:bg-slate-800">
                    <div class="absolute left-0 w-1 h-10 bg-red-500 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:text-red-500 transition duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="font-medium text-base">Logout</span>
                </button>
            </form>
        </div>
    </aside>
    <!-- MAIN CONTENT - WITH LEFT MARGIN TO ACCOUNT FOR FIXED SIDEBAR -->
    <main class="flex-1 p-8 overflow-auto ml-72">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center space-x-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center space-x-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>