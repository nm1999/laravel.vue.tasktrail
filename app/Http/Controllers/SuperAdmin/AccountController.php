<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Workspace::with('owner')
            ->withCount('members')
            ->latest()
            ->paginate(15);

        return Inertia::render('SuperAdmin/Accounts/Index', [
            'accounts' => $accounts,
        ]);
    }

    public function create()
    {
        return Inertia::render('SuperAdmin/Accounts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($validated) {
            $owner = User::create([
                'firstname' => $validated['firstname'],
                'surname' => $validated['surname'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            $workspace = Workspace::create([
                'name' => $validated['organization_name'],
                'slug' => Str::slug($validated['organization_name']).'-'.Str::lower(Str::random(8)),
                'public_id' => (string) Str::uuid(),
                'user_id' => $owner->id,
                'is_active' => true,
            ]);

            $owner->workspace()->associate($workspace);
            $owner->save();
            UserRole::create([
                'user_id' => $owner->id,
                'role' => 'admin',
            ]);
        });

        return redirect()->route('super-admin.accounts.index')
            ->with('success', 'Account created successfully.');
    }

    public function updateStatus(Request $request, Workspace $account)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $account->update(['is_active' => $validated['is_active']]);
        $account->members()->update(['is_active' => $validated['is_active']]);

        return redirect()->back()->with(
            'success',
            $validated['is_active'] ? 'Account activated.' : 'Account suspended.'
        );
    }

    public function destroy(Workspace $account)
    {
        $account->members()->delete();
        $account->delete();

        return redirect()->back()->with('success', 'Account deleted successfully.');
    }
}
