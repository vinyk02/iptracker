<?php

session_start();

/* =========================================================
   ADMIN LOGIN CHECK
   ========================================================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";


/* =========================================================
   DELETE RECORD - SAME PAGE
   ========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_id"])
) {

    $deleteId = filter_var(
        $_POST["delete_id"],
        FILTER_VALIDATE_INT
    );

    if ($deleteId) {

        $stmt = $conn->prepare(
            "DELETE FROM ad_clicks WHERE id = ?"
        );

        if ($stmt) {

            $stmt->bind_param(
                "i",
                $deleteId
            );

            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: dashboard.php?deleted=1");
    exit;
}


/* =========================================================
   STATISTICS
   ========================================================= */

$total = 0;
$allowed = 0;
$denied = 0;
$pending = 0;


/* Total */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM ad_clicks"
);

if ($result) {

    $row = $result->fetch_assoc();

    $total = (int)$row["total"];
}


/* Allowed */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM ad_clicks
     WHERE location_status = 'allowed'"
);

if ($result) {

    $row = $result->fetch_assoc();

    $allowed = (int)$row["total"];
}


/* Denied */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM ad_clicks
     WHERE location_status = 'denied'"
);

if ($result) {

    $row = $result->fetch_assoc();

    $denied = (int)$row["total"];
}


/* Pending */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM ad_clicks
     WHERE location_status = 'pending'"
);

if ($result) {

    $row = $result->fetch_assoc();

    $pending = (int)$row["total"];
}


/* =========================================================
   GET ALL RECORDS
   ========================================================= */

$data = $conn->query(
    "SELECT *
     FROM ad_clicks
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Admin Dashboard - Location Tracker</title>


<link
    rel="stylesheet"
    href="../assets/style.css"
>


<style>

/* =========================================================
   GLOBAL
   ========================================================= */

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100%;
}

body {
    overflow-x: hidden;
}


/* =========================================================
   DASHBOARD
   ========================================================= */

.container {
    width: 100%;
    max-width: 100%;
    padding: 25px;
}

.dashboard {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
}


/* =========================================================
   HEADER
   ========================================================= */

.header {

    display: flex;

    justify-content:
        space-between;

    align-items:
        center;

    gap: 20px;

    margin-bottom:
        30px;
}


.header-left {

    display: flex;

    flex-direction:
        column;
}


.header-title {

    margin:
        12px 0 0;

    font-size:
        42px;

    line-height:
        1.1;
}


.header-subtitle {

    margin-top:
        8px;

    font-size:
        14px;

    color:
        #aeb8d4;
}


.logout {

    display:
        inline-block;

    padding:
        12px 18px;

    border-radius:
        12px;

    color:
        white;

    text-decoration:
        none;

    background:
        rgba(255,255,255,0.08);

    border:
        1px solid
        rgba(255,255,255,0.12);

    transition:
        0.2s;
}


.logout:hover {

    background:
        rgba(255,255,255,0.16);

}


/* =========================================================
   SUCCESS MESSAGE
   ========================================================= */

.success-message {

    margin-bottom:
        20px;

    padding:
        14px 18px;

    border-radius:
        12px;

    background:
        rgba(34,197,94,0.12);

    border:
        1px solid
        rgba(34,197,94,0.25);

    color:
        #bbf7d0;
}


/* =========================================================
   STATISTICS
   ========================================================= */

.stats {

    display:
        grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:
        18px;

    margin-bottom:
        25px;
}


.stat {

    padding:
        25px;

    border-radius:
        22px;

    background:
        rgba(255,255,255,0.07);

    border:
        1px solid
        rgba(255,255,255,0.10);

    backdrop-filter:
        blur(15px);
}


.stat-label {

    color:
        #aeb8d4;

    font-size:
        14px;
}


.stat-number {

    display:
        block;

    font-size:
        38px;

    font-weight:
        700;

    margin-top:
        8px;
}


/* =========================================================
   TABLE
   ========================================================= */

