<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="font-bold text-gray-800 me-8">
                    {{ __('Thesis topics') }}
                </a>

                <div class="flex space-x-6 h-16">
                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.*')">
                            {{ __('Users') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role === 'nastavnik')
                        <x-nav-link :href="route('tasks.index')" :active="request()->routeIs('tasks.index')">
                            {{ __('My topics') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tasks.create')" :active="request()->routeIs('tasks.create')">
                            {{ __('Add topic') }}
                        </x-nav-link>
                        <x-nav-link :href="route('prijave.index')" :active="request()->routeIs('prijave.*')">
                            {{ __('Applications') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role === 'student')
                        <x-nav-link :href="route('student.tasks')" :active="request()->routeIs('student.*')">
                            {{ __('Available topics') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="flex items-center">
                {{-- promjena jezika --}}
                <div class="flex items-center space-x-2 text-sm me-6">
                    <a href="{{ route('lang', 'hr') }}"
                       class="{{ app()->getLocale() === 'hr' ? 'font-bold text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">HR</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('lang', 'en') }}"
                       class="{{ app()->getLocale() === 'en' ? 'font-bold text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">EN</a>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none">
                            {{ Auth::user()->name }}
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>