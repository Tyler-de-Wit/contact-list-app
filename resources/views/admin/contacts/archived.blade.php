<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Contacts Admin') }}</h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header class="flex justify-between">
            <h3 class="text-2xl font-bold text-zinc-700">Archived Contacts</h3>
            @can("viewAny", \App\Models\Contact::class)
                <x-secondary-link-button href="{{ route('admin.contacts.index') }}">View Contacts</x-secondary-link-button>
            @endcan
        </header>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">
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
                            <td class="px-3 py-2 whitespace-nowrap flex gap-2 shrink">
                                @can("update", $contact)
                                    <form action="{{ route('admin.contacts.restore', $contact) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <x-primary-button class="hover:bg-green-800! hover:text-white!" type="submit">
                                            <i class="fa-solid fa-trash-arrow-up me-2"></i>
                                            Restore
                                        </x-primary-button>
                                    </form>
                                @endcan
                                @can("delete", $contact)
                                    <x-secondary-link-button
                                        href="{{ route('contacts.delete-confirm', $contact) }}" class="hover:bg-red-800! hover:text-white!">
                                        <i class="fa-solid fa-trash me-2"></i>
                                        Delete
                                    </x-secondary-link-button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                @endif

                </tbody>
                <tfoot>
                <tr>
                    <td colspan="5" class="px-3 py-2 whitespace-nowrap">
                        {{ $contacts->links() }}
                    </td>
                </tr>
                </tfoot>
            </table>
        </div>
    </section>
</x-admin-layout>
