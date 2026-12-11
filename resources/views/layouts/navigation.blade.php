<nav x-data="{ open: false }" class="bg-[#0b0f1a] border-b border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 no-underline group">
                        <div class="bg-[#22c55e] p-2 rounded-lg shadow-[0_0_15px_rgba(34,197,94,0.4)] group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-dumbbell text-black text-xl"></i>
                        </div>
                        <span class="text-white font-black text-xl tracking-tighter">
                            SMART<span class="text-[#22c55e]">FITNESS</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-12 sm:flex">
                    @php
                        $navLinks = [
                            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-house'],
                            ['route' => 'bmi.result', 'label' => 'Cek BMI', 'icon' => 'fa-calculator'],
                            ['route' => 'rekomendasi.latihan', 'label' => 'Latihan', 'icon' => 'fa-person-running'],
                            ['route' => 'progress.tracking', 'label' => 'Progress', 'icon' => 'fa-chart-line'],
                            ['route' => 'analisis.insight', 'label' => 'Analisis', 'icon' => 'fa-microchip'],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <x-nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'])" 
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-xs font-bold uppercase tracking-widest leading-5 transition duration-150 ease-in-out {{ request()->routeIs($link['route']) ? 'border-[#22c55e] text-[#22c55e]' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-600' }}">
                            <i class="fa-solid {{ $link['icon'] }} me-2 text-sm"></i>
                            {{ __($link['label']) }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-gray-700 text-sm leading-4 font-bold rounded-full text-gray-300 bg-[#111827] hover:text-white hover:bg-[#1f2937] focus:outline-none transition ease-in-out duration-150 shadow-inner">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-[#22c55e] rounded-full me-2 animate-pulse"></div>
                                {{ Auth::user()?->name ?? 'Guest' }}
                            </div>

                            <div class="ms-2">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#111827] border border-gray-800">
                            <x-dropdown-link :href="route('profile.edit')" class="text-gray-300 hover:bg-[#1f2937] hover:text-[#22c55e]">
                                <i class="fa-solid fa-user-gear me-2"></i> {{ __('Profile Setting') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        class="text-red-400 hover:bg-red-950/30"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fa-solid fa-power-off me-2"></i> {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-[#1f2937] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#111827] border-t border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            @foreach($navLinks as $link)
                <x-responsive-nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'])"
                    class="{{ request()->routeIs($link['route']) ? 'bg-[#22c55e]/10 text-[#22c55e] border-[#22c55e]' : 'text-gray-400' }}">
                    <i class="fa-solid {{ $link['icon'] }} me-2"></i> {{ __($link['label']) }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-800">
            <div class="px-4">
                <div class="font-bold text-base text-white">{{ Auth::user()?->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()?->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="text-red-400"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>