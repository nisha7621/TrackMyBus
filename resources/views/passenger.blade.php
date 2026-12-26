
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Portal - TrackMyBus</title>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263238;
        }

        header {
            background: #173b67;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header span {
            color: #ffd166;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 5%;
        }

        h1, h2, h3 {
            color: #173b67;
        }

        .subtitle {
            color: #687782;
            margin: 10px 0 28px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .card, .routes-panel, .tracking-panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #687782;
            line-height: 1.5;
        }

        .routes-panel h2, .tracking-panel h2 {
            margin-bottom: 18px;
        }

        .tracking-panel {
            margin-bottom: 30px;
        }

        #busMap {
            width: 100%;
            height: 430px;
            border-radius: 10px;
            border: 1px solid #e3e9f0;
            z-index: 1;
        }

        .route-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .route-card {
            border: 1px solid #e3e9f0;
            border-radius: 10px;
            padding: 18px;
        }

        .route-card h3 {
            margin-bottom: 12px;
        }

        .route-card p {
            color: #687782;
            margin-bottom: 9px;
            line-height: 1.5;
        }

        .eta {
            color: #16834a !important;
            font-weight: bold;
            font-size: 16px;
        }

        .active {
            color: #16834a;
            font-weight: bold;
        }

        .message {
            color: #687782;
            margin-bottom: 15px;
        }

        .error {
            color: #dc3545;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            color: #173b67;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .container {
                padding: 25px 4%;
            }

            .card, .routes-panel, .tracking-panel {
                padding: 18px;
            }

            #busMap {
                height: 340px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Track<span>MyBus</span> | Passenger Portal</h2>
    <a href="/">Home</a>
</header>

<main class="container">

    <h1>Passenger Dashboard</h1>

    <p class="subtitle">
        Find your bus routes and plan your journey easily.
    </p>

    <section class="cards">

        <div class="card">
            <h3>Available Routes</h3>
            <p id="routeCount">Loading...</p>
        </div>

        <div class="card">
            <h3>Bus Information</h3>
            <p>Explore available public transit information.</p>
        </div>

        <div class="card">
            <h3>Bus Tracking</h3>
            <p>View the latest location shared by an active bus driver.</p>
        </div>

        <div class="card">
            <h3>Travel Information</h3>
            <p>Check route distances and estimated travel durations.</p>
        </div>

    </section>

    <section class="tracking-panel">
        <h2>Live Bus Tracking Map</h2>

        <p id="trackingMessage" class="message">
            Loading bus locations...
        </p>

        <div id="busMap"></div>

        <p class="message" style="margin-top: 12px; margin-bottom: 0;">
            Bus positions update automatically every 10 seconds while the driver is sharing GPS.
        </p>
    </section>

    <section class="routes-panel">
        <h2>Available Bus Routes</h2>

        <p id="loadingMessage" class="message">
            Loading available routes...
        </p>

        <div id="routeList" class="route-list"></div>
    </section>

    <a href="/" class="back">← Back to Home</a>

</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

<script>

// DESTINATION: ELECTRONIC CITY
const destination = [12.8452, 77.6602];

// ASSUMED AVERAGE BUS SPEED: 25 KM/H
const averageSpeedKmh = 25;

// STORE ROUTE CARDS AND ETA ELEMENTS
const routeCards = [];

// CALCULATE STRAIGHT-LINE DISTANCE BETWEEN TWO GPS POINTS
function calculateDistance(lat1, lon1, lat2, lon2) {

    const earthRadius = 6371;

    const toRadians = degrees => degrees * Math.PI / 180;

    const dLat = toRadians(lat2 - lat1);
    const dLon = toRadians(lon2 - lon1);

    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(toRadians(lat1)) *
        Math.cos(toRadians(lat2)) *
        Math.sin(dLon / 2) *
        Math.sin(dLon / 2);

    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

    return earthRadius * c;
}


// UPDATE ETA USING LATEST BUS GPS POSITION
function updateLiveETA(location) {

    if (!location) return;

    const latitude = Number(location.latitude);
    const longitude = Number(location.longitude);

    if (
        !Number.isFinite(latitude) ||
        !Number.isFinite(longitude) ||
        latitude < -90 || latitude > 90 ||
        longitude < -180 || longitude > 180
    ) {
        return;
    }

    const remainingDistance = calculateDistance(
        latitude,
        longitude,
        destination[0],
        destination[1]
    );

    const remainingMinutes =
        (remainingDistance / averageSpeedKmh) * 60;

    const arrivalTime = new Date(
        Date.now() + remainingMinutes * 60 * 1000
    );

    const formattedTime = arrivalTime.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });

    routeCards.forEach(card => {

        card.eta.textContent =
            'Estimated Arrival (GPS): ' + formattedTime;

        card.etaNote.textContent =
            'Approx. ' + remainingDistance.toFixed(1) +
            ' km remaining. Based on GPS and assumed speed of 25 km/h; not traffic-aware.';

    });
}


