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
        

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
    <div class="container my-5">
    <h2 class="mb-4 text-center">🛒 My Orders</h2>

    @forelse ($orders as $order)
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <strong>Order #{{ $order->id }}</strong>
                    <small class="text-muted d-block">{{ $order->created_at->format('d M Y, h:i A') }}</small>
                </div>
                <span class="badge 
                    {{ $order->status == 'delivered' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="card-body">
                @foreach ($order->order_items as $item)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded shadow-sm" style="background: #f9f9f9;">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('Menu_Item_Images/' . $item->menu_item->image) }}" 
                                 alt="{{ $item->menu_item->name }}" width="60" class="me-3 rounded">
                            <div>
                                <strong class="d-block">{{ $item->menu_item->name }}</strong>
                                <small class="text-muted">x {{ $item->quantity }}</small>
                            </div>
                        </div>
                        <span class="fw-bold">Rs {{ $item->price * $item->quantity }}</span>
                        {{-- Inside your orders loop --}}
@if($order->status === 'delivered' && !$order->review)
  <button class="btn btn-outline-primary btn-sm review-open"
          data-order-id="{{ $order->id }}">Review this order</button>
@endif

                    </div>

                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total Amount:</span>
                    <span class="text-danger">Rs {{ $order->total_amount }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            You have no past orders. 🍽️
        </div>
    @endforelse
</div>
<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="reviewModalLabel">Leave a Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form id="reviewForm" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" class="form-select" required>
              <option value="">Select rating</option>
              <option value="5">⭐⭐⭐⭐⭐</option>
              <option value="4">⭐⭐⭐⭐</option>
              <option value="3">⭐⭐⭐</option>
              <option value="2">⭐⭐</option>
              <option value="1">⭐</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="comment" class="form-label">Your Review</label>
            <textarea name="comment" class="form-control" rows="3" placeholder="Write your experience..." required></textarea>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Submit Review</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<script>
document.querySelectorAll('.review-open').forEach(btn => {
  btn.addEventListener('click', function(){
    const id = this.dataset.orderId;
    const form = document.getElementById('reviewForm');
    form.action = `/orders/${id}/reviews`;
    const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
    modal.show();
  });
});
</script>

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






