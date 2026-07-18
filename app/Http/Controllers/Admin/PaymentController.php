<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;


class PaymentController extends Controller
{

 public function showCreatePaymentForm()
    {
        return view('admin.payment.paymentTesting'); // your form view
    }



public function createPayment(Request $request){

   $this->checkValidation($request);

        Payment::create([
            
            'account_number' => $request->accountNumber,
            'account_name' => $request->accountName,
            'account_type' => $request->accountType,
        ]);
        
         Alert::success('Success Title', 'Payment created successfully! ');

         
         return redirect()->back(); // redirect after submission
            


}


   private function checkValidation($request){

        $request->validate([

            'accountNumber'=>'required|min:2|max:50|unique:payments,account_number,'. $request->id,
            'accountName'=>'required|min:2|max:100',
            'accountType'=>'required|min:2|max:100'
        ],[
            'accountNumber.required' => 'This field is required!',
            'accountName.required'=> 'This field is required!',
            'accountType.required'=>  'This field is required!'
        ]);

        
    }


  


  


  }

