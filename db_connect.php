<?php
// HostelHub - Database Connection
$conn = mysqli_init();
mysqli_options($conn, MYSQLI_SET_CHARSET_NAME, "utf8mb4");

if (!mysqli_real_connect($conn, "localhost", "root", "", "hostelhub", 3307)) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Helper: sanitize input
function clean($conn, $val) {
    return mysqli_real_escape_string($conn, trim($val));
}
?>
