<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ✅ Only run after form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {

    // Database connection
    $dbc = mysqli_connect("localhost", "root", "", "enigma_db")
        or die("Database connection failed: " . mysqli_connect_error());

    // Table name
    $table = "admin";

    // Collect form data
    $email = $_POST['username'];
    $password = $_POST['password'];

    // ✅ Verify login credentials
    $query1 = "SELECT * FROM $table WHERE email='$email' AND pass='$password'";
    $exe = mysqli_query($dbc, $query1);
    $exe1 = mysqli_num_rows($exe);

    if ($exe1 > 0) {
        $row = mysqli_fetch_assoc($exe);
        $_SESSION['Aname'] = $row["email"];
        $_SESSION['Apass'] = $row["pass"];
        $_SESSION['Aid'] = $row["id"];
        $_SESSION['Aaccess'] = $row["isaccess"] ?? "0";

        // Redirect to home page
        header('Location: home.php');
        exit();
    } else {
        echo "<script>alert('Invalid Credentials'); window.location='index.php';</script>";
    }

    // ✅ Close the database connection
    mysqli_close($dbc);
}
?>
