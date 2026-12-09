@extends('layouts.app')

@section('title', $definition['title'])

@section('content')
    <section class="page-intro">
        <div><span class="eyebrow">PENGELOLAAN DATA UKS</span><h1>{{ $definition['title'] }}</h1></div>
        <div class="page-intro__aside"><p>Catat dan perbarui informasi {{ strtolower($definition['title']) }} dalam satu daftar yang mudah ditelusuri.</p></div>
    </section>

    <div class="record-toolbar">
        <form class="search-form" method="GET" action="{{ route('records.index', $resource) }}">
            <label class="sr-only" for="search-records">Cari data</label>
            <input class="search-input" id="search-records" type="search" name="q" value="{{ $search }}" placeholder="Cari {{ strtolower($definition['singular']) }}...">
            <button class="button button--small" type="submit">Cari</button>
        </form>
        <a class="button" href="{{ route('records.create', $resource) }}">Tambah {{ ucfirst($definition['singular']) }} <span aria-hidden="true">+</span></a>
    </div>

    <div class="table-wrap">
        @if ($records->isEmpty())
            <div class="empty-state">Belum ada data {{ strtolower($definition['title']) }}. Tambahkan catatan pertama untuk mulai mengisi daftar.</div>
        @else
            <table class="data-table">
                <thead><tr>@foreach ($definition['columns'] as $label)<th>{{ $label }}</th>@endforeach<th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                @foreach ($records as $record)
                    <tr>
                        @foreach ($definition['columns'] as $key => $label)
                            @php
                                $value = $record->{$key} ?? null;
                                if (isset($lookups[$key]) && $value !== null) {
                                    $value = $lookups[$key][$value] ?? '#'.$value;
                                } elseif (str_starts_with($key, 'tanggal_') && $value) {
                                    $value = \Illuminate\Support\Carbon::parse($value)->format(str_contains($key, 'kunjungan') || str_contains($key, 'pemeriksaan') || str_contains($key, 'penilaian') ? 'd/m/Y H:i' : 'd/m/Y');
                                }
                            @endphp
                            <td class="{{ $loop->first ? 'primary-cell' : '' }}">
                                @if ($key === 'status' && $value)
                                    <span class="status-pill status-pill--{{ $record->{$key} }}">{{ ucfirst((string) $value) }}</span>
                                @else
                                    {{ $value === null || $value === '' ? '—' : $value }}
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="record-actions">
                                <a href="{{ route('records.edit', [$resource, $record->getKey()]) }}">Ubah</a>
                                <form method="POST" action="{{ route('records.destroy', [$resource, $record->getKey()]) }}" data-confirm="Hapus catatan ini? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @if ($records->hasPages())
        <div class="table-pagination"><span>Menampilkan {{ $records->firstItem() }}–{{ $records->lastItem() }} dari {{ $records->total() }} data</span>{{ $records->links() }}</div>
    @endif
@endsection
