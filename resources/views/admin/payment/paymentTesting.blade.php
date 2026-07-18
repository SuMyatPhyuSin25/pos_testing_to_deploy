@extends('admin.layouts.master');

@section('content')

  <div class="card-body shadow">
                                        <form action="{{route('payment#create')}}" method="POST" class="p-3 rounded">
                                                    @csrf
                                            <input type="text" name="accountNumber" value="{{old('accountNumber')}}" class=" form-control @error('accountNumber') is-invalid @enderror"
                                                placeholder="Account Number...">
                                                <br><br>

                                                <input type="text" name="accountName" value="{{old('accountName')}}" class=" form-control @error('accountName') is-invalid @enderror"
                                                placeholder="Account Name...">
                                                   <br><br>

                                                
                                                <input type="text" name="accountType" value="{{old('accountType')}}" class=" form-control @error('accountType') is-invalid @enderror"
                                                placeholder="Account Type...">

                                                <br><br>


                                            <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                                          
                                        </form>
                                        
                                    </div>


@endsection