@if ($errors->any())
    <div class="rounded-lg border border-rose-900 bg-rose-950/60 px-4 py-3 text-sm text-rose-300">
        <p class="mb-1 font-medium">Periksa kembali isian berikut:</p>
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
