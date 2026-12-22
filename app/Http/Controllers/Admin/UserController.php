<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view user', only: ['index', 'adminUsers', 'students', 'datatable', 'show']),
            new Middleware('permission:create user', only: ['create', 'store', 'createAdmin']),
            new Middleware('permission:edit user', only: ['edit', 'update', 'updateStatus']),
            new Middleware('permission:delete user', only: ['destroy']),
        ];
    }
    public function index(Request $request)
    {
        // Get all batches for filter dropdown
        $batches = \App\Models\Batch::with('course')
            ->orderBy('name')
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'name' => $batch->name . ' - ' . ($batch->course->name ?? 'N/A'),
                ];
            });

        $selectedBatchId = $request->get('batch_id');

        return view('admin.users.index', compact('batches', 'selectedBatchId'));
    }

    public function adminUsers(Request $request)
    {
        // Get all batches for filter dropdown
        $batches = \App\Models\Batch::with('course')
            ->orderBy('name')
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'name' => $batch->name . ' - ' . ($batch->course->name ?? 'N/A'),
                ];
            });

        $selectedBatchId = $request->get('batch_id');

        return view('admin.users.admin', compact('batches', 'selectedBatchId'));
    }

    public function students(Request $request)
    {
        // Get all batches for filter dropdown
        $batches = \App\Models\Batch::with('course')
            ->orderBy('name')
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'name' => $batch->name . ' - ' . ($batch->course->name ?? 'N/A'),
                ];
            });

        $selectedBatchId = $request->get('batch_id');

        return view('admin.users.students', compact('batches', 'selectedBatchId'));
    }

    public function datatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';
        $batchId = $request->get('batch_id'); // Filter by batch

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Column mapping
        $columns = ['name', 'email', 'phone', 'role', 'status'];
        $orderBy = $columns[$orderColumn] ?? 'name';

        // Build query
        $query = User::query();

        // Filter by batch if provided
        if ($batchId) {
            $query->whereHas('enrollments', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            });
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Get total count before filtering
        $recordsTotal = User::count();
        $recordsFiltered = $query->count();

        // Apply ordering and pagination
        $users = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format data for DataTables
        $data = $users->map(function (\App\Models\User $user) use ($batchId) {
            $batchInfo = '';
            if ($batchId) {
                $enrollment = $user->enrollments()->where('batch_id', $batchId)->first();
                if ($enrollment) {
                    $admissionStatus = $enrollment->admission_status;
                    $paymentStatus = $enrollment->payment_status;
                    $statusBadge = '';

                    if ($admissionStatus === 'active') {
                        $statusBadge = '<span class="badge bg-success">Active</span>';
                    } elseif ($admissionStatus === 'payment_pending') {
                        $statusBadge = '<span class="badge bg-warning">Payment Pending</span>';
                    } elseif ($admissionStatus === 'payment_incomplete') {
                        $statusBadge = '<span class="badge bg-danger">Payment Incomplete</span>';
                    }

                    $batchInfo = $statusBadge . ' <small class="text-muted">(' . ucfirst(str_replace('_', ' ', $paymentStatus)) . ')</small>';
                }
            } else {
                // Show all batches for this user
                $batches = $user->activeBatches()->pluck('name')->toArray();
                if (!empty($batches)) {
                    $batchInfo = '<small class="text-muted">' . implode(', ', $batches) . '</small>';
                }
            }

            return [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'role_badge' => $user->role === 'admin' ? '<span class="badge bg-primary">Admin</span>' : '<span class="badge bg-info">Student</span>',
                'status' => $user->status,
                'batch_info' => $batchInfo,
                'status_switch' => view('admin.users.partials.status-switch', ['user' => $user])->render(),
                'actions' => view('admin.users.partials.actions', ['user' => $user])->render(),
            ];
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function adminUsersDatatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';
        $batchId = $request->get('batch_id'); // Filter by batch

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Column mapping
        $columns = ['name', 'email', 'phone', 'role', 'status'];
        $orderBy = $columns[$orderColumn] ?? 'name';

        // Build query - only admin users
        $query = User::where('role', 'admin');

        // Filter by batch if provided (though admins typically don't have batches)
        if ($batchId) {
            $query->whereHas('enrollments', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            });
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Get total count before filtering
        $recordsTotal = User::where('role', 'admin')->count();
        $recordsFiltered = $query->count();

        // Apply ordering and pagination - default to desc order
        $users = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format data for DataTables
        $data = $users->map(function (\App\Models\User $user) use ($batchId) {
            $batchInfo = '';
            if ($batchId) {
                $enrollment = $user->enrollments()->where('batch_id', $batchId)->first();
                if ($enrollment) {
                    $admissionStatus = $enrollment->admission_status;
                    $paymentStatus = $enrollment->payment_status;
                    $statusBadge = '';

                    if ($admissionStatus === 'active') {
                        $statusBadge = '<span class="badge bg-success">Active</span>';
                    } elseif ($admissionStatus === 'payment_pending') {
                        $statusBadge = '<span class="badge bg-warning">Payment Pending</span>';
                    } elseif ($admissionStatus === 'payment_incomplete') {
                        $statusBadge = '<span class="badge bg-danger">Payment Incomplete</span>';
                    }

                    $batchInfo = $statusBadge . ' <small class="text-muted">(' . ucfirst(str_replace('_', ' ', $paymentStatus)) . ')</small>';
                }
            } else {
                // Show all batches for this user
                $batches = $user->activeBatches()->pluck('name')->toArray();
                if (!empty($batches)) {
                    $batchInfo = '<small class="text-muted">' . implode(', ', $batches) . '</small>';
                }
            }

            return [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'role_badge' => '<span class="badge bg-primary">Admin</span>',
                'status' => $user->status,
                'batch_info' => $batchInfo,
                'status_switch' => view('admin.users.partials.status-switch', ['user' => $user])->render(),
                'actions' => view('admin.users.partials.actions', ['user' => $user])->render(),
            ];
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function studentsDatatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';
        $batchId = $request->get('batch_id'); // Filter by batch

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Column mapping
        $columns = ['name', 'email', 'phone', 'role', 'status'];
        $orderBy = $columns[$orderColumn] ?? 'name';

        // Build query - only student users
        $query = User::where('role', 'student');

        // Filter by batch if provided
        if ($batchId) {
            $query->whereHas('enrollments', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            });
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Get total count before filtering
        $recordsTotal = User::where('role', 'student')->count();
        $recordsFiltered = $query->count();

        // Apply ordering and pagination - default to desc order
        $users = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format data for DataTables
        $data = $users->map(function (\App\Models\User $user) use ($batchId) {
            $batchInfo = '';
            if ($batchId) {
                $enrollment = $user->enrollments()->where('batch_id', $batchId)->first();
                if ($enrollment) {
                    $admissionStatus = $enrollment->admission_status;
                    $paymentStatus = $enrollment->payment_status;
                    $statusBadge = '';

                    if ($admissionStatus === 'active') {
                        $statusBadge = '<span class="badge bg-success">Active</span>';
                    } elseif ($admissionStatus === 'payment_pending') {
                        $statusBadge = '<span class="badge bg-warning">Payment Pending</span>';
                    } elseif ($admissionStatus === 'payment_incomplete') {
                        $statusBadge = '<span class="badge bg-danger">Payment Incomplete</span>';
                    }

                    $batchInfo = $statusBadge . ' <small class="text-muted">(' . ucfirst(str_replace('_', ' ', $paymentStatus)) . ')</small>';
                }
            } else {
                // Show all batches for this user
                $batches = $user->activeBatches()->pluck('name')->toArray();
                if (!empty($batches)) {
                    $batchInfo = '<small class="text-muted">' . implode(', ', $batches) . '</small>';
                }
            }

            return [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'role_badge' => '<span class="badge bg-info">Student</span>',
                'status' => $user->status,
                'batch_info' => $batchInfo,
                'status_switch' => view('admin.users.partials.status-switch', ['user' => $user])->render(),
                'actions' => view('admin.users.partials.actions', ['user' => $user])->render(),
            ];
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function show(User $user)
    {
        $purchases = $user->purchases()->latest('purchased_at')->get();
        return view('admin.users.show', compact('user', 'purchases'));
    }

    public function create()
    {
        $roles = \App\Models\Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,student',
            'dob' => 'nullable|date',
            'profession' => 'nullable|string|max:255',
        ]);

        // Only admin can create admin users
        if ($request->role === 'admin' && !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to create admin users.');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active', // Set active by default
            'dob' => $request->dob,
            'profession' => $request->profession,
        ]);

        if ($request->role === 'admin' && $request->filled('role_id')) {
            $role = \App\Models\Role::find($request->role_id);
            if ($role) {
                $user->assignRole($role);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = \App\Models\Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'role' => 'required|in:admin,student',
            'status' => 'required|in:active,inactive',
            'dob' => 'nullable|date',
            'profession' => 'nullable|string|max:255',
        ]);

        // Only admin can change role to admin
        if ($request->role === 'admin' && !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to change user role to admin.');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'status' => $request->status,
            'dob' => $request->dob,
            'profession' => $request->profession,
        ];

        $user->update($data);

        if ($request->role === 'admin' && $request->filled('role_id')) {
            $role = \App\Models\Role::find($request->role_id);
            if ($role) {
                $user->syncRoles([$role->name]);
            }
        } elseif ($request->role === 'student') {
            // Remove all roles if user is changed back to student
            $user->syncRoles([]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $user->update([
            'status' => $request->status,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully.'
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User status updated successfully.');
    }

    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('send_sms')) {
            \App\Services\SmsService::sendFromTemplate(
                $user->phone,
                \App\Services\SmsService::TEMPLATE_ADMIN_PASSWORD,
                [
                    'id' => $user->phone,
                    'password' => $request->password,
                ]
            );
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User password updated successfully.'
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User password updated successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
