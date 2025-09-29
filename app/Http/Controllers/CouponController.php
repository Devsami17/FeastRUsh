<?php

namespace App\Http\Controllers;

use App\Models\coupon;
use Illuminate\Http\Request;


class CouponController extends Controller
{
    public function insertData(Request $request)
{
    $request->validate([
        'code' => 'required|unique:coupons,code',
        'discount_type' => 'required|in:fixed,percent',
        'discount_value' => 'required|numeric|min:0',
        'min_order_amount' => 'nullable|numeric|min:0',
        'usage_limit' => 'required|integer|min:1',
        'valid_from' => 'required|date',
        'valid_to' => 'required|date|after_or_equal:valid_from',
    ]);


    $coupon = new coupon();
    $coupon->code = $request->code;
    $coupon->discount_type = $request->discount_type;
    $coupon->discount_value = $request->discount_value;
    $coupon->min_order_amount = $request->min_order_amount ?? 0;
    $coupon->usage_limit = $request->usage_limit;
    $coupon->valid_from = $request->valid_from;
    $coupon->valid_to = $request->valid_to;
    
    
    
    
    

    // Coupon::create([
    //     'code' => $request->code,
    //     'discount_type' => $request->discount_type,
    //     'discount_value' => $request->discount_value,
    //     'min_order_amount' => $request->min_order_amount ?? 0,
    //     'usage_limit' => $request->usage_limit,
    //     'valid_from' => $request->valid_from,
    //     'valid_to' => $request->valid_to,

    // ]);
$coupon->save();
    return redirect()->back()->with('success', 'Coupon added successfully!');
}

public function create()
{
    return view('insert_coupons');
}



   public function fetchData(){
        $fetch= coupon::all();  
        return view('coupons_list',compact("fetch")); 
    }
       public function deleteData($couponid){ 
        $delete=coupon::find($couponid); 
        $delete->delete(); 
        return redirect()->route('coupons');  
    }
    public function editData($couponid1,Request $req){ 
        $fetch=coupon::find($couponid1); 
        return view('update_coupons',compact("fetch")); 
    }
public function updateData($couponid1,Request $request){
    $coupon = coupon::find($couponid1);
    $coupon->code = $request->u_code;
    $coupon->discount_type = $request->u_discount_type;
    $coupon->discount_value = $request->u_discount_value;
    $coupon->min_order_amount = $request->u_min_order_amount ?? 0;
    $coupon->usage_limit = $request->u_usage_limit;
    $coupon->valid_from = $request->u_valid_from;
    $coupon->valid_to = $request->u_valid_to;
    $coupon->update();
            $fetch= coupon::all();  
        return view('coupons_list',compact("fetch")); 
}


public function validateCoupon(Request $request)
{
    $coupon = coupon::where('code', $request->code)->first();

    if (!$coupon) {
        return response()->json([
            'valid' => false,
            'message' => 'Invalid coupon code.'
        ]);
    }

    $today = now();

    if ($today->lt($coupon->valid_from)) {
        return response()->json([
            'valid' => false,
            'message' => 'This coupon is not valid yet.'
        ]);
    }

    if ($today->gt($coupon->valid_to)) {
        return response()->json([
            'valid' => false,
            'message' => 'This coupon has expired.'
        ]);
    }

    if ($coupon->used_count >= $coupon->usage_limit) {
        return response()->json([
            'valid' => false,
            'message' => 'This coupon has already been used the maximum number of times.'
        ]);
    }

    if ($request->subtotal < $coupon->min_order_amount) {
        return response()->json([
            'valid' => false,
            'message' => 'Your order must be at least ₹' . $coupon->min_order_amount . ' to use this coupon.'
        ]);
    }

    // ✅ Valid coupon
    $discount = $coupon->discount_type === 'fixed'
        ? $coupon->discount_value
        : ($request->subtotal * $coupon->discount_value / 100);

    return response()->json([
        'valid' => true,
        'discount' => $discount,
        'message' => 'Coupon applied successfully!'
    ]);
}

}
