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
<table class="table">
    <tr>
        <th>Code</th>
        <th>Discount Type</th>
        <th>Discount Value</th>
        <th>Min Order Amount</th>
        <th>Usage Limit</th>
        <th>Used Count</th>
        <th>Valid to</th>
        <th>Valid from</th>
    </tr>
    
    @foreach($fetch as $f) 
    
    <tr>
       
        
        <td>{{$f->code}}</td>
        <td>{{$f->discount_type}}</td>
        <td>{{$f->discount_value}}</td>
        <td>{{$f->min_order_amount}}</td>
        <td>{{$f->usage_limit}}</td>
        <td>{{$f->used_count}}</td>
        <td>{{$f->valid_from}}</td>
        <td>{{$f->valid_to}}</td> 
        <td>
            <a href="/deletecouponrecord/{{$f->id}}" class="btn btn-danger">Delete</a>
            <a href="/updatecouponrecord/{{$f->id}}" class="btn btn-warning">Update</a>
        </td>
    </tr>
    @endforeach
    </table>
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


