<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentHistory;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;


class AdminController extends Controller
{
    //
    //   public function adminHome(){

    //     return view('admin.home.list');
    // }

    public function dashboard(){

      $totalSales = PaymentHistory::select('payment_histories.totalAmt')
                                  ->get();

        
            $orderRequest = Order::whereIn('orders.status', [0,1])->count();

        $registeredUser = User::distinct('users.id')
                              ->where('users.role', 'user')
                              ->count();

        $pendingOrderRequest = Order::select('orders.status')
                                    ->where('orders.status', 0)
                                    ->count();


          $confirmedOrderRequest = Order::select('orders.status')
                                        ->where('orders.status', 1)
                                        ->count();

            $rejectOrderRequest = Order::select('orders.status')
                                        ->where('orders.status', 2)
                                        ->count();

        $totalAmount = 0;

        foreach($totalSales as $item){

          $totalAmount += $item->totalAmt;

        }


      

      return view('admin.dashboard.main', compact('totalAmount', 'orderRequest', 'registeredUser', 'pendingOrderRequest', 'confirmedOrderRequest', 'rejectOrderRequest'));
      
    }

    public function createAdminPage(){

      // dd('this is create admin page');
      return view('admin.account.NewAdmin');
      
    }

    public function createAdmin(Request $request){

         $this->checkAccountValidation($request);

         User::create([
          'name'=>$request->name,
          'email'=>$request->email,
          'password'=>Hash::make($request->password),
          'role'=>'admin',
          'created_at'=>Carbon::now(),
          'updated_at'=>Carbon::now()
         ]);

         Alert::success('Success Title', ' New Admin account is created successfully!');
         return back();

    }


    //check account validation
    private function checkAccountValidation(Request $request){

      $request->validate([
        'name'=>'required',
        'email'=>'required|unique:users,email',
        'password'=>'required|min:6|max:12',
        'confirmPassword'=>'required|same:password|min:6|max:12'

      ]);
    }

    public function adminList(){
      // dd('admin list');
      // (admin || superadmin) && searchKey

      $admin = User::select('id','name', 'nickname', 'email','address','phone','profile','created_at','updated_at','role','provider')
                 // (admin || superadmin) && searchKey
                  ->whereIn('role',['admin', 'superadmin'])
                  ->when(request('searchKey'), function($query){//searching

                    $query->whereAny(['name', 'email', 'phone', 'address', 'nickname', 'role', 'provider'], 'like','%'.request('searchKey').'%');
                  })
                  ->paginate(3)
                    ->withQueryString();

     
      return view('admin.account.adminList', compact('admin'));


    }

    public function deleteAdminAccount($id){

       User::where('id', $id)->delete();

         Alert::Success('Success Title', 'This admin account is deleted successfully.');

        return back();
    }

    public function userList(){
      // dd('user list');

        
      $user = User::select('id','name','email','phone', 'address', 'role', 'profile', 'created_at','updated_at','provider')
                  ->where('role','user')
                  ->when(request('searchKey'), function($query){
                    $query->whereAny(['name','email','address','phone','nickname','provider','role'], 'like', '%'.request('searchKey').'%');

                  })
                  ->paginate(2)
                  ->withQueryString();


      return view('admin.account.userList',compact('user'));
    }

    public function deleteUserAccount($id){

      User::where('id',$id)->delete();

      Alert::success('Success Title', 'This user account is deleted successfully!');

      return back();


    }

   
  

}
