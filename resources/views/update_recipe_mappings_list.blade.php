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
            <h2>Add New Ingredient 🍔</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{URL :: TO ('recipe_mappings_list/'.$fetch->id) }}" method="POST">
                @csrf

                <!-- Name -->


                <!-- <div class="mb-3">
                    <label for="unit" class="form-label fw-bold">Menu Item id</label>
                    <input type="number" name="r_menu_item_id" id="unit" class="form-control" placeholder="e.g.," required>
                </div> -->

<div class="form-group">
    <label for="menu_item_id">Menu_Item</label>
    <select name="ru_menu_item_id" class="form-control" required>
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

                <!-- <div class="mb-3">
                    <label for="unit" class="form-label fw-bold">Ingredient id</label>
                    <input type="number" name="r_ingredient_id" id="unit" class="form-control" placeholder="e.g.," required>
                </div> -->

<div class="form-group">
    <label for="ingredient_id">Ingredient</label>
    <select name="ru_ingredient_id" class="form-control" required>
        <option value="">-- Choose a Ingredient --</option>
        @foreach ($ingredients as $ingredient)
            @php
                $selected = old('ingredient_id', $fetch->ingredient_id) == $ingredient->id ? 'selected' : '';
            @endphp
            <option value="{{ $ingredient->id }}" {{ $selected }}>
                {{ $ingredient->name }}
            </option>
        @endforeach
    </select>
</div>


                <div class="mb-3">
                    <label for="quantity" class="form-label fw-bold">Quantity</label>
                    <input type="number" name="ru_quantity" id="quantity" class="form-control" value="{{$fetch->quantity}}" required>
                </div>


                <!-- Submit -->
                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    Update Recipe Mapping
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



