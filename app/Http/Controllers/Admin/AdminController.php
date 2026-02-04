<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')
            ->whereHas('role', function ($q) {
                $q->whereIn('slug', ['admin', 'super_admin']);
            });

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $perPage = $request->get('per_page', 10);
        $paginated = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'admins' => collect($paginated->items())->map(function ($admin) {
                return [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'status' => $admin->status,
                    'role' => $admin->role ? $admin->role->name : null,
                    'role_slug' => $admin->role ? $admin->role->slug : null,
                    'initials' => $this->getInitials($admin->name),
                    'createdDate' => $admin->created_at->format('M d, Y'),
                ];
            }),
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
                'from' => $paginated->firstItem(),
                'to' => $paginated->lastItem(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $currentUser = Auth::user();

        // Only super admin can add admins
        if (! $currentUser->isSuperAdmin()) {
            return response()->json([
                'message' => 'Only super admin can add new admins.',
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Only allow creating regular admins (not super admins)
        $role = Role::where('slug', 'admin')->first();

        if (! $role) {
            return response()->json([
                'message' => 'Admin role not found.',
            ], 422);
        }

        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'status' => 'active',
        ]);

        $admin->load('role');

        return response()->json([
            'message' => 'Admin created successfully.',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'status' => $admin->status,
                'role' => $admin->role->name,
                'role_slug' => $admin->role->slug,
                'initials' => $this->getInitials($admin->name),
                'createdDate' => $admin->created_at->format('M d, Y'),
            ],
        ], 201);
    }

    public function deactivate($id)
    {
        $admin = User::findOrFail($id);
        $currentUser = Auth::user();

        // Only super admin can deactivate admins
        if (! $currentUser->isSuperAdmin()) {
            return response()->json([
                'message' => 'Only super admin can deactivate admins.',
            ], 403);
        }

        // Cannot deactivate super admin
        if ($admin->isSuperAdmin()) {
            return response()->json([
                'message' => 'Super admin account cannot be deactivated.',
            ], 403);
        }

        if ($admin->status === 'inactive') {
            return response()->json([
                'message' => 'Admin is already inactive.',
            ], 422);
        }

        $admin->status = 'inactive';
        $admin->save();
        $admin->load('role');

        return response()->json([
            'message' => 'Admin deactivated successfully.',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'status' => $admin->status,
                'role' => $admin->role->name,
                'role_slug' => $admin->role->slug,
                'initials' => $this->getInitials($admin->name),
                'createdDate' => $admin->created_at->format('M d, Y'),
            ],
        ]);
    }

    public function activate($id)
    {
        $admin = User::findOrFail($id);
        $currentUser = Auth::user();

        // Only super admin can activate admins
        if (! $currentUser->isSuperAdmin()) {
            return response()->json([
                'message' => 'Only super admin can activate admins.',
            ], 403);
        }

        if ($admin->status === 'active') {
            return response()->json([
                'message' => 'Admin is already active.',
            ], 422);
        }

        $admin->status = 'active';
        $admin->save();
        $admin->load('role');

        return response()->json([
            'message' => 'Admin activated successfully.',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'status' => $admin->status,
                'role' => $admin->role->name,
                'role_slug' => $admin->role->slug,
                'initials' => $this->getInitials($admin->name),
                'createdDate' => $admin->created_at->format('M d, Y'),
            ],
        ]);
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $currentUser = Auth::user();

        // Only super admin can remove admins
        if (! $currentUser->isSuperAdmin()) {
            return response()->json([
                'message' => 'Only super admin can remove admins.',
            ], 403);
        }

        // Cannot delete super admin
        if ($admin->isSuperAdmin()) {
            return response()->json([
                'message' => 'Super admin account cannot be removed.',
            ], 403);
        }

        $admin->delete();

        return response()->json([
            'message' => 'Admin removed successfully.',
        ]);
    }

    private function getInitials($name)
    {
        $words = explode(' ', trim($name));
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return $initials;
    }
}
