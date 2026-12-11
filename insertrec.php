 
<?php

// Database connection
$conn = mysqli_connect(
    "YOUR_HOST",
    "YOUR_DB_USER",
    "YOUR_DB_PASSWORD",
    "YOUR_DATABASE_NAME"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form values
$name = $_POST["tname"];
$sname = $_POST["tsname"];
$mob = $_POST["tmob"];
$email = $_POST["temail"] ?? "";

$aprtname = $_POST["taprt"];
$flatno = $_POST["tfno"];

// Insert query
$s = "INSERT INTO user VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $s);

mysqli_stmt_bind_param(
    $stmt, "ssssss",
    $name, $sname, $mob, $email, $aprtname, $flatno
);

if (mysqli_stmt_execute($stmt)) {
    echo "Record Inserted<br>";
} else {
    echo "Insert operation failed: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo '<a href="home.html">Home</a>';

?>
