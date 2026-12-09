@extends('layouts.app')

@section('title', ($record ? 'Ubah ' : 'Tambah ').ucfirst($definition['singular']))

@section('content')
    <section class="form-shell">
        <div class="form-heading">
            <div><span class="eyebrow">{{ $definition['title'] }}</span><h1>{{ $record ? 'Ubah data' : 'Tambah data' }}</h1></div>
            <a class="text-link" href="{{ route('records.index', $resource) }}">Kembali ke daftar <span aria-hidden="true">↗</span></a>
        </div>
        <form method="POST" action="{{ $record ? route('records.update', [$resource, $record->getKey()]) : route('records.store', $resource) }}">
            @csrf
            @if ($record) @method('PUT') @endif
            <div class="form-grid">
                @foreach ($definition['fields'] as $field)
                    @php
                        $fieldName = $field['name'];
                        $fieldValue = old($fieldName, $record?->{$fieldName} ?? '');
                        if ($fieldValue instanceof \DateTimeInterface) {
                            $fieldValue = $fieldValue->format($field['type'] === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d');
                        } elseif ($field['type'] === 'datetime-local' && $fieldValue) {
                            $fieldValue = \Illuminate\Support\Carbon::parse($fieldValue)->format('Y-m-d\TH:i');
                        }
                        if ($field['type'] === 'password') { $fieldValue = ''; }
                        $isWide = in_array($field['type'], ['textarea', 'choice'], true);
                    @endphp
                    @if ($field['type'] === 'choice')
                        <fieldset class="field field--wide choice-field">
                            <legend>{{ $field['label'] }}</legend>
                            <div class="choice-group">
                                @foreach ($options[$fieldName] ?? [] as $optionValue => $optionLabel)
                                    <label class="choice-option" for="field-{{ $fieldName }}-{{ $optionValue }}">
                                        <input id="field-{{ $fieldName }}-{{ $optionValue }}" type="radio" name="{{ $fieldName }}" value="{{ $optionValue }}" @checked((string) $fieldValue === (string) $optionValue) required>
                                        <span>{{ $optionLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error($fieldName)<small class="field-error">{{ $message }}</small>@enderror
                        </fieldset>
                    @else
                        <label class="field {{ $isWide ? 'field--wide' : '' }}" for="field-{{ $fieldName }}">
                            <span>{{ $field['label'] }}@if (($field['rules'][0] ?? '') === 'required' && $field['type'] !== 'password') <span aria-hidden="true">*</span>@endif</span>
                            @if ($field['type'] === 'textarea')
                                <textarea id="field-{{ $fieldName }}" name="{{ $fieldName }}" @if (($field['rules'][0] ?? '') === 'required') required @endif>{{ $fieldValue }}</textarea>
                            @elseif ($field['type'] === 'select')
                                <select id="field-{{ $fieldName }}" name="{{ $fieldName }}" @if (($field['rules'][0] ?? '') === 'required') required @endif>
                                    <option value="" @selected($fieldValue === '' || $fieldValue === null)>Pilih {{ strtolower($field['label']) }}</option>
                                    @foreach ($options[$fieldName] ?? [] as $optionValue => $optionLabel)
                                        <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input id="field-{{ $fieldName }}" type="{{ $field['type'] }}" name="{{ $fieldName }}" value="{{ $fieldValue }}" @if (isset($field['step'])) step="{{ $field['step'] }}" @endif @if (($field['rules'][0] ?? '') === 'required' && ($field['type'] !== 'password' || ! $record)) required @endif @if ($field['type'] === 'password' && $record) autocomplete="new-password" placeholder="Kosongkan jika tidak diganti" @endif>
                            @endif
                            @error($fieldName)<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                    @endif
                @endforeach
            </div>
            <div class="form-actions">
                <a class="button button--outline" href="{{ route('records.index', $resource) }}">Batal</a>
                <button class="button" type="submit">{{ $record ? 'Simpan perubahan' : 'Simpan data' }} <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    </section>
@endsection
