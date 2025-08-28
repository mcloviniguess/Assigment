<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Student Registration</h4>
        </div>
        <div class="card-body">
            <form action="processs.php" method="POST">
                <!-- Employee Name -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">Employee Name</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- Total Days Of Work -->
                <div class="mb-3">
                    <label for="email" class="form-label">Total Days Of Work</label>
                    <input type="days" name="days" id="email" class="form-control" placeholder="Enter your Total of days" required>
                </div>

                <!-- Daily Rate -->
                <div class="mb-3">
                    <label for="address" class="form-label">Daily Rate</label>
                    <textarea name="rate" id="rate" class="form-control" rows="2" placeholder="Enter your Daily Rate" required></textarea>
                </div>

                <!-- Cash Advance -->
                <div class="mb-3">
                    <label for="birthdate" class="form-label">Cash Advance</label>
                 <input type="cash" name="cash" id="email" class="form-control" placeholder="Enter your Cash Advance" required>
                </div>

               
                </div>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">Register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
