@extends('layouts.admin')

@section('title', 'Food Items | The Deep End Admin')

@section('content')
<div class="container-fluid dashboard-content">

    <div class="row">
        <div class="col-12">

            <div class="page-header">

                <h2 class="pageheader-title">
                    Food Items
                </h2>

                <p class="pageheader-text">
                    Manage the dishes displayed throughout the restaurant menu,
                    including pricing, categories, and featured selections.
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
                                Food Items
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
                        All Food Items
                    </h5>

                   @if(!Auth::user()->hasRole('Demo'))
                        <a
                            href="/admin/food-items/create"
                            class="btn btn-primary"
                        >
                            <i class="fa fa-plus mr-2"></i>
                            Add Food Item
                        </a>
                    @endif

                </div>

                <div class="card-body p-0">

                    @if($items->count())

                        <div class="table-responsive">

                            <table class="table mb-0">

                                <thead>

                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Featured</th>
                                        <th>Created</th>
                                        @if(!Auth::user()->hasRole('Demo'))
                                            <th class="text-center">
                                                Edit
                                            </th>
                                            <th class="text-center">
                                                Delete
                                            </th>
                                        @endif
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($items as $item)

                                        <tr>

                                            <th scope="row">
                                                {{ $item->id }}
                                            </th>

                                            <td>
                                                <strong>
                                                    {{ $item->title }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ optional($item->category)->title ?? 'Unassigned' }}
                                            </td>

                                            <td>
                                                ${{ number_format($item->price, 2) }}
                                            </td>

                                            <td>

                                                @if($item->is_featured)

                                                    <span class="badge badge-success">
                                                        Chef Selection
                                                    </span>

                                                @else

                                                    <span class="badge badge-light">
                                                        Standard
                                                    </span>

                                                @endif

                                            </td>

                                            <td>
                                                {{ optional($item->created_at)->format('M j, Y') }}
                                            </td>
                                            @if(!Auth::user()->hasRole('Demo'))
                                            <td class="text-center">

                                                <a
                                                    href="/admin/food-items/{{ $item->id }}/edit"
                                                    class="btn btn-sm btn-outline-primary"
                                                >
                                                    <i class="far fa-edit"></i>
                                                </a>

                                            </td>

                                            <td class="text-center">

                                                <form
                                                    action="/admin/food-items/{{ $item->id }}/delete"
                                                    method="POST"
                                                    class="d-inline"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this food item?');"
                                                    >
                                                        <i class="far fa-trash-alt"></i>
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
                                class="fa fa-utensils fa-3x text-muted mb-3"
                            ></i>

                            <h4>
                                No Food Items Yet
                            </h4>

                            <p class="text-muted">
                                Add your first food item to begin building the
                                restaurant menu.
                            </p>

                            @if(!Auth::user()->hasRole('Demo'))
                                <a
                                    href="/admin/food-items/create"
                                    class="btn btn-primary"
                                >
                                    Add First Food Item
                                </a>
                            @endif

                        </div>

                    @endif

                </div>

                @if($items->hasPages())

                    <div class="card-footer">
                        {{ $items->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>

</div>
@endsection