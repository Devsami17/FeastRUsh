<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
       public function insertData(Request $req){ 
        $category = new category();  
        $category->name=$req->c_name;   
        $category->description=$req->c_description; 
        $category->save();

        return redirect()->back()->with('done','Data Inserted Successfully');
    }

public function create()
{
    return view('insert_categories');
}

       public function fetchData(){
        $fetch= category::all(); 
        return view('categories_list',compact("fetch"));   
     }

        public function deleteData($categoryid){ 
        $delete=category::find($categoryid); 
        $delete->delete(); 
        return redirect()->route('categories'); 
    }
        public function editData($categoryid1,Request $req){ 
        $fetch=category::find($categoryid1); 
        return view('update_categories',compact("fetch")); 
    }

           public function updateData($categoryid1,Request $req){ 
        $category = category::find($categoryid1);
        $category->name=$req->cu_name;   
        $category->description=$req->cu_description; 
        $category->update();

        $fetch= category::all(); 
        return view('categories_list',compact("fetch"));

    }

}
