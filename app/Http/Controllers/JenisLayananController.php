<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisLayananRequest;
use App\Models\JenisLayanan;
use App\Models\UnitBisnis;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenisLayananController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', JenisLayanan::class);

        $search = $request->string('search')->trim()->toString();
        $jenisLayanan = JenisLayanan::query()
            ->with('unitBisnis')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(nama) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(kode) LIKE ?', [$term])
                        ->orWhereHas('unitBisnis', fn ($unitQuery) => $unitQuery->whereRaw('LOWER(nama_unit) LIKE ?', [$term]));
                });
            })
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('jenis-layanan.index', compact('jenisLayanan', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', JenisLayanan::class);

        return view('jenis-layanan.form', [
            'editing' => false,
            'jenisLayanan' => new JenisLayanan,
            'units' => UnitBisnis::query()->orderBy('nama_unit')->get(['id', 'nama_unit']),
        ]);
    }

    public function store(JenisLayananRequest $request): RedirectResponse
    {
        JenisLayanan::query()->create($request->validated());

        return to_route('jenis-layanan.index')->with('status', 'Jenis layanan berhasil ditambahkan.');
    }

    public function edit(JenisLayanan $jenisLayanan): View
    {
        $this->authorize('update', $jenisLayanan);

        return view('jenis-layanan.form', [
            'editing' => true,
            'jenisLayanan' => $jenisLayanan,
            'units' => UnitBisnis::query()->orderBy('nama_unit')->get(['id', 'nama_unit']),
        ]);
    }

    public function update(JenisLayananRequest $request, JenisLayanan $jenisLayanan): RedirectResponse
    {
        $jenisLayanan->update($request->validated());

        return to_route('jenis-layanan.index')->with('status', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(JenisLayanan $jenisLayanan): RedirectResponse
    {
        $this->authorize('delete', $jenisLayanan);

        try {
            $jenisLayanan->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Jenis layanan tidak dapat dihapus karena masih digunakan oleh paket.',
            ]);
        }

        return to_route('jenis-layanan.index')->with('status', 'Jenis layanan berhasil dihapus.');
    }
}
