<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\IngredientsController;
use App\Http\Controllers\RecipeMappingController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\AdminController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});



Route::middleware(['auth', 'role:admin'])->group(function () {
// Route::get('/insert_menu_items', function () { //Useless cause I in create method I am already doing this work
//     return view('insert_menu_items');
// });
Route::post('/menu_items_insert_data',[MenuController::class,'insertData']);
Route::get('/admin/insert_menu_items', [MenuController::class, 'create']);
Route::get('/admin/menu_items_list',[MenuController::class,'fetchData'])->name('menu_items');
Route::get('/deletemenurecord/{itemid}',[MenuController::class,'deleteData']);
Route::get('/updatemenurecord/{itemid1}',[MenuController::class,'editData']);
Route::post('/menu_items_list/{itemid1}',[MenuController::class,'updateData']);

// Route::get('/insert_categories', function () {
//     return view('insert_categories');
// });
Route::post('/categories_insert_data',[CategoriesController::class,'insertData']);
Route::get('/admin/insert_categories', [CategoriesController::class, 'create']);
Route::get('/admin/categories_list',[CategoriesController::class,'fetchData'])->name('categories');
Route::get('/deletecategoryrecord/{categoryid}',[CategoriesController::class,'deleteData']);
Route::get('/updatecategoryrecord/{categoryid1}',[CategoriesController::class,'editData']);
Route::post('/categories_list/{categoryid1}',[CategoriesController::class,'updateData']);

// Route::get('/insert_ingredients', function () {
//     return view('insert_ingredients');
// });
Route::post('/ingredients_insert_data',[IngredientsController::class,'insertData']);
Route::get('/admin/insert_ingredients', [IngredientsController::class, 'create']);
Route::get('/admin/ingredients_list',[IngredientsController::class,'fetchData'])->name('ingredients');
Route::get('/deleteingredientrecord/{ingredientid}',[IngredientsController::class,'deleteData']);
Route::get('/updateingredientrecord/{ingredientid1}',[IngredientsController::class,'editData']);
Route::post('/ingredients_list/{ingredientid1}',[IngredientsController::class,'updateData']);

// Route::get('/insert_recipe_mappings', function () {
//     return view('insert_recipe_mappings');
// });
Route::post('/recipe_mapping_insert_data',[RecipeMappingController::class,'insertData']);
Route::get('/admin/insert_recipe_mappings', [RecipeMappingController::class, 'create']);
Route::get('/admin/recipe_mappings_list',[RecipeMappingController::class,'fetchData'])->name('recipemappings');
Route::get('/deleterecipemappingrecord/{recipeid}',[RecipeMappingController::class,'deleteData']);
Route::get('/updaterecipemappingrecord/{recipeid1}',[RecipeMappingController::class,'editData']);
Route::post('/recipe_mappings_list/{recipeid1}',[RecipeMappingController::class,'updateData']);

// Route::get('/insert_order_items', function () {
//     return view('insert_order_items');
// });
Route::post('/order_items_insert_data',[OrderItemController::class,'insertData']);
Route::get('/admin/insert_order_items', [OrderItemController::class, 'create']);
Route::get('/admin/order_items_list',[OrderItemController::class,'fetchData'])->name('orderitems');
Route::get('/deleteorderitemrecord/{orderitemid}',[OrderItemController::class,'deleteData']);
Route::get('/updateorderitemrecord/{orderitemid1}',[OrderItemController::class,'editData']);
Route::post('/order_items_list/{orderitemid1}',[OrderItemController::class,'updateData']);

// Route::get('/insert_tables', function () {
//     return view('insert_tables');
// });
Route::post('/tables_insert_data',[TableController::class,'insertData']);
Route::get('/admin/insert_tables', [TableController::class, 'create']);
Route::get('/admin/tables_list',[TableController::class,'fetchData'])->name('tables');
Route::get('/deletetablerecord/{tableid}',[TableController::class,'deleteData']);
Route::get('/updatetablerecord/{tableid1}',[TableController::class,'editData']);
Route::post('/tables_list/{tableid1}',[TableController::class,'updateData']);

// Route::get('/insert_orders', function () {
//     return view('insert_orders');
// });
Route::post('/orders_insert_data',[OrderController::class,'insertData']);
Route::get('/admin/insert_orders', [OrderController::class, 'create']);
Route::get('/admin/orders_list',[OrderController::class,'fetchData'])->name('orders');
Route::get('/deleteorderrecord/{orderid}',[OrderController::class,'deleteData']);
Route::get('/updateorderrecord/{orderid1}',[OrderController::class,'editData']);
Route::post('/orders_list/{orderid1}',[OrderController::class,'updateData']);

//     Route::get('/insert_coupons', function () {
//     return view('insert_coupons');
// });

    Route::post('/coupons_insert_data',[CouponController::class,'insertData']);
    Route::get('/admin/coupons_list',[CouponController::class,'fetchData'])->name('coupons');
    Route::get('/insert_coupons', [CouponController::class, 'create']);
    Route::get('/deletecouponrecord/{couponid}',[CouponController::class,'deleteData']);
Route::get('/updatecouponrecord/{couponid1}',[CouponController::class,'editData']);
Route::post('/coupons_list/{couponid1}',[CouponController::class,'updateData']);




});
Route::post('/validate-coupon', [CouponController::class, 'validateCoupon'])->name('coupon.validate');

//This route is for  fetching "menu_items" and "categories" to home page 
Route::get('/home',[MenuController::class,'pfetchData']);

//Routes for add to cart:
Route::post('/addtocart',[MenuController::class,'addtocartinsert']);
Route::get('/bucket', function () {
    return view('bucket');
});
Route::get('/bucket',[MenuController::class,'addtocartfetch'])->name('bucket');
Route::get('/deleterecord/{productid}',[MenuController::class,'deleteaddtocart']);
Route::post('/update-cart', [MenuController::class, 'addtocartupdate'])->name('update.cart');



//Route for order_confirmation page
Route::get('/order/confirmation/{orderId}', [OrderController::class, 'confirmation'])->name('order_confirmation');
Route::middleware(['auth', 'role:customer'])->group(function () {
    
   
});




//route for
Route::post('/checkout_insert_data',[OrderController::class,'cartinsertData']);


//This is for 'order_history' of a log-in user:
Route::get('/my_orders', [OrderController::class, 'myOrders'])->name('my_orders');


Route::get('/reservation_form', function () {
    return view('reservation_form');
});
Route::post('/reservations_insert_data', [ReservationController::class, 'insertData'])->name('reservation_form');


Route::middleware('auth')->group(function () {
    Route::get('/api/pending-review', [ReviewController::class, 'pending'])
        ->name('reviews.pending'); // AJAX poll endpoint

    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');   // submit review
});
Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])->name('reviews.store');


Route::middleware('auth')->group(function () {
    Route::get('/my_favourites', [FavouriteController::class, 'index'])->name('user_favourites');
    // Route::post('/favourite/toggle/{id}', [FavouriteController::class, 'toggle'])->name('favourite.toggle');
    Route::post('/favourite/add/{id}', [FavouriteController::class, 'add'])->name('favourite.add');
});
Route::delete('/favourite/remove/{id}', [FavouriteController::class, 'remove'])->name('favourite.remove');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admindashboard');
});

// For predefined filters
Route::get('/admin/sales-data/{filter}', [AdminController::class, 'getSalesData']);

// For custom date range (without filter param)
Route::get('/admin/sales-data', [AdminController::class, 'getSalesData']);


Route::get('/admin/top-items/{filter}', [AdminController::class, 'getTopItems']);








