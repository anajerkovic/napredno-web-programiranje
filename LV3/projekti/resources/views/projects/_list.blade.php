@if ($projekti->isEmpty())
    <p class="p-6 text-gray-500">{{ $prazno }}</p>
@else
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Projekt</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    {{ $uloga === 'voditelj' ? 'Članovi tima' : 'Voditelj' }}
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cijena</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Razdoblje</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach ($projekti as $p)
                <tr>
                    <td class="px-6 py-4">
                        <a class="font-medium text-indigo-600 hover:underline" href="{{ route('projects.show', $p) }}">
                            {{ $p->naziv }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-gray-700">
                        @if ($uloga === 'voditelj')
                            {{ $p->clanovi->pluck('name')->join(', ') ?: '—' }}
                        @else
                            {{ $p->voditelj->name }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                        {{ number_format($p->cijena, 2, ',', '.') }} €
                    </td>
                    <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                        {{ $p->datum_pocetka->format('d.m.Y.') }} –
                        {{ $p->datum_zavrsetka ? $p->datum_zavrsetka->format('d.m.Y.') : 'u tijeku' }}
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a class="text-sm text-gray-600 hover:underline" href="{{ route('projects.edit', $p) }}">
                            {{ $uloga === 'voditelj' ? 'Uredi' : 'Obavljeni poslovi' }}
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif