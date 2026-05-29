<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;  
use App\Models\Order;

class Ordercontroller extends Controller
{
   public function store(Request $request)
   {
       $request->validate([
         'customer_name'=>'required',
         'amount'=>'required|numeric'
       ]);

       $order=Order::create([
             'customer_name'=>$request->customer_name,
             'amount'=>$request->amount,
             'status'=>'pending',

       ]);

       try{
            $response=Http::post('https://jsonplaceholder.typicode.com/posts',
                    ['order_id'=> $order->id,
                    'amount'=>$order->amount
                    ]
            );

            if($response->successful())
                {
                    $order->update([
                        'status'=>"paid",
                        'payment_id'=>$response->json()['id']
                    ]);
                }
                 else 
                    {
                        $order->update([
                            
                            "status"=>"failed",

                        ]);
                    }
       }
       catch(\Exception $e)
       {

           $order->update([
             "status"=>"failed",
           ]);
           return response()->json([
            "status"=>"payment failed"
           ]);
       }
       return response()->json($order);
   }


  public function index()
{      

       // 1. Get all orders from database, newest first
    $orders = Order::orderBy('created_at', 'desc')->get();

    // 2. Return view with orders data
    return view('index', compact('orders'));
}
}
