<?php

namespace App\Http\Controllers;

use App\Models\favourite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FavouriteController extends Controller
{

    //If I uncomment this "toggle" function, then comment the "add" function; then on First click that item will be added to "user-favourites".
    // Then on second click on the same item , it will remove that item from the favourites
    //Note:When I comment this "toggle" function and write "add" function, I also comment one line in web.php and add the new line.Morever, I also add some lines in script tag(in home page)and comment some lines in that script tag with the word "ex" just after the lines. I also write "favourite.add" in place of "favourite.toggle" in "form action" in "user_favorites.blade.php" file
//         public function toggle($menuItemId)
//     {
//         if (!Auth::check()) {
//     return response()->json(['status' => 'unauthenticated'], 401);
// }

//         $favourite = favourite::where('user_id', Auth::id())
//                             ->where('menu_item_id', $menuItemId)
//                             ->first();

//         if ($favourite) {
//             $favourite->delete();
//             return response()->json(['status' => 'removed']);
//         } else {
//             favourite::create([
//                 'user_id' => Auth::id(),
//                 'menu_item_id' => $menuItemId
//             ]);
//             return response()->json(['status' => 'added']);
//         }
//     }
   public function add($menuItemId)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        // Check if already exists
        $exists = favourite::where('user_id', Auth::id())
                          ->where('menu_item_id', $menuItemId)
                          ->exists();

        if ($exists) {
            return response()->json(['status' => 'exists']);
        }

        // Otherwise create new favourite
        favourite::create([
            'user_id' => Auth::id(),
            'menu_item_id' => $menuItemId
        ]);

        return response()->json(['status' => 'added']);
    }


    public function index()
    {
        $items = Auth::user()->favourite()->with('menuItem')->get();
        return view('user_favourites', compact('items'));
    }
    public function remove($menuItemId)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $favourite = favourite::where('user_id', Auth::id())
                ->where('menu_item_id', $menuItemId)
                ->first();

    if ($favourite) {
        $favourite->delete();
    }

    return back()->with('success', 'Item removed from favourites.');
}

}
