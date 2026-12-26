@extends('layouts.admin')

@section('title', 'Sambutan Pimpinan')
@section('heading', 'Sambutan Pimpinan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-space-3">
    <p class="font-body text-body-sm text-slate">Kelola sambutan pimpinan universitas.</p>
    <a href="{{ route('admin.leader-greetings.create') }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">Tambah Sambutan</a>
</div>

<div class="bg-white border border-silver overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-ash border-b-2 border-charcoal">
            <tr>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Nama</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Jabatan</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal">Sambutan</th>
                <th class="py-space-3 px-space-4 font-label text-label-sm uppercase tracking-wider text-charcoal text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-silver">
            @forelse ($greetings as $greeting)
                <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-noir">{{ $greeting->name }}</td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ $greeting->position }}</td>
                    <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ \Illuminate\Support\Str::limit($greeting->greeting_text, 80) }}</td>
                    <td class="py-space-2 px-space-4">
                        <div class="flex items-center justify-end gap-space-2">
                            <a href="{{ route('admin.leader-greetings.edit', $greeting) }}" class="border border-silver bg-white text-charcoal px-space-3 py-space-1 font-label text-label-sm hover:border-accent transition-colors duration-state-change">Edit</a>
                            <form method="POST" action="{{ route('admin.leader-greetings.destroy', $greeting) }}" onsubmit="return confirm('Hapus sambutan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-danger bg-white text-danger px-space-3 py-space-1 font-label text-label-sm hover:bg-danger hover:text-on-danger transition-colors duration-state-change">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">Belum ada sambutan pimpinan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.partials.pagination', ['paginator' => $greetings])
@endsection
