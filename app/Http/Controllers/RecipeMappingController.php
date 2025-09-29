<?php

namespace App\Http\Controllers;
use App\Models\recipe_mapping;
use App\Models\menu_item;
use App\Models\ingredient;

use Illuminate\Http\Request;

class RecipeMappingController extends Controller
{
        public function insertData(Request $req){
        $recipe = new recipe_mapping();  
        $recipe->menu_item_id=$req->r_menu_item_id;  
        $recipe->ingredient_id=$req->r_ingredient_id; 
        $recipe->quantity=$req->r_quantity; 
        $recipe->save();

        return redirect()->back()->with('done','Data Inserted Successfully');
}

public function create()
{
    $menu_items = menu_item::all();     
    $ingredients = ingredient::all(); 

    return view('insert_recipe_mappings', compact('menu_items', 'ingredients'));
}



    public function fetchData() {
    $fetch = recipe_mapping::with(['menu_item', 'ingredient'])->get();  
    return view('recipe_mappings_list', compact("fetch")); 
}


    public function deleteData($recipeid){ 
        $delete=recipe_mapping::find($recipeid); 
        $delete->delete(); 
        return redirect()->route('recipemappings'); 
    }

    public function editData($recipeid1,Request $req){  
        $fetch=recipe_mapping::find($recipeid1); 
        $menu_items = menu_item::all();
        $ingredients = ingredient::all();
        return view('update_recipe_mappings_list',compact("fetch","menu_items","ingredients")); 
    }


    public function updateData($recipeid1,Request $req){
        $recipe =recipe_mapping::find($recipeid1);  
        $recipe->menu_item_id=$req->ru_menu_item_id;  
        $recipe->ingredient_id=$req->ru_ingredient_id; 
        $recipe->quantity=$req->ru_quantity; 
        $recipe->update();

    $fetch = recipe_mapping::with(['menu_item', 'ingredient'])->get();  
    return view('recipe_mappings_list', compact("fetch"));       
}
   

}
 