// LOAD AVAILABLE BUS ROUTES
async function loadPassengerRoutes() {

    const routeList = document.getElementById('routeList');
    const loadingMessage = document.getElementById('loadingMessage');
    const routeCount = document.getElementById('routeCount');

    try {

        const response = await fetch('/api/bus-routes', {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Unable to load bus routes.');
        }

        const routes = await response.json();

        const activeRoutes = routes.filter(route => route.is_active);

        routeCount.textContent = activeRoutes.length + ' active routes';

        routeList.replaceChildren();
        routeCards.length = 0;

        if (activeRoutes.length === 0) {
            loadingMessage.textContent = 'No active bus routes available.';
            return;
        }

        loadingMessage.textContent = '';

        activeRoutes.forEach(route => {

            const card = document.createElement('div');
            card.className = 'route-card';

            const title = document.createElement('h3');
            title.textContent = route.route_name;

            const start = document.createElement('p');
            start.textContent = 'From: ' + route.start_location;

            const end = document.createElement('p');
            end.textContent = 'To: ' + route.end_location;

            const distance = document.createElement('p');
            distance.textContent =
                'Distance: ' + route.distance_km + ' km';

            const duration = document.createElement('p');
            duration.textContent =
                'Estimated Duration: ' +
                route.estimated_duration_minutes + ' minutes';

            const eta = document.createElement('p');
            eta.className = 'eta';
            eta.textContent = 'Waiting for bus GPS location...';

            const etaNote = document.createElement('p');
            etaNote.textContent =
                'GPS-based ETA will appear when a bus shares its location.';

            const status = document.createElement('p');
            status.textContent = 'Status: Active';
            status.className = 'active';

            card.append(
                title,
                start,
                end,
                distance,
                duration,
                eta,
                etaNote,
                status
            );

            routeList.appendChild(card);

            routeCards.push({
                eta: eta,
                etaNote: etaNote
            });

        });

    } catch (error) {

        loadingMessage.textContent =
            'Unable to load routes. Please refresh and try again.';

        loadingMessage.className = 'message error';

    }
}


// CREATE MAP
const busMap = L.map('busMap').setView([12.9716, 77.5946], 11);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19
}).addTo(busMap);


// APPROXIMATE ROUTE LINE FROM MAJESTIC TO ELECTRONIC CITY
const routeLine = L.polyline([
    [12.9767, 77.5713],
    destination
], {
    color: '#2563eb',
    weight: 5,
    opacity: 0.8,
    dashArray: '8, 8'
}).addTo(busMap);


// ROUTE START AND END MARKERS
L.marker([12.9767, 77.5713])
    .addTo(busMap)
    .bindPopup('<strong>Majestic</strong><br>Route starting point');

L.marker(destination)
    .addTo(busMap)
    .bindPopup('<strong>Electronic City</strong><br>Route destination');


// BUS GPS MARKERS
const busMarkers = new Map();
let hasCenteredOnBus = false;


// LOAD LATEST BUS GPS LOCATIONS
async function loadBusLocations() {

    const trackingMessage =
        document.getElementById('trackingMessage');

    try {

        const response = await fetch('/api/bus-locations', {
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        });

        if (!response.ok) {
            throw new Error('Unable to load bus locations.');
        }

        const locations = await response.json();

        if (!Array.isArray(locations) || locations.length === 0) {

            trackingMessage.textContent =
                'No buses are sharing GPS locations right now. Start GPS sharing from the Driver Dashboard.';

            trackingMessage.className = 'message';
            return;
        }

        const visibleMarkerIds = new Set();
        const busCoordinates = [];

        locations.forEach(location => {

            const latitude = Number(location.latitude);
            const longitude = Number(location.longitude);

            if (
                !Number.isFinite(latitude) ||
                !Number.isFinite(longitude) ||
                latitude < -90 || latitude > 90 ||
                longitude < -180 || longitude > 180
            ) {
                return;
            }

            const markerId = String(location.bus_id);

            const busName = location.bus && location.bus.bus_number
                ? location.bus.bus_number
                : 'Bus ' + markerId;

            const position = [latitude, longitude];

            const popupText = '<strong>' + busName + '</strong>';

            visibleMarkerIds.add(markerId);
            busCoordinates.push(position);

            if (busMarkers.has(markerId)) {

                busMarkers.get(markerId)
                    .setLatLng(position)
                    .setPopupContent(popupText);

            } else {

                const marker = L.marker(position)
                    .addTo(busMap)
                    .bindPopup(popupText);

                busMarkers.set(markerId, marker);
            }

        });

        // REMOVE MARKERS FOR BUSES NO LONGER RETURNED
        for (const [markerId, marker] of busMarkers.entries()) {

            if (!visibleMarkerIds.has(markerId)) {
                busMap.removeLayer(marker);
                busMarkers.delete(markerId);
            }

        }

        if (busCoordinates.length === 0) {

            trackingMessage.textContent =
                'No valid GPS coordinates are available yet.';

            trackingMessage.className = 'message';
            return;
        }

        trackingMessage.textContent =
            busCoordinates.length +
            ' bus location(s) received. Last checked: ' +
            new Date().toLocaleTimeString();

        trackingMessage.className = 'message';

        // UPDATE ETA USING THE LATEST BUS LOCATION
        // THIS DEMO ASSUMES THE FIRST BUS SERVES ROUTE 1
        updateLiveETA(locations[0]);

        if (!hasCenteredOnBus) {

            if (busCoordinates.length === 1) {
                busMap.setView(busCoordinates[0], 15);
            } else {
                busMap.fitBounds(busCoordinates, {
                    padding: [30, 30]
                });
            }

            hasCenteredOnBus = true;
        }

    } catch (error) {

        trackingMessage.textContent =
            'Unable to load GPS locations. Please refresh the page and try again.';

        trackingMessage.className = 'message error';

    }
}


// START DASHBOARD
loadPassengerRoutes();
loadBusLocations();

// REFRESH BUS POSITIONS AND ETA EVERY 10 SECONDS
setInterval(loadBusLocations, 10000);

</script>

</body>
</html>
