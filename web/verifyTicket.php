<?php
date_default_timezone_set('Asia/Riyadh'); // or 'Asia/Baghdad', 'Europe/Istanbul', etc.

require $_SERVER['DOCUMENT_ROOT'] . '/Projects/parking_sys/web/db_connect.php';

$conn = SQLConnection::getConnection();

if (!isset($_GET['codeval']) || empty($_GET['codeval'])) {
    header("Location: TCHome.php?Invalid");
    exit();
}

$codeval = htmlspecialchars(trim($_GET['codeval']));

try {
    // Step 1: Check if ticket exists
    $stmt1 = $conn->prepare("SELECT * FROM slot_booking WHERE codeval = ?");
    $stmt1->execute([$codeval]);
    $row = $stmt1->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        header("Location: TCHome.php?Invalid");
        exit();
    }

    // Step 2: Check if ticket is already used
    if ($row['ustatus'] === 'Yes') {
        header("Location: TCHome.php?AlreadyUsed");
        exit();
    }

    // Step 3: Validate time range (including over-midnight case)
    $bookingDate = $row['pdate'];
    $startTime = $row['stime'];
    $endTime = $row['endtime'];

    $startDateTime = new DateTime("$bookingDate $startTime");
    $endDateTime = new DateTime("$bookingDate $endTime");
    $now = new DateTime();

    if ($endDateTime < $startDateTime) {
        // Booking crosses midnight → add 1 day to end time
        $endDateTime->modify('+1 day');
    }

    if ($now < $startDateTime || $now > $endDateTime) {
        header("Location: TCHome.php?NotValidTime");
        exit();
    }

    // Step 4: Prepare data
    $uid       = htmlspecialchars($row['uid']);
    $uname     = htmlspecialchars($row['uname']);
    $slot_name = htmlspecialchars($row['slot_name']);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Verify Parking Ticket</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <style>
            .form-control, .btn {
                border-radius: 8px;
            }
            .form-control:focus {
                border-color: #4a00e0;
                box-shadow: 0 0 0 0.15rem rgba(74, 0, 224, 0.25);
                outline: none;
            }
        </style>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
            <a href="#" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
                <h2 class="m-0 text-primary"><i class="fas fa-parking me-3"></i>Car Reservation System</h2>
            </a>
        </nav>

        <div class="container-xxl py-5">
            <div class="container text-center">
                <div class="alert alert-info text-center" role="alert">
                    ✅ Ticket Verified! Please enter the Plate number below.
                </div>

                <h1 class="mb-3">Enter Plate Number</h1>
                <div class="row g-4 justify-content-center">
                    <div class="col-md-6">
                        <form action="TCHome.php" method="post">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" required name="vnumber" placeholder="Vehicle Number">
                                <label for="vnumber">Plate Number</label>
                            </div>
                            <input type="hidden" name="codeval" value="<?= $codeval ?>">
                            <input type="hidden" name="uid" value="<?= $uid ?>">
                            <input type="hidden" name="uname" value="<?= $uname ?>">
                            <input type="hidden" name="slot_name" value="<?= $slot_name ?>">
                            <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="js/main.js"></script>
    </body>
    </html>

    <?php
} catch (Exception $ex) {
    error_log("Error in verifyTicket.php: " . $ex->getMessage());
    header("Location: TCHome.php?Error");
    exit();
}
?>
