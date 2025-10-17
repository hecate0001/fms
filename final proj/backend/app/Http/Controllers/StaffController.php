<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffController extends Controller
{
    /**
     * Display a listing of staff with pagination, filters, and global counts.
     *
     * GET /api/staff
     */
    public function index(Request $request)
    {
        $query = User::select(
            'id',
            'name',
            'employee_id',
            'email',
            'phone_number',
            'hire_date',
            'role',
            'created_at'
        );

        // Role filter
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Search filter
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $perPage = $request->integer('per_page', 10);

        // Paginate and preserve query params
        $users = $query->orderBy('created_at', 'desc')
                       ->paginate($perPage)
                       ->appends($request->all());

        // Global counts (not affected by filters/pagination)
        $counts = [
            'total'  => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'staff'  => User::where('role', 'staff')->count(),
        ];

        return response()->json([
            'users'  => $users,
            'counts' => $counts,
        ]);
    }

    /**
     * Store a newly created staff member.
     *
     * POST /api/staff
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'employeeId'  => 'required|string|unique:users,employee_id',
            'email'       => 'required|email|unique:users,email',
            'phoneNumber' => 'required|digits:11',
            'address'     => 'required|string',
            'hireDate'    => 'required|date',
            'password'    => 'required|string|min:8',
            'role'        => 'required|string|in:admin,staff,user',
        ]);

        $user = User::create([
            'name'         => $validated['name'],
            'employee_id'  => $validated['employeeId'],
            'email'        => $validated['email'],
            'phone_number' => $validated['phoneNumber'],
            'address'      => $validated['address'],
            'hire_date'    => $validated['hireDate'],
            'role'         => $validated['role'],
            'password'     => bcrypt($validated['password']),
        ]);

        return response()->json([
            'message' => 'Staff created successfully',
            'user'    => $user,
        ], Response::HTTP_CREATED);
    }

    /**
     * Remove the specified staff member.
     *
     * DELETE /api/staff/{user}
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

}
