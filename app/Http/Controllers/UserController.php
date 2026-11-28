<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Contact;
use App\Models\UnitBisnis;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $search = $request->string('search')->trim()->toString();
        $users = User::query()
            ->with(['unitBisnis', 'contact'])
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereRaw('LOWER(username) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(role) LIKE ?', [$term]);
                });
            })
            ->orderBy('username')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.form', [
            'editing' => false,
            'managedUser' => new User,
            'units' => UnitBisnis::query()->orderBy('nama_unit')->get(['id', 'nama_unit']),
            'contacts' => Contact::query()->orderBy('nama')->get(['id', 'nama', 'klien_id']),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $this->userAttributes($request->validated());
        User::query()->create($data);

        return to_route('users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.form', [
            'editing' => true,
            'managedUser' => $user,
            'units' => UnitBisnis::query()->orderBy('nama_unit')->get(['id', 'nama_unit']),
            'contacts' => Contact::query()->orderBy('nama')->get(['id', 'nama', 'klien_id']),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->update($this->userAttributes($request->validated()));

        return to_route('users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        try {
            $user->deleteOrFail();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? $exception->getCode()) !== '23503') {
                throw $exception;
            }

            return back()->withErrors([
                'delete' => 'Pengguna tidak dapat dihapus karena masih tercatat pada relasi projek atau pembayaran.',
            ]);
        }

        return to_route('users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function userAttributes(array $data): array
    {
        $role = $data['role'];
        $data['unit_id'] = $role === 'staff' ? $data['unit_id'] : null;
        $data['contact_id'] = $role === 'klien' ? $data['contact_id'] : null;
        $data['keahlian'] = $role === 'freelancer' ? ($data['keahlian'] ?? null) : null;

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return Arr::only($data, [
            'username',
            'email',
            'password',
            'role',
            'unit_id',
            'contact_id',
            'keahlian',
        ]);
    }
}
