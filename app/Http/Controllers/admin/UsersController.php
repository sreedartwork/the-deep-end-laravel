<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Role;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all users and their assigned roles.
     */
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(10);

        return view('admin.users.all', [
            'users' => $users,
        ]);
    }

    /**
     * Show the create-user form.
     */
    public function create()
    {
        $roles = Role::orderBy('title')->get();

        return view('admin.users.create', [
            'roles' => $roles,
        ]);
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'fname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:100',
                ],
                'lname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:100',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
                    'confirmed',
                ],
                'role_id' => [
                    'required',
                    'integer',
                    'exists:roles,id',
                ],
            ],
            [
                'fname.min' =>
                    'First name must be at least 2 characters.',

                'lname.min' =>
                    'Last name must be at least 2 characters.',

                'email.unique' =>
                    'That email address is already being used by another user.',

                'password.min' =>
                    'Password must be at least 8 characters.',

                'password.regex' =>
                    'Password must contain at least one uppercase letter, one lowercase letter, and one number.',

                'password.confirmed' =>
                    'The password confirmation does not match.',

                'role_id.required' =>
                    'Please select a role for this user.',
            ]
        );

        $user = new User();
        $user->fname = $validated['fname'];
        $user->lname = $validated['lname'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->save();

        $user->roles()->sync([$validated['role_id']]);

        return redirect('/admin/users')
            ->with('status', 'User created successfully.');
    }

    /**
     * Show the edit-user form.
     */
    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('title')->get();

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    /**
     * Update an existing user.
     *
     * Leaving the password fields blank preserves
     * the user's current password.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate(
            [
                'fname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:100',
                ],
                'lname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:100',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
                'password' => [
                    'nullable',
                    'string',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
                    'confirmed',
                ],
                'role_id' => [
                    'required',
                    'integer',
                    'exists:roles,id',
                ],
            ],
            [
                'fname.min' =>
                    'First name must be at least 2 characters.',

                'lname.min' =>
                    'Last name must be at least 2 characters.',

                'email.unique' =>
                    'That email address is already being used by another user.',

                'password.min' =>
                    'The new password must be at least 8 characters.',

                'password.regex' =>
                    'The new password must contain at least one uppercase letter, one lowercase letter, and one number.',

                'password.confirmed' =>
                    'The new password confirmation does not match.',

                'role_id.required' =>
                    'Please select a role for this user.',
            ]
        );

        $user->fname = $validated['fname'];
        $user->lname = $validated['lname'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $user->roles()->sync([$validated['role_id']]);

        return redirect('/admin/users')
            ->with('status', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return redirect('/admin/users')
                ->with(
                    'status',
                    'You cannot delete your own account while signed in.'
                );
        }

        $user->roles()->detach();
        $user->delete();

        return redirect('/admin/users')
            ->with('status', 'User deleted successfully.');
    }
}