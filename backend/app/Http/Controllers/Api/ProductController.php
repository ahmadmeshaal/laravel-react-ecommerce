<?php
namespace App\Http\Controllers\Api;use App\Http\Controllers\Controller;use App\Http\Resources\ProductResource;use App\Models\Product;use Illuminate\Http\Request;use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
 public function index(){return ProductResource::collection(Product::with('category')->latest()->paginate(10));}
 public function show(Product $product){return new ProductResource($product->load('category'));}
 public function store(Request $r){$data=$r->validate(['category_id'=>'nullable|exists:categories,id','name'=>'required|string|max:150','description'=>'nullable|string','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','image'=>'nullable|image|max:2048']);if($r->hasFile('image'))$data['image']=$r->file('image')->store('products','public');$product=Product::create($data);return (new ProductResource($product->load('category')))->response()->setStatusCode(201);}
 public function update(Request $r,Product $product){$data=$r->validate(['category_id'=>'nullable|exists:categories,id','name'=>'sometimes|required|string|max:150','description'=>'nullable|string','price'=>'sometimes|required|numeric|min:0','stock'=>'sometimes|required|integer|min:0','image'=>'nullable|image|max:2048']);if($r->hasFile('image')){if($product->image)Storage::disk('public')->delete($product->image);$data['image']=$r->file('image')->store('products','public');}$product->update($data);return new ProductResource($product->load('category'));}
 public function destroy(Product $product){if($product->image)Storage::disk('public')->delete($product->image);$product->delete();return response()->json(['message'=>'Product deleted']);}
}
