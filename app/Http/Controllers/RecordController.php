<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\UksModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RecordController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $definition = $this->definition($resource);
        $model = $this->model($definition);
        $search = trim($request->string('q')->toString());
        $records = $model->newQuery()
            ->when($search !== '', function (Builder $query) use ($definition, $search): void {
                $query->where(function (Builder $nestedQuery) use ($definition, $search): void {
                    foreach ($definition['search'] as $column) {
                        $nestedQuery->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->orderByDesc($definition['primary'])
            ->paginate(12)
            ->withQueryString();

        return view('records.index', [
            'definition' => $definition,
            'resource' => $resource,
            'records' => $records,
            'lookups' => $this->lookupMaps($definition),
            'search' => $search,
        ]);
    }

    public function create(string $resource): View
    {
        $definition = $this->definition($resource);

        return view('records.form', [
            'definition' => $definition,
            'resource' => $resource,
            'record' => null,
            'options' => $this->formOptions($definition),
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $definition = $this->definition($resource);
        $model = $this->model($definition);
        $validated = $this->validatedData($request, $definition, $model);
        $record = $model->newInstance();

        try {
            $this->persist($resource, $record, $validated);
        } catch (QueryException $exception) {
            return back()->withInput()->with('error', 'Data belum dapat disimpan karena masih terhubung dengan data lain.');
        }

        return redirect()->route('records.index', $resource)->with('success', ucfirst($definition['singular']).' berhasil ditambahkan.');
    }

    public function edit(string $resource, string $record): View
    {
        $definition = $this->definition($resource);
        $model = $this->model($definition);
        $recordModel = $model->newQuery()->findOrFail($record);

        return view('records.form', [
            'definition' => $definition,
            'resource' => $resource,
            'record' => $recordModel,
            'options' => $this->formOptions($definition),
        ]);
    }

    public function update(Request $request, string $resource, string $record): RedirectResponse
    {
        $definition = $this->definition($resource);
        $model = $this->model($definition);
        $recordModel = $model->newQuery()->findOrFail($record);
        $validated = $this->validatedData($request, $definition, $model, $recordModel);

        try {
            $this->persist($resource, $recordModel, $validated);
        } catch (QueryException $exception) {
            return back()->withInput()->with('error', 'Perubahan belum dapat disimpan karena masih terhubung dengan data lain.');
        }

        return redirect()->route('records.index', $resource)->with('success', ucfirst($definition['singular']).' berhasil diperbarui.');
    }

    public function destroy(string $resource, string $record): RedirectResponse
    {
        $definition = $this->definition($resource);
        $recordModel = $this->model($definition)->newQuery()->findOrFail($record);

        if ($resource === 'pengguna' && $recordModel->is(Auth::user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        try {
            $this->persist($resource, $recordModel, [], true);
        } catch (QueryException $exception) {
            return back()->with('error', 'Data masih digunakan oleh catatan lain sehingga tidak dapat dihapus.');
        }

        return redirect()->route('records.index', $resource)->with('success', ucfirst($definition['singular']).' berhasil dihapus.');
    }

    private function definition(string $resource): array
    {
        $definitions = config('uks.resources');
        abort_unless(isset($definitions[$resource]), 404);
        abort_unless($resource !== 'pengguna' || Auth::user()?->peran === 'admin', 403);

        return $definitions[$resource];
    }

    private function model(array $definition): UksModel
    {
        $model = app($definition['model']);
        abort_unless($model instanceof UksModel, 500);

        return $model;
    }

    private function validatedData(Request $request, array $definition, UksModel $model, ?Model $record = null): array
    {
        $rules = [];

        foreach ($definition['fields'] as $field) {
            $fieldRules = $field['rules'];

            if ($field['name'] === 'kata_sandi' && $record !== null) {
                $fieldRules = ['nullable', 'string', 'min:8', 'max:255'];
            }

            if (($field['unique'] ?? false) === true) {
                $uniqueRule = Rule::unique($model->getTable(), $field['name']);

                if ($record !== null) {
                    $uniqueRule->ignore($record->getKey(), $definition['primary']);
                }

                $fieldRules[] = $uniqueRule;
            }

            $rules[$field['name']] = $fieldRules;
        }

        $validated = $request->validate($rules);

        if ($record !== null && array_key_exists('kata_sandi', $validated) && blank($validated['kata_sandi'])) {
            unset($validated['kata_sandi']);
        }

        return $validated;
    }

    private function lookupMaps(array $definition): array
    {
        $lookups = [];

        foreach ($definition['fields'] as $field) {
            if (isset($field['lookup'])) {
                [$modelClass, $key, $label] = $field['lookup'];
                $lookups[$field['name']] = $modelClass::query()->orderBy($label)->limit(500)->pluck($label, $key)->all();
            }
        }

        return $lookups;
    }

    private function formOptions(array $definition): array
    {
        $options = [];

        foreach ($definition['fields'] as $field) {
            if (isset($field['options'])) {
                $options[$field['name']] = $field['options'];
            } elseif (isset($field['lookup'])) {
                [$modelClass, $key, $label] = $field['lookup'];
                $options[$field['name']] = $modelClass::query()->orderBy($label)->limit(500)->pluck($label, $key)->all();
            }
        }

        return $options;
    }

    private function persist(string $resource, Model $record, array $attributes, bool $delete = false): void
    {
        DB::transaction(function () use ($resource, $record, $attributes, $delete): void {
            if (in_array($resource, ['pemasukan-obat', 'penggunaan-obat'], true) && $record->exists) {
                $this->adjustStock($resource, (int) $record->id_obat, (int) $record->jumlah, true);
            }

            if ($delete) {
                $record->delete();

                return;
            }

            $record->fill($attributes);
            $record->save();

            if (in_array($resource, ['pemasukan-obat', 'penggunaan-obat'], true)) {
                $this->adjustStock($resource, (int) $record->id_obat, (int) $record->jumlah, false);
            }
        });
    }

    private function adjustStock(string $resource, int $medicineId, int $quantity, bool $reverse): void
    {
        $medicine = Obat::query()->lockForUpdate()->findOrFail($medicineId);
        $isIncoming = $resource === 'pemasukan-obat';
        $delta = $isIncoming === $reverse ? -$quantity : $quantity;

        if ($medicine->stok + $delta < 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Stok obat tidak cukup untuk mencatat penggunaan tersebut.',
            ]);
        }

        $medicine->stok += $delta;
        $medicine->save();
    }
}
