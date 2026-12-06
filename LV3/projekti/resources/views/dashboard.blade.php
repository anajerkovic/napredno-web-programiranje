<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Moji projekti') }}
            </h2>
            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Novi projekt
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <section>
                <h3 class="mb-3 text-lg font-semibold text-gray-800">
                    Projekti koje vodim ({{ $vodim->count() }})
                </h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    @include('projects._list', [
                        'projekti' => $vodim,
                        'uloga'    => 'voditelj',
                        'prazno'   => 'Još nisi otvorio/la nijedan projekt.',
                    ])
                </div>
            </section>

            <section>
                <h3 class="mb-3 text-lg font-semibold text-gray-800">
                    Projekti na kojima sam član tima ({{ $clan->count() }})
                </h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    @include('projects._list', [
                        'projekti' => $clan,
                        'uloga'    => 'clan',
                        'prazno'   => 'Još nisi dodan/a na nijedan projekt.',
                    ])
                </div>
            </section>

        </div>
    </div>
</x-app-layout>