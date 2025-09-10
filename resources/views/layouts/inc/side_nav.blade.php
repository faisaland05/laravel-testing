
    <!-- Sidebar header -->
    <div class="items-center py-4 p-2 border-b border-white/10">
      {{-- <span x-show="!collapsed || mobileOpen" class="text-xl font-semibold"></span> --}}
        <a href="{{ url('dashboard') }}">
            <h1 class="text-center text-1xl bold">NSEPB - 25</h1>
        </a>
        <!-- Collapse on desktop / open on mobile -->
        {{-- 
        <button
            class="p-2 rounded hover:bg-white/10 md:block"
            @click="window.innerWidth < 768 ? mobileOpen=false : collapsed=!collapsed"
            :title="collapsed ? 'Expand' : 'Collapse'"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button> 
        --}}
    </div>

    <!-- Menu -->
    <nav class="py-3">
      <ul class="space-y-1">
        <!-- Item -->
        <li>
          <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-4 hover:bg-white/10 {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM6 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM1.49 15.326a.78.78 0 0 1-.358-.442 3 3 0 0 1 4.308-3.516 6.484 6.484 0 0 0-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 0 1-2.07-.655ZM16.44 15.98a4.97 4.97 0 0 0 2.07-.654.78.78 0 0 0 .357-.442 3 3 0 0 0-4.308-3.517 6.484 6.484 0 0 1 1.907 3.96 2.32 2.32 0 0 1-.026.654ZM18 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5.304 16.19a.844.844 0 0 1-.277-.71 5 5 0 0 1 9.947 0 .843.843 0 0 1-.277.71A6.975 6.975 0 0 1 10 18a6.974 6.974 0 0 1-4.696-1.81Z" />
            </svg>
            <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Users</span>
          </a>
        </li>
        
        <li>
          <a href="{{ route('listing.index') }}" class="flex items-center gap-3 px-4 py-4 hover:bg-white/10 {{ request()->routeIs('listing.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                <path fill-rule="evenodd" d="M15.988 3.012A2.25 2.25 0 0 1 18 5.25v6.5A2.25 2.25 0 0 1 15.75 14H13.5V7A2.5 2.5 0 0 0 11 4.5H8.128a2.252 2.252 0 0 1 1.884-1.488A2.25 2.25 0 0 1 12.25 1h1.5a2.25 2.25 0 0 1 2.238 2.012ZM11.5 3.25a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v.25h-3v-.25Z" clip-rule="evenodd" />
                <path fill-rule="evenodd" d="M2 7a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7Zm2 3.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5a.75.75 0 0 1-.75-.75Zm0 3.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
            </svg>

            <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Listing</span>
          </a>
        </li>        
        
      </ul>
    </nav>
    






















{{-- 
<div class="w-64 bg-blue-800 text-white">
    <div class="p-5 border-b border-blue-700 text-center">
        <a href="{{ url('dashboard') }}">
            <img src="{{ asset('assets/img/Government_Seal_of_Bangladesh.svg.png')}}" alt="">
            <h1 class="text-xl font-bold">BBS</h1>
        </a>
    </div>

    <nav class="mt-0">
        @if (request()->routeIs('survey.*'))
            <a class="nav-item {{ request()->routeIs('survey.*') ? 'active' : '' }}">
                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                Survey
            </a>
        @endif

        <div x-data="{ open: false }">
            <button @click="open = !open" class="nav-item w-full flex justify-between items-center px-3 py-2">
                
                <a  class=" inline-flex">
                    <svg class="svg-icon" viewBox="0 0 20 20">
                        <path d="M13.024 9.25c.47 0 .827-.433.637-.863a4 4 0 0 0-4.094-2.364c-.468.05-.665.576-.43.984l1.08 1.868a.75.75 0 0 0 .649.375h2.158ZM7.84 7.758c-.236-.408-.79-.5-1.068-.12A3.982 3.982 0 0 0 6 10c0 .884.287 1.7.772 2.363.278.38.832.287 1.068-.12l1.078-1.868a.75.75 0 0 0 0-.75L7.839 7.758ZM9.138 12.993c-.235.408-.039.934.43.984a4 4 0 0 0 4.094-2.364c.19-.43-.168-.863-.638-.863h-2.158a.75.75 0 0 0-.65.375l-1.078 1.868Z" />
                        <path fill-rule="evenodd" d="m14.13 4.347.644-1.117a.75.75 0 0 0-1.299-.75l-.644 1.116a6.954 6.954 0 0 0-2.081-.556V1.75a.75.75 0 0 0-1.5 0v1.29a6.954 6.954 0 0 0-2.081.556L6.525 2.48a.75.75 0 1 0-1.3.75l.645 1.117A7.04 7.04 0 0 0 4.347 5.87L3.23 5.225a.75.75 0 1 0-.75 1.3l1.116.644A6.954 6.954 0 0 0 3.04 9.25H1.75a.75.75 0 0 0 0 1.5h1.29c.078.733.27 1.433.556 2.081l-1.116.645a.75.75 0 1 0 .75 1.298l1.117-.644a7.04 7.04 0 0 0 1.523 1.523l-.645 1.117a.75.75 0 1 0 1.3.75l.644-1.116a6.954 6.954 0 0 0 2.081.556v1.29a.75.75 0 0 0 1.5 0v-1.29a6.954 6.954 0 0 0 2.081-.556l.645 1.116a.75.75 0 0 0 1.299-.75l-.645-1.117a7.042 7.042 0 0 0 1.523-1.523l1.117.644a.75.75 0 0 0 .75-1.298l-1.116-.645a6.954 6.954 0 0 0 .556-2.081h1.29a.75.75 0 0 0 0-1.5h-1.29a6.954 6.954 0 0 0-.556-2.081l1.116-.644a.75.75 0 0 0-.75-1.3l-1.117.645a7.04 7.04 0 0 0-1.524-1.523ZM10 4.5a5.475 5.475 0 0 0-2.781.754A5.527 5.527 0 0 0 5.22 7.277 5.475 5.475 0 0 0 4.5 10a5.475 5.475 0 0 0 .752 2.777 5.527 5.527 0 0 0 2.028 2.004c.802.458 1.73.719 2.72.719a5.474 5.474 0 0 0 2.78-.753 5.527 5.527 0 0 0 2.001-2.027c.458-.802.719-1.73.719-2.72a5.475 5.475 0 0 0-.753-2.78 5.528 5.528 0 0 0-2.028-2.002A5.475 5.475 0 0 0 10 4.5Z" clip-rule="evenodd" />
                    </svg>
                    এলাকা সেটআপ
                </a>                    
                <svg :class="open ? 'rotate-90' : ''" class="w-4 h-4 transform transition-transform"  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" x-transition class="ml-4 space-y-1 text-[.8rem]">
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">বিভাগ</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">সিটি কর্পোরেশন</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">জেলা</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">উপজেলা/থানা</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">পৌরসভা</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">ইউনিয়ন/ওয়ার্ড </a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">মৌজা </a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">গ্রাম /মহল্লা </a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">RMO </a>
            </div>
        </div>

        <a href="#" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="svg-icon" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Dashboard
        </a>
        <a href="#" class="nav-item">
            <svg class="svg-icon" viewBox="0 0 20 20">
                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            Products
        </a>
        <a href="#" class="nav-item">
            <svg class="svg-icon" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43A2 2 0 008.07 11h4.86a2 2 0 001.985-1.782l1.358-5.43a.995.995 0 00.01-.042L17.78 3H19a1 1 0 000-2H3zm1.5 4.25a.75.75 0 011.5 0v.5a.75.75 0 01-1.5 0v-.5zM6.75 5a.75.75 0 00-.75.75v.5a.75.75 0 001.5 0v-.5A.75.75 0 006.75 5zm1.5-.75a.75.75 0 011.5 0v.5a.75.75 0 01-1.5 0v-.5zM9.25 5a.75.75 0 00-.75.75v.5a.75.75 0 001.5 0v-.5A.75.75 0 009.25 5zm1.5-.75a.75.75 0 011.5 0v.5a.75.75 0 01-1.5 0v-.5zM4.5 8a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1V9a1 1 0 011-1zm11 1a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V9z"/>
            </svg>
            Orders
        </a>
        <a href="#" class="nav-item">
            <svg class="svg-icon" viewBox="0 0 20 20">
                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
            </svg>
            Stores
        </a>
    </nav>         
</div> --}}