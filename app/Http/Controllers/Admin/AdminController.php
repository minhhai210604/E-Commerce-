<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use App\Http\Requests\UpdateProfileRequest;


class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $data=User::all();
        return view('admin.user.user-management',compact('data'));
    }
    public function showEditUser($id){
        $countries=Country::all();
        $data=User::where('id',$id)->first();
        return view('admin.user.edit-user',compact('data','countries'));
    }
    public function editUser(Request $request, $id){
        $user=User::findOrFail($id);
        $data=$request->all();
        $data['id_country']=$request->id_country;
        $file=$request->avatar;
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        if($user->update($data)){
            if(!empty($file)){
                $file->move(public_path('update/user/avatar'), $file->getClientOriginalName());
            }
            return redirect()->back()->with('success',__('update profile success'));
        }else{
            return redirect()->back()->withErrors('update profile error');
        }
    }
    public function delete($id){
        $data=User::where('id',$id)->delete();
        return redirect('admin/user-management')->with('success','Xóa thành công');
    }   
}
