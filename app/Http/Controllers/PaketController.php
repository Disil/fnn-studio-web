<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaketRequest;
use App\Models\JenisLayanan;
use App\Models\Paket;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaketController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Paket::class);

        $search = $request->string('search')->trim()->toString();
        $pakets = Paket::query()
            ->with('jenisLayanan.unitBisnis')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(COALESCE(deskripsi, \'\')) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(satuan) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', [$term])
                        ->orWhereHas('jenisLayanan', function ($serviceQuery) use ($term): void {
                            $serviceQuery->whereRaw('LOWER(nama) LIKE ?', [$term])
                                ->orWhereRaw('LOWER(kode) LIKE ?', [$term]);
                        });
                });
            })
            ->orderBy('jenis_layanan_id')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('paket.index', compact('pakets', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', Paket::class);

        return view('paket.form', [
            'editing' => false,
            'paket' => new Paket,
            'jenisLayanan' => JenisLayanan::query()->with('unitBisnis')->orderBy('nama')->get(),
        ]);
    }

    public function store(PaketRequest $request): RedirectResponse
    {
        Paket::query()->create($request->validated());

        return to_route('paket.index')->with('status', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket): View
    {
        $this->authorize('update', $paket);

        return view('paket.form', [
            'editing' => true,
            'paket' => $paket,
            'jenisLayanan' => JenisLayanan::query()->with('unitBisnis')->orderBy('nama')->get(),
        ]);
    }

    public function update(PaketRequest $request, Paket $paket): RedirectResponse
    {
        $paket->update($request->validated());

        return to_route('paket.index')->with('status', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket): RedirectResponse
    {
        $this->authorize('delete', $paket);

        try {
            $paket->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Paket tidak dapat dihapus karena sudah digunakan pada item projek.',
            ]);
        }

        return to_route('paket.index')->with('status', 'Paket berhasil dihapus.');
    }
}
