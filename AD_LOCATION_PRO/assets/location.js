let clickId = null;

const adButton = document.getElementById("adButton");
const allowButton = document.getElementById("allowButton");
const status = document.getElementById("status");
const locationPanel = document.getElementById("locationPanel");
const locationMessage = document.getElementById("locationMessage");

let mapLinkElement = null;


/* =========================================================
   CREATE CLICK RECORD
========================================================= */

async function createClick() {

    const response = await fetch("index.php", {
        method: "POST",
        headers: {
            "Content-Type":
                "application/x-www-form-urlencoded"
        },
        body: "create_click=1"
    });

    if (!response.ok) {
        throw new Error("Server error");
    }

    const data = await response.json();

    if (!data.success) {
        throw new Error("Click record failed");
    }

    clickId = data.click_id;
}


/* =========================================================
   SAVE LOCATION
========================================================= */

async function saveLocation(data) {

    data.click_id = clickId;

    data.platform =
        navigator.platform || "";

    data.language =
        navigator.language || "";

    data.timezone =
        Intl.DateTimeFormat()
            .resolvedOptions()
            .timeZone || "";

    data.screen_width =
        screen.width || 0;

    data.screen_height =
        screen.height || 0;


    const response = await fetch(
        "location.php",
        {
            method: "POST",

            headers: {
                "Content-Type":
                    "application/json"
            },

            body:
                JSON.stringify(data)
        }
    );


    if (!response.ok) {
        throw new Error(
            "Location save failed"
        );
    }


    return await response.json();
}


/* =========================================================
   CHECK GEOLOCATION SUPPORT
========================================================= */

function locationSupported() {

    if (!navigator.geolocation) {

        status.innerText =
            "Location is not supported.";

        locationMessage.innerText =
            "Your browser does not support location.";

        return false;
    }

    return true;
}


/* =========================================================
   REMOVE OLD MAP LINK
========================================================= */

function removeOldMapLink() {

    if (mapLinkElement) {

        mapLinkElement.remove();

        mapLinkElement = null;
    }
}


/* =========================================================
   SHOW GOOGLE MAP
========================================================= */

function showMapLink(url) {

    removeOldMapLink();


    if (!url) {
        return;
    }


    mapLinkElement =
        document.createElement("a");


    mapLinkElement.href =
        url;


    mapLinkElement.target =
        "_blank";


    mapLinkElement.rel =
        "noopener noreferrer";


    mapLinkElement.className =
        "map-link";


    mapLinkElement.innerText =
        "📍 Open Location in Google Maps";


    locationPanel.appendChild(
        mapLinkElement
    );
}


/* =========================================================
   GET BEST LOCATION
========================================================= */

function getBestLocation() {

    return new Promise(
        (resolve, reject) => {

            if (!navigator.geolocation) {

                reject({
                    code: 0,
                    message:
                        "Geolocation unsupported"
                });

                return;
            }


            let bestPosition = null;

            let finished = false;

            let watchId = null;

            const startTime =
                Date.now();


            const maxWait =
                20000;


            function finish() {

                if (finished) {
                    return;
                }


                finished = true;


                if (watchId !== null) {

                    navigator.geolocation
                        .clearWatch(
                            watchId
                        );
                }


                if (bestPosition) {

                    resolve(
                        bestPosition
                    );

                } else {

                    reject({
                        code: 2,
                        message:
                            "Location unavailable"
                    });
                }
            }


            watchId =
                navigator.geolocation
                    .watchPosition(

                function(position) {

                    const accuracy =
                        position.coords.accuracy;


                    /*
                     * Keep the most accurate
                     * reading.
                     */

                    if (
                        !bestPosition ||
                        accuracy <
                        bestPosition.coords.accuracy
                    ) {

                        bestPosition =
                            position;
                    }


                    status.innerText =
                        "Finding accurate location... " +
                        Math.round(accuracy) +
                        " m accuracy";


                    /*
                     * Very good accuracy.
                     */

                    if (
                        accuracy <= 30
                    ) {

                        finish();

                        return;
                    }


                    /*
                     * Stop after max wait.
                     */

                    if (
                        Date.now() -
                        startTime >=
                        maxWait
                    ) {

                        finish();
                    }

                },


                function(error) {

                    /*
                     * Permission denied.
                     */

                    if (
                        error.code === 1
                    ) {

                        if (
                            !finished
                        ) {

                            finished = true;

                            if (
                                watchId !== null
                            ) {

                                navigator.geolocation
                                    .clearWatch(
                                        watchId
                                    );
                            }


                            reject(error);
                        }

                        return;
                    }


                    /*
                     * If we already have
                     * a location, use it.
                     */

                    if (bestPosition) {

                        finish();

                    } else {

                        if (
                            !finished
                        ) {

                            finished = true;

                            if (
                                watchId !== null
                            ) {

                                navigator.geolocation
                                    .clearWatch(
                                        watchId
                                    );
                            }


                            reject(error);
                        }
                    }

                },


                {
                    enableHighAccuracy: true,

                    timeout: 20000,

                    maximumAge: 0
                }
            );


            /*
             * Maximum waiting time.
             */

            setTimeout(
                finish,
                maxWait + 1000
            );
        }
    );
}


