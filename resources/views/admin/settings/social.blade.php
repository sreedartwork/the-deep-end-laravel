@extends('layouts.admin')

@section('content')

<div class="container-fluid dashboard-content">

    <!-- ============================================================== -->
    <!-- Page Header -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <h2 class="pageheader-title">Edit Social Media Settings</h2>

                <p class="pageheader-text">
                    Manage your restaurant's social media profile links.
                </p>

                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/admin" class="breadcrumb-link">
                                    Dashboard
                                </a>
                            </li>

                            <li class="breadcrumb-item active" aria-current="page">
                                Edit Social Media Settings
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- Social Media Form -->
    <!-- ============================================================== -->

    <div class="row">

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">

            <div class="card">

                <h5 class="card-header">
                    Edit Social Media Settings
                </h5>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}

                            <button
                                type="button"
                                class="close"
                                data-dismiss="alert"
                                aria-label="Close"
                            >
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="/admin/settings/social">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="inputfacebook_url">
                                Facebook Profile URL
                            </label>

                            <input
                                id="inputfacebook_url"
                                type="text"
                                class="form-control form-control-lg @error('facebook_url') is-invalid @enderror"
                                name="facebook_url"
                                value="{{ old('facebook_url', $social_setting->facebook_url) }}"
                                required
                                autocomplete="off"
                                placeholder="https://facebook.com/yourpage"
                            >

                            @error('facebook_url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputtwitter_url">
                                Twitter / X Profile URL
                            </label>

                            <input
                                id="inputtwitter_url"
                                type="text"
                                class="form-control form-control-lg @error('twitter_url') is-invalid @enderror"
                                name="twitter_url"
                                value="{{ old('twitter_url', $social_setting->twitter_url) }}"
                                required
                                autocomplete="off"
                                placeholder="https://twitter.com/yourpage"
                            >

                            @error('twitter_url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputinstagram_url">
                                Instagram Profile URL
                            </label>

                            <input
                                id="inputinstagram_url"
                                type="text"
                                class="form-control form-control-lg @error('instagram_url') is-invalid @enderror"
                                name="instagram_url"
                                value="{{ old('instagram_url', $social_setting->instagram_url) }}"
                                required
                                autocomplete="off"
                                placeholder="https://instagram.com/yourpage"
                            >

                            @error('instagram_url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="row">

                            <div class="col-sm-6"></div>

                            <div class="col-sm-6">

                                <p class="text-right mb-0">

                                    <button
                                        type="submit"
                                        class="btn btn-space btn-primary"
                                    >
                                        Save Social Media Settings
                                    </button>

                                </p>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection