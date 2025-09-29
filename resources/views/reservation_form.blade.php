<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserve Your Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Card -->
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-5">

                    <h2 class="text-center text-primary mb-4">Reserve Your Table</h2>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Error messeage -->
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif


                    <!-- Reservation Form -->
                    <form action="/reservations_insert_data" method="POST">
                        @csrf

                        <div class="row g-3">

                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label">Name*</label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ Auth::user()->name ?? '' }}" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email*</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ Auth::user()->email ?? '' }}" required>
                            </div>

                            <!-- Mobile -->
                            <div class="col-md-6">
                                <label class="form-label">Mobile*</label>
                                <input type="text" name="mobile" class="form-control" required>
                            </div>

                            <!-- Guest Type -->
                            <div class="col-md-6">
                                <label class="form-label">Guest Type*</label>
                                <select name="guest_type" class="form-select" required>
                                    <option value="">Select...</option>
                                    <option value="single">Single</option>
                                    <option value="family">Family</option>
                                    <option value="couple">Couple</option>
                                    <option value="group">Group</option>
                                </select>
                            </div>

                            <!-- Dining Location -->
                            <div class="col-md-6">
                                <label class="form-label">Dining Location*</label>
                                <select name="dining_location" class="form-select" required>
                                    <option value="">Select...</option>
                                    <option value="indoor">Indoor</option>
                                    <option value="outdoor">Outdoor</option>
                                    <option value="rooftop">Rooftop</option>
                                </select>
                            </div>

                            <!-- Occasion -->
                            <div class="col-md-6">
                                <label class="form-label">Occasion*</label>
                                <select name="occasion" class="form-select" required>
                                    <option value="">Select...</option>
                                    <option value="anniversary">Anniversary</option>
                                    <option value="birthday">Birthday</option>
                                    <option value="business_meeting">Business meeting</option>
                                    <option value="family_party">Family party</option>
                                </select>
                            </div>

                            <!-- Number of Guests -->
                            <div class="col-md-6">
                                <label class="form-label">Number of Guests*</label>
                                <input type="number" name="number_of_guests" class="form-control" required>
                            </div>

                            <!-- Decoration Type -->
                            <div class="col-md-6">
                                <label class="form-label">Decoration Type</label>
                                <select name="decoration_type" class="form-select" required>
                                    <option value="">Select...</option>
                                    <option value="basic">Basic - Rs.6000</option>
                                    <option value="standard">Standard - Rs.7500</option>
                                    <option value="premium">Premium - Rs.10000</option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div class="col-md-6">
                                <label class="form-label">Date of Booking*</label>
                                <input type="date" name="date_of_booking" class="form-control" required>
                            </div>

                            <!-- Time -->
                            <div class="col-md-6">
                                <label class="form-label">Time*</label>
                                <input type="time" name="time" class="form-control" required>
                            </div>


                            <!-- Instructions -->
                            <div class="col-12">
                                <label class="form-label">Your Instructions</label>
                                <textarea name="instructions" rows="3" class="form-control"></textarea>
                            </div>

                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success px-5">Submit Reservation</button>
                        </div>

                    </form>
                </div>
            </div>
            <!-- End Card -->

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
