<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        return view('admins.index', ['admins' => User::with('company')->where('role', 'admin')->latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admins.form', ['admin' => new User(), 'companies' => Company::where('status', 'active')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['role'] = 'admin';
        User::create($data);
        return redirect()->route('admins.index')->with('success', 'Admin user created.');
    }

    public function edit(User $admin)
    {
        abort_unless($admin->role === 'admin', 404);
        return view('admins.form', ['admin' => $admin, 'companies' => Company::orderBy('name')->get()]);
    }

    public function update(Request $request, User $admin)
    {
        abort_unless($admin->role === 'admin', 404);
        $data = $this->validated($request, $admin->id);
        if (!$request->filled('password')) {
            unset($data['password']);
        }
        $admin->update($data);
        return redirect()->route('admins.index')->with('success', 'Admin user updated.');
    }

    public function destroy(User $admin)
    {
        abort_unless($admin->role === 'admin', 404);
        $admin->delete();
        return back()->with('success', 'Admin user deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $passwordRule = $ignoreId ? ['nullable', 'min:8'] : ['required', 'min:8'];

        return $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.($ignoreId ?: 'NULL').',id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => $passwordRule,
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
