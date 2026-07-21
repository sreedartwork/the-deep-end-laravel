@extends('layouts.app')

@section('title', 'Special Offers | The Deep End Restaurant')

@section('content')
<section id="offers-page">

    <div class="offers-hero">
        <div class="container text-center">

            <p class="offers-eyebrow">
                Exclusive Offers
            </p>

            <h1 class="offers-title">
                Join The Deep End Club
            </h1>

            <p class="offers-intro">
                Be the first to hear about seasonal menus, chef specials,
                exclusive offers, and upcoming events at The Deep End.
            </p>

        </div>
    </div>

    <div class="offers-content">
        <div class="container">

            <div class="row align-items-stretch">

                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="offers-benefits h-100">

                        <h2>
                            Member Perks
                        </h2>

                        <ul class="offers-benefits-list">
                            <li>
                                <i class="fa fa-check" aria-hidden="true"></i>
                                Seasonal menu announcements
                            </li>

                            <li>
                                <i class="fa fa-check" aria-hidden="true"></i>
                                Exclusive discounts and promotions
                            </li>

                            <li>
                                <i class="fa fa-check" aria-hidden="true"></i>
                                Early access to special events
                            </li>

                            <li>
                                <i class="fa fa-check" aria-hidden="true"></i>
                                Chef features and tasting nights
                            </li>
                        </ul>

                        <p class="offers-benefits-note">
                            No clutter. Just the good stuff from The Deep End.
                        </p>

                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="offers-form-card">

                        <h2 class="offers-form-title">
                            Get Exclusive Offers
                        </h2>

                        <p class="offers-form-copy">
                            Complete the form below to join our mailing list.
                        </p>

                        <form method="POST" action="/offers">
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
                                            value="{{ old('fname') }}"
                                            class="form-control @error('fname') is-invalid @enderror"
                                            autocomplete="given-name"
                                            placeholder="John"
                                            required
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
                                            value="{{ old('lname') }}"
                                            class="form-control @error('lname') is-invalid @enderror"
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
                                            value="{{ old('email') }}"
                                            class="form-control @error('email') is-invalid @enderror"
                                            autocomplete="email"
                                            placeholder="john@example.com"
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
                                        <label for="inputphone">
                                            Phone Number
                                        </label>

                                        <input
                                            id="inputphone"
                                            type="tel"
                                            name="phone_number"
                                            value="{{ old('phone_number') }}"
                                            class="form-control @error('phone_number') is-invalid @enderror"
                                            autocomplete="tel"
                                            placeholder="(305) 555-0128"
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

                            <p class="offers-consent">
                                By joining, you agree to receive promotional
                                messages and updates from The Deep End. You may
                                unsubscribe at any time.
                            </p>

                            <button
                                type="submit"
                                class="btn main-btn offers-submit"
                            >
                                Join The Club
                            </button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

</section>
@endsection