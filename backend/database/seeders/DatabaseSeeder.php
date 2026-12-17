<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\User;use App\Models\Category;use App\Models\Product;use App\Models\OrderItem;
class DatabaseSeeder extends Seeder
{
    public function run():void
    {
        User::factory()->count(5)->create();
        Category::factory()->count(4)->create();
        Product::factory()->count(12)->create();
        User::all()->each(function($user){$order=$user->orders()->create(['status'=>'completed']);Product::inRandomOrder()->take(2)->get()->each(fn($product)=>OrderItem::create(['order_id'=>$order->id,'product_id'=>$product->id,'quantity'=>1,'unit_price'=>$product->price]));});
    }
}
