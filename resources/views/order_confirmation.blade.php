<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
<div class="container my-5">
        <!-- ✅ Big Success Message -->
    <div class="text-center mb-5">
        <div class="alert alert-success p-5 rounded shadow">
            <h1 class="display-4 fw-bold">🎉 Your Order is Received!</h1>
            <p class="lead">Thank you, <strong>{{ $order->customer->name }}</strong>.  
            We’re preparing your food and will deliver it soon 🚚🍴</p>
        </div>
            <!-- Button to redirect -->
         <div class="text-center mt-4">
          <a href="{{ route('my_orders') }}" class="btn btn-primary btn-lg">
            See your order progress
           </a>
         </div>
    </div>
    <div class="row">
        
        <!-- Left: User Info -->
        <div class="col-md-7">
            <div class="card mb-3 p-3">
                <h5>Your Information</h5>
                <hr>
 
                <p><strong>{{ $order->customer->name }}</strong></p>
                <p><i class="bi bi-telephone"></i> {{ $order->customer->phone }}</p>
            </div>



            <div class="card p-3">
                <h6>We’ll deliver your order here</h6>
                <p>{{ $order->customer->address }}</p>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div class="col-md-5">
            <div class="card mb-3 p-3">
                <h5>Order Summary</h5>
                <hr>
                   @foreach ($order->order_items as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                           <img src="{{ asset('Menu_Item_Images/' . $item->menu_item->image) }}" alt="{{ $item->menu_item->name }}" width="50" class="me-2 rounded">
                          <div>
                            <strong>{{ $item->menu_item->name }}</strong>  
                            <small class="d-block">x {{ $item->quantity }}</small>
                           </div>
                        </div>
                        <span>Rs {{ $item->price * $item->quantity }}</span>
                    </div>
                @endforeach

            </div>

            <div class="card p-3">
                <h6>Your Order</h6>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Sub Total:</span>
                    <span>Rs {{ ($order->total_amount + $order->discount) - 50 }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Delivery Fee:</span>
                    <span>Rs 50</span>
                </div>
@if($order->coupon_code && $order->discount > 0)
    <div class="d-flex justify-content-between text-success">
        <span>Coupon ({{ $order->coupon_code }})</span>
        <span>- Rs {{ $order->discount }}</span>
    </div>
@endif

                <!-- <div class="d-flex justify-content-between">
                    <span>GST (15%):</span>
                    <span>Rs {{ round(($order->total_amount - 50) * 0.15) }}</span>
                </div> -->
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total:</span>
                    <span>Rs {{ $order->total_amount }}</span>
                </div>

                <button class="btn btn-danger w-100 mt-3">Select Payment Mode</button>
            </div>
        </div>
    </div>
</div>

        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