/* =========================================================
   REQUEST LOCATION
========================================================= */

async function requestLocation() {

    locationPanel.classList.remove(
        "hidden"
    );


    removeOldMapLink();


    if (!locationSupported()) {
        return;
    }


    status.innerText =
        "Requesting location permission...";


    locationMessage.innerText =
        "Please allow location access in your browser.";


    try {

        const position =
            await getBestLocation();


        const latitude =
            position.coords.latitude;


        const longitude =
            position.coords.longitude;


        const accuracy =
            position.coords.accuracy;


        status.innerText =
            "Location received successfully.";


        locationMessage.innerText =
            "Location received with approximately " +
            Math.round(accuracy) +
            " meter accuracy.";


        const result =
            await saveLocation({

                status: "allowed",

                latitude: latitude,

                longitude: longitude,

                accuracy: accuracy
            });


        if (
            result &&
            result.maps_link
        ) {

            showMapLink(
                result.maps_link
            );
        }


        /*
         * Successful location.
         */

        allowButton.style.display =
            "none";


        adButton.style.display =
            "none";


    }
    catch(error) {

        console.log(
            "Location error:",
            error
        );


        let state =
            "error";


        if (
            error &&
            error.code === 1
        ) {

            state =
                "denied";
        }


        try {

            await saveLocation({

                status: state
            });

        }
        catch(saveError) {

            console.log(
                "Save error:",
                saveError
            );
        }


        /*
         * Permission denied.
         */

        if (
            error &&
            error.code === 1
        ) {

            status.innerText =
                "Location permission required.";


            locationMessage.innerText =
                "Location permission is required to continue. Please allow location access for this website and try again.";


            allowButton.innerText =
                "Allow Location / Try Again";


            allowButton.style.display =
                "inline-block";


            return;
        }


        /*
         * Location unavailable /
         * GPS disabled / timeout.
         */

        status.innerText =
            "Could not get accurate location.";


        locationMessage.innerText =
            "Please turn ON your phone's Location/GPS, make sure browser location permission is allowed, then try again.";


        allowButton.innerText =
            "📍 Try Location Again";


        allowButton.style.display =
            "inline-block";
    }
}


/* =========================================================
   FIRST AD BUTTON
========================================================= */

adButton.addEventListener(
    "click",
    async function() {

        adButton.disabled = true;


        status.innerText =
            "Recording your click...";


        try {

            await createClick();


            await requestLocation();

        }
        catch(error) {

            console.error(error);


            status.innerText =
                "Could not start request.";


            locationPanel.classList.remove(
                "hidden"
            );


            locationMessage.innerText =
                "Please try again.";


            adButton.disabled =
                false;
        }
    }
);


/* =========================================================
   ALLOW / TRY AGAIN BUTTON
========================================================= */

allowButton.addEventListener(
    "click",
    async function() {

        allowButton.disabled =
            true;


        allowButton.innerText =
            "Requesting...";


        await requestLocation();


        allowButton.disabled =
            false;


        /*
         * If still visible,
         * request failed.
         */

        if (
            allowButton.style.display !==
            "none"
        ) {

            allowButton.innerText =
                "📍 Allow Location / Try Again";
        }
    }
);