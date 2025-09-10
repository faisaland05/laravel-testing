{{-- <div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Welcome Nirmal!</h1>
        <p class="text-gray-600">Here's your inventory overview</p>
    </div>
    <div class="flex items-center space-x-4">
        <div class="relative">
            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
        </div>

        <a href="{{ route('survey.index') }}" class="bg-blue-600 text-white inline-flex items-center px-4 py-2 rounded">
            <svg class="w-5 h-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
            </svg>
            New Project
        </a>

    </div>
</div> --}}

{{-- 2 --}}
{{-- <header class="sticky top-0 z-10 bg-white shadow rounded-lg px-4 md:px-6 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <!-- Mobile open button -->
        <button class="md:hidden p-2 rounded hover:bg-gray-100" @click="mobileOpen = true">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <!-- Desktop collapse toggle -->
        <button class="hidden md:inline-flex p-2 rounded hover:bg-gray-100" @click="collapsed = !collapsed" :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <h1 class="text-xl font-semibold">Welcome {{ Auth::user() ? Auth::user()->name : '' }}</h1>
      </div>

      <div class="flex items-center gap-4">
        <div class="relative">
          <input type="text" placeholder="Search..." class="pl-3 pr-8 py-1 border rounded-md focus:ring-2 focus:ring-cyan-500"/>
          <svg class="w-5 h-5 absolute right-2 top-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
          </svg>
        </div>
        <div class="w-8 h-8 bg-gray-200 rounded-full">
          @if (Auth::user())
            <img src="{{ asset('storage/users/'.Auth::user()->avatar) }}" alt="">
          @endif          
        </div>
    </div>
</header> --}}

{{-- 3 --}}
<header class="sticky top-0 z-10 bg-white shadow rounded-lg px-4 md:px-6 py-3 flex items-center justify-between">
  <div class="flex items-center gap-3">
    <!-- Mobile open button -->
    <button class="md:hidden p-2 rounded hover:bg-gray-100" @click="mobileOpen = true">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Desktop collapse toggle -->
    <button class="hidden md:inline-flex p-2 rounded hover:bg-gray-100" @click="collapsed = !collapsed" :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <h1 class="text-xl font-semibold">স্বাগতম {{ Auth::user() ? Auth::user()->name : '' }}</h1>
  </div>

  <div class="flex items-center gap-4">
    <!-- Search -->
    {{-- <div class="relative">
      <input type="text" placeholder="Search..." class="pl-3 pr-8 py-1 border rounded-md focus:ring-2 focus:ring-cyan-500"/>
      <svg class="w-5 h-5 absolute right-2 top-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
      </svg>
    </div> --}}

    <!-- User Profile Dropdown -->
    <div class="relative" x-data="{ open: false }">
      <button @click="open = !open" class="w-8 h-8 rounded-full overflow-hidden border-2 border-gray-300 focus:outline-none">
        @if (Auth::user() && Auth::user()->avatar)
          <img src="{{ asset('storage/users/'.Auth::user()->avatar) }}" alt="User avatar" class="w-full h-full object-cover">
        @else
          <svg class="w-full h-full text-gray-500 p-1" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
          </svg>
        @endif
      </button>

      <!-- Dropdown -->
      <div x-show="open"  @click.away="open = false" x-transition 
        class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg py-1 z-20"
      >
        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
        <a href="" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
        </form>
      </div>
    </div>
  </div>
</header>
