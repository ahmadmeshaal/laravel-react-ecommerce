<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;use App\Models\User;use Illuminate\Http\Request;use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index(){return User::select('id','name','email','created_at')->latest()->paginate(10);}
    public function show(User $user){return $user->only(['id','name','email','created_at']);}
    public function store(Request $r){$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|unique:users,email','password'=>'required|string|min:8']);$data['password']=Hash::make($data['password']);$user=User::create($data);return response()->json($user->only(['id','name','email']),201);}
    public function update(Request $r,User $user){$data=$r->validate(['name'=>'sometimes|required|string|max:100','email'=>'sometimes|required|email|unique:users,email,'.$user->id,'password'=>'nullable|string|min:8']);if(!empty($data['password']))$data['password']=Hash::make($data['password']);else unset($data['password']);$user->update($data);return $user->only(['id','name','email']);}
    public function destroy(User $user){$user->delete();return response()->json(['message'=>'User deleted']);}
}
