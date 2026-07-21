@extends('layouts.app')
@section('title', 'About | The Deep End Restaurant')
@section('content')
    <main id="about-page">

        {{--
            About Hero

            Introduces The Deep End's brand story and establishes the
            restaurant's coastal Southern identity.
        --}}
        <section class="about-hero">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <p class="about-eyebrow">
                            Welcome To The Deep End
                        </p>

                        <h1 class="about-page-title">
                            Where Coastal Flavor Meets Southern Hospitality
                        </h1>

                        <p class="about-lead">
                            The Deep End is a modern coastal tavern inspired by
                            fresh seafood, Southern comfort food, handcrafted
                            cocktails, and nights worth remembering.
                        </p>

                        <p class="about-copy">
                            Our menu brings together bold flavors and familiar
                            favorites, from signature burgers and blackened
                            seafood to shareable starters and house-made
                            desserts. Every dish is prepared with quality
                            ingredients and served in a relaxed neighborhood
                            atmosphere.
                        </p>

                        <p class="about-copy">
                            Whether you are stopping in for cocktails, gathering
                            around the table with friends, or celebrating
                            something special, our goal is simple: great food,
                            warm hospitality, and an experience that keeps you
                            coming back.
                        </p>

                        <a href="/menu" class="about-menu-link">
                            Explore Our Menu
                            <i
                                class="fa fa-long-arrow-right"
                                aria-hidden="true"
                            ></i>
                        </a>
                    </div>

                    <div class="col-lg-6">

                        {{--
                            About Page Hero Image

                            Highlights The Deep End's seafood-forward menu and
                            handcrafted cocktail experience.
                        --}}
                        <figure class="about-image-wrapper">
                            <img
                                src="{{ asset('img/about-seafood-cocktails.jpeg') }}"
                                class="img-fluid about-page-image"
                                alt="Fresh seafood, cocktails, and coastal dining at The Deep End"
                                loading="lazy"
                            >
                        </figure>

                    </div>

                </div>
            </div>
        </section>

        {{--
            Restaurant Values

            Briefly communicates the qualities that define the dining
            experience without overwhelming the page with long copy.
        --}}
        <section class="about-values">
            <div class="container">

                <header class="about-section-header text-center">
                    <p class="about-eyebrow">
                        What Defines Us
                    </p>

                    <h2 class="about-section-title">
                        Food, Hospitality, And A Little Adventure
                    </h2>
                </header>

                <div class="row">

                    <div class="col-md-4 mb-4">
                        <article class="about-value-card">
                            <i
                                class="fa fa-cutlery about-value-icon"
                                aria-hidden="true"
                            ></i>

                            <h3>
                                Bold Coastal Flavor
                            </h3>

                            <p>
                                Fresh seafood, Southern-inspired recipes, and
                                chef-driven dishes made to stand out.
                            </p>
                        </article>
                    </div>

                    <div class="col-md-4 mb-4">
                        <article class="about-value-card">
                            <i
                                class="fa fa-glass about-value-icon"
                                aria-hidden="true"
                            ></i>

                            <h3>
                                Crafted Drinks
                            </h3>

                            <p>
                                Signature cocktails, refreshing classics, and
                                rotating selections designed for every table.
                            </p>
                        </article>
                    </div>

                    <div class="col-md-4 mb-4">
                        <article class="about-value-card">
                            <i
                                class="fa fa-users about-value-icon"
                                aria-hidden="true"
                            ></i>

                            <h3>
                                Relaxed Hospitality
                            </h3>

                            <p>
                                A welcoming atmosphere where good food and good
                                company always come first.
                            </p>
                        </article>
                    </div>

                </div>
            </div>
        </section>

        {{--
            Reservation Call To Action

            Gives visitors a clear next step after reading the restaurant story.
        --}}
        <section class="about-cta">
            <div class="container text-center">
                <h2>
                    Ready To Take A Dive?
                </h2>

                <p>
                    Join us for dinner, drinks, and an unforgettable night at
                    The Deep End.
                </p>

                <a href="/reservations" class="about-reservation-link">
                    Make A Reservation
                </a>
            </div>
        </section>

    </main>
@endsection