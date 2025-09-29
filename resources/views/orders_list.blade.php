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
        <th>Customer_id</th>
        <th>User_id</th>
        <th>Table_id</th>
        <th>Order_type</th>
        <th>Status</th>
        <th>Total Amount</th>
        <th>Paid Amount</th>
        <th>Change Amount</th>
        <th>Coupon Code</th>
        <th>Discount</th>
        <th>Payment Method</th>
        <th>Order time</th>
        <th>Delivery time</th>
        <th>Actions</th>
    </tr>
    
    @foreach($fetch as $f) 
    
    <tr>
       
        <td>{{ $f->customer->id ?? 'No Category' }}</td>
        <td>{{ $f->user->id ?? 'No Category' }}</td>
        <td>{{ $f->table->id ?? 'No Category' }}</td>
        <td>{{$f->order_type}}</td>
        <td>{{$f->status}}</td>  
        <td>{{$f->total_amount}}</td>
        <td>{{$f->paid_amount}}</td>
        <td>{{$f->change_amount}}</td>
        <td>{{$f->coupon_code}}</td>
        <td>{{$f->discount}}</td>
        <td>{{$f->payment_method}}</td>
        <td>{{$f->order_time}}</td>
        <td>{{$f->delivery_time}}</td>
        <td>
            <a href="/deleteorderrecord/{{$f->id}}" class="btn btn-danger">Delete</a>
            <a href="/updateorderrecord/{{$f->id}}" class="btn btn-warning">Update</a>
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


