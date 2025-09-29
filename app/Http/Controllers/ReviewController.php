<?php

namespace App\Http\Controllers;
use App\Models\order;
use App\Models\review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
       // AJAX: find ONE completed, unreviewed order for this user
    public function pending(Request $request)
    {
        $user = Auth::user();

        $order = order::query()
            ->where('user_id', $user->id)
            ->where('status', 'delivered')             // your completed status
            ->whereDoesntHave('review')                // not reviewed yet
            ->latest('updated_at')                     // most recent completed
            ->first();

        if (!$order) {
            return response()->noContent();            // 204, nothing to show
        }

        return response()->json([
            'order_id'    => $order->id,
            'order_code'  => $order->order_code ?? ('#'.$order->id), // if you have one
            'delivered_at'=> $order->updated_at?->toDateTimeString(),
        ]);
    }

    // Handle review submit (from modal or order history)
    public function store(Request $request, order $order)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        // authorize: the order must belong to the logged-in user
        // dd($order->user_id, Auth::id(), $order->toArray());

        // abort_unless($order->user_id === Auth::id(), 403, 'Unauthorized');
        abort_unless((int) $order->user_id === (int) Auth::id(), 403, 'Unauthorized');


        // order should be completed to review
        abort_unless($order->status === 'delivered', 422, 'Order not delivered yet');

        // create (or update) the review
        Review::updateOrCreate(
            ['order_id' => $order->id, 'user_id' => Auth::id()],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        // redirect back with success
        return redirect()->back()->with('success', 'Thanks for your review!');
    }

}







