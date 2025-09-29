<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from askbootstrap.com/preview/swiggiweb-v1-1/home.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 19:57:42 GMT -->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Askbootstrap">
    <meta name="author" content="Askbootstrap">
    <link rel="icon" type="image/png" href="../template_assets/img/favicon.png">
    <title>FeastRush</title>
    <!-- Slick Slider -->
    <link href="../template_assets/vendor/slick/slick/slick.css" rel="stylesheet" type="text/css">
    <link href="../template_assets/vendor/slick/slick/slick-theme.css" rel="stylesheet" type="text/css">
    <!-- Feather Icon-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.34.1/tabler-icons.min.css"
    integrity="sha512-s0zOeW/zxh8f817uykbgBqmx1dwmdvWwQYamh+lU9NzP8jeQ/ikNPE9dBK+C55A5WUtOetZAI09tLxKIj0r9WQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer">

    <link href="../template_assets/vendor/icons/feather.css" rel="stylesheet" type="text/css">
    <!-- Bootstrap core CSS -->
    <link href="../template_assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="../template_assets/css/style.css" rel="stylesheet">
    <!-- Sidebar CSS -->
    <link href="../template_assets/vendor/sidebar/demo.css" rel="stylesheet">
</head>

<body class="fixed-bottom-bar">








