@extends('admin.layouts.master')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Back Button -->
            <a href="{{ route('product#list') }}" class="btn btn-dark text-white shadow-sm mb-3">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>

            <!-- Product Detail Card -->
            <div class="card shadow-sm rounded-3 border-0">
                <div class="card-body p-4">

                    <!-- Image -->
                    <div class="text-center mb-4">
                        <img src="{{ asset('productImage/' . $product->image) }}"
                             class="img-thumbnail rounded shadow-sm"
                             style="max-width: 250px;"
                             alt="{{ $product->name }}">
                    </div>

                    <!-- Product Title -->
                    <h3 class="text-center text-primary mb-4">{{ $product->name }}</h3>

                    <!-- Product Information -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <tbody class="text-black">
                                <tr>
                                    <th style="width: 30%">Product Name</th>
                                    <td>{{ $product->name }}</td>
                                </tr>

                                <tr>
                                    <th>Category</th>
                                    <td>{{ $product->category_name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>Price</th>
                                    <td>{{ number_format($product->price, 2) }} mmk</td>
                                </tr>

                                <tr>
                                    <th>Stock</th>
                                    <td>
                                        <span class="">
                                            {{ $product->stock }}
                                        </span>
                                        @if($product->stock <= 3)
                                            <span class="badge bg-danger ms-2 text-white">Low Stock</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Description</th>
                                    <td class="text-muted">
                                        {{ $product->description ?: 'No description provided.' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $product->created_at->format('d M Y, h:i A') }}</td>
                                </tr>

                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $product->updated_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
