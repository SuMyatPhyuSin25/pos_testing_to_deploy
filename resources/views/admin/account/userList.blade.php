@extends('admin.layouts.master')
@section('content')


                <div class="container">
                    <div class=" d-flex justify-content-between my-2">
                        <a href="{{route('account#adminList')}}"> <button class=" btn btn-sm btn-secondary  "> Admin List</button> </a>
                        <div class="">
                            <form action="{{route('account#userList')}}" method="get">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class=" form-control"
                                        placeholder="Enter Search Key...">
                                    <button type="submit" class=" btn bg-dark text-white"> <i
                                            class="fa-solid fa-magnifying-glass"></i> </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <table class="table table-hover shadow-sm ">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Role</th>
                                        <th>Created Date</th>
                                        <th> Platform</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @if(!$user->isEmpty())
                                        @foreach($user as $item)
                                    <tr>
                                        <td>
                                          
                                           <img src="{{ $item->profile !=null ? asset('profile/' . $item->profile) : asset('img/default-img.jpg')}}" alt="" class="img-profile img-thumbnail w-50" id="output">

                                        </td>
                                        <td>{{$item->name!=null ? $item->name : $item->nickname}}</td>
                                        <td>{{$item->email}}</td>
                                          <td class='col-1'>{!! $item->address !=null ? $item->address : '<span class="text-danger">Not register for address!</span>' !!}</td>
                                        
                                        <td class='col-1'>{!! $item->phone != null ? $item->phone : '<span class="text-danger">Not register for phone!</span>' !!}</td>
                                     
                                        <td><span class="btn btn-sm bg-danger text-white rounded shadow-sm">{{$item->role}}</span></td>

                                         <td>
                                            {{$item->created_at->format('j-F-Y')}}
                                        </td>

                                        <td>{{$item->provider}} <i class="fa-solid fa-right-to-bracket"></i></td>

                                         <td>
                                    <!-- <button type="button" onclick="deleteUser({{$item->id}})" class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-trash"></i></button> -->

                                      <a href="javascript:void(0)" class="btn btn-sm btn-outline-danger" onclick="deleteUser({{$item->id}})"><i class="fa-solid fa-trash"></i></a>


                                        
                                        </td>

                                    </tr>

                                    @endforeach

                                    @else

                                    <tr>
                                        <td class="text-center text-danger " colspan="9">No user data is found!</td>
                                    </tr>
                                    @endif

                                     
                                </tbody>
                            </table>
                         <span class=" d-flex justify-content-end">{{$user->links()}}</span>
                          

                        </div>
                    </div>
                </div>



@endsection

@section('js-content')

<script>
 
function deleteUser(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
         confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        
        if (result.isConfirmed) {


             setTimeout(() => {
                //  window.location.href = "/user/delete/" + id;
                  let url = "{{ route('userAccount#delete', ':id') }}";
                url = url.replace(':id', id);
                window.location.href = url;

             },1500)
            }
    })

}
</script>




@endsection