.table-box {

    width:
        100%;

    overflow:
        hidden;

    border-radius:
        22px;

    border:
        1px solid
        rgba(255,255,255,0.10);

    background:
        rgba(0,0,0,0.18);
}


table {

    width:
        100%;

    border-collapse:
        collapse;

    table-layout:
        fixed;
}


th,
td {

    padding:
        13px 8px;

    border-bottom:
        1px solid
        rgba(255,255,255,0.07);

    text-align:
        left;

    white-space:
        normal;

    word-break:
        break-word;

    overflow-wrap:
        anywhere;
}


th {

    color:
        #cbd5e1;

    font-size:
        12px;

    background:
        rgba(255,255,255,0.05);
}


td {

    color:
        #e4e9f5;

    font-size:
        12px;
}


tr:hover td {

    background:
        rgba(255,255,255,0.025);
}


/* =========================================================
   STATUS
   ========================================================= */

.status-badge {

    display:
        inline-block;

    padding:
        6px 10px;

    border-radius:
        20px;

    font-size:
        11px;

    font-weight:
        600;
}


.status-allowed {

    background:
        rgba(34,197,94,0.15);

    color:
        #86efac;
}


.status-denied {

    background:
        rgba(239,68,68,0.15);

    color:
        #fca5a5;
}


.status-pending {

    background:
        rgba(234,179,8,0.15);

    color:
        #fde047;
}


.status-error {

    background:
        rgba(239,68,68,0.15);

    color:
        #fca5a5;
}


/* =========================================================
   MAP BUTTON
   ========================================================= */

.map-button {

    display:
        inline-block;

    padding:
        8px 12px;

    border-radius:
        9px;

    color:
        white;

    text-decoration:
        none;

    background:
        rgba(59,130,246,0.20);

    border:
        1px solid
        rgba(59,130,246,0.25);

    font-weight:
        600;

    font-size:
        12px;

    transition:
        0.2s;
}


.map-button:hover {

    background:
        rgba(59,130,246,0.35);
}


/* =========================================================
   DELETE BUTTON
   ========================================================= */

.delete-button {

    padding:
        8px 12px;

    border:
        1px solid
        rgba(239,68,68,0.25);

    border-radius:
        9px;

    background:
        rgba(239,68,68,0.15);

    color:
        #fca5a5;

    font-size:
        12px;

    font-weight:
        600;

    cursor:
        pointer;

    transition:
        0.2s;
}


.delete-button:hover {

    background:
        rgba(239,68,68,0.30);

    color:
        white;
}


/* =========================================================
   EMPTY
   ========================================================= */

.empty {

    padding:
        50px;

    text-align:
        center;

    color:
        #9ca8c3;
}


/* =========================================================
   MOBILE CARDS
   ========================================================= */

.mobile-records {

    display:
        none;
}


.mobile-card {

    width:
        100%;

    margin-bottom:
        15px;

    padding:
        18px;

    border-radius:
        20px;

    background:
        rgba(255,255,255,0.07);

    border:
        1px solid
        rgba(255,255,255,0.10);

    backdrop-filter:
        blur(15px);
}


.mobile-card-header {

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

    gap:
        10px;

    margin-bottom:
        15px;
}


.mobile-id {

    font-size:
        18px;

    font-weight:
        700;
}


.mobile-time {

    font-size:
        11px;

    color:
        #8994af;

    margin-top:
        4px;
}


.mobile-row {

    display:
        flex;

    justify-content:
        space-between;

    gap:
        15px;

    padding:
        9px 0;

    border-bottom:
        1px solid
        rgba(255,255,255,0.06);
}


.mobile-label {

    color:
        #8994af;

    font-size:
        12px;

    flex-shrink:
        0;
}


.mobile-value {

    color:
        #e4e9f5;

    font-size:
        12px;

    text-align:
        right;

    word-break:
        break-word;
}


.mobile-actions {

    display:
        flex;

    gap:
        10px;

    margin-top:
        15px;
}


.mobile-actions a,
.mobile-actions button {

    flex:
        1;

    text-align:
        center;
}


