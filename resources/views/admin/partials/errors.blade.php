@if ($errors->any())
    <div role="alert" class="border border-danger bg-white p-space-4">
        <p class="font-label text-label-sm uppercase tracking-wider text-danger">Periksa kembali isian Anda</p>
        <ul class="mt-space-2 list-disc pl-space-5 font-body text-body-sm text-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
