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
    <h2 class="mb-4 text-primary">Your Bucket</h2>
    <div class="row">

        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">

@forelse($fetch as $f)
<div class="table_row d-flex align-items-center justify-content-between mb-3 p-3 border rounded" data-id="{{ $f->id }}">
    <img src="{{ asset('Menu_Item_Images/'.$f->Image) }}" class="img-fluid rounded" style="width:100px; height:100px;">
    <div class="ms-3 flex-grow-1">
        <h5 class="mb-1">{{ $f->Name }}</h5>
        <p class="mb-1 text-muted price" data-price="{{ $f->Price }}">₹{{ $f->Price }}</p>
        
        <div class="d-flex align-items-center mt-2">
            <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                <i class="fs-16 zmdi zmdi-minus"></i>
            </div>
            <input class="mtext-104 cl3 txt-center num-product" type="number" value="{{$f->Quantity}}" min="1" data-product-id="{{$f->id}}">
            <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                <i class="fs-16 zmdi zmdi-plus"></i>
            </div>
        </div>

        <small class="text-secondary">Total: ₹<span class="total">{{ $f->Total }}</span></small>
    </div>

    <div>
        <a href="/deleterecord/{{$f->id}}" class="btn btn-danger"><i class="feather-trash-2"></i> Delete</a>
    </div>
</div>
@empty
<p class="text-center text-muted">Your bucket is empty!</p>
@endforelse


                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Order Summary</h4>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">₹{{ $cartTotal }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Delivery Charges</span>
                    <span>₹50</span>
                </div>
                <hr>
                <div class="mb-3">
    <label for="coupon_code" class="form-label">Coupon Code</label>
    <div class="input-group">
        <input type="text" id="coupon_code" class="form-control" placeholder="Enter coupon code">
        <button type="button" class="btn btn-primary" id="apply_coupon">Apply</button>
    </div>
    <small id="coupon_message" class="text-success"></small>
</div>

                <div class="d-flex justify-content-between mb-3 fw-bold">
                    <span >Total</span>
                    <span id="cart-total" name="">₹{{ $cartTotal + 50 }}</span>
                </div>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                     Checkout
                </button>
            </div>
        </div>
<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="checkoutModalLabel">Checkout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form action="/checkout_insert_data" method="POST">
        @csrf
        <div class="modal-body">

          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="c_name" class="form-control"  value="{{ $user->name ?? '' }}" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="c_email" class="form-control" value="{{ $user->email ?? '' }}" required>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" name="c_phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea name="c_address" class="form-control" rows="2" required></textarea>
          </div>

          <!-- Hidden input for total amount -->
    <input type="hidden" name="total_amount" id="total_amount" value="{{ $cartTotal + 50 }}">
    <input type="hidden" name="coupon_code" id="coupon_code_input">
<input type="hidden" name="discount" id="discount_input">


          <div class="mb-3">
            <label for="payment_method" class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select" required>
              <option value="cash">Cash</option>
              <option value="card">Card</option>
              <option value="online">Online</option>
            </select>
          </div>

        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Place Order</button>
        </div>
      </form>

    </div>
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

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        	<script>
    $(document).ready(function () {
        // Handle quantity input changes
        $('.num-product').on('input change', function () {
            const $row = $(this).closest('.table_row'); // Get the product row
            const price = parseFloat($row.find('.price').data('price')); // Extract product price
            let quantity = parseInt($(this).val()); // Get the updated quantity
            
            // Ensure the quantity is at least 1
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1;
                $(this).val(1); // Reset input to 1 if invalid
            }

            // Calculate the new total
            const total = price * quantity;

            // Update the total in the table
            $row.find('.total').text(total.toFixed(2));

            // Send updated quantity and total to the backend via AJAX
            const productId = $(this).data('product-id'); // Ensure product ID is present in input
            $.ajax({
                url: '/update-cart', // Update cart route
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // CSRF token for security
                    id: productId, // Product ID
                    Quantity: quantity, // Updated quantity
                    Total: total // Updated total
                },
                success: function (response) {
                    console.log(response.message); // Log success response
                    // 🔹 Recalculate subtotal
        let subtotal = 0;
        $('.num-product').each(function () {
const $row = $(this).closest('.table_row'); // each product row
const price = parseFloat($row.find('.price').data('price')); 
            const qty = parseInt($(this).val()) || 1;
            subtotal += price * qty;
        });

        // 🔹 Update subtotal on page
        $('#cart-subtotal').text('₹' + subtotal.toFixed(2));


        // 🔹 Add delivery charge (example: ₹50 fixed)
        const deliveryCharge = 50;
        const grandTotal = subtotal + deliveryCharge;

        // 🔹 Update grand total on page
        $('#cart-total').text('₹' + grandTotal.toFixed(2));
        // 🔹 Update grand total on page
        $('#cart-total').text('₹' + grandTotal.toFixed(2));

           // 🔹 Update hidden input for form submission
            $('#total_amount').val(grandTotal.toFixed(2));
                },
                error: function (xhr) {
                    console.error(xhr.responseText); // Log error response
                }
            });
        });




		

        // Increment quantity when "+" button is clicked
        $('.btn-num-product-up').off('click').on('click', function () {
            const $input = $(this).siblings('input.num-product');
            const currentVal = parseInt($input.val()) || 0;
            $input.val(currentVal + 1).trigger('change'); // Increment and trigger change
        });

        // Decrement quantity when "-" button is clicked
        $('.btn-num-product-down').off('click').on('click', function () {
            const $input = $(this).siblings('input.num-product');
            let currentVal = parseInt($input.val()) || 0;
            if (currentVal > 1) { // Ensure quantity doesn't drop below 1
                $input.val(currentVal - 1).trigger('change'); // Decrement and trigger change
            }
        });
    });

    //The below JS is for the "coupon"
 $('#apply_coupon').on('click', function() {
    let coupon = $('#coupon_code').val().trim();
    let subtotal = parseFloat($('#cart-subtotal').text().replace('₹',''));
    let delivery = 50; // fixed delivery charge
    if(coupon === '') {
        $('#coupon_message').text('Please enter a coupon code').removeClass('text-success').addClass('text-danger');
        return;
    }

    $.ajax({
        url: '/validate-coupon',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            code: coupon,
            subtotal: subtotal
        },
        success: function(response) {
            if(response.valid) {
                let discount = response.discount;
                let newTotal = subtotal + delivery - discount;
                $('#cart-total').text('₹' + newTotal.toFixed(2));
                $('#total_amount').val(newTotal.toFixed(2)); // update hidden input in modal
                $('#coupon_message').text('Coupon applied! You saved ₹' + discount).removeClass('text-danger').addClass('text-success');
                    $('#coupon_code_input').val(coupon);
                   $('#discount_input').val(discount);
            } else {
                $('#coupon_message').text(response.message).removeClass('text-success').addClass('text-danger');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });
});


</script>

    </body>
</html>



