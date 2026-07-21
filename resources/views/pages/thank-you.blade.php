@extends('layouts.app')

@section('title', 'Thank You | The Deep End Restaurant')

@section('content')
<section id="offers-thank-you">

    <div class="offers-thank-you-content">
        <div class="container text-center">

            <p class="offers-thank-you-eyebrow">
                You’re In
            </p>

            <h1 class="offers-thank-you-title">
                Welcome To The Deep End Club
            </h1>

            <p class="offers-thank-you-message">
                Thank you for joining. You’ll be among the first to hear
                about seasonal menus, chef specials, exclusive offers,
                and upcoming events at The Deep End.
            </p>

            <div class="offers-thank-you-actions">
                <a href="/menu" class="btn offers-thank-you-primary">
                    Browse Our Menu
                </a>

                <a href="/" class="btn offers-thank-you-secondary">
                    Return Home
                </a>
            </div>

        </div>
    </div>

</section>
@endsection