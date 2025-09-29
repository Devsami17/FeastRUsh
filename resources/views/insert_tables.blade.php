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
            <form action="/tables_insert_data" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="table_name" class="form-label fw-bold">Table Name</label>
                    <input type="text" name="t_name" id="name" class="form-control" placeholder="" required>
                </div>

                <div class="form-group">
    <label for="location">Location</label>

        <select name="t_location" class="form-control" required>
        <option value="">-- Choose Status --</option>
        <option value="indoor" {{ old('status') === 'indoor' ? 'selected' : '' }}>Indoor</option>
        <option value="outdoor" {{ old('status') === 'reserved' ? 'selected' : '' }}>Outdoor</option>
        <option value="rooftop" {{ old('status') === 'rooftop' ? 'selected' : '' }}>Rooftop</option>
    </select>
    </div>

<div class="form-group">
    <label for="status">Status</label>
    <select name="t_status" class="form-control" required>
        <option value="">-- Choose Status --</option>
        <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
        <option value="reserved" {{ old('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
        <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>Occupied</option>
    </select>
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



