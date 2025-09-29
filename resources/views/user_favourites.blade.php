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

<div class="container">
  <h2 class="mb-4">❤️ My Wishlist</h2>
  <div class="row g-3">
    @forelse($items as $wishlist)
      <div class="col-md-3">
        <div class="card h-100 shadow-sm">
          <img src="{{ asset('Menu_Item_Images/'.$wishlist->menuItem->image) }}" 
               class="card-img-top" 
               alt="{{ $wishlist->menuItem->name }}">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $wishlist->menuItem->name }}</h5>
            <p class="card-text text-muted">PKR {{ number_format($wishlist->menuItem->price) }}</p>
<form action="{{ route('favourite.remove', $wishlist->menu_item_id) }}" method="POST" class="mt-auto">
  @csrf
  @method('DELETE')
  <button type="submit" class="btn btn-sm btn-outline-danger">Remove ❤️</button>
</form>

          </div>
        </div>
      </div>
    @empty
      <p>No items in your wishlist yet.</p>
    @endforelse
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
