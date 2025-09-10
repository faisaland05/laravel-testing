<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use App\Models\Psu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingController extends Controller
{
    public function index(Request $request){

        $sql = Listing::query()
        ->when($request->srcText, function ($q, $srcText) {
            $q->where(function ($query) use ($srcText) {
                $query->where('psu_number', 'like', '%'.$srcText.'%')
                    ->orWhere('division_name', 'like', '%'.$srcText.'%')
                    ->orWhere('division_code', 'like', '%'.$srcText.'%');
            });
        });
        $records = $sql->latest('id')->paginate(2);
        $search = $request;
        // return view('admin.psu.index', compact('records', 'search'));
        // dd($records);
        return view('listing.index', compact('records'));
    }

    public function create(){
        return view('listing.create');
    }

    public function store(ListingRequest $request)
    {
        $storeData = $request->validated();
        if($request->hh_elderly_name){
            $storeData['hh_elderly_name'] = json_encode(array_values($request->hh_elderly_name));
        }
        if($request->hh_elderly_age){
            $storeData['hh_elderly_age'] = json_encode(array_values($request->hh_elderly_age));
        }


        $storeData['created_by'] = Auth::user()->id;
        $isInsert = Listing::create($storeData);
        

        if ($isInsert) {
            session()->flash('successMessage', 'User created successfully!');
        } else {
            session()->flash('errorMessage', 'User creating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function edit($id)
    {
        $data = Listing::findOrFail($id);
        $adminUser = Listing::where('role','>',1)->get();
        return view('admin.user.edit', compact('data','adminUser'));
    }

    public function update(ListingRequest $request, $id)
    {
        $data = Listing::findOrFail($id);
        $storeData = $request->validated();
        if($request->hh_elderly_name){
            $storeData['hh_elderly_name'] = json_encode(array_values($request->hh_elderly_name));
        }

        if($request->hh_elderly_age){
            $storeData['hh_elderly_age'] = json_encode(array_values($request->hh_elderly_age));
        }


        $storeData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($storeData);

        if ($isUpdated) {
            session()->flash('successMessage', 'User updated successfully!');
        } else {
            session()->flash('errorMessage', 'User updating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function destroy($id)
    {
        $data = Listing::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            // Storage::delete('users/'.$data->avatar);
            session()->flash('successMessage', 'Data delete successfully!');
        } else {
            session()->flash('errorMessage', 'Data deleting failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function ajax_psu(Request $request)
    {
        if ($request->psuNumber) {
            $listing = Psu::query()->where(['is_active' => true])->where(['psu_number' => $request->psuNumber])->first();
            
            if ($listing) {
                return response()->json($listing);
            }
            return response()->json(['error'=>'No data match!']);
        }
    }

}
