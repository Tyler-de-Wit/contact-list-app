<x-app-layout>

    <div class="mx-auto max-w-7xl space-y-10 px-4 py-10 sm:px-6 sm:py-16 lg:px-8">
        <section aria-labelledby="welcome-heading" class="grid overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm lg:grid-cols-5">
            <div class="p-6 sm:p-10 lg:col-span-3 lg:p-12">
                <p class="mb-6 inline-flex items-center gap-2 rounded-full bg-laravel-50 px-3 py-1 text-sm font-semibold text-laravel-800">
                    <i class="fa-solid fa-address-book" aria-hidden="true"></i>
                    Contacts, topics and CRM
                </p>
                <h1 id="welcome-heading" class="text-5xl font-semibold tracking-tight text-zinc-900 sm:text-6xl">
                    Contact List
                </h1>

                <p class="mt-4 max-w-lg text-base leading-7 text-zinc-600">
                    Welcome to a place for people, topics and conversations. Sign in to explore
                    your dashboard, manage your topics and get to know the app.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <x-primary-link-button :href="route('dashboard')" class="gap-2">
                            Go to dashboard
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </x-primary-link-button>
                        <x-secondary-link-button :href="route('admin.topics.index')">
                            View your topics
                        </x-secondary-link-button>
                    @else
                        @if (Route::has('register'))
                            <x-primary-link-button :href="route('register')" class="gap-2">
                                Get started
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </x-primary-link-button>
                        @endif
                        <x-secondary-link-button :href="route('login')">
                            Sign in
                        </x-secondary-link-button>
                    @endauth
                </div>

                <div class="mt-10 border-t border-zinc-200 pt-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-500">Course Project</p>
                    <p class="mt-2 max-w-lg text-sm font-semibold leading-6 text-zinc-800">
                        Cluster - Saas FED - ICT50220 (Advanced Programming)
                    </p>
                </div>
            </div>

            <aside aria-labelledby="preview-heading" class="flex flex-col justify-center bg-zinc-800 p-6 sm:p-10 lg:col-span-2">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <h2 id="preview-heading" class="text-lg font-semibold text-white">People</h2>
                    <i class="fa-solid fa-comments text-2xl text-laravel-300" aria-hidden="true"></i>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-lg sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-500">An example contact</p>
                    <div class="mt-5 flex items-center gap-4">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-laravel-50 font-semibold text-laravel-800" aria-hidden="true">AL</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-zinc-900">Adrian Gould</p>
                            <p class="break-all text-sm text-zinc-500">adrian@example.com</p>
                        </div>
                    </div>
                    <div class="mt-6 border-t border-zinc-100 pt-5">
                        <span class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-medium text-zinc-700">Feedback</span>
                        <p class="mt-4 text-sm leading-6 text-zinc-600">“How can we make this project better?.”</p>
                    </div>
                </div>
                <p class="mt-5 text-sm leading-6 text-zinc-300">
                    Every application starts with UI & UX.
                </p>
            </aside>
        </section>

        <section aria-labelledby="explore-heading">
            <div class="mb-5">
                <h2 id="explore-heading" class="text-2xl font-semibold tracking-tight text-zinc-900">Get to know the Application</h2>
                <p class="mt-2 text-zinc-600">Where to begin.</p>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <x-stats-card icon="fa-solid fa-user" title="Your account" value="Start here"
                              :hover="false" card-class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm"
                              circle-class="w-12 h-12 shrink-0" icon-size="text-xl" value-class="text-lg font-semibold text-zinc-900">
                    <p class="mt-2 text-sm leading-6 text-zinc-600">Keep your profile and account details up to date.</p>
                </x-stats-card>
                <x-stats-card icon="fa-solid fa-tags" title="Your topics" value="Compare & reuse"
                              :hover="false" card-class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm"
                              circle-class="w-12 h-12 shrink-0" icon-size="text-xl" value-class="text-lg font-semibold text-zinc-900">
                    <p class="mt-2 text-sm leading-6 text-zinc-600">Create and manage topics for your conversations.</p>
                </x-stats-card>
                <x-stats-card icon="fa-solid fa-comment-dots" title="Improve and develop" value="Start a plan"
                              :hover="false" card-class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm"
                              circle-class="w-12 h-12 shrink-0" icon-size="text-xl" value-class="text-lg font-semibold text-zinc-900">
                    <p class="mt-2 text-sm leading-6 text-zinc-600">Have a question or some feedback? We’d like to hear it.</p>
                </x-stats-card>
            </div>
        </section>

        <section aria-labelledby="about-heading" class="flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="max-w-2xl">
                <h2 id="about-heading" class="text-xl font-semibold text-zinc-900">Built for learning. Made for connecting.</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600">
                    Contact List brings the course into practice through a working web application.
                    Get to know the purpose of the App or send us a message.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-3">
                <x-secondary-link-button :href="route('web.static.about')">About the project</x-secondary-link-button>
                <x-primary-link-button :href="route('web.static.contact-us')">Contact us</x-primary-link-button>
            </div>
        </section>
    </div>
</x-app-layout>
