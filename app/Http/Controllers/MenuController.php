<?php

namespace App\Http\Controllers;

use App\Models\menu_item;
use App\Models\category;
use App\Models\atcitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
       public function insertData(Request $req){ 
        $item = new menu_item();  
        $item->name=$req->i_name;  
        $item->description=$req->i_description; 
        $item->price=$req->i_price; 
        $item->category_id=$req->i_category_id; 

        if($req->hasFile('i_image')){ 
            $file= $req->file('i_image'); 
            $ext=$file->getClientOriginalExtension();
            $fileExtension= rand() . '.' . $ext; 
            $file->move(public_path('Menu_Item_Images'), $fileExtension);
            $item->image=$fileExtension;  
        }

        $item->save();
        return redirect()->back()->with('done','Data Inserted Successfully');
    }

//This is for fetching "category" data in while inserting "menu_items"
        public function create()
    {
        $categories = Category::all(); 
        return view('insert_menu_items', compact('categories'));
    }




       public function fetchData(){
        $fetch= menu_item::with('category')->get();  
        return view('menu_items_list',compact("fetch")); 
    }

//This code is used for fetching both categories and menu_items in home page
   public function pfetchData(){
        $fetch= menu_item::all();  
        $categories= category::all();
        return view('home',compact("fetch","categories")); 
    }


       public function deleteData($itemid){ 
        $delete=menu_item::find($itemid); 
        $delete->delete(); 
        return redirect()->route('menu_items'); 
    }

        public function editData($itemid1,Request $req){  
        $fetch=menu_item::find($itemid1); 
        $categories = Category::all();
        return view('update_menu_items_list',compact("fetch","categories")); 
    }
           public function updateData($itemid1,Request $req){ 
        $item = menu_item::find($itemid1);
        $item->name=$req->iu_name;  
        $item->description=$req->iu_description; 
        $item->price=$req->iu_price; 
        $item->category_id=$req->iu_category_id; 

        if($req->hasFile('iu_image')){ 
            $file= $req->file('iu_image'); 
            $ext=$file->getClientOriginalExtension();
            $fileExtension= rand() . '.' . $ext; 
            $file->move(public_path('Menu_Item_Images'), $fileExtension);
            $item->image=$fileExtension;  
        }

        $item->update();

        $fetch= menu_item::with('category')->get();  
        return view('menu_items_list',compact("fetch")); 
        
    }

    public function addtocartinsert(Request $req){
            $menuItemId = $req->post('product_id');
            $name=$req->post('product_name');
            $price=$req->post('product_price');
            $image=$req->post('product_image');
            $quantity=$req->post('product_quantity');
            $total=$req->post('total');

            $data=new atcitem(); 
            $data->menu_item_id = $menuItemId;
            $data->Name=$name;  
            $data->Price=$price; 
            $data->Image=$image; 
            $data->Quantity=$quantity;  
            $data->Total=$total; 
            $data->User_Id= Auth::User()->id ; 

            $data->save();

}


public function addtocartfetch(){
    if(!Auth::check()){
        return redirect()->route('login'); // make sure user is logged in
    }
    //When a user click on checkbox, a dialog is opening but I want that in that dialog "name" and "email" should be pick from "users"table and it should be editable. To do that, I will add this line: .And then I wrtie "user" in bracket in line 122, then I also add a line in "cartinsertdata" in OrderController and then add " value="{{ $user->name ?? '' }}" " in bucket page
 $user = Auth::user(); 
    $userId = Auth::id();
    $fetch = atcitem::where('User_Id', $userId)->get();

    $cartTotal = $fetch->sum(function($product){ 
        return $product->Price * $product->Quantity; 
    });

    return view('bucket', compact('fetch', 'cartTotal','user'));//Then 
}


   public function deleteaddtocart($productid){ 
        $delete=atcitem::find($productid);  
        $delete->delete(); 
        return redirect()->route('bucket');  
    }

        
        public function addtocartupdate(Request $request)
        {
            $product = atcitem::find($request->id);
        
            if ($product) {
                $product->Quantity = $request->Quantity;
                $product->Total = $request->Total;
                $product->save();
        
                return response()->json(['message' => 'Cart updated successfully!'], 200);
            }
        
            return response()->json(['message' => 'Product not found!'], 404);
        }    


}
