<?php

session_start();

require_once "../db.php";


if (
    isset($_SESSION["admin_id"])
) {

    header(
        "Location: dashboard.php"
    );

    exit;

}


$error = "";


if (
    $_SERVER["REQUEST_METHOD"]
    === "POST"
) {

    $username =
        trim(
            $_POST["username"]
            ?? ""
        );


    $password =
        $_POST["password"]
        ?? "";


    $stmt =
        $conn->prepare(
            "SELECT id, username, password
             FROM admins
             WHERE username = ?
             LIMIT 1"
        );


    $stmt->bind_param(
        "s",
        $username
    );


    $stmt->execute();


    $result =
        $stmt->get_result();


    $admin =
        $result->fetch_assoc();


    if (
        $admin
        &&
        $password ===
        $admin["password"]
    ) {

        $_SESSION["admin_id"] =
            $admin["id"];


        $_SESSION["admin_username"] =
            $admin["username"];


        header(
            "Location: dashboard.php"
        );

        exit;

    }


    $error =
        "Invalid username or password.";

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1">

<title>Admin Login</title>

<link
rel="stylesheet"
href="../assets/style.css">

</head>

<body>

<div class="container">

<div class="ad-card">

<div class="ad-label">
ADMIN PANEL
</div>

<h1
style="font-size:45px">

Admin Login

</h1>

<?php

if ($error) {

?>

<p class="status">

<?=htmlspecialchars($error)?>

</p>

<?php

}

?>


<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required
style="
width:100%;
padding:15px;
margin:8px 0;
border:none;
border-radius:12px;
">


<input
type="password"
name="password"
placeholder="Password"
required
style="
width:100%;
padding:15px;
margin:8px 0;
border:none;
border-radius:12px;
">


<button
class="main-button"
type="submit">

LOGIN

</button>

</form>


<div class="privacy">

Demo Username:
<strong>admin</strong>

<br>

Demo Password:
<strong>admin123</strong>

</div>

</div>

</div>

</body>

</html>