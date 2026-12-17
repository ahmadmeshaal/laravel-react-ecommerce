<?php
namespace App\Http\Controllers\Api;use App\Http\Controllers\Controller;use App\Http\Resources\OrderResource;use App\Models\Order;use App\Models\Product;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;
class OrderController extends Controller
{
 public function index(){return OrderResource::collection(Order::with(['user','items.product'])->latest()->paginate(10));}
 public function show(Order $order){return new OrderResource($order->load(['user','items.product']));}
 public function store(Request $r){$data=$r->validate(['user_id'=>'nullable|exists:users,id','items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id','items.*.quantity'=>'required|integer|min:1']);$order=DB::transaction(function()use($data){$order=Order::create(['user_id'=>$data['user_id']??null,'status'=>'pending']);foreach($data['items'] as $item){$product=Product::findOrFail($item['product_id']);$order->items()->create(['product_id'=>$product->id,'quantity'=>$item['quantity'],'unit_price'=>$product->price]);}return $order;});return (new OrderResource($order->load(['user','items.product'])))->response()->setStatusCode(201);}
 public function update(Request $r,Order $order){$data=$r->validate(['status'=>'required|in:pending,processing,completed,cancelled']);$order->update($data);return new OrderResource($order->load(['user','items.product']));}
 public function destroy(Order $order){$order->delete();return response()->json(['message'=>'Order deleted']);}
}
