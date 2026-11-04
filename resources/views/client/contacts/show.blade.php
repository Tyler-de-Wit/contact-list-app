<x-client-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Contacts') }}</h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header class="flex justify-between">
            <h3 class="text-2xl font-bold text-zinc-700">Contact Details</h3>
            @can("create", \App\Models\Contact::class)
                <x-primary-link-button href="{{ route('contacts.create') }}">Add Contact</x-primary-link-button>
            @endcan
        </header>

        <div class="overflow-x-auto rounded bg-white border border-gray-300 shadow-sm w-full sm:w-1/2 lg:w-1/3 p-4 sm:p-8 sm:flex flex-col sm:justify-between sm:gap-2 lg:gap-4">
            {{-- Name --}}
            <header class="bg-gray-200 -m-8 mb-0 p-4">
                <h3 class="text-xl font-medium text-pretty text-gray-900">Name: {{ $contact->first_name }}{{ " " }}{{ $contact->last_name }}</h3>
                @can("view", $contact->company)
                    <h4 class="text-base font-medium text-pretty text-gray-900">
                        Company:
                        <a href="{{ route("companies.show", ["company" => $contact->company->id]) }}" class="relative text-blue-600 after:absolute after:bottom-0 after:left-0 after:h-[2px] after:w-full after:origin-bottom-right after:scale-x-0 after:bg-blue-600 after:transition-transform after:duration-300 hover:after:origin-bottom-left hover:after:scale-x-100">
                            {{ $contact->company?->name }}
                        </a>
                    </h4>
                @endcan
            </header>

            {{-- Email --}}
            <p class="mt-4 line-clamp-2 text-pretty text-gray-700">{{ $contact->email }}</p>

            {{-- Phone Number --}}
            <p class="mt-4 line-clamp-2 text-pretty text-gray-700">
                @empty($contact->phone_number)
                    n/a
                @else
                    {{ $contact->phone_number }}
                @endempty
            </p>

            {{-- Notes --}}
            <p class="mt-4 text-pretty text-gray-700">
                @empty($contact->notes)
                    n/a
                @else
                    {{ $contact->notes }}
                @endempty
            </p>

            {{-- Created At --}}
            <div class="flex items-center gap-2">
                <p class="text-gray-700">Added:</p>
                <p class="text-gray-700">{{ $contact->created_at }}</p>
            </div>
            </dl>

            <footer class="mt-2 gap-2 flex justify-end content-between">
                <x-primary-link-button href="{{ route('contacts.index') }}" class="hover:bg-green-800!">
                    <i class="fa-solid fa-list"></i>
                    <span class="sr-only">All</span>
                </x-primary-link-button>
                @can("update", $contact)
                    <x-primary-link-button href="{{ route('contacts.edit', $contact) }}" class="hover:bg-amber-800!">
                        <i class="fa-solid fa-edit"></i>
                        <span class="sr-only">Edit</span>
                    </x-primary-link-button>
                @endcan
                @can("delete", $contact)
                    <form action="{{ route('contacts.destroy', $contact) }}" method="post">
                        @csrf
                        @method('delete')
                        <x-secondary-button class="hover:bg-red-800! hover:text-white!" type="submit">
                            <i class="fa-solid fa-trash"></i>
                            <span class="sr-only">Delete</span>
                        </x-secondary-button>
                    </form>
                @endcan
            </footer>
        </div>
    </section>
</x-client-layout>
