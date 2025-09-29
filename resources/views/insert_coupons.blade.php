<!doctype html>
<html lang="en">
<head>
    <title>Add Coupon</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.3.2 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>

<body class="bg-light">
            @if(session('success'))
    <div class="alert alert-success">
        {{session('success')}}
    </div>
    @endif
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Add New Coupon</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="/coupons_insert_data" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="code" class="form-control" placeholder="Enter coupon code" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Type</label>
                                <select name="discount_type" class="form-select" required>
                                    <option value="fixed">Fixed Amount</option>
                                    <option value="percent">Percentage</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="e.g., 50 or 10%" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Minimum Order Value</label>
                                <input type="number" step="0.01" name="min_order_amount" class="form-control" value="0">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Usage Limit</label>
                                <input type="number" name="usage_limit" class="form-control" value="1">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Valid From</label>
                                    <input type="date" name="valid_from" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Valid To</label>
                                    <input type="date" name="valid_to" class="form-control" required>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">Add Coupon</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
