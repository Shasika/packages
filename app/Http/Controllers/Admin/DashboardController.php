<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get user counts
        $totalUsers = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })->count();

        $activeUsers = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })->where('status', 'active')->count();

        $pendingUsers = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })->where('status', 'pending')->count();

        $inactiveUsers = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })->where('status', 'inactive')->count();

        // Get admin counts
        $totalAdmins = User::whereHas('role', function ($q) {
            $q->whereIn('slug', ['admin', 'super_admin']);
        })->count();

        // Get registration trends for last 7 days
        $registrationTrends = $this->getRegistrationTrends();

        // Get user growth percentage (compared to last month)
        $userGrowth = $this->calculateUserGrowth();

        // Get recent users (latest 5)
        $recentUsers = User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('slug', 'user');
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                    'initials' => $this->getInitials($user->name),
                    'created_at' => $user->created_at->format('M d, Y'),
                    'created_at_human' => $user->created_at->diffForHumans(),
                ];
            });

        // Get pending approvals (latest 5)
        $pendingApprovals = User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('slug', 'user');
            })
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'initials' => $this->getInitials($user->name),
                    'created_at' => $user->created_at->format('M d, Y'),
                    'created_at_human' => $user->created_at->diffForHumans(),
                ];
            });

        // Get recent activity (last 10 user activities)
        $recentActivity = $this->getRecentActivity();

        return response()->json([
            'stats' => [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'pending_users' => $pendingUsers,
                'inactive_users' => $inactiveUsers,
                'total_admins' => $totalAdmins,
                'user_growth' => $userGrowth,
            ],
            'charts' => [
                'registration_trends' => $registrationTrends,
                'user_distribution' => [
                    ['label' => 'Active', 'value' => $activeUsers, 'color' => '#10B981'],
                    ['label' => 'Pending', 'value' => $pendingUsers, 'color' => '#F59E0B'],
                    ['label' => 'Inactive', 'value' => $inactiveUsers, 'color' => '#6B7280'],
                ],
            ],
            'recent_users' => $recentUsers,
            'pending_approvals' => $pendingApprovals,
            'recent_activity' => $recentActivity,
        ]);
    }

    private function getRegistrationTrends()
    {
        $trends = [];
        $startDate = Carbon::now()->subDays(6)->startOfDay();

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $count = User::whereHas('role', function ($q) {
                $q->where('slug', 'user');
            })
                ->whereDate('created_at', $date)
                ->count();

            $trends[] = [
                'date' => $date->format('M d'),
                'day' => $date->format('D'),
                'count' => $count,
            ];
        }

        return $trends;
    }

    private function calculateUserGrowth()
    {
        $thisMonth = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $lastMonth = User::whereHas('role', function ($q) {
            $q->where('slug', 'user');
        })
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        if ($lastMonth === 0) {
            return $thisMonth > 0 ? 100 : 0;
        }

        return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1);
    }

    private function getRecentActivity()
    {
        return User::with('role')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                $isNew = $user->created_at->eq($user->updated_at);
                $action = $isNew ? 'registered' : 'updated';

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'initials' => $this->getInitials($user->name),
                    'action' => $action,
                    'role' => $user->role->name ?? 'User',
                    'time' => $user->updated_at->diffForHumans(),
                    'status' => $user->status,
                ];
            });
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
