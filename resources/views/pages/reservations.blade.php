@extends('layouts.app')
@section('title', 'Reserve a Table | The Deep End Restaurant')
@section('content')
    <main id="reservations-page">

        {{--
            Reservation Page Hero

            Introduces the reservation form and explains that submissions
            are requests until the restaurant confirms availability.
        --}}
        <section class="reservation-hero">
            <div class="container text-center">

                <p class="reservation-eyebrow">
                    Reserve Your Table
                </p>

                <h1 class="reservation-page-title">
                    Join Us At The Deep End
                </h1>

                <p class="reservation-page-intro">
                    Tell us about your party and preferred dining time.
                    We will confirm your request after checking availability.
                </p>

            </div>
        </section>

        {{--
            Reservation Form

            Keeps the existing request field names so the current Laravel
            controller and database integration can continue to receive them.
        --}}
        <section class="reservation-form-section">
            <div class="container">

                <div class="row justify-content-center">
                    <div class="col-lg-9">

                        <div class="reservation-form-card">

                            @if(session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form method="POST" action="/reservations">
                                @csrf

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputfname">
                                                First Name
                                            </label>

                                            <input
                                                id="inputfname"
                                                type="text"
                                                name="fname"
                                                class="form-control form-control-lg @error('fname') is-invalid @enderror"
                                                value="{{ old('fname') }}"
                                                autocomplete="given-name"
                                                placeholder="John"
                                                required
                                                autofocus
                                            >

                                            @error('fname')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputlname">
                                                Last Name
                                            </label>

                                            <input
                                                id="inputlname"
                                                type="text"
                                                name="lname"
                                                class="form-control form-control-lg @error('lname') is-invalid @enderror"
                                                value="{{ old('lname') }}"
                                                autocomplete="family-name"
                                                placeholder="Doe"
                                                required
                                            >

                                            @error('lname')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputemail">
                                                Email Address
                                            </label>

                                            <input
                                                id="inputemail"
                                                type="email"
                                                name="email"
                                                class="form-control form-control-lg @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}"
                                                autocomplete="email"
                                                placeholder="name@example.com"
                                                required
                                            >

                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputphonenumber">
                                                Phone Number
                                            </label>

                                            <input
                                                id="inputphonenumber"
                                                type="tel"
                                                name="phone_number"
                                                class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                                value="{{ old('phone_number') }}"
                                                autocomplete="tel"
                                                placeholder="305-555-0123"
                                                required
                                            >

                                            @error('phone_number')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="guestsinput">
                                                Number Of Guests
                                            </label>

                                            <select
                                                id="guestsinput"
                                                name="guests_total"
                                                class="form-control form-control-lg @error('guests_total') is-invalid @enderror"
                                                required
                                            >
                                                @for($guestCount = 1; $guestCount <= 8; $guestCount++)
                                                    <option
                                                        value="{{ $guestCount }}"
                                                        {{ old('guests_total') == $guestCount ? 'selected' : '' }}
                                                    >
                                                        {{ $guestCount }}
                                                    </option>
                                                @endfor
                                            </select>

                                            @error('guests_total')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="timeinput">
                                                Preferred Time
                                            </label>

                                            <select
                                                id="timeinput"
                                                name="time"
                                                class="form-control form-control-lg @error('time') is-invalid @enderror"
                                                required
                                            >
                                                <option value="6" {{ old('time') == '6' ? 'selected' : '' }}>
                                                    6:00 PM
                                                </option>

                                                <option value="7" {{ old('time') == '7' ? 'selected' : '' }}>
                                                    7:00 PM
                                                </option>

                                                <option value="8" {{ old('time') == '8' ? 'selected' : '' }}>
                                                    8:00 PM
                                                </option>

                                                <option value="9" {{ old('time') == '9' ? 'selected' : '' }}>
                                                    9:00 PM
                                                </option>

                                                <option value="10" {{ old('time') == '10' ? 'selected' : '' }}>
                                                    10:00 PM
                                                </option>
                                            </select>

                                            @error('time')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                {{--
                                    Clarifies that submitting the form creates a request,
                                    not an automatically guaranteed reservation.
                                --}}
                                <p class="reservation-note">
                                    Reservation requests are subject to availability.
                                    A team member will contact you to confirm your table.
                                </p>

                                <div class="reservation-submit-wrapper">
                                    <button
                                        type="submit"
                                        class="reservation-submit-button"
                                    >
                                        Request A Reservation
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </section>

    </main>
@endsection