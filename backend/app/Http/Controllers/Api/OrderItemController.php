<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;use App\Models\Order;use App\Models\OrderItem;use App\Models\Product;use Illuminate\Http\Request;
class OrderItemController extends Controller
{
    public function index(){return OrderItem::with(['order.user','product'])->paginate(10);}
    public function show(OrderItem $orderItem){return $orderItem->load(['order.user','product']);}
    public function store(Request $r){$data=$r->validate(['order_id'=>'required|exists:orders,id','product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1']);$data['unit_price']=Product::findOrFail($data['product_id'])->price;return response()->json(OrderItem::create($data)->load('product'),201);}
    public function update(Request $r,OrderItem $orderItem){$data=$r->validate(['product_id'=>'sometimes|required|exists:products,id','quantity'=>'sometimes|required|integer|min:1']);if(isset($data['product_id']))$data['unit_price']=Product::findOrFail($data['product_id'])->price;$orderItem->update($data);return $orderItem->load('product');}
    public function destroy(OrderItem $orderItem){$orderItem->delete();return response()->json(['message'=>'Item removed']);}
}
