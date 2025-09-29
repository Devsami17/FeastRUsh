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
                        <form action="{{URL :: TO ('coupons_list/'.$fetch->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="u_code" class="form-control" placeholder="Enter coupon code"value="{{$fetch->code}}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Type</label>
                                <select name="u_discount_type" class="form-select" required>
                                   <option value="fixed"   {{ $fetch->discount_type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                   <option value="percent" {{ $fetch->discount_type == 'percent' ? 'selected' : '' }}>Percentage</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" step="0.01" name="u_discount_value" class="form-control" placeholder="e.g., 50 or 10%"  value="{{$fetch->discount_value}}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Minimum Order Value</label>
                                <input type="number" step="0.01" name="u_min_order_amount" class="form-control"  value="{{$fetch->min_order_amount}}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Usage Limit</label>
                                <input type="number" name="u_usage_limit" class="form-control"  value="{{$fetch->usage_limit}}">
                            </div>

                          <div class="row">
                             <div class="col-md-6 mb-3">
                                <label class="form-label">Valid From</label>
                               <input type="date" name="u_valid_from" class="form-control"value="{{ \Carbon\Carbon::parse($fetch->valid_from)->format('Y-m-d') }}" required>
                              </div>
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Valid To</label>
                            <input type="date" name="u_valid_to" class="form-control"value="{{ \Carbon\Carbon::parse($fetch->valid_to)->format('Y-m-d') }}" required>
                          </div>
                         </div>


                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">Update Coupon</button>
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
