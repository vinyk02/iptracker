<?php

require_once "db.php";

/*
|--------------------------------------------------------------------------
| CREATE CLICK RECORD
|--------------------------------------------------------------------------
*/

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["create_click"])
) {

    header("Content-Type: application/json");

    $stmt = $conn->prepare(
        "INSERT INTO ad_clicks (location_status)
         VALUES ('pending')"
    );

    if (!$stmt) {

        echo json_encode([
            "success" => false,
            "message" => "Database error"
        ]);

        exit;
    }

    if (!$stmt->execute()) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to create click"
        ]);

        $stmt->close();

        exit;
    }

    echo json_encode([
        "success" => true,
        "click_id" => $stmt->insert_id
    ]);

    $stmt->close();

    exit;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>My Website</title>


<style>

/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* =========================================================
   BODY
========================================================= */

body {

    min-height: 100vh;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background: #eeeeee;

    overflow: hidden;

}


/* =========================================================
   BLURRED WEBSITE BACKGROUND
========================================================= */

.website-background {

    position: fixed;

    inset: 0;

    width: 100%;

    min-height: 100vh;

    padding:
        25px 6%;

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #eeeeee
        );

    filter: blur(5px);

    transform: scale(1.04);

    opacity: .78;

    pointer-events: none;

    z-index: 1;

}


/* =========================================================
   NAVBAR
========================================================= */

.fake-navbar {

    height: 70px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom:
        1px solid #cccccc;

}


.fake-logo {

    font-size: 25px;

    font-weight: 900;

    color: #222222;

}


.fake-menu {

    display: flex;

    align-items: center;

    gap: 32px;

    color: #555555;

    font-size: 15px;

}


.fake-menu span {

    white-space: nowrap;

}


/* =========================================================
   HERO
========================================================= */

.fake-hero {

    height: 330px;

    margin-top: 30px;

    border-radius: 25px;

    padding: 55px;

    display: flex;

    align-items: center;

    background:
        linear-gradient(
            135deg,
            #d8d8d8,
            #f8f8f8
        );

}


.fake-hero-content {

    max-width: 650px;

}


.fake-hero h2 {

    font-size: 48px;

    line-height: 1.1;

    color: #222222;

    margin-bottom: 15px;

}


.fake-hero p {

    font-size: 18px;

    line-height: 1.6;

    color: #666666;

}


.fake-button {

    display: inline-block;

    margin-top: 25px;

    padding:
        14px 25px;

    border-radius: 10px;

    background: #222222;

    color: #ffffff;

    font-weight: bold;

}


/* =========================================================
   FEATURE SECTION
========================================================= */

.fake-section {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 25px;

    margin-top: 30px;

}


.fake-box {

    min-height: 155px;

    padding: 28px;

    border-radius: 18px;

    background: #ffffff;

    border:
        1px solid #dddddd;

}


.fake-box h3 {

    font-size: 21px;

    color: #222222;

    margin-bottom: 10px;

}


.fake-box p {

    font-size: 14px;

    line-height: 1.5;

    color: #777777;

}


/* =========================================================
   FOOTER
========================================================= */

.fake-footer {

    margin-top: 30px;

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 40px;

    color: #666666;

    font-size: 14px;

}


/* =========================================================
   BACKGROUND OVERLAY
========================================================= */

.website-background::after {

    content: "";

    position: fixed;

    inset: 0;

    background:
        rgba(255,255,255,.12);

}


/* =========================================================
   LOCATION CARD
========================================================= */

.card {

    position: fixed;

    z-index: 10;

    top: 50%;

    left: 50%;

    transform:
        translate(-50%, -50%);

    width: 92%;

    max-width: 440px;

    padding:
        36px 30px;

    background:
        rgba(255,255,255,.97);

    border-radius: 26px;

    text-align: center;

    box-shadow:
        0 25px 80px
        rgba(0,0,0,.28);

    border:
        1px solid
        rgba(255,255,255,.8);

}


/* =========================================================
   LOCATION ICON
========================================================= */

.location-icon {

    width: 78px;

    height: 78px;

    margin:
        0 auto 22px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background:
        #f1f1f1;

    font-size: 38px;

}


/* =========================================================
   TITLE
========================================================= */

.card h1 {

    font-size: 27px;

    color: #202020;

    margin-bottom: 13px;

}


/* =========================================================
   MESSAGE
========================================================= */

.message {

    color: #666666;

    font-size: 15px;

    line-height: 1.6;

    margin-bottom: 25px;

}


/* =========================================================
   ALLOW BUTTON
========================================================= */

