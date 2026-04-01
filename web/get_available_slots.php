<?php
header('Content-Type: application/json');
include 'db_connect.php';

$conn = SQLConnection::getConnection();
date_default_timezone_set('Europe/Istanbul'); // ✅ Adjust if needed

$totalSlots = 30;

// ✅ Accurately check how many bookings are active right now
$sql = "SELECT COUNT(*) FROM slot_booking 
        WHERE NOW() BETWEEN 
        CONCAT(pdate, ' ', stime) AND CONCAT(pdate, ' ', endtime)
        AND ustatus != 'Exited'";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $booked = (int)$stmt->fetchColumn();

    $available = $totalSlots - $booked;
    echo json_encode(['available' => $available]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>