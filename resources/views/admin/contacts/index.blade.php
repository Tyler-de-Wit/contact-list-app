<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Contacts Admin') }}</h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-2xl font-bold text-zinc-700">Contacts</h3>
            <div class="flex flex-col gap-2 sm:flex-row">
                @can("viewAny", \App\Models\Contact::class)
                    <x-secondary-link-button href="{{ route('admin.contacts.archived') }}" class="justify-center">View Archived Contacts</x-secondary-link-button>
                @endcan
                @can("create", \App\Models\Contact::class)
                    <x-primary-link-button href="{{ route('admin.contacts.create') }}" class="justify-center">Add Contact</x-primary-link-button>
                @endcan
            </div>
        </header>

        <div class="relative overflow-x-auto rounded border border-gray-300 shadow-sm">
            <table class="min-w-full divide-y-2 divide-gray-200 bg-white">
                <thead class="ltr:text-left rtl:text-right bg-gray-700 dark:bg-gray-800">
                <tr class="*:font-medium  text-gray-200 dark:text-gray-300 ">
                    <th class="px-3 py-2 whitespace-nowrap">#</th>
                    <th class="px-3 py-2 whitespace-nowrap">First Name</th>
                    <th class="px-3 py-2 whitespace-nowrap">Last Name</th>
                    <th class="px-3 py-2 whitespace-nowrap">Email Address</th>
                    <th class="px-3 py-2 whitespace-nowrap">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white *:hover:bg-gray-50">

                @if($contacts->isEmpty())
                    <tr class="*:text-gray-900 *:first:font-medium">
                        <td class="px-3 py-2 whitespace-nowrap">No contacts available</td>
                    </tr>
                @else
                    @foreach($contacts as $contact)
                        <tr class="*:text-gray-900 *:first:font-medium">
                            <td class="px-3 py-2 whitespace-nowrap">{{ $loop->index+1 }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $contact->first_name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $contact->last_name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap w-full">{{ $contact->email }}</td>
                            <td class="px-3 py-2 whitespace-nowrap shrink">
                                <div class="flex gap-2">
                                    @can("view", $contact)
                                        <x-primary-link-button href="{{ route('admin.contacts.show', $contact) }}" class="hover:bg-green-800!">
                                            <i class="fa-solid fa-eye"></i>
                                            <span class="sr-only">Show</span>
                                        </x-primary-link-button>
                                    @endcan
                                    @can("update", $contact)
                                        <x-primary-link-button href="{{ route('admin.contacts.edit', $contact) }}" class="hover:bg-amber-800!">
                                            <i class="fa-solid fa-edit"></i>
                                            <span class="sr-only">Edit</span>
                                        </x-primary-link-button>
                                    @endcan
                                    @can("delete", $contact)
                                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="post">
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
                        {{ $contacts->links() }}
                    </td>
                </tr>
                </tfoot>
            </table>
        </div>
    </section>
</x-admin-layout>
