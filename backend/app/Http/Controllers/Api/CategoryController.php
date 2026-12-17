<?php
namespace App\Http\Controllers\Api;use App\Http\Controllers\Controller;use App\Models\Category;use Illuminate\Http\Request;use Illuminate\Support\Facades\Storage;
class CategoryController extends Controller
{
 public function index(){return Category::withCount('products')->orderBy('name')->paginate(10);}
 public function show(Category $category){return $category->load('products');}
 public function store(Request $r){$data=$r->validate(['name'=>'required|string|max:120','description'=>'nullable|string','image'=>'nullable|image|max:2048']);if($r->hasFile('image'))$data['image']=$r->file('image')->store('categories','public');return response()->json(Category::create($data),201);}
 public function update(Request $r,Category $category){$data=$r->validate(['name'=>'sometimes|required|string|max:120','description'=>'nullable|string','image'=>'nullable|image|max:2048']);if($r->hasFile('image')){if($category->image)Storage::disk('public')->delete($category->image);$data['image']=$r->file('image')->store('categories','public');}$category->update($data);return $category;}
 public function destroy(Category $category){if($category->image)Storage::disk('public')->delete($category->image);$category->delete();return response()->json(['message'=>'Category deleted']);}
}