/* =========================================================
   PRIVACY
   ========================================================= */

.privacy {

    margin-top:
        20px;

    color:
        #8994af;

    font-size:
        12px;
}


/* =========================================================
   TABLET
   ========================================================= */

@media(max-width:1100px) {

    .stats {

        grid-template-columns:
            repeat(2, 1fr);
    }

    table {

        font-size:
            11px;
    }

    th,
    td {

        padding:
            10px 6px;
    }
}


/* =========================================================
   MOBILE
   ========================================================= */

@media(max-width:700px) {

    body {

        overflow-x:
            hidden;
    }


    .container {

        width:
            100%;

        padding:
            12px;
    }


    .dashboard {

        width:
            100%;
    }


    .header {

        align-items:
            flex-start;

        flex-direction:
            column;

        margin-bottom:
            20px;
    }


    .header-title {

        font-size:
            30px;
    }


    .header-subtitle {

        font-size:
            12px;
    }


    .logout {

        width:
            100%;

        text-align:
            center;
    }


    .stats {

        grid-template-columns:
            1fr;

        gap:
            12px;
    }


    .stat {

        padding:
            18px;
    }


    .stat-number {

        font-size:
            30px;
    }


    /* Hide desktop table */

    .table-box {

        display:
            none;
    }


    /* Show mobile cards */

    .mobile-records {

        display:
            block;
    }


    .success-message {

        font-size:
            13px;
    }
}


/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media(max-width:400px) {

    .container {

        padding:
            8px;
    }


    .header-title {

        font-size:
            26px;
    }


    .mobile-card {

        padding:
            14px;
    }


    .mobile-row {

        gap:
            8px;
    }


    .mobile-actions {

        flex-direction:
            column;
    }

}

</style>

</head>


<body>


<div class="container">

<div class="dashboard">


<!-- =====================================================
     HEADER
====================================================== -->

<div class="header">

    <div class="header-left">

        <div class="ad-label">
            ADMIN DASHBOARD
        </div>

        <h1 class="header-title">
            Location Tracker
        </h1>

        <div class="header-subtitle">
            Advertisement Click & Location Management
        </div>

    </div>


    <a
        class="logout"
        href="logout.php"
    >
        Logout
    </a>

</div>


<!-- =====================================================
     SUCCESS MESSAGE
====================================================== -->

<?php

if (
    isset($_GET["deleted"]) &&
    $_GET["deleted"] == "1"
) {

?>

<div class="success-message">

    ✓ Click record deleted successfully.

</div>

<?php

}

?>


<!-- =====================================================
     STATISTICS
====================================================== -->

<div class="stats">


    <div class="stat">

        <div class="stat-label">
            Total Clicks
        </div>

        <span class="stat-number">
            <?= $total ?>
        </span>

    </div>


    <div class="stat">

        <div class="stat-label">
            Location Allowed
        </div>

        <span class="stat-number">
            <?= $allowed ?>
        </span>

    </div>


    <div class="stat">

        <div class="stat-label">
            Location Denied
        </div>

        <span class="stat-number">
            <?= $denied ?>
        </span>

    </div>


    <div class="stat">

        <div class="stat-label">
            Pending
        </div>

        <span class="stat-number">
            <?= $pending ?>
        </span>

    </div>


</div>


<!-- =====================================================
     DESKTOP TABLE
====================================================== -->

<div class="table-box">

<table>

<thead>

<tr>

    <th>ID</th>

    <th>Click Time</th>

    <th>Status</th>

    <th>Latitude</th>

    <th>Longitude</th>

    <th>Accuracy</th>

    <th>Platform</th>

    <th>Language</th>

    <th>Timezone</th>

    <th>Screen</th>

    <th>Google Maps</th>

    <th>Delete</th>

</tr>

</thead>


<tbody>


<?php

