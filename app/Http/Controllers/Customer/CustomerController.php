<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentHistory;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class CustomerController extends Controller
{
    //

    public function customerHome(){


        $products = Product::select('products.id','products.name', 'products.price', 'products.description','products.image','categories.name as category_name','categories.id as category_id')
                            ->leftJoin('categories', 'products.category_id', 'categories.id')
                            ->when(request('categoryId'), function($query){
                                $query->where('products.category_id', request('categoryId'));
                            })
                            ->when(request('searchKey'), function($query){
                                $query->where('products.name','like','%'.request('searchKey').'%');
                            })

                            //minPrice==true && maxPrice == true
                            ->when(request('minPrice')!=null && request('maxPrice') !=null, function($query){
                                $query->whereBetween('products.price',[request('minPrice'), request('maxPrice')]);

                            })

                            //minPrice==true && maxPrice=false
                            ->when(request('minPrice')!=null && request('maxPrice') == null, function($query){
                                $query->where('products.price','>=', request('minPrice'));

                            })

                            //minPrice==false && maxPrice=true
                            ->when(request('minPrice') == null && request('maxPrice') !=null, function($query){

                                $query->where('products.price', '<=', request('maxPrice'));
                            })

                            ->when(request('sortingType'), function($query){
                                $sortingRules = explode(",", request('sortingType'));//This splits the string "price,desc" into an array using the comma as a separator.
                                $query->orderBy('products.'.$sortingRules[0], $sortingRules[1]);//This adds the orderBy clause to query. 'products.' . $sortingRules[0] becomes something like 'products.price'. $sortingRules[1] becomes 'desc'. 
                                //In SQL,
                                //ORDER BY products.price DESC
                            })
                            // ->orderBy('products.created_at', 'desc')
                            ->get();

        $categories = Category::select('id', 'name')->get();

        return view('customer.home', compact('products', 'categories'));
    }


public function productDetail($id)
{
    $productDetail = Product::select(
            'products.id as product_id',
            'products.stock',
            'products.name',
            'products.price',
            'products.description',
            'products.image',
            'categories.name as category_name',
            'categories.id as category_id'
        )
        ->leftJoin('categories', 'products.category_id', 'categories.id')
        ->where('products.id', $id)
        ->first();

        $comments = Comment::select('comments.id as comment_id','comments.message','comments.created_at','users.id as user_id', 'users.profile', 'users.name')
                ->leftJoin('users','users.id', 'comments.user_id')
                ->where('comments.product_id', $id)
                ->orderBy('created_at', 'desc')
                ->get();

    if (!$productDetail) {
        abort(404);
    }

    $productList = Product::select(
            'products.id as product_id',
            'products.stock',
            'products.name',
            'products.price',
            'products.description',
            'products.image',
            'categories.name as category_name',
            'categories.id as category_id'
        )
        ->leftJoin('categories', 'products.category_id', 'categories.id')
        ->get();

        $rating = Rating::where('product_id', $id)->avg('rate_count');

        $ratingFormat = number_format($rating);

        $userRating = Rating::where('product_id', $id)->where('user_id', Auth::user()->id)->count('rate_count');

        // dd($userRating);

    return view('customer.detail', compact('productDetail', 'productList', 'comments', 'ratingFormat', 'userRating'));
}



//comment section
public function comment(Request $request){

    

    Comment::create([
        'product_id'=>$request->productId,
        'user_id'=>Auth::id(),
        'message'=>$request->comment
    ]);
     Alert::success('Success Title', 'Comment is created successfully!');

    return back();



}

public function deleteComment($id){

    Comment::where('id', $id)->delete();

     return back();


}

public function rating(Request $request){
    // dd($request->all());

    Rating::updateOrCreate([
        'user_id'=>Auth::id(),
        'product_id'=>$request->productId
    ],
    [
        // 'product_id'=>$request->productId,
        // 'user_id'=>Auth::id(),
        'rate_count'=>$request->productRating
    ]);

      Alert::success('Success Title', 'Rating is created successfully!');

    return back();


    
}

//direct to cart

public function cart(){

    $carts = Cart::select('carts.id as cart_id', 'carts.qty', 'products.id as product_id', 'products.name', 'products.price', 'products.image')
                 ->leftJoin('products', 'carts.product_id', 'products.id')
                 ->where('carts.user_id', Auth::user()->id)
                ->get();

        $totalAmount = 0;
       foreach($carts as $item){
        $totalAmount += $item->price * $item->qty;
       

       }
        $allTotal = $totalAmount + 5000;

                // dd($carts->toArray());

  return view('customer.cart', compact('carts','totalAmount', 'allTotal'));
}





    public function addToCart(Request $request)
    {
        
        Cart::create([
        'user_id'=>$request->userId,
        'product_id'=>$request->product,
        'qty'=>$request->qty

        ]);

            Alert::success('Add to cart success', 'Product is added to cart successfully!');

             return back();
        
    }

    public function cartDelete(Request $request){

            // logger($request->all());
            $cartId = $request['cartId'];
            // logger($cartId);
            Cart::where('id', $cartId)->delete();

             

             return response()->json([
                'status'=>'success',
                'message'=>'Cart is deleted successfully!'

             ], 200);


    }

    public function tempStorage(Request $request){

        $orderTemp = [];

        foreach($request->all() as $item){

           array_push($orderTemp, [
            
            'user_id'=>$item['user_id'],
            'product_id'=>$item['product_id'],
            'count'=>$item['count'],
            'status'=>$item['status'],
            'order_code'=>$item['order_code'],
            'totalAmt'=>$item['totalAmt'] 
           
         

           ]);
        }

        // logger($orderTemp);
        Session::put('tempCart', $orderTemp);

        return response()->json([
            'status'=>'success',
             'message'=>'temp message stores successfully!'
        ], 200);


    }

    public function paymentPage(){

      $paymentData = Payment::select('id', 'account_name','account_number', 'account_type')
                                ->orderBy("account_name", "asc")->get();

        $orderData= Session::get('tempCart');

        // dd($orderData);

      return view('customer.payment', compact('paymentData', 'orderData'));

    }


    

    public function order(Request $request){

        $request->validate([

            'name'=>'required|min:2|max:30',
            'phone'=>'required|string|min:2',
            'address'=>'required|min:10|max:50',
            'paymentType'=>'required',
            'payslipImage'=>'required|file|mimes:png,jpg,jpeg,avif,webp,svg'

        ]);

        $orderData = Session::get('tempCart');

        $paymentHistoryData = [
            'user_name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'payment_id'=>$request->paymentType,
            'order_code'=>$request->orderCode,
            'totalAmt'=>$request->totalAmount,
            'user_id'=>Auth::id(),
        ];

        if($request->hasFile("payslipImage")){

            $fileName = uniqid() . $request->file("payslipImage")->getClientOriginalName();
            $request->file("payslipImage")->move(public_path(). "/payslipImage/", $fileName);
            $paymentHistoryData['payslip_image'] = $fileName;
        }

        PaymentHistory::create($paymentHistoryData);


        // OrderItem::insert($orderData);
  

        foreach($orderData as $item){

           Order::create([

            'product_id'=>$item['product_id'],
              'user_id'=>$item['user_id'],
               'order_code'=>$item['order_code'],
            'totalAmt'=>$item['totalAmt'],
              'status'=>$item['status'],
            'count'=>$item['count'],
          
           
           ]);

             OrderItem::create([
    'order_id'   => $item['order_id'],
    'product_id' => $item['product_id'],
    'order_code' => $item['order_code'],
    'totalAmt'   => $item['totalAmt'],
]);




           Cart::where('user_id', $item['user_id'])->where('product_id', $item['product_id'])->delete();
        }

         Alert::success('Thanks for your order', 'Order is created successfully!');

         return to_route('orderList');

          
    }

    public function orderList(){

   $orderList= OrderItem::where('order_id','user_id', Auth::user()->id)
            ->groupBy('order_code')
            ->orderBy('created_at', 'desc')
            ->get();

    return view('customer.orderList', compact('orderList'));


    }

}