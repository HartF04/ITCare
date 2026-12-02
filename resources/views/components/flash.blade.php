@props(['galat' => true])

@if (session('status'))
    <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded-xl bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ session('error') }}</div>
@endif
@if ($galat && $errors->any())
    <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc space-y-0.5 pl-5">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
