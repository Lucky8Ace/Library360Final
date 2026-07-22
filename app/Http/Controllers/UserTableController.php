<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserTableController extends Controller
{
    /**
     * Get all users with pagination, search, and filtering
     */
    public function getAllUsers(Request $request): JsonResponse
    {
        try {
            $query = User::query();

            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('patron_id', 'like', "%{$searchTerm}%")
                      ->orWhere('firstname', 'like', "%{$searchTerm}%")
                      ->orWhere('surname', 'like', "%{$searchTerm}%")
                      ->orWhere('email', 'like', "%{$searchTerm}%")
                      ->orWhere('category', 'like', "%{$searchTerm}%");
                });
            }

            // Filter by status
            if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Filter by category
            if ($request->has('category') && !empty($request->category) && $request->category !== 'all') {
                $query->where('category', $request->category);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            $sortOptions = [
                'name-asc' => [['surname', 'asc'], ['firstname', 'asc']],
                'name-desc' => [['surname', 'desc'], ['firstname', 'desc']],
                'id-asc' => ['patron_id', 'asc'],
                'id-desc' => ['patron_id', 'desc'],
                'date-newest' => ['created_at', 'desc'],
                'date-oldest' => ['created_at', 'asc'],
                'status' => ['status', 'asc'],
                'category' => ['category', 'asc'],
            ];

            if (isset($sortOptions[$request->get('sort_by')])) {
                $sortConfig = $sortOptions[$request->get('sort_by')];
                if (is_array($sortConfig[0])) {
                    foreach ($sortConfig as $sort) {
                        $query->orderBy($sort[0], $sort[1]);
                    }
                } else {
                    $query->orderBy($sortConfig[0], $sortConfig[1]);
                }
            } else {
                $query->orderBy('created_at', 'desc');
            }

            // Pagination
            $perPage = $request->get('per_page', 10);
            $users = $query->paginate($perPage);

            // Transform the data for the frontend
            $transformedUsers = $users->getCollection()->transform(function ($user) {
                return [
                    'id' => $user->_id,
                    'patron_id' => $user->patron_id,
                    'firstname' => $user->firstname,
                    'surname' => $user->surname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'category' => $user->category,
                    'year_level' => $user->year_level,
                    'course' => $user->course,
                    'status' => $user->status ?? 'offline',
                    'last_active' => $user->last_active ?? $user->updated_at,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                    'profile_picture' => $user->profile_picture,
                    'notes' => $user->notes,
                ];
            });

            return response()->json([
                'success' => true,
                'users' => $transformedUsers,
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user statistics
     */
    public function getUserStats(): JsonResponse
    {
        try {
            $totalUsers = User::count();
            $onlineUsers = User::where('status', 'online')->count();
            $studentsCount = User::where('category', 'students')->count();
            $facultyCount = User::where('category', 'faculty')->count();
            $staffCount = User::whereIn('category', ['librarian', 'head_librarian', 'assistant_librarian'])->count();

            // New users this month
            $newThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();

            return response()->json([
                'success' => true,
                'stats' => [
                    'total_users' => $totalUsers,
                    'online_users' => $onlineUsers,
                    'students_count' => $studentsCount,
                    'faculty_count' => $facultyCount,
                    'staff_count' => $staffCount,
                    'new_this_month' => $newThisMonth,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user status
     */
    public function updateStatus(Request $request, $patronId): JsonResponse
    {
        try {
            $user = User::where('patron_id', $patronId)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $validated = $request->validate([
                'status' => 'required|in:online,offline,suspended'
            ]);

            $user->update([
                'status' => $validated['status'],
                'last_active' => $validated['status'] === 'online' ? now() : $user->last_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user
     */
    public function destroy($patronId): JsonResponse
    {
        try {
            $user = User::where('patron_id', $patronId)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user details for view modal
     */
    public function getUserDetails($patronId): JsonResponse
    {
        try {
            $user = User::where('patron_id', $patronId)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->_id,
                    'patron_id' => $user->patron_id,
                    'firstname' => $user->firstname,
                    'surname' => $user->surname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'category' => $user->category,
                    'year_level' => $user->year_level,
                    'course' => $user->course,
                    'status' => $user->status ?? 'offline',
                    'last_active' => $user->last_active ?? $user->updated_at,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                    'profile_picture' => $user->profile_picture,
                    'notes' => $user->notes,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user details: ' . $e->getMessage()
            ], 500);
        }
    }
}
