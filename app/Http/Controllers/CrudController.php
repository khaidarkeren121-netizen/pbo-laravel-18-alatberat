<?php
namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

// ABSTRACT controller CRUD generik; child hanya mendefinisikan konfigurasi entitas.
abstract class CrudController extends Controller
{
    abstract protected function model(): string;
    abstract protected function prefix(): string;
    abstract protected function title(): string;
    abstract protected function fields(): array;          // name => [label, type, options?]
    abstract protected function rules(?int $id): array;

    protected function searchable(): array { return ['name']; }
    protected function filters(): array { return []; }    // kolom => [opsi]
    protected function columns(): array
    {
        $c = [];
        foreach ($this->fields() as $n => $f) $c[$f[0]] = fn ($r) => data_get($r, $n);
        return $c;
    }

    protected function rows(Request $r)
    {
        $q = ($this->model())::query();
        if ($s = $r->q) $q->where(fn ($w) => collect($this->searchable())->each(fn ($c) => $w->orWhere($c, 'like', "%$s%")));
        foreach (array_keys($this->filters()) as $f) if ($r->filled($f)) $q->where($f, $r->$f);
        return $q->latest('id')->get();
    }

    protected function find(int $id) { return ($this->model())::findOrFail($id); }

    protected function persist(?int $id, array $d): void
    {
        $id ? $this->find($id)->update($d) : ($this->model())::create($d);
    }

    public function index(Request $r)
    {
        return view('crud', [
            'title' => $this->title(), 'prefix' => $this->prefix(), 'fields' => $this->fields(),
            'columns' => $this->columns(), 'rows' => $this->rows($r), 'filters' => $this->filters(),
            'edit' => $r->edit ? $this->find((int) $r->edit) : null,
        ]);
    }

    public function store(Request $r)
    {
        $this->persist(null, $r->validate($this->rules(null)));
        return redirect()->route($this->prefix() . '.index')->with('ok', 'Data ditambahkan.');
    }

    public function update(Request $r, int $id)
    {
        $this->persist($id, $r->validate($this->rules($id)));
        return redirect()->route($this->prefix() . '.index')->with('ok', 'Data diperbarui.');
    }

    public function destroy(int $id)
    {
        try {
            $this->find($id)->delete();
            return back()->with('ok', 'Data dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors('Data tidak dapat dihapus karena masih dipakai transaksi.');
        }
    }
}
