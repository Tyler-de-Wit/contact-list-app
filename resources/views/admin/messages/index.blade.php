<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Messages Admin') }}</h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-2xl font-bold text-zinc-700">Messages</h3>
            <div class="flex flex-col gap-2 sm:flex-row">
                @can("create", \App\Models\Message::class)
                    <x-primary-link-button href="{{ route('admin.messages.create') }}">Add Message</x-primary-link-button>
                @endcan
            </div>
        </header>

        <div class="relative overflow-x-auto rounded border border-gray-300 shadow-sm">
            <table class="min-w-full divide-y-2 divide-gray-200 bg-white">
                <thead class="ltr:text-left rtl:text-right bg-gray-700 dark:bg-gray-800">
                <tr class="*:font-medium  text-gray-200 dark:text-gray-300 ">
                    <th class="px-3 py-2 whitespace-nowrap">#</th>
                    <th class="px-3 py-2 whitespace-nowrap">Name</th>
                    <th class="px-3 py-2 whitespace-nowrap">Subject</th>
                    <th class="px-3 py-2 whitespace-nowrap">Message</th>
                    <th class="px-3 py-2 whitespace-nowrap">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white *:hover:bg-gray-50">

                @if($messages->isEmpty())
                    <tr class="*:text-gray-900 *:first:font-medium">
                        <td class="px-3 py-2 whitespace-nowrap">No messages available</td>
                    </tr>
                @else
                    @foreach($messages as $message)
                        <tr class="*:text-gray-900 *:first:font-medium">
                            <td class="px-3 py-2 whitespace-nowrap">{{ $loop->index+1 }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $message->name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $message->subject }}</td>
                            <td class="px-3 py-2 whitespace-nowrap w-full">{{ Str::substr($message->message, 0, 50) }}...</td>
                            <td class="px-3 py-2 whitespace-nowrap shrink">
                                <div class="flex gap-2">
                                    @can("view", $message)
                                        <x-primary-link-button href="{{ route('admin.messages.show', $message) }}" class="hover:bg-green-800!">
                                            <i class="fa-solid fa-eye"></i>
                                            <span class="sr-only">Show</span>
                                        </x-primary-link-button>
                                    @endcan
                                    @can("update", $message)
                                        <x-primary-link-button href="{{ route('admin.messages.edit', $message) }}" class="hover:bg-amber-800!">
                                            <i class="fa-solid fa-edit"></i>
                                            <span class="sr-only">Edit</span>
                                        </x-primary-link-button>
                                    @endcan
                                    @can("delete", $message)
                                        <form action="{{ route('admin.messages.destroy', $message) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <x-secondary-button class="hover:bg-red-800! hover:text-white!" type="submit">
                                                <i class="fa-solid fa-trash"></i>
                                                <span class="sr-only">Delete</span>
                                            </x-secondary-button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif

                </tbody>
                <tfoot>
                <tr>
                    <td colspan="5" class="px-3 py-2 whitespace-normal">
                        {{ $messages->links() }}
                    </td>
                </tr>
                </tfoot>
            </table>
        </div>
    </section>
</x-admin-layout>
