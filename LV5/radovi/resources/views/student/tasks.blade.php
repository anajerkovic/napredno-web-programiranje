<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Available thesis topics') }}</h2>
    </x-slot>

    @php
        $polje = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm';
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @include('partials.flash')

            {{-- Moje prijave --}}
            <section>
                <h3 class="mb-3 text-lg font-semibold text-gray-800">
                    {{ __('My applications') }} ({{ $moje->count() }}/5)
                </h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    @if ($moje->isEmpty())
                        <p class="p-6 text-gray-500">{{ __('You have not applied yet.') }}</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Priority') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Topic') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Teacher') }}</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($moje as $p)
                                    @php $prihvaceni = $p->task->accepted_student_id; @endphp
                                    <tr>
                                        <td class="px-4 py-3 font-semibold">{{ $p->prioritet }}</td>
                                        <td class="px-4 py-3">{{ $p->task->naziv() }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $p->task->nastavnik->name }}</td>
                                        <td class="px-4 py-3">
                                            @if ($prihvaceni == auth()->id())
                                                <span class="text-green-700 font-medium">{{ __('Accepted') }}</span>
                                            @elseif ($prihvaceni)
                                                <span class="text-gray-500">{{ __('Topic taken') }}</span>
                                            @else
                                                <span class="text-yellow-700">{{ __('Pending') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if ($prihvaceni != auth()->id())
                                                <form method="POST" action="{{ route('student.withdraw', $p) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-sm text-red-600 hover:underline">{{ __('Withdraw') }}</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </section>

            {{-- Radovi na koje se može prijaviti --}}
            <section>
                <h3 class="mb-3 text-lg font-semibold text-gray-800">{{ __('Available topics') }}</h3>

                @forelse ($tasks as $task)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-4">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="max-w-2xl">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $task->naziv() }}</h4>
                                <p class="text-sm text-gray-500">
                                    {{ $task->tip() }} · {{ __('Teacher') }}: {{ $task->nastavnik->name }}
                                </p>
                                <p class="mt-3 text-gray-700">{!! nl2br(e($task->zadatak_rada)) !!}</p>
                            </div>

                            <div>
                                @if (isset($prijavljeno[$task->id]))
                                    <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 rounded text-sm">
                                        {{ __('Applied (priority :n)', ['n' => $prijavljeno[$task->id]->prioritet]) }}
                                    </span>
                                @elseif (count($slobodni) === 0)
                                    <span class="text-sm text-gray-500">{{ __('You have used all 5 applications.') }}</span>
                                @else
                                    <form method="POST" action="{{ route('student.apply', $task) }}" class="flex items-center gap-2">
                                        @csrf
                                        <label class="text-sm text-gray-600">{{ __('Priority') }}</label>
                                        <select name="prioritet" class="{{ $polje }}">
                                            @foreach ($slobodni as $prioritet)
                                                <option value="{{ $prioritet }}">{{ $prioritet }}</option>
                                            @endforeach
                                        </select>
                                        <x-primary-button>{{ __('Apply') }}</x-primary-button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">{{ __('No available topics.') }}</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>