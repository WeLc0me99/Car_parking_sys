<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['parking_id'])) {
    $parkingId = $_POST['parking_id'];
    $connection = SQLConnection::getConnection();

    // Step 1: Mark user as exited in parking_details
    $updateExitSql = "UPDATE parking_details SET exit_status = 'Exit' WHERE id = ?";
    $stmt1 = $connection->prepare($updateExitSql);
    $stmt1->execute([$parkingId]);

    // Step 2: Get slot name, codeval, and uid from the parking log
    $selectSql = "SELECT slot_name, codeval, uid FROM parking_details WHERE id = ?";
    $stmt2 = $connection->prepare($selectSql);
    $stmt2->execute([$parkingId]);
    $row = $stmt2->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $slotName = $row['slot_name'];
        $codeval = $row['codeval'];
        $uid = $row['uid'];

        // Step 3: Mark the booking slot as exited
        $updateSlotSql = "UPDATE slot_booking 
                          SET ustatus = 'Exited' 
                          WHERE slot_name = ? AND codeval = ? AND uid = ?";
        $stmt3 = $connection->prepare($updateSlotSql);
        $stmt3->execute([$slotName, $codeval, $uid]);
    }

    // Redirect with alert trigger
    header("Location: ParkingLogs.php?updated=exited");
    exit();
}
?>