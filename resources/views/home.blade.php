@extends('layouts.app')

@section('title', 'Home | The Deep End Restaurant')
@section('content')
    <header id="header">
      <div class="container">
        <div class="row height-90 align-items-center justify-content-center">
          <div class="col">
            <div class="banner text-center">
              <h1 class="display-1 text-capitalize w-50 mx-auto">
                <strong>The</strong>
                <strong class="primary-color">Deep</strong>
                <strong>End</strong>
              </h1>
              <a href="/menu" class="btn main-btn sushi-btn my-4 text-capitalize">order online</a>
            </div>
          </div>
        </div>
      </div>
      <a href="#about-deep-end" class="btn header-link primary-color"><i class="fa fa-arrow-down"></i></a>
    </header>

    <section id="about-deep-end" class="py-5">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-5 mb-4 mb-lg-0">
                <img
                    src="{{ asset('img/banner-bcg.jpg') }}"
                    alt="The Deep End restaurant food"
                    class="img-fluid"
                >
            </div>

            <div class="col-lg-7">
                <h2 class="about-title">
                    About Us
                </h2>

                <p class="about-copy">
                    The Deep End is a modern Southern-inspired tavern serving
                    elevated comfort food, signature burgers, seafood favorites,
                    and chef-driven creations.
                </p>

                <p class="about-copy">
                    Our menu brings together bold flavors, relaxed hospitality,
                    and a neighborhood atmosphere designed for good food and
                    memorable nights.
                </p>

                <a href="/about" class="btn main-btn text-capitalize">
                    Our Story
                </a>
            </div>

        </div>
    </div>
</section>
  <section id="featured-categories" class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title text-uppercase">
                Explore Our Menu
            </h2>

            <p class="section-subtitle">
                Discover signature dishes from The Deep End.
            </p>
        </div>

        <div class="row">

            @foreach($categories->take(3) as $category)

                <div class="col-md-4 mb-4">
                    <article class="category-card h-100">

                        <img
                            src="{{ $category->image_url }}"
                            alt="{{ $category->title }}"
                            class="img-fluid category-card-image"
                        >

                        <div class="category-card-body">

                            <h3 class="category-card-title text-uppercase">
                                {{ $category->title }}
                            </h3>

                            <p class="category-card-description">
                                {{ $category->description }}
                            </p>

                            <a href="/menu" class="category-card-link">
                                View Menu
                            </a>

                        </div>

                    </article>
                </div>

            @endforeach

        </div>

        <div class="text-center mt-4">
            <a href="/menu" class="btn main-btn text-capitalize">
                View Full Menu
            </a>
        </div>

    </div>
</section>
<section id="chef-selections" class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title text-uppercase">
                Chef Selections
            </h2>

            <p class="section-subtitle">
                Signature dishes selected by The Deep End kitchen.
            </p>
        </div>

        <div class="row">

            @forelse($featuredItems as $item)

                <div class="col-lg-4 col-md-6 mb-4">
                    <article class="chef-selection-card h-100">

                        @if($item->image_url)
                            <img
                                src="{{ $item->image_url }}"
                                alt="{{ $item->title }}"
                                class="img-fluid chef-selection-image"
                            >
                        @endif

                        <div class="chef-selection-body">

                            <span class="chef-selection-label">
                                Chef Selection
                            </span>

                            <div class="chef-selection-heading">
                                <h3 class="chef-selection-title">
                                    {{ $item->title }}
                                </h3>

                                <span class="chef-selection-price">
                                    ${{ number_format($item->price, 2) }}
                                </span>
                            </div>

                            <p class="chef-selection-description">
                                {{ $item->description }}
                            </p>

                        </div>

                    </article>
                </div>

            @empty

                <div class="col-12">
                    <p class="text-center">
                        Chef selections will be available soon.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="/menu" class="btn main-btn text-capitalize">
                Explore Full Menu
            </a>
        </div>

    </div>
</section>
<section id="home-reservations" class="py-5">
    <div class="container">

        <div class="reservation-callout text-center">

            <h2 class="reservation-title">
                Reserve Your Table
            </h2>

            <p class="reservation-copy">
                Planning a night out? Reserve your table and let us take care
                of the rest. From date nights to family dinners, The Deep End
                is ready to serve.
            </p>

            <a href="/reservations" class="btn main-btn text-capitalize">
                Make A Reservation
            </a>

        </div>

    </div>
</section>
<section id="home-contact" class="py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7 mb-4 mb-lg-0">
                <h2 class="home-contact-title">
                    Visit The Deep End
                </h2>

                <p class="home-contact-copy">
                    Questions, private events, or special requests?
                    Reach out to our team and we will be happy to help.
                </p>

                <div class="home-contact-details">
                    <p>
                        <strong>Address:</strong><br>
                        1203 Collins Ave, Miami Beach, FL 33139
                    </p>

                    <p>
                        <strong>Phone:</strong><br>
                        (305) 555-0128
                    </p>

                    <p>
                        <strong>Hours:</strong><br>
                        Monday–Thursday: 11 AM–10 PM<br>
                        Friday–Saturday: 11 AM–12 AM<br>
                        Sunday: 11 AM–9 PM
                    </p>
                </div>
            </div>

            <div class="col-lg-5 d-flex align-items-center justify-content-lg-end">
                <a href="/contact" class="btn main-btn text-capitalize">
                    Contact Us
                </a>
            </div>

        </div>

    </div>
</section>
@endsection