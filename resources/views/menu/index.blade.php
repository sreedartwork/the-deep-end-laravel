@extends('layouts.app')
@section('title', 'Menu | The Deep End Restaurant')
@section('content')
    <div id="menu-page">

        {{--
            Category Preview Slider

            Displays database-driven food categories at the top of the menu page.
            Clicking a category preview jumps to the matching full-menu section.
        --}}
        <section id="food-preview">

            <h2 class="menu-preview-title">
                Take A Dive Into The Deep End
            </h2>

            <p class="menu-preview-subtitle">
                Fresh Seafood, Southern Soul, And Unforgettable Flavor
            </p>

            <div class="container">

                {{-- Slider navigation controls --}}
                <button
                    type="button"
                    class="left-btn"
                    aria-label="View previous menu category"
                >
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>

                <button
                    type="button"
                    class="right-btn"
                    aria-label="View next menu category"
                >
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                </button>

                <div class="food-slider">
                    <div class="sliding-system">

                        @foreach($categories as $category)
                            <article class="slide">

                                {{-- Animated background layer used by the hover effect --}}
                                <div class="background" aria-hidden="true"></div>

                                <div class="content">

                                    {{--
                                        Clicking the category title, description, or image
                                        jumps to the corresponding full-menu category.
                                    --}}
                                    <a
                                        href="#category-{{ $category->id }}"
                                        class="category-preview-link"
                                        aria-label="Jump to {{ $category->title }} menu"
                                    >
                                        <h3 class="food-title">
                                            {{ $category->title }}
                                        </h3>

                                        <p class="food-description">
                                            {{ $category->description }}
                                        </p>

                                        <div class="food-image">
                                            <img
                                                src="{{ $category->image_url }}"
                                                alt="{{ $category->title }}"
                                                loading="lazy"
                                            >
                                        </div>
                                    </a>

                                    {{--
                                        The complete food-item list is rendered in the
                                        full menu below. This block remains available
                                        for slider-specific previews if enabled in SCSS.
                                    --}}
                                    @if($category->foodItems->isNotEmpty())
                                        <div class="category-menu-items">

                                            @foreach($category->foodItems as $item)
                                                <div class="menu-item">

                                                    <h4>
                                                        {{ $item->title }}
                                                    </h4>

                                                    <p>
                                                        {{ $item->description }}
                                                    </p>

                                                    <span>
                                                        ${{ number_format((float) $item->price, 2) }}
                                                    </span>

                                                </div>
                                            @endforeach

                                        </div>
                                    @endif

                                </div>

                            </article>
                        @endforeach

                    </div>
                </div>

            </div>

        </section>

        {{--
            Full Dynamic Menu

            Displays populated categories in two responsive columns.
            Each category has a matching anchor target for the preview slider.
        --}}
        <section id="menu" class="py-5 my-5">

            <div class="container">
                <div class="row">

                    @foreach($categories->chunk(ceil($categories->count() / 2)) as $categoryColumn)
                        <div class="col-md-6">

                            @foreach($categoryColumn as $category)

                                {{-- Hide empty categories from the public menu --}}
                                @if($category->foodItems->isNotEmpty())
                                    <section
                                        id="category-{{ $category->id }}"
                                        class="menu-category"
                                    >

                                        <header class="menu-category-header">
                                            <h1 class="primary-color text-uppercase">
                                                {{ $category->title }}
                                            </h1>
                                        </header>

                                        @foreach($category->foodItems as $item)
                                            <article
                                                class="single-item {{ $item->is_featured ? 'featured' : '' }} d-flex justify-content-between align-items-center"
                                            >

                                                @if($item->is_featured)
                                                    <span class="chef-selection-badge">
                                                        Chef Selection
                                                    </span>
                                                @endif

                                                <div class="single-item-text">

                                                    <h2 class="text-uppercase text-dark">
                                                        {{ $item->title }}
                                                    </h2>

                                                    <p class="text-food">
                                                        {{ $item->description }}
                                                    </p>

                                                </div>

                                                <div class="single-item-price">
                                                    <p class="text-dark">
                                                        ${{ number_format((float) $item->price, 2) }}
                                                    </p>
                                                </div>

                                            </article>
                                        @endforeach

                                    </section>
                                @endif

                            @endforeach

                        </div>
                    @endforeach

                </div>
            </div>

        </section>

    </div>
@endsection