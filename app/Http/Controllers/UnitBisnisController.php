<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitBisnisRequest;
use App\Models\UnitBisnis;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitBisnisController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', UnitBisnis::class);

        $search = $request->string('search')->trim()->toString();

        $unitBisnis = UnitBisnis::query()
            ->withCount('jenisLayanan')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(nama_unit) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(COALESCE(lokasi, \'\')) LIKE ?', [$term]);
                });
            })
            ->orderBy('nama_unit')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('unit-bisnis.index', compact('unitBisnis', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', UnitBisnis::class);

        return view('unit-bisnis.form', [
            'editing' => false,
            'unitBisnis' => new UnitBisnis,
        ]);
    }

    public function store(UnitBisnisRequest $request): RedirectResponse
    {
        UnitBisnis::query()->create($request->validated());

        return to_route('unit-bisnis.index')->with('status', 'Unit bisnis berhasil ditambahkan.');
    }

    public function edit(UnitBisnis $unitBisnis): View
    {
        $this->authorize('update', $unitBisnis);

        return view('unit-bisnis.form', compact('unitBisnis') + ['editing' => true]);
    }

    public function update(UnitBisnisRequest $request, UnitBisnis $unitBisnis): RedirectResponse
    {
        $unitBisnis->update($request->validated());

        return to_route('unit-bisnis.index')->with('status', 'Unit bisnis berhasil diperbarui.');
    }

    public function destroy(UnitBisnis $unitBisnis): RedirectResponse
    {
        $this->authorize('delete', $unitBisnis);

        try {
            $unitBisnis->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Unit bisnis tidak dapat dihapus karena masih digunakan oleh jenis layanan atau pengguna.',
            ]);
        }

        return to_route('unit-bisnis.index')->with('status', 'Unit bisnis berhasil dihapus.');
    }
}
