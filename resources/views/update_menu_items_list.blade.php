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
            <h2>Add New Food Item 🍔</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{URL :: TO ('/menu_items_list/'.$fetch->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Item Name</label>
                    <input type="text" name="iu_name" id="name" class="form-control" placeholder="e.g., Chicken Burger" required value="{{$fetch->name}}">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea name="iu_description" id="description" class="form-control" rows="3" placeholder="Brief description...">{{$fetch->description}}</textarea>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Price (₹)</label>
                    <input type="number" name="iu_price" id="price" class="form-control" step="0.01" placeholder="e.g., 199.99" required value="{{$fetch->price}}">
                </div>

                <!-- Category -->
                <!-- <div class="mb-3">
                    <label for="category" class="form-label fw-bold">Category</label>
                    <select name="iu_category" id="category" class="form-select" required >
                        <option value="">Choose a category</option>
                        <option value="starters"  {{ $fetch->category == 'starters' ? 'selected' : '' }}>Starters</option>
                        <option value="breakfast" {{ $fetch->category == 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                        <option value="lunch" {{ $fetch->category == 'lunch' ? 'selected' : '' }}>Lunch</option>
                        <option value="dinner" {{ $fetch->category == 'dinner' ? 'selected' : '' }}>Dinner</option>
                        <option value="drinks" {{ $fetch->category == 'drinks' ? 'selected' : '' }}>Drinks</option>
                    </select>
                </div> -->



    
    

<div class="form-group">
    <label for="iu_category_id">Category</label>
    <select name="iu_category_id" class="form-control" required>
        <option value="">-- Choose a Category --</option>
        @foreach ($categories as $category)
            @php
                $selected = old('iu_category_id', $fetch->category_id) == $category->id ? 'selected' : '';
            @endphp
            <option value="{{ $category->id }}" {{ $selected }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- CURRENT IMAGE PREVIEW --}}
<div class="form-group">
    <label>Current Image</label><br>
    @if ($fetch->image)
        <img src="{{ asset('Menu_Item_Images/' . $fetch->image) }}" 
             alt="Item Image" 
             style="width: 100px; height: auto; border-radius: 5px;">
    @else
        <p>No image uploaded.</p>
    @endif
</div>

{{-- IMAGE UPLOAD --}}
<div class="form-group">
    <label for="iu_image">Upload New Image </label>
    <input type="file" name="iu_image" class="form-control-file">
</div>



        
                <!-- Availability -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="u_is_available" id="is_available" value="1" checked     value="{{$fetch->is_available}}">
                    <label class="form-check-label fw-medium" for="is_available">
                        Available
                    </label>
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



