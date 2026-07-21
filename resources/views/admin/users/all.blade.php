@extends('layouts.admin')

@section('title', 'Users | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">

            <div class="page-header">

                <h2 class="pageheader-title">
                    Users
                </h2>

                <p class="pageheader-text">
                    Manage the owner, manager, and staff accounts that can
                    access The Deep End administration area.
                </p>

                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a
                                    href="/admin"
                                    class="breadcrumb-link"
                                >
                                    Dashboard
                                </a>
                            </li>

                            <li
                                class="breadcrumb-item active"
                                aria-current="page"
                            >
                                Users
                            </li>

                        </ol>
                    </nav>
                </div>

            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div
                    class="card-header d-flex justify-content-between align-items-center"
                >
                    <h5 class="mb-0">
                        All Users
                    </h5>

                    <a
                        href="/admin/users/create"
                        class="btn btn-primary"
                    >
                        <i
                            class="fa fa-plus mr-2"
                            aria-hidden="true"
                        ></i>

                        Add User
                    </a>
                </div>

                <div class="card-body p-0">

                    @if($users->count())

                        <div class="table-responsive">

                            <table class="table mb-0">

                                <thead>
                                    <tr>
                                        <th scope="col">
                                            ID
                                        </th>

                                        <th scope="col">
                                            Name
                                        </th>

                                        <th scope="col">
                                            Email
                                        </th>

                                        <th scope="col">
                                            Role
                                        </th>

                                        <th scope="col">
                                            Created
                                        </th>

                                        <th
                                            scope="col"
                                            class="text-center"
                                        >
                                            Edit
                                        </th>

                                        <th
                                            scope="col"
                                            class="text-center"
                                        >
                                            Delete
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($users as $user)

                                        <tr>

                                            <th scope="row">
                                                {{ $user->id }}
                                            </th>

                                            <td>
                                                <strong>
                                                    {{ $user->fname }}
                                                    {{ $user->lname }}
                                                </strong>

                                                @if(auth()->id() === $user->id)
                                                    <small class="text-muted">
                                                        (You)
                                                    </small>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="mailto:{{ $user->email }}">
                                                    {{ $user->email }}
                                                </a>
                                            </td>

                                            <td>

                                                @forelse($user->roles as $role)

                                                    <span class="badge badge-primary">
                                                        {{ $role->title }}
                                                    </span>

                                                @empty

                                                    <span class="badge badge-light">
                                                        No Role
                                                    </span>

                                                @endforelse

                                            </td>

                                            <td>
                                                {{ optional($user->created_at)->format('M j, Y') }}
                                            </td>

                                            <td class="text-center">

                                                <a
                                                    href="/admin/users/{{ $user->id }}/edit"
                                                    class="btn btn-sm btn-outline-primary"
                                                    aria-label="Edit {{ $user->fname }} {{ $user->lname }}"
                                                >
                                                    <i
                                                        class="far fa-edit"
                                                        aria-hidden="true"
                                                    ></i>
                                                </a>

                                            </td>

                                            <td class="text-center">

                                                @if(auth()->id() === $user->id)

                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-danger"
                                                        disabled
                                                        title="You cannot delete your own account"
                                                        aria-label="Cannot delete your own account"
                                                    >
                                                        <i
                                                            class="far fa-trash-alt"
                                                            aria-hidden="true"
                                                        ></i>
                                                    </button>

                                                @else

                                                    <form
                                                        action="/admin/users/{{ $user->id }}/delete"
                                                        method="POST"
                                                        class="d-inline"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            aria-label="Delete {{ $user->fname }} {{ $user->lname }}"
                                                            onclick="return confirm('Are you sure you want to delete this user account?');"
                                                        >
                                                            <i
                                                                class="far fa-trash-alt"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </button>

                                                    </form>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="text-center py-5">

                            <i
                                class="fas fa-user-shield fa-3x text-muted mb-3"
                                aria-hidden="true"
                            ></i>

                            <h4>
                                No Users Found
                            </h4>

                            <p class="text-muted">
                                Add an authorized user to provide access to
                                the restaurant administration area.
                            </p>

                            <a
                                href="/admin/users/create"
                                class="btn btn-primary"
                            >
                                Add First User
                            </a>

                        </div>

                    @endif

                </div>

                @if($users->hasPages())

                    <div class="card-footer">
                        {{ $users->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>

</div>
@endsection