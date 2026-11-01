<x-admin-layout>

    {{-- Header indicating the area of administration --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Messages Admin') }}
        </h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header class="flex justify-between">
            <h3 class="text-2xl font-bold text-zinc-700">
                Message Details
            </h3>

            <x-primary-link-button href="{{ route('admin.messages.create') }}">Add Message</x-primary-link-button>
        </header>

        <div class="overflow-x-auto rounded bg-white border border-gray-300 shadow-sm w-full sm:w-1/2 lg:w-1/3 p-4 sm:p-8 sm:flex flex-col sm:justify-between sm:gap-2 lg:gap-4">

            {{-- Header --}}
            <header class="bg-gray-200 -m-8 mb-0 p-4">
                {{-- Name --}}
                <h3 class="text-xl font-medium text-pretty text-gray-900">
                    Name: {{ $message->name }}
                </h3>

                {{-- Subject --}}
                <h4 class="text-base font-medium text-pretty text-gray-900">
                    Subject: {{ $message->subject }}
                </h4>

                {{-- Email --}}
                <h4 class="text-base font-medium text-pretty text-gray-900">
                    Email: {{ $message->email }}
                </h4>
            </header>

            {{-- Message --}}
            <p class="mt-4 text-pretty text-gray-700">
                {{ $message->message }}
            </p>

            {{-- Read At --}}
            @empty($message->read_at)

            @else
                <p class="mt-4 text-pretty text-gray-700">
                    Read At: {{ $message->read_at }}
                </p>
            @endempty

            {{-- Created At --}}
            <div class="flex items-center gap-2">
                <p class="text-gray-700">
                    Added:
                </p>
                <p class="text-gray-700">{{ $message->created_at }}</p>
            </div>

            <hr class="border-t border-gray-300">
            <div class="flex items-center gap-2">
                <p class="font-bold">
                    Topic:
                </p>
                <a href="{{ route("admin.topics.show", ["topic" => $message->topic->id]) }}" class="relative text-blue-600 after:absolute after:bottom-0 after:left-0 after:h-[2px] after:w-full after:origin-bottom-right after:scale-x-0 after:bg-blue-600 after:transition-transform after:duration-300 hover:after:origin-bottom-left hover:after:scale-x-100">
                    {{ $message->topic->name }}
                </a>
            </div>

            @empty($message->contact)

            @else
                <hr class="border-t border-gray-300">
                <div class="flex items-center gap-2">
                    <p class="font-bold">
                        Contact:
                    </p>
                    <a href="{{ route("admin.contacts.show", ["contact" => $message->contact->id]) }}" class="relative text-blue-600 after:absolute after:bottom-0 after:left-0 after:h-[2px] after:w-full after:origin-bottom-right after:scale-x-0 after:bg-blue-600 after:transition-transform after:duration-300 hover:after:origin-bottom-left hover:after:scale-x-100">
                        {{ $message->contact->first_name }}  {{ $message->contact->last_name }}
                    </a>
                </div>
            @endempty
            </dl>

            <footer class="mt-2 gap-2 flex justify-end content-between">
                <x-primary-link-button href="{{ route('admin.messages.index') }}" class="hover:bg-green-800!">
                    <i class="fa-solid fa-list"></i>
                    <span class="sr-only">All</span>
                </x-primary-link-button>
                <x-primary-link-button href="{{ route('admin.messages.edit', $message) }}" class="hover:bg-amber-800!">
                    <i class="fa-solid fa-edit"></i>
                    <span class="sr-only">Edit</span>
                </x-primary-link-button>
                <form action="{{ route('admin.messages.destroy', $message) }}" method="post">
                    @csrf
                    @method('delete')
                    <x-secondary-button class="hover:bg-red-800! hover:text-white!" type="submit">
                        <i class="fa-solid fa-trash"></i>
                        <span class="sr-only">Delete</span>
                    </x-secondary-button>
                </form>
            </footer>
        </div>
    </section>
</x-admin-layout>
