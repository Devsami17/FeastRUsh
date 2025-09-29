<?php

namespace App\Http\Controllers;
use App\Models\order_item;
use App\Models\menu_item;
use App\Models\order;

use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function insertData(Request $req){
        $order_item = new order_item();
        $order_item->order_id=$req->o_order_id;   
        $order_item->menu_item_id=$req->o_menu_item_id;  
        $order_item->quantity=$req->o_quantity;
        $order_item->price=$req->o_price; 
        $order_item->save();

        return redirect()->back()->with('done','Data Inserted Successfully');
}



    public function create()
{
    $menu_items = menu_item::all();     
    $orders = order::all(); 

    return view('insert_order_items', compact('menu_items', 'orders'));
}

    public function fetchData() {
    $fetch = order_item::with(['order', 'menu_item'])->get();  
    return view('order_items_list', compact("fetch")); 
}



    public function deleteData($orderitemid){ 
        $delete=order_item::find($orderitemid); 
        $delete->delete(); 
        return redirect()->route('orderitems'); 
    }

    public function editData($orderitemid1,Request $req){  
        $fetch=order_item::find($orderitemid1); 
        $orders = order::all();
        $menu_items = menu_item::all();
        return view('update_order_items_list',compact("fetch","orders","menu_items")); 
    }


    public function updateData($orderitemid1,Request $req){
        $order_item =order_item::find($orderitemid1);
        $order_item->order_id=$req->ou_order_id; 
        $order_item->menu_item_id=$req->ou_menu_item_id;  
        $order_item->quantity=$req->ou_quantity; 
        $order_item->price=$req->ou_price; 
        $order_item->update();




    $fetch = order_item::with(['order', 'menu_item'])->get();  
    return view('order_items_list', compact("fetch"));       
}

        

}
