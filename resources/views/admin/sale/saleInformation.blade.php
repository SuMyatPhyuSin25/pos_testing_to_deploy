@extends('admin.layouts.master');

@section('content')

                 <div class="container">
                    <div class=" d-flex justify-content-between my-2">
                        <!-- <div class="">Sale information (order confirmed)</div> -->
                            
                        <div class="">

                  <form action="{{route('saleInfo')}}" method="get">

                <div class="input-group">
                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class=" form-control"
                        placeholder="Enter Search Key...">
                    <button type="submit" class=" btn bg-dark text-white"> <i
                            class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
                            
                        </div>
                    </div>
                    <div class="row">
                
                        <div class="col">
                              <h4 class="mb-3 text-black">Sale information (order confirmed)</h4>
                            <table class="table table-hover shadow-sm ">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th>Date</th>
                                        <th>Order Code</th>
                                        <th>Customer Name</th>
                                        <th>Order Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($saleOrders as $item)
                           
                                    <tr>

                                        <td>{{ $item->created_at->format('j-F-Y')}}</td>
                                        <td id="orderCode">{{ $item->order_code}}</td>
                                        <td>{{ $item->name}}</td>
                                        <td>
                                            <!-- success order -->
                                             @if($item->status ==1)

                                             <p>Success</p>
                                             @endif

                                        </td>
                                        <td>
                                           
                                            
                                             <i class="fa-solid fa-check btn-sm btn-success"></i>
                                             
                                        </td>
                                        
                                    </tr>
                                  
                                        @endforeach
                                </tbody>
                            </table>
                              <span class=" d-flex justify-content-end">{{ $saleOrders->links()}}</span>

                        </div>
                    </div>
                </div>



@endsection