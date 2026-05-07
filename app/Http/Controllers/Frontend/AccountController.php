<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\AddProductRequest;


class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::all();
        $user = Auth::user();
        return view('frontend.member.account', compact('user','countries'))
        ->with('hideMenuLeft', true);
    }

    public function update(UpdateProfileRequest $request){
        $userID=Auth::id();
        $user=User::findOrFail($userID);
        $data=$request->all();
        $data['id_country']=$request->id_country;
        $file=$request->avatar;
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        if(!empty($request->password)){
            $data['password']=bcrypt($data['password']);
        }else{
            $data['password']=$user->password;
        }
        if($user->update($data)){
            if(!empty($file)){
                $file->move(public_path('upload/user/avatar'), $file->getClientOriginalName());
            }
            return redirect()->back()->with('Success','Update profile success');
        }else{
            return redirect()->back()->withError('update profile error');
        }
    }

    public function viewMyProduct(){
        $data=Product::all();
        return view('frontend.member.myproduct',compact('data'))->with('hideMenuLeft', true);
    }

    public function viewAddProduct(){
        $categories=Category::all();
        $brand=Brand::all();

        return view('frontend.member.add-product',compact('categories','brand'))->with('hideMenuLeft', true);;
    }

    public function addProduct(AddProductRequest $request){
        $data=[];
        if($request->hasfile('images')){
            foreach($request->file('images') as $xx){
                $image=Image::read($xx);

                $name=$xx->getClientOriginalName();
                $name_2="hinh80_".$xx->getClientOriginalName();
                $name_3="hinh300_".$xx->getClientOriginalName();

                $path=public_path('upload/product/'.$name);
                $path2=public_path('upload/product/'.$name_2);
                $path3=public_path('upload/product/'.$name_3);

                $image->save($path);
                $image->resize(85,84)->save($path2);
                $image->resize(329,380)->save($path3);

                $data[]=$name;
            }   
        }
            $product=new Product();
            $product->name = $request->name;
            $product->price = $request->price;
            $product->category_id = $request->category_id;
            $product->brand_id = $request->brand_id;
            $product->id_user = auth()->id();
            $product->detail = $request->detail;
            $product->is_sale = $request->is_sale;
            $product->company_profile=$request->company_profile;
            $product->sale_price = $request->sale == 1 ? $request->sale_price : 0;
            $product->images = json_encode($data);
            $product->save();
            return back()->with('success','them anh thanh cong');
    }
    public function editProduct($id){
        $data=Product::where('id',$id)->first();
        $categories=Category::all();
        $brand=Brand::all();
        return view('frontend.member.edit-product',compact('data','categories','brand'))->with('hideMenuLeft',true);
    }

    public function updateProduct(AddProductRequest $request,$id){
        $product = Product::findOrFail($id);

        $oldImage=json_decode($product->images,true);
        $deleteImage=$request->hinhxoa;

        if(!empty($deleteImage)){
            foreach($oldImage as $key => $img){
                if(in_array($img,$deleteImage)){
                    unlink('upload/product/'.$img);
                    unlink('upload/product/hinh80_'.$img);
                    unlink('upload/product/hinh300_'.$img);
                    unset($oldImage[$key]);
                }
            }
        }
        $oldImage=array_values($oldImage);

        $newImage=[];
        if($request->hasfile('images')){
            foreach($request->file('images') as $xx){
                $image=Image::read($xx);

                $name=$xx->getClientOriginalName();
                $name_2="hinh80_".$xx->getClientOriginalName();
                $name_3="hinh300_".$xx->getClientOriginalName();

                $path=public_path('upload/product/'.$name);
                $path_1=public_path('upload/product/'.$name_2);
                $path_2=public_path('upload/product/'.$name_3);

                $image->save($path);
                $image->resize(85,84)->save($path_1);
                $image->resize(329,380)->save($path_2);

                $newImage[]=$name;
            }
        }

        $allImage=array_merge($oldImage,$newImage);
        if(count($allImage) > 3){
            return back()->with('error','anh vuot qua gioi han');
        }

        $product->name=$request->name;
        $product->price=$request->price;
        $product->category_id=$request->category_id;
        $product->brand_id=$request->brand_id;
        $product->id_user = auth()->id();
        $product->is_sale=$request->is_sale;
        $product->sale_price=$request->is_sale===1 ? $request->sale_price : 0;
        $product->company_profile=$request->company_profile;
        $product->detail=$request->detail;
        $product->images=json_encode($allImage);
        $product->save();
        return back()->with('success','them anh thanh cong');
    }

    public function delete($id){
        $data=Product::where('id',$id)->delete();
        return redirect('frontend/account/my-product')->with('success','Xóa thành công');
    }

}
