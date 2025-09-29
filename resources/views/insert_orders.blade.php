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
            <form action="/orders_insert_data" method="POST">
                @csrf





   <div class="form-group">
    <label for="customer_id">Select Customer</label>
    <select name="o_customer_id" class="form-control" required>
        <option value="">-- Choose a Customer --</option>
        @foreach ($customers as $customer)
            @php
                $selected = old('customer_id') == $customer->id ? 'selected' : '';
            @endphp
            <option value="{{ $customer->id }}" {{ $selected }}>
                {{ $customer->name }}
            </option>
        @endforeach
    </select>
</div>


   <div class="form-group">
    <label for="user_id">Select User</label>
    <select name="o_user_id" class="form-control" required>
        <option value="">-- Choose a User --</option>
        @foreach ($users as $user)
            @php
                $selected = old('user_id') == $user->id ? 'selected' : '';
            @endphp
            <option value="{{ $user->id }}" {{ $selected }}>
                {{ $user->id }}
            </option>
        @endforeach
    </select>
</div>


   <div class="form-group">
    <label for="table_id">Select Table</label>
    <select name="o_table_id" class="form-control" >
        <option value="">-- Choose a Table --</option>
        @foreach ($tables as $table)
            @php
                $selected = old('table_id') == $table->id ? 'selected' : '';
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
        <input type="text" name="o_user_id" class="form-control" required>
    </div> -->

    <!-- <div class="form-group">
        <label for="table_id">Table</label>
        <input type="text" name="o_table_id" class="form-control" required>
    </div> -->

    <div class="form-group">
        <label for="order_type">Order Type</label>
        <select name="o_order_type" class="form-control" required>
            <option value="online">Online</option>
            <option value="dine-in">Dine-In</option>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select name="o_status" class="form-control" required>
            <option value="pending">Pending</option>
            <option value="preparing">Preparing</option>
            <option value="ready">Ready</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="form-group">
        <label for="total_amount">Total Amount</label>
        <input type="number" step="0.01" name="o_total_amount" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="paid_amount">Paid Amount</label>
        <input type="number" step="0.01" name="o_paid_amount" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="change_amount">Change Amount</label>
        <input type="number" step="0.01" name="o_change_amount" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="payment_method">Payment Method</label>
        <select name="o_payment_method" class="form-control" required>
            <option value="cash">Cash</option>
            <option value="card">Card</option>
            <option value="online">Online</option>
        </select>
    </div>
                                <div class="mb-3">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="code" class="form-control" placeholder="Enter coupon code">
                            </div>

                                                        <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="e.g., 50 or 10%" >
                            </div>



    <div class="form-group">
        <label for="order_time">Order Time</label>
        <input type="datetime-local" name="o_order_time" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="delivery_time">Delivery Time</label>
        <input type="datetime-local" name="o_delivery_time" class="form-control" required>
    </div>


                <!-- Submit -->
                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    Add New Category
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




   
   
   
   
   
   
   
   
   
   



