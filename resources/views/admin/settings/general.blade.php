@extends('layouts.admin')

@section('content')

<div class="container-fluid dashboard-content">

    <!-- Page header -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <h2 class="pageheader-title">Edit General Settings</h2>

                <p class="pageheader-text">
                    Update the restaurant name, address, and contact information.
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
                                Edit General Settings
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings form -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="card">

                <h5 class="card-header">
                    Edit General Settings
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

                    <form method="POST" action="/admin/settings/general">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="inputtitle">Business Name</label>

                            <input
                                id="inputtitle"
                                type="text"
                                class="form-control form-control-lg @error('site_title') is-invalid @enderror"
                                name="site_title"
                                value="{{ old('site_title', $general_setting->site_title) }}"
                                required
                                autocomplete="organization"
                                placeholder="Add business name"
                            >

                            @error('site_title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputaddress1">Address 1</label>

                            <input
                                id="inputaddress1"
                                type="text"
                                class="form-control form-control-lg @error('address_1') is-invalid @enderror"
                                name="address_1"
                                value="{{ old('address_1', $general_setting->address_1) }}"
                                required
                                autocomplete="address-line1"
                                placeholder="Add street address"
                            >

                            @error('address_1')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputaddress2">Address 2</label>

                            <input
                                id="inputaddress2"
                                type="text"
                                class="form-control form-control-lg @error('address_2') is-invalid @enderror"
                                name="address_2"
                                value="{{ old('address_2', $general_setting->address_2) }}"
                                autocomplete="address-line2"
                                placeholder="Suite, floor, or unit"
                            >

                            @error('address_2')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputcity">City</label>

                            <input
                                id="inputcity"
                                type="text"
                                class="form-control form-control-lg @error('city') is-invalid @enderror"
                                name="city"
                                value="{{ old('city', $general_setting->city) }}"
                                required
                                autocomplete="address-level2"
                                placeholder="Add city"
                            >

                            @error('city')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputstate">State</label>

                            <input
                                id="inputstate"
                                type="text"
                                class="form-control form-control-lg @error('state') is-invalid @enderror"
                                name="state"
                                value="{{ old('state', $general_setting->state) }}"
                                required
                                autocomplete="address-level1"
                                placeholder="Add state"
                            >

                            @error('state')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputzipcode">ZIP Code</label>

                            <input
                                id="inputzipcode"
                                type="text"
                                class="form-control form-control-lg @error('zipcode') is-invalid @enderror"
                                name="zipcode"
                                value="{{ old('zipcode', $general_setting->zipcode) }}"
                                required
                                autocomplete="postal-code"
                                placeholder="Add ZIP code"
                            >

                            @error('zipcode')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="inputphonenumber">Phone Number</label>

                            <input
                                id="inputphonenumber"
                                type="text"
                                class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                name="phone_number"
                                value="{{ old('phone_number', $general_setting->phone_number) }}"
                                required
                                autocomplete="tel"
                                placeholder="Add phone number"
                            >

                            @error('phone_number')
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
                                        Save General Settings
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