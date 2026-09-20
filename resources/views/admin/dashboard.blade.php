@extends('layouts.admin')

@section('content')
<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content">

        {{-- =====================================================
             Dashboard Header
             ===================================================== --}}
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h2 class="pageheader-title">
                        The Deep End Dashboard
                    </h2>

                    <p class="pageheader-text">
                        Monitor restaurant activity and manage menu content,
                        reservations, club members, users, and settings.
                    </p>

                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li
                                    class="breadcrumb-item active"
                                    aria-current="page"
                                >
                                    Dashboard
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        {{-- =====================================================
             Summary Cards
             ===================================================== --}}
        <div class="row">

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Food Categories
                                </h5>

                                <h1 class="mb-0">
                                    {{ $foodCategoryCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-list fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Food Items
                                </h5>

                                <h1 class="mb-0">
                                    {{ $foodItemCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-cutlery fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Featured Items
                                </h5>

                                <h1 class="mb-0">
                                    {{ $featuredItemCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-star fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Reservations
                                </h5>

                                <h1 class="mb-0">
                                    {{ $reservationCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-calendar fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Club Members
                                </h5>

                                <h1 class="mb-0">
                                    {{ $memberCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-envelope fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="text-muted mb-2">
                                    Users
                                </h5>

                                <h1 class="mb-0">
                                    {{ $userCount }}
                                </h1>
                            </div>

                            <div class="text-primary">
                                <i
                                    class="fa fa-users fa-2x"
                                    aria-hidden="true"
                                ></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- =====================================================
             Recent Activity
             ===================================================== --}}
        <div class="row">

            {{-- Recent Reservations --}}
            <div class="col-xl-7 col-lg-12 col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            Recent Reservations
                        </h5>

                        <span class="badge badge-primary">
                            Latest 5
                        </span>
                    </div>

                    <div class="card-body p-0">

                        @if($recentReservations->count())

                            <div class="table-responsive">
                                <table class="table mb-0">

                                    <thead class="bg-light">
                                        <tr>
                                            <th>Guest</th>
                                            <th>Contact</th>
                                            <th>Guests</th>
                                            <th>Requested Time</th>
                                            <th>Submitted</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($recentReservations as $reservation)
                                            <tr>
                                                <td>
                                                    <strong>
                                                        @if(Auth::user()->hasRole('Demo'))
                                                            Demo Guest
                                                        @else
                                                            {{ $reservation->fname }}
                                                            {{ $reservation->lname }}
                                                        @endif
                                                    </strong>
                                                </td>

                                                <td>
                                                    @if(Auth::user()->hasRole('Demo'))
                                                        <div>
                                                            demo@example.com
                                                        </div>

                                                        <small class="text-muted">
                                                            (555) 555-0100
                                                        </small>
                                                    @else
                                                        <div>
                                                            {{ $reservation->email }}
                                                        </div>

                                                        <small class="text-muted">
                                                            {{ $reservation->phone_number }}
                                                        </small>
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $reservation->guests_total }}
                                                </td>

                                                <td>
                                                    {{ $reservation->time }}
                                                </td>

                                                <td>
                                                    {{ optional($reservation->created_at)->format('M j, Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>

                        @else

                            <div class="text-center py-5">
                                <i
                                    class="fa fa-calendar-o fa-3x text-muted mb-3"
                                    aria-hidden="true"
                                ></i>

                                <h4>
                                    No Reservations Yet
                                </h4>

                                <p class="text-muted mb-0">
                                    New reservation requests will appear here.
                                </p>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

            {{-- Recent Club Members --}}
            <div class="col-xl-5 col-lg-12 col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            Recent Club Members
                        </h5>

                        <span class="badge badge-primary">
                            Latest 5
                        </span>
                    </div>

                    <div class="card-body p-0">

                        @if($recentMembers->count())

                            <ul class="list-group list-group-flush">

                                @foreach($recentMembers as $member)
                                    <li class="list-group-item">

                                        <div class="d-flex justify-content-between align-items-start">

                                            <div>
                                                <h5 class="mb-1">
                                                    @if(Auth::user()->hasRole('Demo'))
                                                        Demo Member
                                                    @else
                                                        {{ $member->fname }}
                                                        {{ $member->lname }}
                                                    @endif
                                                </h5>

                                                @if(Auth::user()->hasRole('Demo'))
                                                    <p class="mb-1">
                                                        demo@example.com
                                                    </p>

                                                    <small class="text-muted">
                                                        (555) 555-0100
                                                    </small>
                                                @else
                                                    <p class="mb-1">
                                                        {{ $member->email }}
                                                    </p>

                                                    <small class="text-muted">
                                                        {{ $member->phone_number }}
                                                    </small>
                                                @endif
                                            </div>

                                            <small class="text-muted">
                                                {{ optional($member->created_at)->format('M j, Y') }}
                                            </small>

                                        </div>

                                    </li>
                                @endforeach

                            </ul>

                        @else

                            <div class="text-center py-5">
                                <i
                                    class="fa fa-envelope-o fa-3x text-muted mb-3"
                                    aria-hidden="true"
                                ></i>

                                <h4>
                                    No Club Members Yet
                                </h4>

                                <p class="text-muted mb-0">
                                    New offer signups will appear here.
                                </p>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>

        {{-- =====================================================
             Quick Actions
             ===================================================== --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <h5 class="card-header">
                        Quick Actions
                    </h5>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3">
                                <a
                                    href="{{ url('/admin/food-items') }}"
                                    class="btn btn-primary btn-block"
                                >
                                    <i
                                        class="fa fa-cutlery mr-2"
                                        aria-hidden="true"
                                    ></i>

                                    View Food Items
                                </a>
                            </div>

                            <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3">
                                <a
                                    href="{{ url('/admin/reservations') }}"
                                    class="btn btn-primary btn-block"
                                >
                                    <i
                                        class="fa fa-calendar mr-2"
                                        aria-hidden="true"
                                    ></i>

                                    View Reservations
                                </a>
                            </div>

                            <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3">
                                <a
                                    href="{{ url('/admin/members') }}"
                                    class="btn btn-primary btn-block"
                                >
                                    <i
                                        class="fa fa-envelope mr-2"
                                        aria-hidden="true"
                                    ></i>

                                    View Club Members
                                </a>
                            </div>

                            @if(!Auth::user()->hasRole('Demo'))
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3">
                                    <a
                                        href="{{ url('/admin/users') }}"
                                        class="btn btn-primary btn-block"
                                    >
                                        <i
                                            class="fa fa-users mr-2"
                                            aria-hidden="true"
                                        ></i>

                                        Manage Users
                                    </a>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection