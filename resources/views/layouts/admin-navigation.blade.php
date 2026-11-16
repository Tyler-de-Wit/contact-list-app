<div x-data="{ open: false }" @keydown.escape.window="open = false">

    {{-- Mobile top bar with hamburger --}}
    <div class="fixed inset-x-0 top-0 z-30 flex h-14 items-center border-b border-zinc-200 bg-white px-4 md:hidden">
        <button type="button" @click="open = true" :aria-expanded="open" aria-label="Open navigation" class="flex h-10 w-10 items-center justify-center rounded-lg text-zinc-600 hover:bg-zinc-100">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <p class="mx-3 text-lg">Contact List App</p>
    </div>

    {{-- Backdrop (mobile only) --}}
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-zinc-900/50 md:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 transform transition-transform duration-300 md:static md:z-auto md:w-auto md:translate-x-0">

        <div class="relative flex h-screen flex-col justify-between border-e border-zinc-100 bg-white">

            {{-- Close button (mobile only) --}}
            <button type="button" @click="open = false" aria-label="Close navigation" class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 md:hidden">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="flex h-screen flex-col justify-between border-e border-zinc-100 bg-white">
                <div class="px-0 py-0">
                    <a class="block group hover:bg-zinc-700 border-0 border-b border-zinc-700 transition duration-350" href="{{route('home')}} ">
                        <p class="grid py-2 w-full place-content-center text-xs text-zinc-600">
                            <span class="sr-only">Home</span>

                            <x-application-logo class="w-14 h-14 fill-current text-zinc-700 group-hover:text-white transition duration-350"/>
                        </p>
                    </a>

                    <section class="mt-4 space-y-1">

                        <x-side-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            <i class="fa-solid fa-house group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Home') }}
                        </x-side-nav-link>

                        <x-side-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            <i class="fa-solid fa-dashboard group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Dashboard') }}
                        </x-side-nav-link>

                        <x-side-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            <i class="fa-solid fa-cog group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Admin Dashboard') }}
                        </x-side-nav-link>

                        <hr class="text-zinc-300">

                        <x-side-nav-link :href="route('admin.contacts.index')" :active="request()->routeIs('admin.contacts.*')">
                            <i class="fa-solid fa-contact-card group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Contacts') }}
                        </x-side-nav-link>

                        <x-side-nav-link :href="route('admin.companies.index')" :active="request()->routeIs('admin.companies.*')">
                            <i class="fa-solid fa-building group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Companies') }}
                        </x-side-nav-link>

                        <x-side-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">
                            <i class="fa-solid fa-message group-hover:text-zinc-500 text-lg!"></i>
                            {{ __('Messages') }}
                        </x-side-nav-link>

                        <x-side-nav-link :href="route('admin.topics.index')" :active="request()->routeIs('admin.topics.*')">
                            <i class="fa-solid fa-tag group-hover:text-zinc-500 text-lg! text-lg!"></i>
                            {{ __('Topics') }}
                        </x-side-nav-link>

                        <hr class="text-zinc-300">

                        <x-side-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="px-10 py-2">
                            <i class="fa-solid fa-users text-lg!"></i>
                            {{ __('Users') }}
                        </x-side-nav-link>

                    </section>
                </div>

                <section class="sticky inset-x-0 bottom-0 border-t border-zinc-200">

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <a
                            class="block px-4 py-2 [text-align:_inherit] text-sm font-medium
                                text-zinc-500 hover:bg-zinc-200 hover:text-zinc-700"
                            href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                    this.closest('form').submit();">
                            <i class="fa-solid fa-sign-out group-hover:text-zinc-500 text-lg!"></i>

                            {{ __('Sign Out') }}
                        </a>
                    </form>

                    <a href="#" class="flex items-center gap-2 bg-white p-4 hover:bg-zinc-200">
                        <div
                            class="bg-zinc-500 text-zinc-300 w-10 h-10 rounded-lg flex items-center justify-center
                                font-bold text-md">
                            {{ auth()->user()->initials() }}
                        </div>

                        <div>
                            <p class="text-xs">
                                <strong class="block font-medium">
                                    {{ auth()->user()->name }}
                                </strong>

                                <span>{{ auth()->user()->email }}</span>
                            </p>
                        </div>
                    </a>
                </section>
            </div>
        </div>
    </aside>
</div>
