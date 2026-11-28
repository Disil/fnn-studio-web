<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Klien;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Contact::class);

        $search = $request->string('search')->trim()->toString();
        $contacts = Contact::query()
            ->visibleTo($request->user())
            ->with('klien')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(nama) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(COALESCE(email, \'\')) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(COALESCE(nomor_telepon, \'\')) LIKE ?', [$term])
                        ->orWhereHas('klien', fn ($clientQuery) => $clientQuery->whereRaw('LOWER(nama_perusahaan) LIKE ?', [$term]));
                });
            })
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', Contact::class);

        return view('contacts.form', [
            'editing' => false,
            'contact' => new Contact,
            'kliens' => Klien::query()->orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Contact::query()->create($request->validated());

        return to_route('contacts.index')->with('status', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Contact $contact): View
    {
        $this->authorize('update', $contact);

        return view('contacts.form', [
            'editing' => true,
            'contact' => $contact,
            'kliens' => Klien::query()->orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']),
        ]);
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($request->validated());

        return to_route('contacts.index')->with('status', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorize('delete', $contact);

        try {
            $contact->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Kontak tidak dapat dihapus karena masih terhubung ke projek.',
            ]);
        }

        return to_route('contacts.index')->with('status', 'Kontak berhasil dihapus.');
    }
}
