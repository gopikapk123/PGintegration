<?php

namespace App\Http\Controllers;
use App\Models\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebhookController extends Controllerwqq
{
 public function handle(Request $request)
{
    $order=Order::find($request->order_id);
    if(!$order){
        return response()->json([
            "message"=>"there is no order",
        ]);
    }
    $order->update([
        'status'=>$request->status,
    ]);
   return response()->json([
       "message"=>"webhook proceed",
   ]);
}
}
