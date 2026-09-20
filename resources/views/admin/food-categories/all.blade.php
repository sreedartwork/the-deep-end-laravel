@extends('layouts.admin')

@section('title', 'Food Categories | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">
            <div class="page-header">

                <h2 class="pageheader-title">
                    Food Categories
                </h2>

                <p class="pageheader-text">
                    Manage the category groups used throughout the public menu
                    and homepage.
                </p>

                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/admin" class="breadcrumb-link">
                                    Dashboard
                                </a>
                            </li>

                            <li
                                class="breadcrumb-item active"
                                aria-current="page"
                            >
                                Food Categories
                            </li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        All Food Categories
                    </h5>

                    @if(!Auth::user()->hasRole('Demo'))
                    <a
                        href="/admin/food-categories/create"
                        class="btn btn-primary"
                    >
                        <i class="fa fa-plus mr-2" aria-hidden="true"></i>
                        Add Category
                    </a>
                @endif
                </div>

                <div class="card-body p-0">

                    @if($categories->count())

                        <div class="table-responsive">
                            <table class="table mb-0">

                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Created</th>
                                       @if(!Auth::user()->hasRole('Demo'))
                                        <th scope="col" class="text-center">
                                            Edit
                                        </th>
                                        <th scope="col" class="text-center">
                                            Delete
                                        </th>
                                    @endif
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($categories as $category)
                                        <tr>

                                            <th scope="row">
                                                {{ $category->id }}
                                            </th>

                                            <td>
                                                <strong>
                                                    {{ $category->title }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ optional($category->created_at)->format('M j, Y') }}
                                            </td>
                                            @if(!Auth::user()->hasRole('Demo'))
                                            <td class="text-center">
                                                <a
                                                    href="/admin/food-categories/{{ $category->id }}/edit"
                                                    class="btn btn-sm btn-outline-primary"
                                                    aria-label="Edit {{ $category->title }}"
                                                >
                                                    <i
                                                        class="far fa-edit"
                                                        aria-hidden="true"
                                                    ></i>
                                                </a>
                                            </td>

                                            <td class="text-center">
                                                <form
                                                    action="/admin/food-categories/{{ $category->id }}/delete"
                                                    method="POST"
                                                    class="d-inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        aria-label="Delete {{ $category->title }}"
                                                        onclick="return confirm('Are you sure you want to delete this food category?');"
                                                    >
                                                        <i
                                                            class="far fa-trash-alt"
                                                            aria-hidden="true"
                                                        ></i>
                                                    </button>
                                                </form>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @else

                        <div class="text-center py-5">

                            <i
                                class="fa fa-list fa-3x text-muted mb-3"
                                aria-hidden="true"
                            ></i>

                            <h4>
                                No Food Categories Yet
                            </h4>

                            <p class="text-muted">
                                Create your first category to begin organizing
                                the restaurant menu.
                            </p>



                            @if(!Auth::user()->hasRole('Demo'))
                                <a
                                    href="/admin/food-categories/create"
                                    class="btn btn-primary"
                                >
                                    Add First Category
                                </a>
                            @endif

                        </div>

                    @endif

                </div>

                @if($categories->hasPages())
                    <div class="card-footer">
                        {{ $categories->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</div>
@endsection