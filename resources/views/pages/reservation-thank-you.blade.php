@extends('layouts.app')
@section('title', 'Reservation Confirmed | The Deep End Restaurant')
@section('content')
    <main id="reservation-thank-you-page">

        {{--
            Reservation Confirmation

            Displays after a guest successfully submits a reservation
            request. The request is still pending restaurant confirmation.
        --}}
        <section class="reservation-thank-you">
            <div class="container text-center">

                <p class="reservation-thank-you-eyebrow">
                    Request Received
                </p>

                <h1 class="reservation-thank-you-title">
                    Your Table Request Is In
                </h1>

                <p class="reservation-thank-you-message">
                    Thank you for choosing The Deep End.
                    Your reservation request has been received and our team
                    will be in touch shortly to confirm your table.
                </p>
                <div class="reservation-thank-you-actions">
                    <a
                        href="/menu"
                        class="reservation-thank-you-primary"
                    >
                        Explore Our Menu
                    </a>

                    <a
                        href="/"
                        class="reservation-thank-you-secondary"
                    >
                        Return Home
                    </a>
                </div>

            </div>
        </section>

    </main>
@endsection