<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">
       <?php
       if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $employeename = $_POST['fullname'];
        $totaldaysofwork = $_POST['days'];
        $rate = $_POST['rate'];
        $cashadvance = $_POST['cash'];
        $SSS = $POST['SSS'];
        $PAGIBIG = $POST['PAGIBIG'];
        $Grosspay = $cashadvance * $rate;
         $Netpay = $Grosspay - $cashadvance;      
         $Totaldeduction = $SSS + $PAGIBIG + $cashadvance;
         $Tax = $Grosspay * 0.12;  


        
       } else {
        echo "<p class='text-danger'>No data submitted.</p>";
        exit;
       }
       


        ?>



            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?php echo ($employeename); ?> </li>
                <li class="list-group-item"><strong>Total Days Of Worked:</strong> <?php echo ($totaldaysofwork); ?> </li>
                <li class="list-group-item"><strong>Daily Rate:</strong> <?php echo ($rate); ?> </li>
                <li class="list-group-item"><strong>Grosspay:</strong> <?php echo ($cashadvance); ?> </li>
                <li class="list-group-item"><strong>Tax:</strong> - </li>
                <li class="list-group-item"><strong>SSS:</strong> - </li>
                <li class="list-group-item"><strong>PAG-IBIG</:</strong> - </li>
                <li class="list-group-item"><strong>Cash Advance:</strong> <?php echo ($cashadvance); ?> </li>
                <li class="list-group-item"><strong>Total Deduction:</strong> - </li>
                <li class="list-group-item"><strong>Net Pay:</strong> - </li>
            
            </ul>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">Register Another Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
