<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;use Illuminate\Http\Resources\Json\JsonResource;
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array { return ['id'=>$this->id,'status'=>$this->status,'customer'=>$this->user?->name,'total'=>(float)$this->items->sum(fn($item)=>$item->unit_price*$item->quantity),'items'=>$this->items->map(fn($item)=>['product'=>$item->product?->name,'price'=>(float)$item->unit_price,'quantity'=>$item->quantity])]; }
}