.allow-button {

    width: 100%;

    padding: 16px;

    border: none;

    border-radius: 13px;

    background:
        #111111;

    color: #ffffff;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

    transition:
        .2s ease;

}


.allow-button:hover {

    background:
        #333333;

    transform:
        translateY(-2px);

}


.allow-button:disabled {

    opacity: .55;

    cursor: not-allowed;

    transform: none;

}


/* =========================================================
   STATUS
========================================================= */

.status {

    margin-top: 15px;

    font-size: 14px;

    color: #777777;

}


.status.error {

    color: #d32f2f;

}


.status.success {

    color: #16803c;

}


/* =========================================================
   LOADER
========================================================= */

.loader {

    width: 23px;

    height: 23px;

    margin:
        17px auto 0;

    border:
        3px solid #dddddd;

    border-top-color:
        #111111;

    border-radius: 50%;

    animation:
        spin .8s linear infinite;

}


@keyframes spin {

    to {

        transform:
            rotate(360deg);

    }

}


.hidden {

    display: none;

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width: 700px) {

    .website-background {

        padding:
            20px 5%;

    }


    .fake-menu {

        display: none;

    }


    .fake-hero {

        height: 270px;

        padding: 30px;

    }


    .fake-hero h2 {

        font-size: 32px;

    }


    .fake-hero p {

        font-size: 15px;

    }


    .fake-section {

        grid-template-columns:
            1fr;

    }


    .fake-box {

        min-height: 110px;

    }


    .fake-footer {

        display: none;

    }


    .card {

        padding:
            30px 22px;

    }


    .card h1 {

        font-size: 24px;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     BLURRED WEBSITE
===================================================== -->

<div class="website-background">


    <!-- NAVBAR -->

    <div class="fake-navbar">

        <div class="fake-logo">

            MY WEBSITE

        </div>


        <div class="fake-menu">

            <span>
                Home
            </span>

            <span>
                Products
            </span>

            <span>
                Offers
            </span>

            <span>
                Services
            </span>

            <span>
                Contact
            </span>

        </div>

    </div>


    <!-- HERO -->

    <div class="fake-hero">

        <div class="fake-hero-content">

            <h2>

                Discover Something New

            </h2>


            <p>

                Explore our latest products,
                exclusive offers and professional
                services.

            </p>


            <div class="fake-button">

                EXPLORE NOW

            </div>

        </div>

    </div>


    <!-- FEATURES -->

    <div class="fake-section">


        <div class="fake-box">

            <h3>

                Featured Products

            </h3>

            <p>

                Discover our latest products
                and collections.

            </p>

        </div>


        <div class="fake-box">

            <h3>

                Special Offers

            </h3>

            <p>

                Check out our exclusive
                offers and deals.

            </p>

        </div>


        <div class="fake-box">

            <h3>

                Our Services

            </h3>

            <p>

                Professional services
                designed for you.

            </p>

        </div>


    </div>


    <!-- FOOTER -->

    <div class="fake-footer">

        <span>
            About Us
        </span>

        <span>
            Privacy
        </span>

        <span>
            Terms
        </span>

        <span>
            Contact
        </span>

    </div>


</div>



<!-- =====================================================
     LOCATION CARD
===================================================== -->

<div class="card">


    <div class="location-icon">

        📍

    </div>


    <h1 id="title">

        Location Access Required

    </h1>


    <p
        id="message"
        class="message"
    >

        Please allow location access to continue.
        You cannot proceed without allowing location.

    </p>


    <button
        id="allowButton"
        class="allow-button"
    >

        Allow Location & Continue

    </button>


    <div
        id="loader"
        class="loader hidden"
    ></div>


    <div
        id="status"
        class="status"
    ></div>


</div>



<script>

/* =========================================================
   VARIABLES
========================================================= */

let clickId = null;


const button =
    document.getElementById(
        "allowButton"
    );


const title =
    document.getElementById(
        "title"
    );


const message =
    document.getElementById(
        "message"
    );


const status =
    document.getElementById(
        "status"
    );


const loader =
    document.getElementById(
        "loader"
    );


/* =========================================================
   CREATE CLICK
========================================================= */

async function createClick() {

    try {

        const response =
            await fetch(
                "index.php",
                {

                    method: "POST",

                    headers: {

                        "Content-Type":
                            "application/x-www-form-urlencoded"

                    },

                    body:
                        "create_click=1"

                }
            );


        const data =
            await response.json();


        if (
            !data.success
        ) {

            throw new Error(
                "Click creation failed"
            );

        }


        clickId =
            data.click_id;


        return true;

    }

    catch(error) {

        console.error(error);

        status.innerText =
            "Unable to connect. Please refresh the page.";

        status.className =
            "status error";

        return false;

    }

}


/* =========================================================
   SEND LOCATION
========================================================= */

async function saveLocation(
    position
) {

    const latitude =
        position.coords.latitude;


    const longitude =
        position.coords.longitude;


    const accuracy =
        position.coords.accuracy;


    try {

        const response =
            await fetch(
                "location.php",
                {

                    method: "POST",

                    headers: {

                        "Content-Type":
                            "application/json"

                    },

                    body:
                        JSON.stringify({

                            click_id:
                                clickId,

                            status:
                                "allowed",

                            latitude:
                                latitude,

                            longitude:
                                longitude,

                            accuracy:
                                accuracy,

                            platform:
                                navigator.platform
                                || "",

                            language:
                                navigator.language
                                || "",

                            timezone:
                                Intl.DateTimeFormat()
                                    .resolvedOptions()
                                    .timeZone
                                || "",

                            screen_width:
                                screen.width
                                || 0,

                            screen_height:
                                screen.height
                                || 0

                        })

                }
            );


        return await response.json();

    }

    catch(error) {

        console.error(error);

        return {
            success: false
        };

    }

}


/* =========================================================
   SAVE DENIED
========================================================= */

async function saveDenied() {

    if (!clickId) {

        return;

    }


    try {

        await fetch(
            "location.php",
            {

                method: "POST",

                headers: {

                    "Content-Type":
                        "application/json"

                },

                body:
                    JSON.stringify({

                        click_id:
                            clickId,

                        status:
                            "denied",

                        latitude:
                            null,

                        longitude:
                            null,

                        accuracy:
                            null,

                        platform:
                            navigator.platform
                            || "",

                        language:
                            navigator.language
                            || "",

                        timezone:
                            Intl.DateTimeFormat()
                                .resolvedOptions()
                                .timeZone
                            || "",

                        screen_width:
                            screen.width
                            || 0,

                        screen_height:
                            screen.height
                            || 0

                    })

            }
        );

    }

    catch(error) {

        console.error(error);

    }

}


/* =========================================================
   REQUEST LOCATION
========================================================= */

function requestLocation() {

    if (
        !navigator.geolocation
    ) {

        title.innerText =
            "Location Not Supported";


        message.innerText =
            "Your browser does not support location services.";


        button.style.display =
            "none";


        return;

    }


    button.disabled =
        true;


    loader.classList.remove(
        "hidden"
    );


    status.innerText =
        "Please allow location access...";


    status.className =
        "status";


    navigator.geolocation.getCurrentPosition(

        async function(position) {


            const result =
                await saveLocation(
                    position
                );


            loader.classList.add(
                "hidden"
            );


            if (
                result.success
            ) {


                title.innerText =
                    "Access Granted ✓";


                message.innerText =
                    "Location verified successfully. Opening website...";


                status.innerText =
                    "Please wait...";


                status.className =
                    "status success";


                button.style.display =
                    "none";


                /*
                 * ONLY AFTER LOCATION
                 * IS SUCCESSFULLY SAVED
                 */

                setTimeout(
                    function() {

                        window.location.href =
                            "home.php";

                    },
                    700
                );


            }

            else {


                button.disabled =
                    false;


                status.innerText =
                    "Unable to save location. Please try again.";


                status.className =
                    "status error";

            }

        },


        async function(error) {


            loader.classList.add(
                "hidden"
            );


            button.disabled =
                false;


            /*
             * USER DENIED LOCATION
             */

            if (
                error.code ===
                error.PERMISSION_DENIED
            ) {


                await saveDenied();


                title.innerText =
                    "Location Required";


                message.innerText =
                    "Location access is required to continue. You cannot proceed to the next page without allowing location.";


                status.innerText =
                    "";


                button.innerText =
                    "Allow Location & Continue";


                button.style.display =
                    "block";


                return;

            }


            /*
             * OTHER ERROR
             */

            title.innerText =
                "Location Required";


            message.innerText =
                "Please allow location access to continue.";


            status.innerText =
                "";


            button.innerText =
                "Allow Location & Continue";


        },

        {

            enableHighAccuracy:
                true,

            timeout:
                15000,

            maximumAge:
                0

        }

    );

}


/* =========================================================
   BUTTON CLICK
========================================================= */

button.addEventListener(
    "click",
    function() {

        requestLocation();

    }
);


/* =========================================================
   PAGE LOAD
========================================================= */

window.addEventListener(
    "load",
    async function() {


        const created =
            await createClick();


        if (!created) {

            return;

        }


        /*
         * Automatically request
         * browser location permission.
         */

        requestLocation();

    }
);

</script>


</body>

</html>