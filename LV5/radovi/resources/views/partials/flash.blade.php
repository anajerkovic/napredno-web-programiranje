@if (session('status'))
    <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
        {{ session('status') }}
    </div>
@endif

@if (session('error'))
    <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-md">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-md">
        <ul class="list-disc ps-5">
            @foreach ($errors->all() as $greska)
                <li>{{ $greska }}</li>
            @endforeach
        </ul>
    </div>
@endif