{{-- Review Toast (bottom-right) --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
  <div id="reviewToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="reviewToastBody">
        Your order is completed 🎉 Would you like to review it?
      </div>
      <button type="button" class="btn btn-light btn-sm my-2 me-2" id="btnReviewNow">Review Now</button>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

{{-- Review Modal --}}
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="reviewForm">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Rate your order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label d-block">Rating*</label>
            <div class="d-flex gap-2">
              @for($i=1;$i<=5;$i++)
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" id="rating{{$i}}" value="{{$i}}" required>
                  <label class="form-check-label" for="rating{{$i}}">{{$i}} ★</label>
                </div>
              @endfor
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea name="comment" class="form-control" rows="3" placeholder="Tell us about your experience (optional)"></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Later</button>
          <button type="submit" class="btn btn-primary">Submit Review</button>
        </div>
      </div>
    </form>
  </div>
</div>



















<header class="section-header">
    <section class="header-main shadow-sm bg-white py-3">
        <div class="container">
            <div class="row align-items-center">

                <!-- Logo -->
                <div class="col-md-3 col-6">
                    <a href="{{ url('home') }}" class="brand-wrap d-flex align-items-center">
                        <img src="../template_assets/img/logo_feastrush.png" alt="Feast Rush Logo" class="img-fluid">
                        <h4 class="ms-2 mb-0 fw-bold text-primary">Feast Rush</h4>
                    </a>
                </div>

                <!-- Search + Widgets -->
                <div class="col-md-9 col-6">
                    <div class="d-flex align-items-center justify-content-end">

                        <!-- Search -->
                        <a href="search.html" class="me-4 text-dark d-flex align-items-center">
                            <i class="feather-search h5 me-1"></i> <span class="d-none d-md-inline">Search</span>
                        </a>

                        <!-- Offers -->
                        <a href="offers.html" class="btn btn-primary me-4 d-flex align-items-center">
                            <i class="feather-disc h5 me-1"></i> <span class="d-none d-md-inline">Offers</span>
                        </a>

                        <!-- Sign in / Account -->
                        <div class="dropdown me-4">
                            <a href="#" class="d-flex align-items-center text-dark" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="../template_assets/img/user/1.jpg" class="rounded-circle me-2" style="width:35px; height:35px;"> Hi Osahan
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.html">My account</a></li>
                                <li><a class="dropdown-item" href="contact-us.html">Contact us</a></li>
                                <li><a class="dropdown-item" href="login.html">Logout</a></li>
                            </ul>
                        </div>

                        <!-- Cart -->
                        <a href="bucket" class="position-relative text-dark me-3">
                            <i class="feather-shopping-cart h4 mb-0"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                                0
                            </span>
                        </a>

                        <!-- Mobile toggle -->
                        <a class="toggle d-md-none" href="#">
                            <span class="burger-icon"></span>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>
</header>

    <div class="osahan-home-page">
        <div class="bg-primary p-3 d-none">
            <div class="text-white">
                <div class="title d-flex align-items-center">
                    <a class="toggle" href="#">
                        <span></span>
                    </a>
                    <h4 class="fw-bold m-0 ps-5">Browse</h4>
                    <a class="text-white fw-bold ms-auto" data-bs-toggle="modal" data-bs-target="#exampleModal"
                        href="#">Filter</a>
                </div>
            </div>
            <div class="input-group bg-white rounded shadow-sm mt-3">
                <span class="input-group-text bg-transparent border-0 rounded-0"><i
                        class="feather-search"></i></span>
                <input type="text" class="form-control bg-transparent border-0 rounded-0 px-0 shadow-none"
                    placeholder="Enter Your Location" aria-label="Enter Your Location" >
            </div>
        </div>
        <!-- Filters -->
        <div class="container mt-5">
            <ul class="nav nav-tabs border-0 d-flex justify-content-center" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active border-0 bg-light text-dark rounded" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true"><i class="ti ti-pizza me-2"></i>Promotion</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link border-0 bg-light text-dark rounded ms-2" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="ti ti-pizza  me-2"></i>Everyday Value</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link border-0 bg-light text-dark rounded ms-2" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="ti ti-pizza  me-2"></i>Signature-Boxes</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link border-0 bg-light text-dark rounded ms-2" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="ti ti-pizza  me-2"></i>Sharing</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link border-0 bg-light text-dark rounded ms-2" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="ti ti-pizza  me-2"></i>Snacks & Beverages</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link border-0 bg-light text-dark rounded ms-2" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="ti ti-pizza  me-2"></i>Midnight Deals</a>
                </li>
            </ul>
        </div>
       
        <div class="container">
            <!-- Trending this week -->
            <div class="pt-4 pb-2 title d-flex align-items-center">
                <h5 class="mb-1">Trending this week</h5>
              
            </div>
            <!-- slider -->
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i class="feather-heart"></i></a></div>
                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="https://www.kfcpakistan.com/images/29700d60-f1a2-11ef-9e56-b384176afb2a-Krunchburger_variant_0-2025-02-23045345.png" class="img-fluid item-img w-100">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">Krunch Burger
                          </a>
                                </h6>
                                <p>Krunch fillet, spicy mayo, lettuce, sandwiched between a sesame seed bun...</p>
                                <h4>Rs 310</h4>
                                <button><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i class="feather-heart"></i></a></div>
                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="https://www.kfcpakistan.com/images/29700d60-f1a2-11ef-9e56-b384176afb2a-Krunchburger_variant_0-2025-02-23045345.png" class="img-fluid item-img w-100">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">Krunch Burger
                          </a>
                                </h6>
                                <p>Krunch fillet, spicy mayo, lettuce, sandwiched between a sesame seed bun...</p>
                                <h4>Rs 310</h4>
                                <button><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i class="feather-heart"></i></a></div>
                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="https://www.kfcpakistan.com/images/29700d60-f1a2-11ef-9e56-b384176afb2a-Krunchburger_variant_0-2025-02-23045345.png" class="img-fluid item-img w-100">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">Krunch Burger
                          </a>
                                </h6>
                                <p>Krunch fillet, spicy mayo, lettuce, sandwiched between a sesame seed bun...</p>
                                <h4>Rs 310</h4>
                                <button><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i class="feather-heart"></i></a></div>
                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="https://www.kfcpakistan.com/images/29700d60-f1a2-11ef-9e56-b384176afb2a-Krunchburger_variant_0-2025-02-23045345.png" class="img-fluid item-img w-100">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">Krunch Burger
                          </a>
                                </h6>
                                <p>Krunch fillet, spicy mayo, lettuce, sandwiched between a sesame seed bun...</p>
                                <h4>Rs 310</h4>
                                <button><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i class="feather-heart"></i></a></div>
                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="https://www.kfcpakistan.com/images/29700d60-f1a2-11ef-9e56-b384176afb2a-Krunchburger_variant_0-2025-02-23045345.png" class="img-fluid item-img w-100">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">Krunch Burger
                          </a>
                                </h6>
                                <p>Krunch fillet, spicy mayo, lettuce, sandwiched between a sesame seed bun...</p>
                                <h4>Rs 310</h4>
                                <button><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                            </div>
                           
                        </div>
                    </div>
                </div>

                @foreach($fetch as $f)
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                        <div class="list-card-image">
                           
                            <div class="favourite-heart text-danger position-absolute rounded-circle">
                              <a href="javascript:void(0);" class="wishlist-toggle" data-id="{{ $f->id }}">
                                <i class="feather-heart"></i>
                              </a>
                            </div>

                            <!-- <div class="member-plan position-absolute"><span class="badge text-bg-dark">Promoted</span></div> -->
                            <a href="restaurant.html">
                                <img alt="#" src="{{asset('Menu_Item_Images/'.$f->image)}}" alt="{{ $f->name }}" width="300px">
                            </a>
                        </div>
                        <div class="p-3 position-relative">
                            <div class="list-card-body">
                                <h6 class="mb-1"><a href="restaurant.html" class="text-black">{{$f->name}}
                          </a>
                                </h6>
                                <p>{{$f->description}}</p>
                                <h4>PKR {{$f->price}}</h4>
                                <button class="atc" data-productname="{{$f->name}}" data-productprice="{{$f->price}}" data-productimage="{{$f->image}}" data-productid="{{ $f->id }}"><i class="ti ti-shopping-cart-check me-2"></i>ADD TO BUCKET</button>
                                <input type="number" class="form-control atcquantity" placeholder="Enter quantity" min="1" value="1">         
                            </div>
                           
                        </div>
                    </div>
                </div>
                @endforeach

                
            </div>

        </div>
    </div>
    <!-- Footer -->
    <div class="osahan-menu-fotter fixed-bottom bg-white px-3 py-2 text-center d-none">
        <div class="row">
            <div class="col selected">
                <a href="home.html" class="text-danger small fw-bold text-decoration-none">
                    <p class="h4 m-0"><i class="feather-home text-danger"></i></p>
                    Home
                </a>
            </div>
            <div class="col">
                <a href="most_popular.html" class="text-dark small fw-bold text-decoration-none">
                    <p class="h4 m-0"><i class="feather-map-pin"></i></p>
                    Trending
                </a>
            </div>
            <div class="col bg-white rounded-circle mt-n4 px-3 py-2">
                <div class="bg-danger rounded-circle mt-n0 shadow">
                    <a href="checkout.html" class="text-white small fw-bold text-decoration-none">
                        <i class="feather-shopping-cart"></i>
                    </a>
                </div>
            </div>
            <div class="col">
                <a href="favorites.html" class="text-dark small fw-bold text-decoration-none">
                    <p class="h4 m-0"><i class="feather-heart"></i></p>
                    Favorites
                </a>
            </div>
            <div class="col">
                <a href="profile.html" class="text-dark small fw-bold text-decoration-none">
                    <p class="h4 m-0"><i class="feather-user"></i></p>
                    Profile
                </a>
            </div>
        </div>
    </div>
    <!-- footer -->
    <!-- <footer class="section-footer border-top bg-dark">
        <div class="container">
            <div class="footer-top padding-y py-5">
                <div class="row">
                    <aside class="col-md-4 footer-about">
                        <article class="d-flex pb-3">
                            <div><img alt="#" src="../template_assets/img/logo_feastrush.png" class="logo-footer me-3"></div>
                            <div>
                                <h6 class="title text-white">About Us</h6>
                                <p class="text-muted">Our Vision is to deliver high-quality food on a time.</p>
                                <div class="d-flex align-items-center">
                                    <a class="btn btn-icon btn-outline-light me-1 btn-sm" title="Facebook"
                                        target="_blank" href="#"><i class="feather-facebook"></i></a>
                                    <a class="btn btn-icon btn-outline-light me-1 btn-sm" title="Instagram"
                                        target="_blank" href="#"><i class="feather-instagram"></i></a>
                                    <a class="btn btn-icon btn-outline-light me-1 btn-sm" title="Youtube"
                                        target="_blank" href="#"><i class="feather-youtube"></i></a>
                                    <a class="btn btn-icon btn-outline-light me-1 btn-sm" title="Twitter"
                                        target="_blank" href="#"><i class="feather-twitter"></i></a>
                                </div>
                            </div>
                        </article>
                    </aside>
                    <aside class="col-sm-3 col-md-2 text-white">
                        <h6 class="title">Error Pages</h6>
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="not-found.html" class="text-muted">Not found</a></li>
                            <li> <a href="maintence.html" class="text-muted">Maintence</a></li>
                            <li> <a href="coming-soon.html" class="text-muted">Coming Soon</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-3 col-md-2 text-white">
                        <h6 class="title">Services</h6>
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="faq.html" class="text-muted">Delivery Support</a></li>
                            <li> <a href="contact-us.html" class="text-muted">Contact Us</a></li>
                            <li> <a href="terms.html" class="text-muted">Terms of use</a></li>
                            <li> <a href="privacy.html" class="text-muted">Privacy policy</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-3  col-md-2 text-white">
                        <h6 class="title">For users</h6>
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="login.html" class="text-muted"> User Login </a></li>
                            <li> <a href="signup.html" class="text-muted"> User register </a></li>
                            <li> <a href="forgot_password.html" class="text-muted"> Forgot Password </a></li>
                            <li> <a href="profile.html" class="text-muted"> Account Setting </a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-3  col-md-2 text-white">
                        <h6 class="title">More Pages</h6>
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="trending.html" class="text-muted"> Trending </a></li>
                            <li> <a href="most_popular.html" class="text-muted"> Most popular </a></li>
                            <li> <a href="restaurant.html" class="text-muted"> Restaurant Details </a></li>
                            <li> <a href="favorites.html" class="text-muted"> Favorites </a></li>
                        </ul>
                    </aside>
                </div>
                
            </div>
            
            <section class="footer-center border-top padding-y py-5">
                <h6 class="title text-white">Countries</h6>
                <div class="row">
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">India</a></li>
                            <li> <a href="#" class="text-muted">Indonesia</a></li>
                            <li> <a href="#" class="text-muted">Ireland</a></li>
                            <li> <a href="#" class="text-muted">Italy</a></li>
                            <li> <a href="#" class="text-muted">Lebanon</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">Malaysia</a></li>
                            <li> <a href="#" class="text-muted">New Zealand</a></li>
                            <li> <a href="#" class="text-muted">Philippines</a></li>
                            <li> <a href="#" class="text-muted">Poland</a></li>
                            <li> <a href="#" class="text-muted">Portugal</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">Australia</a></li>
                            <li> <a href="#" class="text-muted">Brasil</a></li>
                            <li> <a href="#" class="text-muted">Canada</a></li>
                            <li> <a href="#" class="text-muted">Chile</a></li>
                            <li> <a href="#" class="text-muted">Czech Republic</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">Turkey</a></li>
                            <li> <a href="#" class="text-muted">UAE</a></li>
                            <li> <a href="#" class="text-muted">United Kingdom</a></li>
                            <li> <a href="#" class="text-muted">United States</a></li>
                            <li> <a href="#" class="text-muted">Sri Lanka</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">Qatar</a></li>
                            <li> <a href="#" class="text-muted">Singapore</a></li>
                            <li> <a href="#" class="text-muted">Slovakia</a></li>
                            <li> <a href="#" class="text-muted">South Africa</a></li>
                            <li> <a href="#" class="text-muted">Green Land</a></li>
                        </ul>
                    </aside>
                    <aside class="col-sm-2 col-md-2 text-white">
                        <ul class="list-unstyled hov_footer">
                            <li> <a href="#" class="text-muted">Pakistan</a></li>
                            <li> <a href="#" class="text-muted">Bangladesh</a></li>
                            <li> <a href="#" class="text-muted">Bhutaan</a></li>
                            <li> <a href="#" class="text-muted">Nepal</a></li>
                        </ul>
                    </aside>
                </div>
               
            </section>
        </div>
       
   
    </footer> -->
    <nav id="main-nav">
        <ul class="second-nav">
            <li><a href="home.html"><i class="feather-home me-2"></i> Homepage</a></li>
            <li><a href="my_order.html"><i class="feather-list me-2"></i> My Orders</a></li>
            <li>
                <a href="#"><i class="feather-edit-2 me-2"></i> Authentication</a>
                <ul>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="signup.html">Register</a></li>
                    <li><a href="forgot_password.html">Forgot Password</a></li>
                    <li><a href="verification.html">Verification</a></li>
                    <li><a href="location.html">Location</a></li>
                </ul>
            </li>
            <li><a href="favorites.html"><i class="feather-heart me-2"></i> Favorites</a></li>
            <li><a href="trending.html"><i class="feather-trending-up me-2"></i> Trending</a></li>
            <li><a href="most_popular.html"><i class="feather-award me-2"></i> Most Popular</a></li>
            <li><a href="restaurant.html"><i class="feather-paperclip me-2"></i> Restaurant Detail</a></li>
            <li><a href="checkout.html"><i class="feather-list me-2"></i> Checkout</a></li>
            <li><a href="successful.html"><i class="feather-check-circle me-2"></i> Successful</a></li>
            <li><a href="map.html"><i class="feather-map-pin me-2"></i> Live Map</a></li>
            <li>
                <a href="#"><i class="feather-user me-2"></i> Profile</a>
                <ul>
                    <li><a href="profile.html">Profile</a></li>
                    <li><a href="favorites.html">Delivery support</a></li>
                    <li><a href="contact-us.html">Contact Us</a></li>
                    <li><a href="terms.html">Terms of use</a></li>
                    <li><a href="privacy.html">Privacy & Policy</a></li>
                </ul>
            </li>
            <li>
                <a href="#"><i class="feather-alert-triangle me-2"></i> Error</a>
                <ul>
                    <li><a href="not-found.html">Not Found</a>
                    <li><a href="maintence.html"> Maintence</a>
                    <li><a href="coming-soon.html">Coming Soon</a>
                </ul>
            </li>
            <li>
                <a href="#"><i class="feather-link me-2"></i> Navigation Link Example</a>
                <ul>
                    <li>
                        <a href="#">Link Example 1</a>
                        <ul>
                            <li>
                                <a href="#">Link Example 1.1</a>
                                <ul>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Link Example 1.2</a>
                                <ul>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                    <li><a href="#">Link</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><a href="#">Link Example 2</a></li>
                    <li><a href="#">Link Example 3</a></li>
                    <li><a href="#">Link Example 4</a></li>
                    <li data-nav-custom-content>
                        <div class="custom-message">
                            You can add any custom content to your navigation items. This text is just an example.
                        </div>
                    </li>
                </ul>
            </li>
        </ul>
        <ul class="bottom-nav">
            <li class="email">
                <a class="text-danger" href="home.html">
                    <p class="h5 m-0"><i class="feather-home text-danger"></i></p>
                    Home
                </a>
            </li>
            <li class="github">
                <a href="faq.html">
                    <p class="h5 m-0"><i class="feather-message-circle"></i></p>
                    FAQ
                </a>
            </li>
            <li class="ko-fi">
                <a href="contact-us.html">
                    <p class="h5 m-0"><i class="feather-phone"></i></p>
                    Help
                </a>
            </li>
        </ul>
    </nav>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="osahan-filter">
                        <div class="filter">
                            <!-- SORT BY -->
                            <div class="p-3 bg-light border-bottom">
                                <h6 class="m-0">SORT BY</h6>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios" id="customRadios1"
                                        value="option1" checked>
                                    <label class="form-check-label text-start w-100" for="customRadios1">
                                        Top Rated
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios" id="customRadios2"
                                        value="option2">
                                    <label class="form-check-label text-start w-100" for="customRadios2">
                                        Nearest Me
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios" id="customRadios3"
                                        value="option3">
                                    <label class="form-check-label text-start w-100" for="customRadios3">
                                        Cost High to Low
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios" id="customRadios4"
                                        value="option4">
                                    <label class="form-check-label text-start w-100" for="customRadios4">
                                        Cost Low to High
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios" id="customRadios5"
                                        value="option5">
                                    <label class="form-check-label text-start w-100" for="customRadios5">
                                        Most Popular
                                    </label>
                                </div>
                            </div>
                            <!-- Filter -->
                            <div class="p-3 bg-light border-bottom">
                                <h6 class="m-0">FILTER</h6>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" checked>
                                    <label class="form-check-label text-start w-100" for="defaultCheck1">
                                        Open Now
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck2">
                                    <label class="form-check-label text-start w-100" for="defaultCheck2">
                                        Credit Cards
                                    </label>
                                </div>
                            </div>
                            <div class="border-bottom p-3">
                                <div class="form-check form-check-reverse m-0">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck3">
                                    <label class="form-check-label text-start w-100" for="defaultCheck3">
                                        Alcohol Served
                                    </label>
                                </div>
                            </div>
                            <!-- Filter -->
                            <div class="p-3 bg-light border-bottom">
                                <h6 class="m-0">ADDITIONAL FILTERS</h6>
                            </div>
                            <div class="px-3 pt-3">
                                <input type="range" class="form-range" min="0" max="5" step="0.5">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label>Min</label>
                                        <input class="form-control" placeholder="$0" type="number">
                                    </div>
                                    <div class="col-6 text-end">
                                        <label>Max</label>
                                        <input class="form-control" placeholder="$1,0000" type="number">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-0 border-0">
                    <div class="col-6 m-0 p-0">
                        <button type="button" class="btn border-top btn-lg w-100" data-bs-dismiss="modal">Close</button>
                    </div>
                    <div class="col-6 m-0 p-0">
                        <button type="button" class="btn btn-primary btn-lg w-100">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JavaScript -->
    <script type="5e689032f0928e3ecaaa8e28-text/javascript" src="../template_assets/vendor/jquery/jquery.min.js"></script>
    <script type="5e689032f0928e3ecaaa8e28-text/javascript" src="../template_assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- slick Slider JS-->
    <script type="5e689032f0928e3ecaaa8e28-text/javascript" src="../template_assets/vendor/slick/slick/slick.min.js"></script>
    <!-- Sidebar JS-->
    <script type="5e689032f0928e3ecaaa8e28-text/javascript" src="../template_assets/vendor/sidebar/hc-offcanvas-nav.js"></script>
    <!-- Custom scripts for all pages-->
    <script type="5e689032f0928e3ecaaa8e28-text/javascript" src="../template_assets/js/osahan.js"></script>



<!-- <script src="../template_assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="5e689032f0928e3ecaaa8e28-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"dd471ab1978346bbb991feaa79e6ce5c","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script> -->
 <!-- Bootstrap JS (make sure it's normal, not altered by Rocket Loader) -->
<script src="../template_assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Slick Slider -->
<script src="../template_assets/vendor/slick/slick/slick.min.js"></script>

<!-- Sidebar JS -->
<script src="../template_assets/vendor/sidebar/hc-offcanvas-nav.js"></script>

<!-- Custom scripts for all pages -->
<script src="../template_assets/js/osahan.js"></script>





<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
    $('.atc').click(function() {  
        var pid = $(this).data('productid');
        var pname = $(this).data("productname"); 
        var pprice = $(this).data("productprice"); 
        var pimage = $(this).data("productimage"); 
        var pquantity = $(this).closest("div").find(".atcquantity").val(); 
        var total = pprice * pquantity;

        $.ajax({
            url: '/addtocart', 
            type: "POST",
            data: {
                "product_id": pid, 
                "product_name": pname, 
                "product_price": pprice, 
                "product_image": pimage, 
                "product_quantity": pquantity, 
                "total": total, 
                "_token": '{{ csrf_token() }}'
            },
            success: function(response) {
                alert('Product added to cart successfully!');
            },
            error: function(xhr, status, error) {
                alert('Error adding product to cart.');
            }
        });
    });
});

</script>

<script>
(function(){
  // Skip if not logged in (Blade check)
  @guest return; @endguest

  let currentOrderId = null;
  const toastEl = document.getElementById('reviewToast');
  const toastBody = document.getElementById('reviewToastBody');
  const reviewNowBtn = document.getElementById('btnReviewNow');
  const reviewForm = document.getElementById('reviewForm');
  const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
  const reviewToast = new bootstrap.Toast(toastEl, { delay: 8000 });

  // Keep track of already-notified orders (persist across pages)
  const notifiedKey = 'reviewNotifiedOrderIds';
  const getNotified = () => JSON.parse(localStorage.getItem(notifiedKey) || '[]');
  const setNotified = (arr) => localStorage.setItem(notifiedKey, JSON.stringify(arr));

  function showPrompt(data){
    currentOrderId = data.order_id;
    toastBody.textContent = `Order ${data.order_code} is completed 🎉 Would you like to review it?`;
    reviewToast.show();
  }

  function poll(){
    fetch("{{ route('reviews.pending') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
      .then(res => res.status === 204 ? null : res.json())
      .then(data => {
        if(!data) return;

        const notified = getNotified();
        if (notified.includes(data.order_id)) return; // already shown

        notified.push(data.order_id);
        setNotified(notified);
        showPrompt(data);
      })
      .catch(() => {});
  }

  // “Review Now” → open modal and set action to POST /orders/{id}/reviews
  reviewNowBtn.addEventListener('click', function(){
    if(!currentOrderId) return;
    reviewForm.action = `/orders/${currentOrderId}/reviews`;
    reviewToast.hide();
    reviewModal.show();
  });

  // Start polling: on load + every 45s
  window.addEventListener('load', poll);
  setInterval(poll, 45000);
})();
</script>

<!-- For favourite/wishlist work -->
<script>
document.querySelectorAll('.wishlist-toggle').forEach(btn => {
  btn.addEventListener('click', function() {
    const menuItemId = this.dataset.id;

    fetch(`/favourite/toggle/${menuItemId}`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(res => {
      if (res.status === 401) {
        alert("Please login to save favourites ❤️");
        window.location.href = "{{ route('login') }}";
        return null;
      }
      return res.json();
    })
    .then(data => {
      if (!data) return;
      if (data.status === 'added') {
        this.querySelector('i').classList.add('text-danger');  // filled/red heart
      } else if (data.status === 'removed') {
        this.querySelector('i').classList.remove('text-danger'); // empty heart
      }
    })
    .catch(() => {
      alert("Something went wrong, try again later.");
    });
  });
});
</script>






</body>


<!-- Mirrored from askbootstrap.com/preview/swiggiweb-v1-1/home.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 19:57:59 GMT -->
</html>