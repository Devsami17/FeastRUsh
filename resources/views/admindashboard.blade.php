<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">



<head>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description"
		content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
	<meta name="keywords"
		content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
	<meta name="author" content="Dreams Technologies">
	<meta name="robots" content="index, follow">
	<title>FeastRush - Admin Panel</title>



	<!-- Favicon --><link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin_assets/img/favicon.png') }}">

<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('admin_assets/img/favicon.png') }}">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/css/bootstrap.min.css') }}">

<!-- Datetimepicker CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/css/bootstrap-datetimepicker.min.css') }}">

<!-- animation CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/css/animate.css') }}">

<!-- Select2 CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/select2/css/select2.min.css') }}">

<!-- Daterangepicker CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/daterangepicker/daterangepicker.css') }}">

<!-- Tabler Icon CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/tabler-icons/tabler-icons.min.css') }}">

<!-- Fontawesome CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/fontawesome/css/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/fontawesome/css/all.min.css') }}">

<!-- Color Picker Css -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">

<!-- Main CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/css/style.css') }}">

<!-- Load theme-script.js after defining themesettings -->
<script src="{{ asset('admin_assets/js/theme-script.js') }}"></script>


	

</head>

<body>
	<div id="global-loader">
		<div class="whirly-loader"> </div>
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<div class="header">
			<div class="main-header">
				<!-- Logo -->
				<div class="header-left active">
					<a href="index.html" class="logo logo-normal">
						<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
					</a>
					<a href="index.html" class="logo logo-white">
						<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
					</a>
					<a href="index.html" class="logo-small">
						<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
					</a>
				</div>
				<!-- /Logo -->
				<a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

				<!-- Header Menu -->
				<ul class="nav user-menu">






					<li class="nav-item dropdown link-nav">
						<a href="javascript:void(0);" class="btn btn-primary btn-md d-inline-flex align-items-center"
							data-bs-toggle="dropdown">
							<i class="ti ti-circle-plus me-1"></i>Add New
						</a>
						<div class="dropdown-menu dropdown-xl dropdown-menu-center">
							<div class="row g-2">
								<div class="col-md-2">
									<a href="insert_categories" class="link-item">
										<span class="link-icon">
											<i class="ti  ti-tools-kitchen-3"></i>
										</span>
										<p>Category</p>
									</a>
								</div>
								<div class="col-md-2">
									<a href="insert_menu_items" class="link-item">
										<span class="link-icon">
											<i class="ti ti-tools-kitchen-3"></i>
										</span>
										<p>Item</p>
									</a>
								</div>
								<div class="col-md-2">
									<a href="insert_orders" class="link-item">
										<span class="link-icon">
											<i class="ti ti-box"></i>
										</span>
										<p>Orders</p>
									</a>
								</div>
								<div class="col-md-2">
									<a href="insert_tables" class="link-item">
										<span class="link-icon">
											<i class="ti ti-users"></i>
										</span>
										<p>Tables</p>
									</a>
								</div>
								<div class="col-md-2">
									<a href="insert_coupons" class="link-item">
										<span class="link-icon">
											<i class="ti ti-users-group"></i>
										</span>
										<p>Coupons</p>
									</a>
								</div>
								<div class="col-md-2">
									<a href="all-inventory.html" class="link-item">
										<span class="link-icon">
											<i class="ti ti-building-warehouse"></i>
										</span>
										<p>Inventory</p>
									</a>
								</div>
                								<div class="col-md-2">
									<a href="insert_ingredients" class="link-item">
										<span class="link-icon">
											<i class="ti ti-building-warehouse"></i>
										</span>
										<p>Ingredients</p>
									</a>
								</div>
							
							
							</div>
						</div>
					</li>

					<li class="nav-item pos-nav">
						<a href="pos.html" class="btn btn-dark btn-md d-inline-flex align-items-center">
							<i class="ti ti-device-laptop me-1"></i>POS
						</a>
					</li>




					<!-- Notifications -->
					<li class="nav-item dropdown nav-item-box">
						<a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
							<i class="ti ti-bell"></i>
						</a>
						<div class="dropdown-menu notifications">
							<div class="topnav-dropdown-header">
								<h5 class="notification-title">Notifications</h5>
								<a href="javascript:void(0)" class="clear-noti">Mark all as read</a>
							</div>
							<div class="noti-content">
								<ul class="notification-list">
									<li class="notification-message">
										<a href="activities.html">
											<div class="media d-flex">
												<span class="avatar flex-shrink-0">
													<img alt="Img" src="../admin_assets/img/profiles/avatar-13.jpg">
												</span>
												<div class="flex-grow-1">
													<p class="noti-details"><span class="noti-title">James Kirwin</span>
														confirmed his order. Order No: #78901.Estimated delivery: 2 days
													</p>
													<p class="noti-time">4 mins ago</p>
												</div>
											</div>
										</a>
									</li>
									<li class="notification-message">
										<a href="activities.html">
											<div class="media d-flex">
												<span class="avatar flex-shrink-0">
													<img alt="Img" src="../admin_assets/img/profiles/avatar-03.jpg">
												</span>
												<div class="flex-grow-1">
													<p class="noti-details"><span class="noti-title">Leo Kelly</span>
														cancelled his order scheduled for 17 Jan 2025</p>
													<p class="noti-time">10 mins ago</p>
												</div>
											</div>
										</a>
									</li>
									<li class="notification-message">
										<a href="activities.html" class="recent-msg">
											<div class="media d-flex">
												<span class="avatar flex-shrink-0">
													<img alt="Img" src="../admin_assets/img/profiles/avatar-17.jpg">
												</span>
												<div class="flex-grow-1">
													<p class="noti-details">Payment of $50 received for Order #67890
														from <span class="noti-title">Antonio Engle</span></p>
													<p class="noti-time">05 mins ago</p>
												</div>
											</div>
										</a>
									</li>
									<li class="notification-message">
										<a href="activities.html" class="recent-msg">
											<div class="media d-flex">
												<span class="avatar flex-shrink-0">
													<img alt="Img" src="../admin_assets/img/profiles/avatar-02.jpg">
												</span>
												<div class="flex-grow-1">
													<p class="noti-details"><span class="noti-title">Andrea</span>
														confirmed his order. Order No: #73401.Estimated delivery: 3 days
													</p>
													<p class="noti-time">4 mins ago</p>
												</div>
											</div>
										</a>
									</li>
								</ul>
							</div>
							<div class="topnav-dropdown-footer d-flex align-items-center gap-3">
								<a href="#" class="btn btn-secondary btn-md w-100">Cancel</a>
								<a href="activities.html" class="btn btn-primary btn-md w-100">View all</a>
							</div>
						</div>
					</li>
					<!-- /Notifications -->

					<li class="nav-item nav-item-box">
						<a href="settings.html"><i class="ti ti-settings"></i></a>
					</li>
					<li class="nav-item dropdown has-arrow main-drop profile-nav">
						<a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
							<span class="user-info p-0">
								<span class="user-letter">
									<img src="../admin_assets/img/profiles/avator1.jpg" alt="Img" class="img-fluid">
								</span>
							</span>
						</a>
						<div class="dropdown-menu menu-drop-user">
							<div class="profileset d-flex align-items-center">
								<span class="user-img me-2">
									<img src="../admin_assets/img/profiles/avator1.jpg" alt="Img">
								</span>
								<div>
									<h6 class="fw-medium">John Smilga</h6>
									<p>Admin</p>
								</div>
							</div>

							<a class="dropdown-item logout pb-0" href="logout.html"><i
									class="ti ti-logout me-2"></i>Logout</a>
						</div>
					</li>
				</ul>
				<!-- /Header Menu -->

				<!-- Mobile Menu -->
				<div class="dropdown mobile-user-menu">
					<a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
						aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
					<div class="dropdown-menu dropdown-menu-right">

						<a class="dropdown-item" href="logout.html">Logout</a>
					</div>
				</div>
				<!-- /Mobile Menu -->
			</div>
		</div>
		<!-- /Header -->

		<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			<div class="sidebar-logo active">
				<a href="index.html" class="logo logo-normal">
					<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
				</a>
				<a href="index.html" class="logo logo-white">
					<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
				</a>
				<a href="index.html" class="logo-small">
					<img src="../admin_assets/img/logo_feastrush.png" alt="Img">
				</a>
				<!-- <a id="toggle_btn" href="javascript:void(0);">
						<i data-feather="chevrons-left" class="feather-16"></i>
					</a> -->
			</div>
			<!-- /Logo -->


			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="submenu-open">

							<ul>
								<li class="active"><a href="index.html"><i
											class="ti ti-home fs-16 me-2"></i><span>Dashboard</span></a></li>
								<li class="submenu">
									<a href="javascript:void(0);" ><i
											class="ti ti-box fs-16 me-2"></i><span>Orders</span><span
											class="menu-arrow"></span></a>
									<ul>
										<li><a href="orders_list" >All Orders</a></li>
										<li><a href="orders-history.html">Order History</a></li>

									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class=" "><i
											class="ti ti-tools-kitchen-3 fs-16 me-2"></i><span>Menu Management</span><span
											class="menu-arrow"></span></a>
									<ul>
										<li><a href="menu_items_list">All Items</a></li>
										<li><a href="categories_list">All Categories</a></li>

									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class=" "><i
											class="ti ti-building-warehouse fs-16 me-2"></i><span>Inventory</span><span
											class="menu-arrow"></span></a>
									<ul>
										<li><a href="all-inventory.html">All Inventory</a></li>
										<li><a href="recipe-mapping.html">Recipe Mapping</a></li>
										<li><a href="add-purchase-entry.html">Add Purchase Entry </a></li>


									</ul>
								</li>
								<li><a href="tables_list"><i class="ti ti-picnic-table fs-16 me-2"></i><span>Table
											Management</span></a></li>
                  <li><a href="ingredients_list"><i class="ti ti-picnic-table fs-16 me-2"></i><span>Ingredients_list</span></a></li>
                                    <li><a href="coupons_list"><i class="ti ti-picnic-table fs-16 me-2"></i><span>Coupons_list</span></a></li>

								<li><a href="customers.html"><i
											class="ti ti-users fs-16 me-2"></i><span>Customers</span></a></li>
								<li><a href="users.html"><i
											class="ti ti-users-group fs-16 me-2"></i><span>Users</span></a></li>
								<li class="submenu">
									<a href="javascript:void(0);" class=" "><i
											class="ti ti-file-analytics fs-16 me-2"></i><span>Reports</span><span
											class="menu-arrow"></span></a>
									<ul>
										<li><a href="sales-report.html">Sales Report</a></li>
										<li><a href="order-report.html">Order Report</a></li>
										<li><a href="inventory-usage-report.html">Inventory Usage Report </a></li>


									</ul>
								</li>
								<li><a href="settings.html"><i
											class="ti ti-settings fs-16 me-2"></i><span>Settings</span></a></li>
							</ul>
						</li>


						<!-- <li class="submenu-open">
							<h6 class="submenu-hdr">Content (CMS)</h6>
							<ul>
						
								<li><a href="testimonials.html"><i class="ti ti-star fs-16 me-2"></i><span>Testimonials</span></a></li>
								

							</ul>
						</li> -->




					</ul>
				</div>
			</div>
		</div>


		<div class="page-wrapper">
			<div class="content">

				<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
					<div class="mb-3">
						<h1 class="mb-1">Welcome, Admin</h1>

					</div>
					<div class="input-icon-start position-relative mb-3">
						<span class="input-icon-addon fs-16 text-gray-9">
							<i class="ti ti-calendar"></i>
						</span>
						<input type="text" class="form-control date-range bookingrange" placeholder="Search Product">
					</div>
				</div>


        <div class="container py-4">
  <h1 class="mb-4">📊 Sales Dashboard</h1>
  {{-- Sales summary --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h6>Today</h6>
        <h3>PKR {{ number_format($todaySales, 2) }}</h3>
        <small>{{ $ordersToday }} orders</small>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h6>This Month</h6>
        <h3>PKR {{ number_format($monthSales, 2) }}</h3>
        <small>{{ $ordersMonth }} orders</small>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h6>This Year</h6>
        <h3>PKR {{ number_format($yearSales, 2) }}</h3>
        <small>{{ $ordersYear }} orders</small>
      </div>
    </div>
  </div>

  {{-- Top items --}}
  <div class="row">
    <div class="col-md-6 mb-3">
      <div class="card p-3 shadow-sm">
        <h5>🔥 Top Items — Today</h5>
        <ol>
          @forelse($topToday as $ti)
            <li>{{ $ti->menu_item->name ?? 'Unknown' }} — {{ $ti->total_qty }} pcs</li>
          @empty
            <li>No sales today</li>
          @endforelse
        </ol>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <div class="card p-3 shadow-sm">
        <h5>🔥 Top Items — This Month</h5>
        <ol>
          @forelse($topMonth as $tm)
            <li>{{ $tm->menu_item->name ?? 'Unknown' }} — {{ $tm->total_qty }} pcs</li>
          @empty
            <li>No sales this month</li>
          @endforelse
        </ol>
      </div>
    </div>

    <div class="col-12 mt-3">
      <div class="card p-3 shadow-sm">
        <h5>🔥 Top Items — This Year</h5>
        <ol>
          @forelse($topYear as $ty)
            <li>{{ $ty->menu_item->name ?? 'Unknown' }} — {{ $ty->total_qty }} pcs</li>
          @empty
            <li>No sales this year</li>
          @endforelse
        </ol>
      </div>
    </div>
  </div>
</div>
<div class="row mb-4">
  <div class="col-md-3">
    <label for="start_date" class="form-label">Start Date</label>
    <input type="date" id="start_date" class="form-control">
  </div>
  <div class="col-md-3">
    <label for="end_date" class="form-label">End Date</label>
    <input type="date" id="end_date" class="form-control">
  </div>
  <div class="col-md-2 d-flex align-items-end">
    <button class="btn btn-primary w-100" id="filterBtn">Filter</button>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <div class="d-flex justify-content-between align-items-center">
        <h5>📈 Sales Trends</h5>
        <select id="salesFilter" class="form-select form-select-sm" style="width: auto;">
          <option value="7days">Last 7 Days</option>
          <option value="month">This Month</option>
          <option value="year">This Year</option>
        </select>
      </div>
      <canvas id="salesChart"></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <div class="d-flex justify-content-between align-items-center">
        <h5>🍽️ Top Items</h5>
        <select id="itemsFilter" class="form-select form-select-sm" style="width: auto;">
          <option value="today">Today</option>
          <option value="month">This Month</option>
          <option value="year">This Year</option>
        </select>
      </div>
      <canvas id="topItemsChart"></canvas>
    </div>
  </div>
</div>

	<!-- /Main Wrapper -->

	<!-- Add Stock -->
	<div class="modal fade" id="add-stock">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<div class="page-title">
						<h4>Add Stock</h4>
					</div>
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form action="https://dreamspos.dreamstechnologies.com/html/template/index.html">
					<div class="modal-body">
						<div class="row">
							<div class="col-lg-12">
								<div class="mb-3">
									<label class="form-label">Warehouse <span class="text-danger ms-1">*</span></label>
									<select class="select">
										<option>Select</option>
										<option>Lobar Handy</option>
										<option>Quaint Warehouse</option>
									</select>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="mb-3">
									<label class="form-label">Store <span class="text-danger ms-1">*</span></label>
									<select class="select">
										<option>Select</option>
										<option>Selosy</option>
										<option>Logerro</option>
									</select>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="mb-3">
									<label class="form-label">Responsible Person <span
											class="text-danger ms-1">*</span></label>
									<select class="select">
										<option>Select</option>
										<option>Steven</option>
										<option>Gravely</option>
									</select>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="search-form mb-0">
									<label class="form-label">Product <span class="text-danger ms-1">*</span></label>
									<div class="position-relative">
										<input type="text" class="form-control" placeholder="Select Product">
										<i data-feather="search" class="feather-search"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-md btn-dark me-2" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-md btn-primary">Add Stock</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- /Add Stock -->
	<!-- jQuery -->
<script src="{{ asset('admin_assets/js/jquery-3.7.1.min.js') }}"></script>

<!-- Feather Icon JS -->
<script src="{{ asset('admin_assets/js/feather.min.js') }}"></script>

<!-- Slimscroll JS -->
<script src="{{ asset('admin_assets/js/jquery.slimscroll.min.js') }}"></script>

<!-- Bootstrap Core JS -->
<script src="{{ asset('admin_assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- ApexChart JS -->
<script src="{{ asset('admin_assets/plugins/apexchart/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/apexchart/chart-data.js') }}"></script>

<!-- Chart JS -->
<script src="{{ asset('admin_assets/plugins/chartjs/chart.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/chartjs/chart-data.js') }}"></script>

<!-- Daterangepicker JS -->
<script src="{{ asset('admin_assets/js/moment.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/daterangepicker/daterangepicker.js') }}"></script>

<!-- Select2 JS -->
<script src="{{ asset('admin_assets/plugins/select2/js/select2.min.js') }}"></script>

<!-- Color Picker JS -->
<script src="{{ asset('admin_assets/plugins/@simonwep/pickr/pickr.es5.min.js') }}"></script>

<!-- Custom JS -->
<script src="{{ asset('admin_assets/js/theme-colorpicker.js') }}"></script>
<script src="{{ asset('admin_assets/js/script.js') }}"></script>
	<script>
	const salesCtx = document.getElementById('salesChart').getContext('2d');
const itemsCtx = document.getElementById('topItemsChart').getContext('2d');

// Create initial charts
let salesChart = new Chart(salesCtx, {
  type: 'line',
  data: { 
    labels: [], 
    datasets: [{ 
      label: 'Sales (PKR)', 
      data: [], 
      borderColor: 'blue', 
      backgroundColor: 'rgba(0,0,255,0.1)',
      fill: true 
    }] 
  }
});

let itemsChart = new Chart(itemsCtx, {
  type: 'bar',
  data: { 
    labels: [], 
    datasets: [{ 
      label: 'Quantity Sold', 
      data: [], 
      backgroundColor: 'orange' 
    }] 
  }
});

// Format labels for both daily and monthly
function formatLabel(dateStr) {
  if (!dateStr) return "";

  // Monthly format (YYYY-MM)
  if (dateStr.length === 7) {
    return new Date(dateStr + "-01").toLocaleDateString("en-US", { month: "short", year: "numeric" });
  }

  // Daily format (YYYY-MM-DD)
  if (dateStr.length === 10) {
    return new Date(dateStr).toLocaleDateString("en-US", { month: "short", day: "numeric" });
  }

  return dateStr;
}

// Fetch sales data
function loadSalesData(filter, startDate = null, endDate = null) {
  let url = `/admin/sales-data`;

  if (startDate && endDate) {
    url += `?start_date=${startDate}&end_date=${endDate}`;
  } else if (filter) {
    url += `/${filter}`;
  }

  fetch(url)
    .then(res => res.json())
    .then(data => {
      // Check whether response is daily or monthly
      const labels = data.map(d => formatLabel(d.date ?? d.month));
      const values = data.map(d => d.total);

      salesChart.data.labels = labels;
      salesChart.data.datasets[0].data = values;
      salesChart.update();
    });
}

// Fetch top items
function loadTopItems(filter) {
  fetch(`/admin/top-items/${filter}`)
    .then(res => res.json())
    .then(items => {
      itemsChart.data.labels = items.map(i => i.menu_item?.name ?? "Unknown");
      itemsChart.data.datasets[0].data = items.map(i => i.qty);
      itemsChart.update();
    });
}

// Filters
document.getElementById('salesFilter').addEventListener('change', e => {
  loadSalesData(e.target.value);
});

document.getElementById('itemsFilter').addEventListener('change', e => {
  loadTopItems(e.target.value);
});

// Custom date range
document.getElementById('filterBtn').addEventListener('click', () => {
  const start = document.getElementById('start_date').value;
  const end = document.getElementById('end_date').value;
  if (start && end) {
    loadSalesData(null, start, end);
  } else {
    alert("Please select both start and end dates.");
  }
});

// Defaults
loadSalesData('7days');
loadTopItems('today');
</script>
<!-- Remove or replace the Cloudflare Rocket Loader if not needed -->
<!-- <script src="{{ asset('assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js') }}" data-cf-settings="948f03d8cd73c78873ac736f-|49" defer></script> -->
</body>
</html>
