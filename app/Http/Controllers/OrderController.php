<?php

namespace App\Http\Controllers;
use App\Models\customer;
use App\Models\order;
use App\Models\user;
use App\Models\table;
use App\Models\atcitem;
use App\Models\order_item;
use App\Models\coupon;


use Illuminate\Http\Request;


class OrderController extends Controller
{
    public function insertData(Request $req){
        $order = new order();
        $order->customer_id= $req->o_customer_id;
        $order->user_id= $req->o_user_id;
        $order->table_id= $req->o_table_id;
        $order->order_type= $req->o_order_type;
        $order->status = $req->o_status;
        $order->total_amount= $req->o_total_amount;
        $order->paid_amount = $req->o_paid_amount;
        $order->change_amount = $req->o_change_amount;
        $order->coupon_code = $request->coupon_code ?? null;
        $order->discount = $request->discount ?? 0;
        $order->payment_method = $req->o_payment_method;
        $order->order_time = $req->o_order_time;
        $order->delivery_time= $req->o_delivery_time;
        $order->save();


        return redirect()->back()->with('done','Data Inserted Successfully');
}

    public function create()
{
    $customers=customer::all();
    $users= user::all();
    $tables = table::all();

    return view('insert_orders', compact('customers', 'users','tables'));
}

    public function fetchData() {
    $fetch = order::with(['customer', 'user','table'])->get();  
    return view('orders_list', compact("fetch")); 
}

    public function deleteData($orderid){ 
        $delete=order::find($orderid); 
        $delete->delete(); 
        return redirect()->route('orders'); 
    }


    public function editData($orderid1,Request $req){  
        $fetch=order::find($orderid1); 
        $customers = customer::all();
        $users = user::all();
        $tables= table::all();
        return view('update_orders_list',compact("fetch","customers","users","tables")); 
    }


    public function updateData($orderid1,Request $req){
        $order =order::find($orderid1);
 
       
        $order->customer_id= $req->ou_customer_id;
        $order->user_id= $req->ou_user_id;
        $order->table_id= $req->ou_table_id;
        $order->order_type= $req->ou_order_type;
        $order->status = $req->ou_status;
        $order->total_amount= $req->ou_total_amount;
        $order->paid_amount = $req->ou_paid_amount;
        $order->change_amount = $req->ou_change_amount;
        $order->coupon_code = $request->u_coupon_code ?? null;
        $order->discount = $request->u_discount ?? 0;
        $order->payment_method = $req->ou_payment_method;
        $order->order_time = $req->ou_order_time;
        $order->delivery_time= $req->ou_delivery_time;
        $order->update();

    $fetch = order::with(['customer', 'user','table'])->get();  
    return view('orders_list', compact("fetch"));    
}



//When a user click on "checkout" a dialog box will open, once the user fill all the information in that dialog box and click "submit", this controller will run(which insert the data on "order","customer" and "order_item" at the same time)
       public function cartinsertData(Request $req){
    //When a user click on checkbox, a dialog is opening but I want that in that dialog "name" and "email" should be pick from "users"table and it should be editable. To do that, I will add this line:
        $user = auth()->user();
        
        $customer = new customer();  
        $customer->name=$req->c_name;  
        $customer->email=$req->c_email; 
        $customer->phone=$req->c_phone; 
        $customer->address=$req->c_address; 
        $customer->save();


    $order = new order();
    $order->customer_id = $customer->id;
    $order->user_id = auth()->id();
    $order->table_id = "null";
    $order->order_type = 'online';
    $order->status = 'pending';
    $order->total_amount = $req->total_amount;   
    $order->paid_amount = 0;
    $order->change_amount = 0;
    $order->coupon_code = $req->coupon_code ?? null;
    $order->discount = $req->discount ?? 0;
    $order->payment_method = $req->payment_method;
    $order->order_time = now();
    $order->delivery_time = now();
    $order->save();


    //I use this code  so that when the order is placed, used_count(in coupon tbale) automatically increments for that coupon
       if ($order->coupon_code) {
        $coupon = coupon::where('code', $order->coupon_code)->first();
        if ($coupon) {
            $coupon->increment('used_count');
        }
    }
    



    $cartItems = atcitem::where('User_Id', auth()->id())->get();

    foreach ($cartItems as $cart) {
        order_item::create([
            'order_id'   => $order->id,
            'menu_item_id' => $cart->menu_item_id,
            'quantity'   => $cart->Quantity,
            'price'      => $cart->Price,  
        ]);
    }

    // It will use to clear cart after placing order
    atcitem::where('User_Id', auth()->id())->delete();


    return redirect()->route('order_confirmation', $order->id);

    }


    


    public function confirmation($orderId)
{
    // It will fetch order with related customer
    $order = order::with('customer')->findOrFail($orderId);
    return view('order_confirmation', compact('order'));
}


//This is for 'order_history' of a log-in user:
public function myOrders()
{
    $orders = order::where('user_id', auth()->id())->with('order_items.menu_item') ->orderBy('created_at', 'desc')->get();
    return view('orders_history', compact('orders'));
}

}
