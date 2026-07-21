@extends('layouts.admin')

@section('content')

<div class="container-fluid dashboard-content">

    <!-- ============================================================== -->
    <!-- Page Header -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <h2 class="pageheader-title">Edit SEO Settings</h2>

                <p class="pageheader-text">
                    Manage your website's search engine optimization settings.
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
                                Edit SEO Settings
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- SEO Form -->
    <!-- ============================================================== -->

    <div class="row">

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">

            <div class="card">

                <h5 class="card-header">
                    Edit SEO Settings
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

                    <form method="POST" action="/admin/settings/seo">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="inputdescription">
                                Business Description
                            </label>

                            <input
                                id="inputdescription"
                                type="text"
                                class="form-control form-control-lg @error('description') is-invalid @enderror"
                                name="description"
                                value="{{ old('description', $seo_setting->description) }}"
                                required
                                autocomplete="off"
                                placeholder="Enter your business description"
                            >

                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="inputkeywords">
                                Keywords
                            </label>

                            <input
                                id="inputkeywords"
                                type="text"
                                class="form-control form-control-lg @error('keywords') is-invalid @enderror"
                                name="keywords"
                                value="{{ old('keywords', $seo_setting->keywords) }}"
                                required
                                autocomplete="off"
                                placeholder="restaurant, food, atlanta, reservations"
                            >

                            @error('keywords')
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
                                        Save SEO Settings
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