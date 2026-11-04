<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Administration Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Resource Statistics --}}
            <section class="space-y-5">
                <header class="border-b border-zinc-200 pb-3">
                    <h3 class="text-xl lg:text-2xl font-bold text-zinc-800">
                        {{ __('Resource Statistics') }}
                    </h3>
                    <p class="mt-1 text-sm text-zinc-500">
                        Amount of contacts, companies, messages and topics in the database.
                    </p>
                </header>

                <div class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm">
                    <div class="relative h-[350px] sm:h-[400px] lg:h-[450px] w-full">
                        <canvas id="resourceStatisticsGraph"></canvas>
                    </div>
                </div>
            </section>


            {{-- Users --}}
            <section class="space-y-5">
                <header class="border-b border-zinc-200 pb-3">
                    <h3 class="text-xl lg:text-2xl font-bold text-zinc-800">
                        {{ __('Users') }}
                    </h3>
                    <p class="mt-1 text-sm text-zinc-500">
                        Statistics on the states of user accounts.
                    </p>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    {{-- Users --}}
                    <a href="{{ route('admin.users.index') }}"
                       class="block rounded-xl transition hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <x-stats-card
                            icon="fa-solid fa-person"
                            title="{{ __('Users') }}"
                            value="{{ $usersCount }}"
                            bg="bg-purple-700"
                            icon-color="text-white"
                        />
                    </a>
                    {{-- Verified --}}
                    <x-stats-card
                        icon="fa-solid fa-person-circle-check"
                        title="{{ __('Verified') }}"
                        value="{{ $usersVerifiedCount }}"
                        bg="bg-blue-700"
                        icon-color="text-white"
                    />
                    {{-- Unverified --}}
                    <x-stats-card
                        icon="fa-solid fa-person-circle-question"
                        title="{{ __('Unverified') }}"
                        value="{{ $usersUnverifiedCount }}"
                        bg="bg-yellow-700"
                        icon-color="text-white"
                    />
                    {{-- Signed In --}}
                    <x-stats-card
                        icon="fa-solid fa-person-walking"
                        title="{{ __('Signed In') }}"
                        value="{{ $usersSignedInCount }}"
                        bg="bg-green-700"
                        icon-color="text-white"
                    />
                    {{-- Suspended --}}
                    <x-stats-card
                        icon="fa-solid fa-person-circle-exclamation"
                        title="{{ __('Suspended') }}"
                        value="{{ $usersSuspendedCount }}"
                        bg="bg-amber-700"
                        icon-color="text-white"
                    />
                    {{-- Banned --}}
                    <x-stats-card
                        icon="fa-solid fa-person-circle-xmark"
                        title="{{ __('Banned') }}"
                        value="{{ $usersBannedCount }}"
                        bg="bg-red-700"
                        icon-color="text-white"
                    />
                </div>
            </section>


            {{-- System --}}
            <section class="space-y-5">
                <header class="border-b border-zinc-200 pb-3">
                    <h3 class="text-xl lg:text-2xl font-bold text-zinc-800">
                        {{ __('System') }}
                    </h3>
                    <p class="mt-1 text-sm text-zinc-500">
                        Application and server environment information.
                    </p>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    {{-- App Name --}}
                    <x-stats-card
                        icon="fa-solid fa-address-card"
                        title="{{ __('App Name') }}"
                        value="{{ config('app.name') }}"
                        bg="bg-slate-700"
                        icon-color="text-white"
                    />
                    {{-- App Environment --}}
                    <x-stats-card
                        icon="fa-solid fa-square-binary"
                        title="{{ __('App Environment') }}"
                        value="{{ config('app.env', 'Unknown') }}/{{ config('app.debug', 0) ? 'debug' : '' }}"
                        bg="bg-slate-700"
                        icon-color="text-white"
                    />
                    {{-- Version --}}
                    <x-stats-card
                        icon="fa-solid fa-info-circle"
                        title="{{ __('App Version') }}"
                        value="{{ config('app.version', 'development') }} “{{ config('app.codename', '') }}”"
                        value-class="text-xl text-zinc-900"
                        bg="bg-slate-700"
                        icon-color="text-white"
                    />
                    {{-- Laravel Version --}}
                    <x-stats-card
                        icon="fa-brands fa-laravel"
                        title="{{ __('Laravel Version') }}"
                        value="{{ app()->version() }}"
                        bg="bg-laravel-500"
                        icon-color="text-white"
                    />
                    {{-- PHP Version --}}
                    <x-stats-card
                        icon="fa-brands fa-php"
                        title="{{ __('PHP Version') }}"
                        value="{{ phpversion() }}"
                        bg="bg-php-500"
                        icon-color="text-white"
                    />
                </div>
            </section>
        </div>
    </div>
</x-admin-layout>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById("resourceStatisticsGraph");

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: @json($resourceStatisticsLabels),
                datasets: [{
                    label: 'Resource Totals',
                    data: @json($resourceStatisticsValues),
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    });
</script>
