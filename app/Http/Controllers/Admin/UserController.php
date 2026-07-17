<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['products' => fn($q) => $q->where('status', 'active')]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%"));
        }
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        $countries = User::select('country')->distinct()->whereNotNull('country')->pluck('country');

        return view('admin.users.index', compact('users', 'countries'));
    }

    public function show(User $user)
    {
        $user->loadCount(['products', 'favorites']);
        $user->load(['products' => fn($q) => $q->latest()->take(10)->with('images')]);
        $user->append(['average_rating', 'total_sales']);

        return view('admin.users.show', compact('user'));
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', $user->is_active ? 'Utilisateur active.' : 'Utilisateur desactive.');
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier vos propres droits.');
        }
        $user->update(['is_admin' => !$user->is_admin]);
        return back()->with('success', $user->is_admin ? 'Droits admin accordes.' : 'Droits admin retires.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprime.');
    }
}
