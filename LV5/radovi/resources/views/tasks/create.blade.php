<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New thesis topic') }}</h2>
    </x-slot>

    @php
        $polje = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full';
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @include('partials.flash')

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('tasks.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="naziv_rada" :value="__('Title (Croatian)')" />
                        <x-text-input id="naziv_rada" name="naziv_rada" type="text" class="mt-1 block w-full"
                                      :value="old('naziv_rada')" required />
                    </div>

                    <div>
                        <x-input-label for="naziv_rada_en" :value="__('Title (English)')" />
                        <x-text-input id="naziv_rada_en" name="naziv_rada_en" type="text" class="mt-1 block w-full"
                                      :value="old('naziv_rada_en')" required />
                    </div>

                    <div>
                        <x-input-label for="zadatak_rada" :value="__('Task description')" />
                        <textarea id="zadatak_rada" name="zadatak_rada" rows="5" class="{{ $polje }}" required>{{ old('zadatak_rada') }}</textarea>
                    </div>

                    <div>
                        <x-input-label for="tip_studija" :value="__('Study type')" />
                        <select id="tip_studija" name="tip_studija" class="{{ $polje }}" required>
                            <option value="">{{ __('Choose...') }}</option>
                            @foreach (\App\Models\Task::TIPOVI as $vrijednost => $oznaka)
                                <option value="{{ $vrijednost }}" @selected(old('tip_studija') === $vrijednost)>
                                    {{ __($oznaka) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                        <a href="{{ route('tasks.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>