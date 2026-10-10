<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Contacts Admin') }}
        </h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header>
            <h3 class="text-2xl font-bold text-zinc-700">
                Edit Contact
            </h3>
        </header>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">

            <form action="{{ route('admin.contacts.update', $contact) }}" method="post" class="flex flex-col p-4 bg-white">

                @csrf
                @method('put')

                {{-- Company --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="name">
                        Company:
                    </x-input-label>

                    <select id="company" name="companies_id" class="w-full rounded-md p-2 py-1 border-zinc-300 focus:border-sky-500 focus:ring-sky-500 rounded-md shadow shadow-zinc-500/50">

                        @foreach($companies as $id => $name)

                            @if($id == $contact->companies_id)
                                <option value="{{ $id }}" selected>
                                    {{ $name }}
                                </option>
                            @else
                                <option value="{{ $id }}" @selected((string)old('companies_id') == (string)$id)>
                                    {{ $name }}
                                </option>
                            @endif

                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->first('companies_id')" class="my-2" />
                </div>

                {{-- First Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="first_name">
                        First Name:
                    </x-input-label>

                    <x-text-input id="first_name" name="first_name" type="text" placeholder="Contact's First Name" value="{{ old('first_name') ?? $contact->first_name }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('first_name')" class="my-2" />
                </div>

                {{-- Last Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="last_name">
                        Last Name:
                    </x-input-label>

                    <x-text-input id="last_name" name="last_name" type="text" placeholder="Contact's Last Name" value="{{ old('last_name') ?? $contact->last_name }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('last_name')" class="my-2" />
                </div>

                {{-- Email --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="email">
                        Email:
                    </x-input-label>

                    <x-text-input id="email" name="email" type="text" placeholder="Contact's Email Address" value="{{ old('email') ?? $contact->email }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('email')" class="my-2" />
                </div>

                {{-- Phone Number --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="phone_number">
                        Phone Number:
                    </x-input-label>

                    <x-text-input id="phone_number" name="phone_number" type="text" placeholder="Contact's Phone Number" value="{{ old('phone_number') ?? $contact->phone_number }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('phone_number')" class="my-2" />
                </div>

                {{-- Notes --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="notes">
                        Notes:
                    </x-input-label>

                    <x-textarea id="notes" name="notes" type="text" :value="old('notes') ?? $contact->notes " placeholder="Notes About The Contact" />

                    <x-input-error :messages="$errors->first('notes')" class="my-2" />
                </div>

                <div class="p-4 w-1/2 flex gap-4">
                    <x-primary-button type="submit" class="px-12">
                        Save
                    </x-primary-button>
                    <x-secondary-link-button href="{{ route('admin.contacts.index') }}" class="px-8">
                        Cancel
                    </x-secondary-link-button>
                </div>

            </form>

        </div>
    </section>

</x-admin-layout>
