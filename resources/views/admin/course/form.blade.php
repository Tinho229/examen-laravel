<x-guest-layout>
    <form method="POST" action="{{ route('createcourse') }}">
        @csrf



        <!-- Titre -->
        <div class="mt-4">
            <x-input-label for="title" :value="__('Titre')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Description -->
        <div>
            <x-input-label for="description" :value="__('Description')" />
            <textarea id="description" class="block mt-1 w-full font-medium text-sm text-gray-700 dark:text-gray-300" type="text" description="description" :value="old('Description')" required autofocus autocomplete="name"></textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="price" :value="__('Price')" />
            <x-text-input id="price" class="block mt-1 w-full" type="text" name="price" :value="old('price')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>


        <div class="mt-4">
            {{-- <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" /> --}}

                <x-input-label for="password" :value="__('Liste déroulante du formateur')" />
                <label> </label>
                <select name="choice">

                        @foreach($users as $user)
                            <option  :value="{{ $user->name }}">{{ $user->name }}</option>
                        @endforeach


                </select>

        </div>


        <div class="flex items-center justify-end mt-4">


            <x-primary-button class="ms-4">
                {{ __('Create') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