if (
    $data &&
    $data->num_rows > 0
) {


    while (
        $row = $data->fetch_assoc()
    ) {

        $status =
            $row["location_status"]
            ?? "error";


        $statusClass =
            "status-" .
            preg_replace(
                "/[^a-zA-Z0-9_-]/",
                "",
                $status
            );


        $latitude =
            $row["latitude"]
            ?? null;


        $longitude =
            $row["longitude"]
            ?? null;


        $accuracy =
            $row["accuracy"]
            ?? null;


        $mapsLink =
            $row["maps_link"]
            ?? "";


        $platform =
            $row["platform"]
            ?? "—";


        $language =
            $row["browser_language"]
            ?? "—";


        $timezone =
            $row["timezone"]
            ?? "—";


        $width =
            $row["screen_width"]
            ?: "—";


        $height =
            $row["screen_height"]
            ?: "—";

?>

<tr>


<!-- ID -->

<td>

<?= (int)$row["id"] ?>

</td>


<!-- TIME -->

<td>

<?= htmlspecialchars(
    $row["clicked_at"] ?? "—"
) ?>

</td>


<!-- STATUS -->

<td>

<span
    class="status-badge <?= htmlspecialchars($statusClass) ?>"
>

<?= htmlspecialchars(
    strtoupper($status)
) ?>

</span>

</td>


<!-- LATITUDE -->

<td>

<?php

if ($latitude !== null && $latitude !== "") {

    echo htmlspecialchars(
        $latitude
    );

} else {

    echo "—";

}

?>

</td>


<!-- LONGITUDE -->

<td>

<?php

if ($longitude !== null && $longitude !== "") {

    echo htmlspecialchars(
        $longitude
    );

} else {

    echo "—";

}

?>

</td>


<!-- ACCURACY -->

<td>

<?php

if ($accuracy !== null && $accuracy !== "") {

    echo htmlspecialchars(
        $accuracy
    ) . " m";

} else {

    echo "—";

}

?>

</td>


<!-- PLATFORM -->

<td>

<?= htmlspecialchars($platform) ?>

</td>


<!-- LANGUAGE -->

<td>

<?= htmlspecialchars($language) ?>

</td>


<!-- TIMEZONE -->

<td>

<?= htmlspecialchars($timezone) ?>

</td>


<!-- SCREEN -->

<td>

<?= htmlspecialchars(
    $width . " × " . $height
) ?>

</td>


<!-- MAP -->

<td>

<?php

if ($mapsLink !== "") {

?>

<a
    class="map-button"
    target="_blank"
    rel="noopener noreferrer"
    href="<?= htmlspecialchars($mapsLink) ?>"
>

    📍 Open Map

</a>

<?php

} else {

    echo "—";

}

?>

</td>


<!-- DELETE -->

<td>

<form
    method="POST"
    onsubmit="return confirm(
        'हा click record permanently delete करायचा आहे का?'
    );"
>

<input
    type="hidden"
    name="delete_id"
    value="<?= (int)$row["id"] ?>"
>


<button
    type="submit"
    class="delete-button"
>

    🗑 Delete

</button>

</form>

</td>


</tr>


<?php

    }

} else {

?>

<tr>

<td
    colspan="12"
    class="empty"
>

    No advertisement clicks found.

</td>

</tr>

<?php

}

?>


</tbody>

</table>

</div>


<!-- =====================================================
     MOBILE RECORD CARDS
====================================================== -->

<div class="mobile-records">


<?php

/* Query again because desktop loop already consumed $data */

$mobileData = $conn->query(
    "SELECT *
     FROM ad_clicks
     ORDER BY id DESC"
);


