<?php

namespace App\Http\Controllers;
use App\Models\ingredient;

use Illuminate\Http\Request;

class IngredientsController extends Controller
{
       public function insertData(Request $req){
        $ingredient = new ingredient();  
        $ingredient->name=$req->i_name;  
        $ingredient->unit=$req->i_unit; 
        $ingredient->stock_quantity=$req->i_stockquantity; 
        $ingredient->save();

        return redirect()->back()->with('done','Data Inserted Successfully');
    }
    public function create()
{
    return view('insert_ingredients');
}

     public function fetchData(){
        $fetch= ingredient::all(); 
        return view('ingredients_list',compact("fetch"));   
     }

        public function deleteData($ingredientid){ 
        $delete=ingredient::find($ingredientid); 
        $delete->delete(); 
        return redirect()->route('ingredients'); 
    }
        public function editData($ingredientid1,Request $req){ 
        $fetch=ingredient::find($ingredientid1); 
        return view('update_ingredients',compact("fetch")); 
    }

           public function updateData($ingredientid1,Request $req){ 
        $ingredient = ingredient::find($ingredientid1);
        $ingredient->name=$req->iu_name;
        $ingredient->unit=$req->iu_unit;
        $ingredient->stock_quantity=$req->iu_stockquantity;    
        $ingredient->update();

        $fetch= ingredient::all(); 
        return view('ingredients_list',compact("fetch")); 

    }

}
