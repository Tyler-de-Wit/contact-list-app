<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Companies Admin') }}
        </h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header>
            <h3 class="text-2xl font-bold text-zinc-700">
                Edit Company
            </h3>
        </header>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">

            <form action="{{ route('admin.companies.update', $company) }}" method="post" class="flex flex-col p-4 bg-white">

                @csrf
                @method('put')

                {{-- Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="name">
                        Name:
                    </x-input-label>

                    <x-text-input id="name" name="name" type="text" placeholder="Company's Name" value="{{ old('name') ?? $company->name }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('name')" class="my-2" />
                </div>

                {{-- City --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="city">
                        City:
                    </x-input-label>

                    <x-text-input id="city" name="city" type="text" placeholder="Company's City" value="{{ old('city') ?? $company->city }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('email')" class="my-2" />
                </div>

                <div class="p-4 w-1/2 flex gap-4">
                    <x-primary-button type="submit" class="px-12">
                        Save
                    </x-primary-button>
                    <x-secondary-link-button href="{{ route('admin.companies.index') }}" class="px-8">
                        Cancel
                    </x-secondary-link-button>
                </div>

            </form>

        </div>
    </section>

</x-admin-layout>
