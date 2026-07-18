@extends('admin.layouts.master');

@section('content')

 <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <!-- <h1 class="h3 mb-0 text-gray-800">Category List</h1> -->
                    </div>

                    <div class="">
                        <div class="row">
                            <div class="col-4">

                            <a href="{{route('category#list')}}" class="btn btn-sm bg-dark p-2 m-2 text-white">Back</a>
                                <div class="card">
                                    <div class="card-body shadow">
                                        <form action="{{route('category#update', $category->id) }}" method="post" class="p-3 rounded">
                                                @csrf
                                            <input type="text" name="categoryName" value="{{old('categoryName', $category->name)}}"
                                                class=" form-control @error('categoryName') is-invalid @enderror "
                                                placeholder="Category Name...">

                                            <input type="submit" value="Update" class="btn btn-outline-primary mt-3">

                                            @error('categoryName')
                                            <small class="invalid is-invalid">{{$message}}</small>

                                            @enderror
                                        </form>
                                    </div>
                                </div>
                            </div>

                         
                        </div>
                    </div>

                </div>



@endsection