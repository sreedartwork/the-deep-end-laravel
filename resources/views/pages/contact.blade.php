@extends('layouts.app')
@section('title', 'Contact | The Deep End Restaurant')
@section('content')
    <main id="contact-page">

        {{--
            Contact Hero

            Introduces the contact page and gives visitors a clear
            reason to reach out.
        --}}
        <section class="contact-hero">
            <div class="container text-center">

                <p class="contact-eyebrow">
                    Get In Touch
                </p>

                <h1 class="contact-page-title">
                    Come Find Us At The Deep End
                </h1>

                <p class="contact-page-intro">
                    Questions about reservations, private events, or our menu?
                    We would be happy to help.
                </p>

            </div>
        </section>

        {{--
            Contact Details

            Displays the restaurant's address, phone number, email,
            and business hours in a simple responsive layout.
        --}}
        <section class="contact-details">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 mb-4">
                        <article class="contact-card">
                            <i
                                class="fa fa-map-marker contact-card-icon"
                                aria-hidden="true"
                            ></i>

                            <h2>
                                Visit Us
                            </h2>

                            <address>
                                1203 Collins Ave<br>
                                Miami Beach, FL 33139
                            </address>
                        </article>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <article class="contact-card">
                            <i
                                class="fa fa-phone contact-card-icon"
                                aria-hidden="true"
                            ></i>

                            <h2>
                                Call Or Email
                            </h2>

                            <p>
                                <a href="tel:3055550123">
                                    (305) 555-0123
                                </a>
                            </p>

                            <p>
                                <a href="mailto:hello@thedeepend.com">
                                    hello@thedeepend.com
                                </a>
                            </p>
                        </article>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <article class="contact-card">
                            <i
                                class="fa fa-clock-o contact-card-icon"
                                aria-hidden="true"
                            ></i>

                            <h2>
                                Hours
                            </h2>

                            <p>
                                Monday–Thursday<br>
                                11:00 AM–10:00 PM
                            </p>

                            <p>
                                Friday–Saturday<br>
                                11:00 AM–12:00 AM
                            </p>

                            <p>
                                Sunday<br>
                                11:00 AM–9:00 PM
                            </p>
                        </article>
                    </div>

                </div>
            </div>
        </section>

        {{--
            Contact Call To Action

            Directs visitors toward the reservation page after
            they review the restaurant's contact information.
        --}}
        <section class="contact-cta">
            <div class="container text-center">

                <h2>
                    Planning A Night Out?
                </h2>

                <p>
                    Reserve your table and let us take care of the rest.
                </p>

                <a
                    href="/reservations"
                    class="contact-reservation-link"
                >
                    Make A Reservation
                </a>

            </div>
        </section>

    </main>
@endsection