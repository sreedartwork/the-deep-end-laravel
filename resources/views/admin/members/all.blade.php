@extends('layouts.admin')

@section('title', 'Club Members | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">
            <div class="page-header">

                <h2 class="pageheader-title">
                    Club Members
                </h2>

                <p class="pageheader-text">
                    Review guests who joined The Deep End Club through the
                    public offers page.
                </p>

                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a href="/admin" class="breadcrumb-link">
                                    Dashboard
                                </a>
                            </li>

                            <li
                                class="breadcrumb-item active"
                                aria-current="page"
                            >
                                Club Members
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

                <div class="card-header">
                    <h5 class="mb-0">
                        All Club Members
                    </h5>
                </div>

                <div class="card-body p-0">

                    @if($members->count())

                        <div class="table-responsive">
                            <table class="table mb-0">

                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Member</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Joined</th>
                                        @if(!Auth::user()->hasRole('Demo'))
                                            <th scope="col" class="text-center">
                                                Delete
                                            </th>
                                        @endif
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($members as $member)
                                        <tr>

                                            <th scope="row">
                                                {{ $member->id }}
                                            </th>

                                            <td>
                                                <strong>
                                                    @if(Auth::user()->hasRole('Demo'))
                                                        Demo Member
                                                    @else
                                                        {{ $member->fname }}
                                                        {{ $member->lname }}
                                                    @endif
                                                </strong>
                                            </td>

                                            <td>
                                                @if(Auth::user()->hasRole('Demo'))
                                                    <span>demo@example.com</span>
                                                @else
                                                    <a href="mailto:{{ $member->email }}">
                                                        {{ $member->email }}
                                                    </a>
                                                @endif
                                            </td>

                                            <td>
                                                @if(Auth::user()->hasRole('Demo'))
                                                    <span>(555) 555-0100</span>
                                                @elseif($member->phone_number)
                                                    <a href="tel:{{ $member->phone_number }}">
                                                        {{ $member->phone_number }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">
                                                        Not provided
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ optional($member->created_at)->format('M j, Y') }}
                                            </td>

                                            @if(!Auth::user()->hasRole('Demo'))
                                                <td class="text-center">
                                                    <form
                                                        action="/admin/members/{{ $member->id }}/delete"
                                                        method="POST"
                                                        class="d-inline"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            aria-label="Delete {{ $member->fname }} {{ $member->lname }}"
                                                            onclick="return confirm('Are you sure you want to delete this club member?');"
                                                        >
                                                            <i
                                                                class="far fa-trash-alt"
                                                                aria-hidden="true"
                                                            ></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            @endif

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @else

                        <div class="text-center py-5">

                            <i
                                class="fas fa-user-friends fa-3x text-muted mb-3"
                                aria-hidden="true"
                            ></i>

                            <h4>
                                No Club Members Yet
                            </h4>

                            <p class="text-muted mb-0">
                                Guests who join through the public offers page
                                will appear here.
                            </p>

                        </div>

                    @endif

                </div>

                @if($members->hasPages())
                    <div class="card-footer">
                        {{ $members->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</div>
@endsection