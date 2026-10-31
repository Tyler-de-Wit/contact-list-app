<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Messages Admin') }}
        </h2>
    </x-slot>

    <section class="py-4 mx-8 space-y-4 ">
        <header>
            <h3 class="text-2xl font-bold text-zinc-700">
                Edit Message
            </h3>
        </header>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">

            <form action="{{ route('admin.messages.update', $message) }}" method="post" class="flex flex-col p-4 bg-white">

                @csrf
                @method('put')

                {{-- Topic --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="name">
                        Company:
                    </x-input-label>

                    <select id="topic" name="topic_id" class="w-full rounded-md p-2 py-1 border-zinc-300 focus:border-sky-500 focus:ring-sky-500 rounded-md shadow shadow-zinc-500/50">

                        @foreach($topics as $id => $name)

                            @if($id == $message->topic_id)
                                <option value="{{ $id }}" selected>
                                    {{ $name }}
                                </option>
                            @else
                                <option value="{{ $id }}" @selected((string)old('topic_id') == (string)$id)>
                                    {{ $name }}
                                </option>
                            @endif

                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->first('topic_id')" class="my-2" />
                </div>

                {{-- Contact --}}
                <div class="p-4 w-1/2" style="display: none;" id="contact-dropdown">
                    <x-input-label for="contact">
                        Contact:
                    </x-input-label>

                    <select id="contact" name="contacts_id" class="w-full rounded-md p-2 py-1 border-zinc-300 focus:border-sky-500 focus:ring-sky-500 rounded-md shadow shadow-zinc-500/50">

                        @foreach($contacts as $id => $name)

                            @if($id == $message->contacts_id)
                                <option value="{{ $id }}" selected>
                                    {{ $name }}
                                </option>
                            @else
                                <option value="{{ $id }}" @selected((string)old('contacts_id') == (string)$id)>
                                    {{ $name }}
                                </option>
                            @endif

                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->first('contacts_id')" class="my-2" />
                </div>

                {{-- Name --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="name">
                        Name:
                    </x-input-label>

                    <x-text-input id="name" name="name" type="text" placeholder="Message's Name" value="{{ old('name') ?? $message->name }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('name')" class="my-2" />
                </div>

                {{-- Email --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="email">
                        Email:
                    </x-input-label>

                    <x-text-input id="email" name="email" type="text" placeholder="Contact's Email Address" value="{{ old('email') ?? $message->email }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('email')" class="my-2" />
                </div>

                {{-- Subject --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="subject">
                        Subject:
                    </x-input-label>

                    <x-text-input id="subject" name="subject" type="text" placeholder="Message's Subject" value="{{ old('subject') ?? $message->subject }}"  class="w-full" />

                    <x-input-error :messages="$errors->first('subject')" class="my-2" />
                </div>

                {{-- Message --}}
                <div class="p-4 w-1/2">
                    <x-input-label for="message">
                        Message:
                    </x-input-label>

                    <x-textarea id="message" name="message" type="text" :value="old('message') ?? $message->message" placeholder="The message content" />

                    <x-input-error :messages="$errors->first('message')" class="my-2" />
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

{{-- Show the contacts dropdown if the "Contact" topic is selected --}}
<script>
    if (document.getElementById('topic').value === "102") {
        document.getElementById('contact-dropdown').style.display = 'block';
    }

    document.getElementById('topic').addEventListener('change', function () {
        const selectedValue = this.value;
        const targetForm = document.getElementById('contact-dropdown');

        if (selectedValue === "102") {
            targetForm.style.display = 'block';
        } else {
            targetForm.style.display = 'none';
        }
    });
</script>
