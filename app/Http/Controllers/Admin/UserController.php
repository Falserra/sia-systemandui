<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search     = trim($request->get('search', ''));
        $roleFilter = (int) $request->get('role', 0);

        $query = User::with('role')->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('school_id', 'like', "%{$search}%");
            });
        }

        if ($roleFilter) {
            $query->where('role_id', $roleFilter);
        }

        $users        = $query->get();
        $roles        = Role::orderBy('id')->get();
        $pendingCount = Appointment::where('status', 'pending')->count();

        return view('admin.users', compact('users', 'roles', 'pendingCount', 'search', 'roleFilter'));
    }

    public function activate($id)
    {
        $this->guardSelf($id);
        User::findOrFail($id)->update(['is_active' => true]);
        return back()->with('flash', ['type' => 'success', 'message' => 'User activated.']);
    }

    public function deactivate($id)
    {
        $this->guardSelf($id);
        User::findOrFail($id)->update(['is_active' => false]);
        return back()->with('flash', ['type' => 'success', 'message' => 'User deactivated.']);
    }

    private function guardSelf($id): void
    {
        if ((int) $id === auth()->id()) {
            abort(403, 'You cannot deactivate your own account.');
        }
    }
}