@extends('layouts.admin')

@section('title', 'Reservations | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h2 class="pageheader-title">
                    Reservations
                </h2>

                <p class="pageheader-text">
                    Review upcoming guest reservations, contact details,
                    party sizes, and reservation times.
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
                                Reservations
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
                        All Reservations
                    </h5>
                </div>

                <div class="card-body p-0">

                    @if($reservations->count())

                        <div class="table-responsive">
                            <table class="table mb-0">

                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Guest</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Party Size</th>
                                        <th scope="col">Reservation Time</th>
                                        <th scope="col">Created</th>
                                       
                                        @if(!Auth::user()->hasRole('Demo'))
                                            <th scope="col" class="text-center">
                                                Delete
                                            </th>
                                        @endif
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($reservations as $reservation)
                                        <tr>
                                            <th scope="row">
                                                {{ $reservation->id }}
                                            </th>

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
                                                    <span>demo@example.com</span>
                                                @else
                                                    <a href="mailto:{{ $reservation->email }}">
                                                        {{ $reservation->email }}
                                                    </a>
                                                @endif
                                            </td>

                                            <td>
                                                @if(Auth::user()->hasRole('Demo'))
                                                    <span>(555) 555-0100</span>
                                                @else
                                                    <a href="tel:{{ $reservation->phone_number }}">
                                                        {{ $reservation->phone_number }}
                                                    </a>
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

                                           
                                        @if(!Auth::user()->hasRole('Demo'))
                                            <td class="text-center">
                                                <form
                                                    action="/admin/reservations/{{ $reservation->id }}/delete"
                                                    method="POST"
                                                    class="d-inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        aria-label="Delete reservation for {{ $reservation->fname }} {{ $reservation->lname }}"
                                                        onclick="return confirm('Are you sure you want to delete this reservation?');"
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
                                class="far fa-calendar-alt fa-3x text-muted mb-3"
                                aria-hidden="true"
                            ></i>

                            <h4>
                                No Reservations Yet
                            </h4>

                            <p class="text-muted mb-0">
                                New reservations submitted through the public
                                website will appear here.
                            </p>

                        </div>

                    @endif

                </div>

                @if($reservations->hasPages())
                    <div class="card-footer">
                        {{ $reservations->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>
@endsection