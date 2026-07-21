@extends('layouts.admin')

@section('title', 'Edit User | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">
            <div class="page-header">

                <h2 class="pageheader-title">
                    Edit User
                </h2>

                <p class="pageheader-text">
                    Update this user’s account details, role, or password.
                </p>

                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a href="/admin" class="breadcrumb-link">
                                    Dashboard
                                </a>
                            </li>

                            <li class="breadcrumb-item">
                                <a
                                    href="/admin/users"
                                    class="breadcrumb-link"
                                >
                                    Users
                                </a>
                            </li>

                            <li
                                class="breadcrumb-item active"
                                aria-current="page"
                            >
                                Edit User
                            </li>

                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-7 col-lg-8 col-md-12">

            <div class="card">

                <h5 class="card-header">
                    Edit {{ $user->fname }} {{ $user->lname }}
                </h5>

                <div class="card-body">

                    <form
                        method="POST"
                        action="/admin/users/{{ $user->id }}"
                    >
                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="inputfirstname">
                                First Name
                            </label>

                            <input
                                id="inputfirstname"
                                type="text"
                                name="fname"
                                value="{{ old('fname', $user->fname) }}"
                                class="form-control form-control-lg @error('fname') is-invalid @enderror"
                                required
                                autocomplete="given-name"
                                autofocus
                                placeholder="First name"
                            >

                            @error('fname')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputlastname">
                                Last Name
                            </label>

                            <input
                                id="inputlastname"
                                type="text"
                                name="lname"
                                value="{{ old('lname', $user->lname) }}"
                                class="form-control form-control-lg @error('lname') is-invalid @enderror"
                                required
                                autocomplete="family-name"
                                placeholder="Last name"
                            >

                            @error('lname')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputemail">
                                Email
                            </label>

                            <input
                                id="inputemail"
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="form-control form-control-lg @error('email') is-invalid @enderror"
                                required
                                autocomplete="email"
                                placeholder="Email address"
                            >

                            @error('email')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputpassword">
                                New Password
                            </label>

                            <div class="password-field">

                                <input
                                    id="inputpassword"
                                    type="password"
                                    name="password"
                                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                                    autocomplete="new-password"
                                    placeholder="Leave blank to keep current password"
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-target="inputpassword"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                    title="Show password"
                                >
                                    <svg
                                        class="password-icon password-icon-show"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true"
                                    >
                                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    <svg
                                        class="password-icon password-icon-hide"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 3l18 18"/>
                                        <path d="M10.6 6.2A11.6 11.6 0 0 1 12 6c6.5 0 10 6 10 6a15.7 15.7 0 0 1-2.4 3.1"/>
                                        <path d="M6.6 6.7C3.6 8.5 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/>
                                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </button>

                            </div>

                            @error('password')
                                <span
                                    class="invalid-feedback d-block"
                                    role="alert"
                                >
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            <small class="form-text text-muted">
                                Leave blank to keep the current password.
                            </small>

                        </div>

                        <div class="form-group">

                            <label for="inputpasswordconfirmation">
                                Confirm New Password
                            </label>

                            <div class="password-field">

                                <input
                                    id="inputpasswordconfirmation"
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control form-control-lg"
                                    autocomplete="new-password"
                                    placeholder="Confirm new password"
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-target="inputpasswordconfirmation"
                                    aria-label="Show password confirmation"
                                    aria-pressed="false"
                                    title="Show password confirmation"
                                >
                                    <svg
                                        class="password-icon password-icon-show"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true"
                                    >
                                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    <svg
                                        class="password-icon password-icon-hide"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 3l18 18"/>
                                        <path d="M10.6 6.2A11.6 11.6 0 0 1 12 6c6.5 0 10 6 10 6a15.7 15.7 0 0 1-2.4 3.1"/>
                                        <path d="M6.6 6.7C3.6 8.5 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/>
                                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </button>

                            </div>

                        </div>

                        <div class="form-group">

                            <label for="inputrole">
                                Role
                            </label>

                            <select
                                name="role_id"
                                id="inputrole"
                                class="form-control @error('role_id') is-invalid @enderror"
                                required
                            >
                                <option value="">
                                    Select a role
                                </option>

                                @foreach($roles as $role)
                                    <option
                                        value="{{ $role->id }}"
                                        {{ (string) old(
                                            'role_id',
                                            optional($user->roles->first())->id
                                        ) === (string) $role->id ? 'selected' : '' }}
                                    >
                                        {{ $role->title }}
                                    </option>
                                @endforeach
                            </select>

                            @error('role_id')
                                <span
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="d-flex justify-content-between align-items-center">

                            <a
                                href="/admin/users"
                                class="btn btn-outline-primary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Update User
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleButtons = document.querySelectorAll('.password-toggle');

    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-target');
            const input = document.getElementById(targetId);

            if (!input) {
                return;
            }

            const passwordIsHidden = input.type === 'password';

            input.type = passwordIsHidden ? 'text' : 'password';

            button.classList.toggle('is-visible', passwordIsHidden);

            button.setAttribute(
                'aria-pressed',
                passwordIsHidden ? 'true' : 'false'
            );

            button.setAttribute(
                'aria-label',
                passwordIsHidden
                    ? 'Hide password'
                    : 'Show password'
            );

            button.setAttribute(
                'title',
                passwordIsHidden
                    ? 'Hide password'
                    : 'Show password'
            );
        });
    });
});
</script>
@endpush