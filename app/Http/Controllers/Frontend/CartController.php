<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Mail\MailNotify;
use App\Models\History;
use App\Http\Requests\AddUserRequest;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart=session()->get('cart',[]);
        // dd($cart);
        return view('frontend.member.cart',compact('cart'))->with('hideMenuLeft',true);
    }

    public function showCheckout(){
        $countries=Country::all();
        $cart=session()->get('cart',[]);
        $sumAll=0;
        foreach($cart as $item){
            $sumAll+=$item['qty'] * $item['price'];
        }
        $ecoTax=2;
        $sumTotal=$sumAll + $ecoTax;
        return view('frontend.member.checkout',compact('cart','sumAll','ecoTax','sumTotal','countries'))->with('hideMenuLeft',true);
    }

    public function updateCart(Request $request){
        $id=$request->id;
        $action=$request->action;
        $cart=session()->get('cart',[]);
        // dd($id,$cart);

        if(isset($cart[$id])){
            if($action=="plus"){
                $cart[$id]->qty +=1;
            }
            if($action=="minus"){
                if($cart[$id]->qty>1){
                    $cart[$id]->qty --;
                }
            }
            if($action=="delete"){
                unset($cart[$id]);
            }
        }

        session()->put('cart',$cart);

        $qty=$cart[$id]->qty ?? 0;
        $price=$cart[$id]->price ??0;
        $total=$qty * $price;
        $sumAll=0;
        $ecoTax=2;

        foreach($cart as $item){
            $sumAll+=$item->price * $item->qty;
        }

        return response()->json([
            "status"=>true,
            "qty"=>$qty,
            "total"=>$total,
            "sumAll"=>$sumAll,
            "sumTotal"=>$sumAll + $ecoTax
        ]);
    }

    public function order(AddUserRequest $request){
        if(!Auth::check()){
            $data=$request->all();
            $data['level']=0;
            $user=User::create($data);
            if($user){
                Auth::login($user);
            }else{
                return redirect()->back()->with('That bai','Dang ki that bai');
            }
        }
        
        $user=Auth::user();
        $cart=session()->get('cart',[]);
        $sumAll=0;
        $ecoTax=2;
        foreach($cart as $item){
            $sumAll+=$item['price'] * $item['qty'];
        }
        $sumTotal=$sumAll + $ecoTax;

        $userOrder=History::create([
            'email'=>$user->email,
            'name'=>$user->name,
            'phone'=>$user->phone,
            'id_user'=>$user->id,
            'price'=>$sumTotal
        ]);

        if($userOrder){
            $data=[
                'subject'=>'xac nhan don hang',
                'name'=>$user->name,
                'cart'=>$cart,
                'sumAll'=>$sumAll,
                'ecoTax'=>$ecoTax,
                'sumTotal'=>$sumTotal
            ];
            Mail::to('lebin537@gmail.com')->send(new MailNotify($data,'email.index'));
            return response()->json([
                'message'=>'dat hang thanh cong va gui email'
            ]);
        }
        if($userOrder){
            return response()->json($userOrder);
        }else{
            return response()->json(['message'=>'dat hang that bai'], 500);
        }
    }
}
