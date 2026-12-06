{{--
    $project   : Project ili null (novi projekt)
    $users     : korisnici koji se mogu dodati u tim
    $odabrani  : id-evi trenutnih članova
    $jeVoditelj: true = sva polja, false = samo "obavljeni poslovi"
--}}
@php
    $polje = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full disabled:bg-gray-100 disabled:text-gray-500';
    $zakljucano = ! $jeVoditelj;
@endphp

@unless ($jeVoditelj)
    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-md text-sm">
        Ti si član tima ovog projekta, pa možeš mijenjati samo polje <strong>Obavljeni poslovi</strong>.
        Ostale podatke može mijenjati samo voditelj projekta.
    </div>
@endunless

<div class="space-y-6">
    <div>
        <x-input-label for="naziv" value="Naziv projekta" />
        <x-text-input id="naziv" name="naziv" type="text" class="mt-1 block w-full"
                      :value="old('naziv', $project?->naziv)" :disabled="$zakljucano" required />
        <x-input-error :messages="$errors->get('naziv')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="opis" value="Opis projekta" />
        <textarea id="opis" name="opis" rows="4" class="{{ $polje }}" @disabled($zakljucano)>{{ old('opis', $project?->opis) }}</textarea>
        <x-input-error :messages="$errors->get('opis')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="cijena" value="Cijena projekta (€)" />
        <x-text-input id="cijena" name="cijena" type="number" step="0.01" min="0" class="mt-1 block w-full"
                      :value="old('cijena', $project?->cijena)" :disabled="$zakljucano" required />
        <x-input-error :messages="$errors->get('cijena')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <x-input-label for="datum_pocetka" value="Datum početka" />
            <x-text-input id="datum_pocetka" name="datum_pocetka" type="date" class="mt-1 block w-full"
                          :value="old('datum_pocetka', $project?->datum_pocetka?->format('Y-m-d'))"
                          :disabled="$zakljucano" required />
            <x-input-error :messages="$errors->get('datum_pocetka')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="datum_zavrsetka" value="Datum završetka" />
            <x-text-input id="datum_zavrsetka" name="datum_zavrsetka" type="date" class="mt-1 block w-full"
                          :value="old('datum_zavrsetka', $project?->datum_zavrsetka?->format('Y-m-d'))"
                          :disabled="$zakljucano" />
            <x-input-error :messages="$errors->get('datum_zavrsetka')" class="mt-2" />
        </div>
    </div>

    {{-- Ovo polje mogu mijenjati i voditelj i članovi --}}
    <div>
        <x-input-label for="obavljeni_poslovi" value="Obavljeni poslovi" />
        <textarea id="obavljeni_poslovi" name="obavljeni_poslovi" rows="5"
                  class="{{ $polje }}">{{ old('obavljeni_poslovi', $project?->obavljeni_poslovi) }}</textarea>
        <x-input-error :messages="$errors->get('obavljeni_poslovi')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Članovi projektnog tima" />
        @if ($users->isEmpty())
            <p class="mt-1 text-sm text-gray-500">Nema drugih registriranih korisnika.</p>
        @else
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 border border-gray-200 rounded-md">
                @foreach ($users as $u)
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="clanovi[]" value="{{ $u->id }}"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                               @checked(in_array($u->id, old('clanovi', $odabrani)))
                               @disabled($zakljucano)>
                        {{ $u->name }} <span class="text-gray-400">({{ $u->email }})</span>
                    </label>
                @endforeach
            </div>
        @endif
        <x-input-error :messages="$errors->get('clanovi.*')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $project ? 'Spremi' : 'Stvori projekt' }}</x-primary-button>
        <a href="{{ $project ? route('projects.show', $project) : route('dashboard') }}"
           class="text-sm text-gray-600 hover:underline">Odustani</a>
    </div>
</div>