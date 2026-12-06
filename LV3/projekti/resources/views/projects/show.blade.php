<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $project->naziv }}
            </h2>
            <a href="{{ route('projects.edit', $project) }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                {{ $project->jeVoditelj(auth()->user()) ? 'Uredi' : 'Uredi obavljene poslove' }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <dl class="space-y-5">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Voditelj projekta</dt>
                        <dd class="mt-1 text-gray-900">{{ $project->voditelj->name }} ({{ $project->voditelj->email }})</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Opis</dt>
                        <dd class="mt-1 text-gray-900">{!! nl2br(e($project->opis ?: '—')) !!}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cijena</dt>
                            <dd class="mt-1 text-gray-900">{{ number_format($project->cijena, 2, ',', '.') }} €</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Datum početka</dt>
                            <dd class="mt-1 text-gray-900">{{ $project->datum_pocetka->format('d.m.Y.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Datum završetka</dt>
                            <dd class="mt-1 text-gray-900">
                                {{ $project->datum_zavrsetka ? $project->datum_zavrsetka->format('d.m.Y.') : 'u tijeku' }}
                            </dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Obavljeni poslovi</dt>
                        <dd class="mt-1 text-gray-900">{!! nl2br(e($project->obavljeni_poslovi ?: '—')) !!}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Članovi projektnog tima</dt>
                        <dd class="mt-1 text-gray-900">
                            @forelse ($project->clanovi as $c)
                                <span class="inline-block mr-2 mb-1 px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-sm">{{ $c->name }}</span>
                            @empty
                                —
                            @endforelse
                        </dd>
                    </div>
                </dl>
            </div>

            @if ($project->jeVoditelj(auth()->user()))
                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                      onsubmit="return confirm('Sigurno želiš obrisati projekt?');">
                    @csrf
                    @method('DELETE')
                    <x-danger-button>Obriši projekt</x-danger-button>
                </form>
            @endif

            <a href="{{ route('dashboard') }}" class="inline-block text-sm text-gray-600 hover:underline">← Natrag na moje projekte</a>
        </div>
    </div>
</x-app-layout>