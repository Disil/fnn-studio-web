<?php

namespace App\Http\Controllers;

use App\Http\Requests\KlienRequest;
use App\Models\Klien;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KlienController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Klien::class);

        $search = $request->string('search')->trim()->toString();
        $kliens = Klien::query()
            ->withCount('contacts')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(nama_perusahaan) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(COALESCE(alamat, \'\')) LIKE ?', [$term]);
                });
            })
            ->orderBy('nama_perusahaan')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('klien.index', compact('kliens', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', Klien::class);

        return view('klien.form', [
            'editing' => false,
            'klien' => new Klien,
        ]);
    }

    public function store(KlienRequest $request): RedirectResponse
    {
        Klien::query()->create($request->validated());

        return to_route('kliens.index')->with('status', 'Klien berhasil ditambahkan.');
    }

    public function edit(Klien $klien): View
    {
        $this->authorize('update', $klien);

        return view('klien.form', compact('klien') + ['editing' => true]);
    }

    public function update(KlienRequest $request, Klien $klien): RedirectResponse
    {
        $klien->update($request->validated());

        return to_route('kliens.index')->with('status', 'Klien berhasil diperbarui.');
    }

    public function destroy(Klien $klien): RedirectResponse
    {
        $this->authorize('delete', $klien);

        try {
            $klien->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Klien tidak dapat dihapus karena masih memiliki kontak atau projek.',
            ]);
        }

        return to_route('kliens.index')->with('status', 'Klien berhasil dihapus.');
    }
}
