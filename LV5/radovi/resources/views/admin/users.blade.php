@php
    $uloge = ['admin' => 'Admin', 'nastavnik' => 'Teacher', 'student' => 'Student'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('User roles') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @include('partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Role') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($users as $u)
                            <tr>
                                <td class="px-6 py-4">{{ $u->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $u->email }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="border-gray-300 rounded-md shadow-sm text-sm"
                                                @disabled($u->id === auth()->id())>
                                            @foreach ($uloge as $vrijednost => $oznaka)
                                                <option value="{{ $vrijednost }}" @selected($u->role === $vrijednost)>
                                                    {{ __($oznaka) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($u->id !== auth()->id())
                                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>