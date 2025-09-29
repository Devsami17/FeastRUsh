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
            <h2>Add New Order Item 🍔</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{URL :: TO ('order_items_list/'.$fetch->id) }}" method="POST">
                @csrf




   <div class="form-group">
    <label for="order_id">Select Order</label>
    <select name="ou_order_id" class="form-control" required>
        <option value="">-- Choose a Order --</option>
        @foreach ($orders as $order)
            @php
                $selected = old('order_id', $fetch->order_id) == $order->id ? 'selected' : '';
            @endphp
            <option value="{{ $order->id }}" {{ $selected }}>
                {{ $order->id }}
            </option>
        @endforeach
    </select>
</div>

   <div class="form-group">
    <label for="menu_item_id">Select Menu_Item</label>
    <select name="ou_menu_item_id" class="form-control" required>
        <option value="">-- Choose a Menu Item --</option>
        @foreach ($menu_items as $menu_item)
            @php
                $selected = old('menu_item_id', $fetch->menu_item_id) == $menu_item->id ? 'selected' : '';
            @endphp
            <option value="{{ $menu_item->id }}" {{ $selected }}>
                {{ $menu_item->name }}
            </option>
        @endforeach
    </select>
</div>





<!--  -->




                <!-- Price -->
                <div class="mb-3">
                    <label for="quantity" class="form-label fw-bold">Quantity</label>
                    <input type="number" name="ou_quantity" id="quantity" class="form-control"  placeholder="e.g., 20" required value="{{$fetch->quantity}}">
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Price (₹)</label>
                    <input type="number" name="ou_price" id="price" class="form-control" step="0.01" placeholder="e.g., 199.99" required  value="{{$fetch->price}}">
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



