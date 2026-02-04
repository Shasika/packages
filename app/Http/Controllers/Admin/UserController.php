<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('slug', 'user');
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
            'users' => collect($paginated->items())->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                    'initials' => $this->getInitials($user->name),
                    'registeredDate' => $user->created_at->format('M d, Y'),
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

    public function show($id)
    {
        $user = User::with('role')->findOrFail($id);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'initials' => $this->getInitials($user->name),
                'registeredDate' => $user->created_at->format('M d, Y'),
                'role' => $user->role ? $user->role->name : null,
            ],
        ]);
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);

        if ($user->status !== 'pending') {
            return response()->json([
                'message' => 'User is not in pending status.',
            ], 422);
        }

        $user->status = 'active';
        $user->save();

        return response()->json([
            'message' => 'User approved successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'initials' => $this->getInitials($user->name),
                'registeredDate' => $user->created_at->format('M d, Y'),
            ],
        ]);
    }

    public function deactivate($id)
    {
        $user = User::findOrFail($id);

        if ($user->status === 'inactive') {
            return response()->json([
                'message' => 'User is already inactive.',
            ], 422);
        }

        $user->status = 'inactive';
        $user->save();

        return response()->json([
            'message' => 'User deactivated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'initials' => $this->getInitials($user->name),
                'registeredDate' => $user->created_at->format('M d, Y'),
            ],
        ]);
    }

    public function activate($id)
    {
        $user = User::findOrFail($id);

        if ($user->status === 'active') {
            return response()->json([
                'message' => 'User is already active.',
            ], 422);
        }

        $user->status = 'active';
        $user->save();

        return response()->json([
            'message' => 'User activated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'initials' => $this->getInitials($user->name),
                'registeredDate' => $user->created_at->format('M d, Y'),
            ],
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
