
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackMyBus - Driver Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #263238;
        }

        header {
            background: #173b67;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header span { color: #ffd166; }

        header nav {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        main {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px;
        }

        h1, h2, h3 { color: #173b67; }

        .subtitle {
            color: #64748b;
            margin: 10px 0 24px;
        }

        .stats, .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .card, .section {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            margin-top: 12px;
            color: #1769aa;
        }

        .section { margin-bottom: 25px; }

        .section h2 { margin-bottom: 15px; }

        .bus-list, .route-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 15px;
            margin-top: 18px;
        }

        .item {
            border: 1px solid #dce5ef;
            border-radius: 9px;
            padding: 17px;
        }

        .item h3 { margin-bottom: 12px; }

        .item p {
            color: #475569;
            margin: 8px 0;
            line-height: 1.4;
        }

        .active {
            color: #15803d;
            font-weight: bold;
        }

        .inactive {
            color: #b42318;
            font-weight: bold;
        }

        select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background: #1769aa;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover { background: #104d80; }

        .message {
            color: #64748b;
            margin-top: 12px;
        }

        .error { color: #b42318; }

        .preview {
            background: #eff6ff;
            border-radius: 8px;
            padding: 18px;
            margin-top: 18px;
            line-height: 1.8;
        }

        .back {
            display: inline-block;
            margin: 15px 0;
            color: #1769aa;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            main { padding: 20px 14px; }
            header { padding: 18px; }
        }
    </style>
</head>

<body>

<header>
    <h2>Track<span>MyBus</span> | Driver Portal</h2>
    <nav>
        <a href="/">Home</a>
        <a href="/admin">Admin</a>
        <a href="/passenger">Passenger</a>
    </nav>
</header>

<main>
    <h1>Driver Dashboard</h1>
    <p class="subtitle">
        View fleet information, active routes and estimated trip details.
    </p>

    <section class="stats">
        <div class="card">
            <h3>Total Buses</h3>
            <div class="number" id="busCount">--</div>
        </div>

        <div class="card">
            <h3>Active Buses</h3>
            <div class="number" id="activeBusCount">--</div>
        </div>

        <div class="card">
            <h3>Available Routes</h3>
            <div class="number" id="routeCount">--</div>
        </div>
    </section>

    <section class="section">
        <h2>Fleet Information</h2>
        <p>Bus information registered in the system by the administrator.</p>
        <p class="message" id="busMessage">Loading buses...</p>
        <div class="bus-list" id="busList"></div>
    </section>

    <section class="section">
        <h2>Available Active Routes</h2>
        <p>View route details and estimated journey durations.</p>
        <p class="message" id="routeMessage">Loading routes...</p>
        <div class="route-list" id="routeList"></div>
    </section>

    <section class="section">
        <h2>Trip Information Preview</h2>
        <p class="subtitle">
            Select a bus and an active route to view estimated trip details.
            This is a preview, not an official driver assignment.
        </p>

        <label for="busSelect">Select Bus</label>
        <select id="busSelect">
            <option value="">Loading buses...</option>
        </select>

        <label for="routeSelect">Select Route</label>
        <select id="routeSelect">
            <option value="">Loading routes...</option>
        </select>

        <button type="button" id="previewButton">View Trip Details</button>

        <div id="tripPreview" class="preview" hidden></div>
    </section>

    <section class="section">
        <h2>Share Live Bus Location</h2>
        <p>Select an active bus above, then start GPS sharing. Keep this page open while sharing.</p>
        <button type="button" id="gpsButton">Start GPS Sharing</button>
        <p class="message" id="gpsStatus" aria-live="polite">GPS sharing is stopped.</p>
    </section>

    <p class="message">
        Note: GPS sharing is a demonstration feature. Driver login and official bus assignments
        are not connected yet.
    </p>

    <a href="/" class="back">← Back to Home</a>
</main>

<script>
    let busesData = [];
    let routesData = [];

    async function fetchData(url) {
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Unable to load information.');
        }

        return response.json();
    }

    function createText(tag, text, className = '') {
        const element = document.createElement(tag);
        element.textContent = text;

        if (className) {
            element.className = className;
        }

        return element;
    }

    async function loadBuses() {
        const message = document.getElementById('busMessage');
        const list = document.getElementById('busList');
        const select = document.getElementById('busSelect');

        try {
            busesData = await fetchData('/api/buses');
            list.replaceChildren();
            select.replaceChildren();

            select.add(new Option('Choose a bus', ''));

            busesData.forEach(bus => {
                const card = document.createElement('article');
                card.className = 'item';

                card.appendChild(createText('h3', bus.bus_number));
                card.appendChild(createText('p', 'Registration: ' + bus.registration_number));
                card.appendChild(createText('p', 'Type: ' + bus.bus_type));
                card.appendChild(createText('p', 'Capacity: ' + bus.capacity + ' passengers'));

                card.appendChild(createText(
                    'p',
                    bus.is_active ? 'Active' : 'Inactive',
                    bus.is_active ? 'active' : 'inactive'
                ));

                list.appendChild(card);

                if (bus.is_active) {
                    select.add(new Option(bus.bus_number, bus.id));
                }
            });

            document.getElementById('busCount').textContent = busesData.length;
            document.getElementById('activeBusCount').textContent =
                busesData.filter(bus => bus.is_active).length;

            message.textContent = busesData.length
                ? ''
                : 'No buses are registered yet.';

        } catch (error) {
            message.textContent = error.message;
            message.classList.add('error');
        }
    }

    async function loadRoutes() {
        const message = document.getElementById('routeMessage');
        const list = document.getElementById('routeList');
        const select = document.getElementById('routeSelect');

        try {
            routesData = await fetchData('/api/bus-routes');

            const activeRoutes = routesData.filter(route => route.is_active);

            list.replaceChildren();
            select.replaceChildren();

            select.add(new Option('Choose a route', ''));

            activeRoutes.forEach(route => {
                const card = document.createElement('article');
                card.className = 'item';

                card.appendChild(createText('h3', route.route_name));
                card.appendChild(createText('p', 'From: ' + route.start_location));
                card.appendChild(createText('p', 'To: ' + route.end_location));
                card.appendChild(createText('p', 'Distance: ' + route.distance_km + ' km'));
                card.appendChild(createText(
                    'p',
                    'Estimated Duration: ' + route.estimated_duration_minutes + ' minutes'
                ));
                card.appendChild(createText('p', 'Active Route', 'active'));

                list.appendChild(card);

                select.add(new Option(route.route_name, route.id));
            });

            document.getElementById('routeCount').textContent = activeRoutes.length;

            message.textContent = activeRoutes.length
                ? ''
                : 'No active routes are available.';

        } catch (error) {
            message.textContent = error.message;
            message.classList.add('error');
        }
    }

    function showTripPreview() {
        const busId = document.getElementById('busSelect').value;
        const routeId = document.getElementById('routeSelect').value;
        const preview = document.getElementById('tripPreview');

        const bus = busesData.find(item => String(item.id) === busId);
        const route = routesData.find(item => String(item.id) === routeId);

        preview.hidden = false;
        preview.replaceChildren();

        if (!bus || !route || !bus.is_active || !route.is_active) {
            preview.textContent = 'Please select an active bus and an active route.';
            return;
        }

        const details = [
            'Bus: ' + bus.bus_number,
            'Registration: ' + bus.registration_number,
            'Route: ' + route.route_name,
            'Starting Point: ' + route.start_location,
            'Destination: ' + route.end_location,
            'Distance: ' + route.distance_km + ' km',
            'Estimated Journey: ' + route.estimated_duration_minutes + ' minutes',
            'Status: Trip preview only; no official assignment.'
        ];

        details.forEach(detail => {
            preview.appendChild(createText('p', detail));
        });
    }

    document.getElementById('previewButton')
        .addEventListener('click', showTripPreview);

    let gpsSharing = false;
    let gpsTimer = null;

    async function sendBusLocation() {
        const busId = document.getElementById('busSelect').value;
        const status = document.getElementById('gpsStatus');

        if (!busId) {
            status.textContent = 'Please select an active bus before sharing GPS.';
            return;
        }

        navigator.geolocation.getCurrentPosition(async position => {
            try {
                const response = await fetch('/api/bus-locations', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        bus_id: Number(busId),
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to save GPS location.');
                }

                status.textContent =
                    'GPS sharing is active. Last location sent: ' +
                    new Date().toLocaleTimeString();
            } catch (error) {
                status.textContent = 'GPS update failed: ' + error.message;
                status.classList.add('error');
            }
        }, error => {
            status.textContent = 'Could not get your location: ' + error.message;
            status.classList.add('error');
        }, {
            enableHighAccuracy: true,
            timeout: 30000,
            maximumAge: 5000
        });
    }

    function startGpsSharing() {
        const busId = document.getElementById('busSelect').value;
        const status = document.getElementById('gpsStatus');

        if (!busId) {
            status.textContent = 'Please select an active bus first.';
            return;
        }

        if (!navigator.geolocation) {
            status.textContent = 'Geolocation is not supported by this browser.';
            status.classList.add('error');
            return;
        }

        gpsSharing = true;
        document.getElementById('gpsButton').textContent = 'Stop GPS Sharing';
        status.classList.remove('error');
        status.textContent = 'Requesting location permission...';

        sendBusLocation();
        gpsTimer = setInterval(sendBusLocation, 30000);
    }

    function stopGpsSharing() {
        gpsSharing = false;
        clearInterval(gpsTimer);
        gpsTimer = null;
        document.getElementById('gpsButton').textContent = 'Start GPS Sharing';
        document.getElementById('gpsStatus').textContent = 'GPS sharing is stopped.';
    }

    document.getElementById('gpsButton').addEventListener('click', () => {
        if (gpsSharing) {
            stopGpsSharing();
        } else {
            startGpsSharing();
        }
    });

    async function loadDashboard() {
        await Promise.all([loadBuses(), loadRoutes()]);
    }

    loadDashboard();
</script>

</body>
</html>