if (
    $mobileData &&
    $mobileData->num_rows > 0
) {


    while (
        $row = $mobileData->fetch_assoc()
    ) {

        $status =
            $row["location_status"]
            ?? "error";


        $latitude =
            $row["latitude"]
            ?? null;


        $longitude =
            $row["longitude"]
            ?? null;


        $accuracy =
            $row["accuracy"]
            ?? null;


        $mapsLink =
            $row["maps_link"]
            ?? "";


        $platform =
            $row["platform"]
            ?? "—";


        $language =
            $row["browser_language"]
            ?? "—";


        $timezone =
            $row["timezone"]
            ?? "—";


        $width =
            $row["screen_width"]
            ?: "—";


        $height =
            $row["screen_height"]
            ?: "—";


        $statusClass =
            "status-" .
            preg_replace(
                "/[^a-zA-Z0-9_-]/",
                "",
                $status
            );

?>

<div class="mobile-card">


    <!-- CARD HEADER -->

    <div class="mobile-card-header">

        <div>

            <div class="mobile-id">

                Click #<?= (int)$row["id"] ?>

            </div>

            <div class="mobile-time">

                <?= htmlspecialchars(
                    $row["clicked_at"] ?? "—"
                ) ?>

            </div>

        </div>


        <span
            class="status-badge <?= htmlspecialchars($statusClass) ?>"
        >

            <?= htmlspecialchars(
                strtoupper($status)
            ) ?>

        </span>

    </div>


    <!-- LOCATION -->

    <div class="mobile-row">

        <span class="mobile-label">
            Latitude
        </span>

        <span class="mobile-value">

        <?php

        if (
            $latitude !== null &&
            $latitude !== ""
        ) {

            echo htmlspecialchars(
                $latitude
            );

        } else {

            echo "—";

        }

        ?>

        </span>

    </div>


    <div class="mobile-row">

        <span class="mobile-label">
            Longitude
        </span>

        <span class="mobile-value">

        <?php

        if (
            $longitude !== null &&
            $longitude !== ""
        ) {

            echo htmlspecialchars(
                $longitude
            );

        } else {

            echo "—";

        }

        ?>

        </span>

    </div>


    <div class="mobile-row">

        <span class="mobile-label">
            Accuracy
        </span>

        <span class="mobile-value">

        <?php

        if (
            $accuracy !== null &&
            $accuracy !== ""
        ) {

            echo htmlspecialchars(
                $accuracy
            ) . " m";

        } else {

            echo "—";

        }

        ?>

        </span>

    </div>


    <!-- DEVICE -->

    <div class="mobile-row">

        <span class="mobile-label">
            Platform
        </span>

        <span class="mobile-value">

            <?= htmlspecialchars($platform) ?>

        </span>

    </div>


    <div class="mobile-row">

        <span class="mobile-label">
            Language
        </span>

        <span class="mobile-value">

            <?= htmlspecialchars($language) ?>

        </span>

    </div>


    <div class="mobile-row">

        <span class="mobile-label">
            Timezone
        </span>

        <span class="mobile-value">

            <?= htmlspecialchars($timezone) ?>

        </span>

    </div>


    <div class="mobile-row">

        <span class="mobile-label">
            Screen
        </span>

        <span class="mobile-value">

            <?= htmlspecialchars(
                $width . " × " . $height
            ) ?>

        </span>

    </div>


    <!-- ACTIONS -->

    <div class="mobile-actions">


        <?php

        if ($mapsLink !== "") {

        ?>

        <a
            class="map-button"
            target="_blank"
            rel="noopener noreferrer"
            href="<?= htmlspecialchars($mapsLink) ?>"
        >

            📍 Open Map

        </a>

        <?php

        }

        ?>


        <form
            method="POST"
            style="flex:1;"
            onsubmit="return confirm(
                'हा click record permanently delete करायचा आहे का?'
            );"
        >

            <input
                type="hidden"
                name="delete_id"
                value="<?= (int)$row["id"] ?>"
            >


            <button
                type="submit"
                class="delete-button"
                style="width:100%;"
            >

                🗑 Delete

            </button>

        </form>


    </div>


</div>


<?php

    }

} else {

?>

<div class="mobile-card">

    <div class="empty">

        No advertisement clicks found.

    </div>

</div>

<?php

}

?>

</div>


<!-- =====================================================
     PRIVACY
====================================================== -->

<div class="privacy">

    Location information is shown only when the
    visitor grants browser location permission.

</div>


</div>

</div>


</body>

</html>