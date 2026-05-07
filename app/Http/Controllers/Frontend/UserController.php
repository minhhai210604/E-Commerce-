<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use Mail;
use App\Mail\MailNotify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Requests\AddUserRequest;
use App\Http\Requests\UpdateProfileRequest;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries=Country::all();
        return view('frontend.member.register',compact('countries'));
    }
    public function insert(AddUserRequest $request){
        $data=$request->all();
        $data['level']=1;
        if(User::create($data)){
            return redirect()->back()->with('Thanh cong','Dang ki thanh cong');
        }else{
            return redirect()->back()->with('That bai','Dang ki that bai');
        }
    }

    public function showForgetPass(){
        return view('frontend.member.forget-password');
    }
    public function forgetPass(Request $request){
        $request->validate([
            'email'=>'required|email|exists:users,email'
        ]);
        $data=User::where('email',$request->email)->first();
        $user_id=$data->id;
        if($data){
            $link=url('/frontend/reset-password?id='.$user_id.'&email='.$request->email);
            $data=[
                'subject'=>'Reset password',
                'link'=>$link
            ];
            Mail::to($request->email)->send(new MailNotify($data,'email.forget-pass'));
        }
        return back()->with('success','da gui email reset password');
    }
    public function showResetForm(Request $request){
        $token=$request->token;
        $email=$request->email;
        return view('frontend.member.reset-password',compact('token','email'));
    }
    public function resetPassword(Request $request){
        $check=DB::table('password_reset_tokens')
        ->where('email',$request->email)
        ->where('token',$request->token)
        ->first();

        if(!$check){
            return back()->withErrors(['email'=>'email ko hop le']);
        }
        User::where('email',$request->email)
        ->update([
            'password'=>bcrypt($request->password)
        ]);

        DB::table('password_reset_tokens')
        ->where('email',$request->email)
        ->delete();
        return redirect('/login')->with('success','Doi mat khau thanh cong');
    }
}




// public function showForgetPass(){
//         return view('frontend.member.forget-password');
//     }
//     public function forgetPass(Request $request){
//         $request->validate([
//             'email'=>'required|email|exists:users,email'
//         ]);

//         $token = Str::random(64);
//         DB::table('password_reset_tokens')->updateOrInsert(
//             ['email'=>$request->email],
//             ['token'=>$token,'created_at'=>now()]
//         );

//         $link=url('/frontend/reset-password?token='.$token.'&email='.$request->email);
//         $data=[
//             'subject'=>'Reset password',
//             'link'=>$link
//         ];
//         Mail::to($request->email)->send(new MailNotify($data,'email.forget-pass'));
//         return back()->with('success','da gui email reset password');
//     }
//     public function showResetForm(Request $request){
//         $token=$request->token;
//         $email=$request->email;
//         return view('frontend.member.reset-password',compact('token','email'));
//     }
//     public function resetPassword(Request $request){
//         $check=DB::table('password_reset_tokens')
//         ->where('email',$request->email)
//         ->where('token',$request->token)
//         ->first();

//         if(!$check){
//             return back()->withErrors(['email'=>'email ko hop le']);
//         }
//         User::where('email',$request->email)
//         ->update([
//             'password'=>bcrypt($request->password)
//         ]);
        
//         DB::table('password_reset_tokens')
//         ->where('email',$request->email)
//         ->delete();
//         return redirect('/login')->with('success','Doi mat khau thanh cong');
//     }