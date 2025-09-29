<?php

namespace App\Http\Controllers;
use App\Models\table;

use Illuminate\Http\Request;

class TableController extends Controller
{
    public function insertData(Request $req){ 
        $table = new table();  
        $table->table_name=$req->t_name;
        $table->location=$req->t_location;   
        $table->status=$req->t_status; 
        $table->save();

        return redirect()->back()->with('done','Data Inserted Successfully');
    }

    public function create()
{
    return view('insert_tables');
}
           public function fetchData(){
        $fetch= table::all(); 
        return view('tables_list',compact("fetch"));   
     }

        public function deleteData($tableid){ 
        $delete=table::find($tableid); 
        $delete->delete(); 
        return redirect()->route('tables'); 
    }
        public function editData($tableid1,Request $req){ 
        $fetch=table::find($tableid1); 
        return view('update_tables',compact("fetch")); 
    }

           public function updateData($tableid1,Request $req){ 
        $table = table::find($tableid1);
        $table->table_number=$req->tu_name;
        $table->location=$req->tu_location;   
        $table->status=$req->tu_status;
        $table->update();

        $fetch= table::all(); 
        return view('tables_list',compact("fetch"));

    }
}
