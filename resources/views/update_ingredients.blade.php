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

        <div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-dark text-white text-center">
            <h2>Update Ingredient 🍔</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{URL :: TO ('ingredients_list/'.$fetch->id) }}" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Ingredient Name</label>
                    <input type="text" name="iu_name" id="name" class="form-control" placeholder="e.g., " required   value="{{$fetch->name}}">
                </div>

                <div class="mb-3">
                    <label for="unit" class="form-label fw-bold">Ingredient Unit</label>
                    <input type="text" name="iu_unit" id="unit" class="form-control" placeholder="e.g.," required  value="{{$fetch->unit}}">
                </div>


                <div class="mb-3">
                    <label for="stockquantity" class="form-label fw-bold">Stock Quantity</label>
                    <input type="number" name="iu_stockquantity" id="stockquantity" class="form-control" required   value="{{$fetch->stock_quantity}}">
                </div>





                <!-- Submit -->
                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    Update Ingredient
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



