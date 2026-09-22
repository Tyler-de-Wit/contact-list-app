<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Contacts Admin') }}
        </h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header>
            <h3 class="text-2xl font-bold text-zinc-700">
                Add New Contact
            </h3>
        </header>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">

            <form action="{{ route('admin.contacts.store') }}" method="post" class="flex flex-col p-4 bg-white">

                @csrf

                {{-- Company --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="name">
                        Company:
                    </x-input-label>

                    <select id="company" class="w-full rounded-md p-2 py-1 border-zinc-300 focus:border-sky-500 focus:ring-sky-500 rounded-md shadow shadow-zinc-500/50">
                        <option value="" disabled selected hidden>Choose a company</option>

                        @foreach($companies as $id => $name)
                            <option value="{{ $id }}" {{ old('company_id') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->first('company')" class="my-2" />
                </div>

                {{-- First Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="firstName">
                        First Name:
                    </x-input-label>

                    <x-text-input id="firstName" name="firstName" type="text" placeholder="Contact's First Name" value="{{ old('firstName') ?? '' }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('firstName')" class="my-2" />
                </div>

                {{-- Last Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="lastName">
                        Last Name:
                    </x-input-label>

                    <x-text-input id="lastName" name="lastName" type="text" placeholder="Contact's Last Name" value="{{ old('lastName') ?? '' }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('lastName')" class="my-2" />
                </div>

                {{-- Email --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="email">
                        Email:
                    </x-input-label>

                    <x-text-input id="email" name="email" type="text" placeholder="Contact's Email Address" value="{{ old('email') ?? '' }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('email')" class="my-2" />
                </div>

                {{-- Phone Number --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="phoneNumber">
                        Phone Number:
                    </x-input-label>

                    <x-text-input id="phoneNumber" name="phoneNumber" type="text" placeholder="Contact's Phone Number" value="{{ old('phoneNumber') ?? '' }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('phoneNumber')" class="my-2" />
                </div>

                {{-- Notes --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="notes">
                        Notes:
                    </x-input-label>

                    <x-textarea id="notes" name="notes" type="text" :value="old('notes') ?? ''" placeholder="Notes About The Contact" />

                    <x-input-error :messages="$errors->first('notes')" class="my-2" />
                </div>

                <div class="p-4 w-1/2 flex gap-4">
                    <x-primary-button type="submit" class="px-12">
                        Save
                    </x-primary-button>
                    {{-- <x-secondary-link-button href="{{ route('admin.contacts.index') }}" class="px-8">
                        Cancel
                    </x-secondary-link-button> --}}
                </div>

            </form>

        </div>
    </section>

</x-admin-layout>
