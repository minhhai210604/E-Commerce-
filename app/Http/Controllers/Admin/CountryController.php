<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Http\Requests\AddCountryRequest;

class CountryController extends Controller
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
        $data=Country::all();
        return view('admin.user.country',compact('data'));
    }
    public function add(){
        return view('admin.user.add-country');
    }
    public function insert(AddCountryRequest $request){
        $data=$request->all();
        if(Country::create($data)){
            return redirect('admin/country')->with('success', 'Them country thanh cong');;
        }else{
            return redirect()->back()->with('Them khong thanh cong');
        }
    }
    public function delete($id){
        $data=Country::where('id',$id)->delete();
        return redirect('admin/country');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
