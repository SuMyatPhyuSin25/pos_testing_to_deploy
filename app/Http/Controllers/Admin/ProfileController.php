<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    //change password
    public function changePasswordPage(){

        return view('admin.profile.changePassword');
    }

    public function editProfile(){

        return view('admin.profile.edit');
    }

    public function updateProfile(Request $request){
        $this->checkProfileValidation($request);

          $data = $this->getProfileData($request);
        // dd($request->all());

        //update Image

        if($request->hasFile('image')){

            //for not first user image upload

          if(Auth::user()->profile!==null){

            if(file_exists(public_path('/profile/' . Auth::user()->profile) )){

                unlink(public_path('/profile/'. Auth::user()->profile));
            }


        }
      
        //for first user image upload
        $fileName = uniqid() . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path(). '/profile/' , $fileName);
        $data['profile'] = $fileName;
        
    }else{

        $data['profile'] = Auth::user()->profile;
    }
    
    User::where('id', Auth::user()->id)->update($data);

    Alert::success('Success Title', 'Profile updated successfully.');

    return back();
       

    }

   
    private function getProfileData($request){

        return [
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address
        ];
    }
    public function changePassword(Request $request){

      
        $userPassword = Auth::user()->password;//the old database value

                            //plain text        hash value
        if(Hash::check($request->oldPassword, $userPassword)){//$userPassword is hash value from database.
        // dd('password is same!');
        $this->changePasswordValidation($request);

        User::where('id', Auth::user()->id )->update([

         'password'=>Hash::make($request->confirmPassword)//change into hash value 

        ]);

        Alert::success('Success Title', "Password is changed successfully!");

        return back();

        // Auth::logout();  to logout
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();

        // return redirect('/');
            
        }else{

            Alert::error('Process fail', "Old password does not match from record!");

            return back();
        }


    }

    private function changePasswordValidation( $request){

        $request->validate([
            'oldPassword'=>'required',
            'newPassword'=>'required|min:6|max:12',
            'confirmPassword'=>'required|min:6|max:12|same:newPassword'
        ]);

    }

     private function checkProfileValidation( $request){

        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email,'.Auth::user()->id,
            'phone'=>'required|min:6|max:12',
            'address'=>'max:200',
            'image'=>'file|mimes:jpg,jpeg,png,svg,avif'
        ]);

    }
}
