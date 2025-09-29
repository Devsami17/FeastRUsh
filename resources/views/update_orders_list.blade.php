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
        @if(session('done'))
    <div class="alert alert-success">
        {{session('done')}}
    </div>
    @endif
        <div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-dark text-white text-center">
            <h2>Add New Table 🍔</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{URL :: TO ('orders_list/'.$fetch->id) }}" method="POST">
                @csrf





   <div class="form-group">
    <label for="customer_id">Select Customer</label>
    <select name="ou_customer_id" class="form-control" required>
        <option value="">-- Choose a Cateogry --</option>
        @foreach ($customers as $customer)
            @php
                $selected = old('customer_id', $fetch->customer_id) == $customer->id ? 'selected' : '';
            @endphp
            <option value="{{ $customer->id }}" {{ $selected }}>
                {{ $customer->name }}
            </option>
        @endforeach
    </select>
</div>


   <div class="form-group">
    <label for="user_id">Select User</label>
    <select name="ou_user_id" class="form-control" required>
        <option value="">-- Choose a User --</option>
        @foreach ($users as $user)
            @php
                $selected = old('user_id', $fetch->user_id) == $user->id ? 'selected' : '';
            @endphp
            <option value="{{ $user->id }}" {{ $selected }}>
                {{ $user->id }}
            </option>
        @endforeach
    </select>
</div>




   <div class="form-group">
    <label for="table_id">Select Table</label>
    <select name="ou_table_id" class="form-control" >
        <option value="">-- Choose a Table --</option>
        @foreach ($tables as $table)
            @php
                $selected = old('table_id', $fetch->table_id) == $table->id ? 'selected' : '';
            @endphp
            <option value="{{ $table->id }}" {{ $selected }}>
                {{ $table->table_number }}
            </option>
        @endforeach
    </select>
</div>

   <!-- <div class="form-group">
        <label for="customer_id">Customer</label>
        <input type="text" name="o_customer_id" class="form-control" required>
    </div> -->

    <!-- <div class="form-group">
        <label for="user_id">User</label>
        <input type="text" name="ou_user_id" class="form-control" required value="{{$fetch->user_id}}">
    </div> -->

    <!-- <div class="form-group">
        <label for="table_id">Table</label>
        <input type="text" name="o_table_id" class="form-control" required>
    </div> -->

    <div class="form-group">
        <label for="order_type">Order Type</label>
        <select name="ou_order_type" class="form-control" required>
        <option value="online"  {{ $fetch->ou_order_type == 'online' ? 'selected' : '' }}>Online</option>
        <option value="dine-in" {{ $fetch->ou_order_type == 'dine-in' ? 'selected' : '' }}>Dine-In</option>
        </select>
    </div>


    <div class="form-group">
        <label for="status">Status</label>
        <select name="ou_status" class="form-control" required>
        <option value="pending"   {{ $fetch->ou_status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="preparing" {{ $fetch->ou_status == 'preparing' ? 'selected' : '' }}>Preparing</option>
        <option value="ready"     {{ $fetch->ou_status == 'ready' ? 'selected' : '' }}>Ready</option>
        <option value="delivered" {{ $fetch->ou_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
        <option value="cancelled" {{ $fetch->ou_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>




    <div class="form-group">
        <label for="total_amount">Total Amount</label>
        <input type="number" step="0.01" name="ou_total_amount" class="form-control" required value="{{$fetch->total_amount}}">
    </div>

    <div class="form-group">
        <label for="paid_amount">Paid Amount</label>
        <input type="number" step="0.01" name="ou_paid_amount" class="form-control" required value="{{$fetch->paid_amount}}">
    </div>

    <div class="form-group">
        <label for="change_amount">Change Amount</label>
        <input type="number" step="0.01" name="ou_change_amount" class="form-control" required value="{{$fetch->change_amount}}">
    </div>
                                <div class="mb-3">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="u_code" class="form-control" placeholder="Enter coupon code"value="{{$fetch->coupon_code}}" >
                            </div>

                                                        <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" step="0.01" name="u_discount_value" class="form-control" placeholder="e.g., 50 or 10%"  value="{{$fetch->discount}}">
                            </div>

    <div class="form-group">
        <label for="payment_method">Payment Method</label>
        <select name="ou_payment_method" class="form-control" required>
        <option value="cash"   {{ $fetch->ou_payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
        <option value="card"   {{ $fetch->ou_payment_method == 'card' ? 'selected' : '' }}>Card</option>
        <option value="online" {{ $fetch->ou_payment_method == 'online' ? 'selected' : '' }}>Online</option>
        </select>
    </div>


  






    <div class="form-group">
        <label for="order_time">Order Time</label>
        <input type="datetime-local" name="ou_order_time" class="form-control" required  value="{{$fetch->order_time}}">
    </div>

    <div class="form-group">
        <label for="delivery_time">Delivery Time</label>
        <input type="datetime-local" name="ou_delivery_time" class="form-control" required   value="{{$fetch->delivery_time}}">
    </div>


                <!-- Submit -->
                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    Update
                </button>
            </form>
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




   
   
   
   
   
   
   
   
   
   



