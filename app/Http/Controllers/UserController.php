<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\UserModel;
// EXCEL END

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $sql = UserModel::select('id','name','email','phone','nid','role','avatar','supervisor_id','is_active')
        ->when($request->srcText, function ($q, $srcText) {
            $q->where(function ($query) use ($srcText) {
                $query->where('name', 'like', '%'.$srcText.'%')
                    ->orWhere('email', 'like', '%'.$srcText.'%')
                    ->orWhere('phone', 'like', '%'.$srcText.'%');
            });
        })
        ->with(['supervisor:id,name']);
        $records = $sql->latest('id')->paginate(50);
        $search = $request;
        
        return view('user.index', compact('records', 'search'));
    }

    public function create()
    {
        $adminUser = UserModel::where('role','>',1)->get();
        return view('user.create', compact('adminUser'));
    }

    public function store(UserRequest $request)
    {
        $storeData = $request->validated();

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('users', $file, $filename);
            if ($isupoaded) {
                $storeData['avatar'] = $filename;
            }
        }
        
        $storeData['password'] = Hash::make($request->password);
        $storeData['created_by'] = Auth::user()->id;
        $isInsert = UserModel::create($storeData);

        if ($isInsert) {
            session()->flash('successMessage', 'User created successfully!');
        } else {
            session()->flash('errorMessage', 'User creating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function edit($id)
    {
        $data = UserModel::findOrFail($id);
        $adminUser = UserModel::where('role','>',1)->get();
        return view('user.edit', compact('data','adminUser'));
    }

    public function update(UserRequest $request, $id)
    {
        $data = UserModel::findOrFail($id);
        $storeData = $request->validated();

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('users', $file, $filename);
            
            if ($isupoaded) {
                if (Storage::exists('users/'.$data->avatar)) {
                    Storage::delete('users/'.$data->avatar);
                }
                $storeData['avatar'] = $filename;
            }
        }

        if ($request->password) {
            $storeData['password'] = Hash::make($request->password);
        } else {
            unset($storeData['password']);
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
        $data = UserModel::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            Storage::delete('users/'.$data->avatar);

            session()->flash('successMessage', 'User delete successfully!');
        } else {
            session()->flash('errorMessage', 'User deleting failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function isactive(Request $request)
    {
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = UserModel::findOrFail($id);
        $updateData['is_active'] = $status;
        $updateData['updated_by'] = Auth::user()->id;
        // dump($updateData);
        $isUpdated = $data->update($updateData);
        // dd($isUpdated );
        if ($isUpdated) {
            session()->flash('successMessage', 'Data updated successfully!');
        } else {
            session()->flash('errorMessage', 'Data update failed!');
        }

        return back();
    }
}
