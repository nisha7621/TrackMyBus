
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Portal - TrackMyBus</title>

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

        .card, .routes-panel {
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

        .routes-panel h2 {
            margin-bottom: 18px;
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

        .active {
            color: #16834a;
            font-weight: bold;
        }

        .inactive {
            color: #dc3545;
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

            .card, .routes-panel {
                padding: 18px;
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
            <p>Live bus tracking will be available in a future update.</p>
        </div>

        <div class="card">
            <h3>Travel Information</h3>
            <p>Check route distances and estimated travel durations.</p>
        </div>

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

<script>
    async function loadPassengerRoutes() {
        const routeList = document.getElementById('routeList');
        const loadingMessage = document.getElementById('loadingMessage');
        const routeCount = document.getElementById('routeCount');

        try {
            const response = await fetch('/api/bus-routes');

            if (!response.ok) {
                throw new Error('Unable to load bus routes.');
            }

            const routes = await response.json();

            const activeRoutes = routes.filter(
                route => route.is_active
            );

            routeCount.textContent = activeRoutes.length + ' active routes';

            routeList.replaceChildren();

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
                distance.textContent = 'Distance: ' + route.distance_km + ' km';

                const duration = document.createElement('p');
                duration.textContent =
                    'Estimated Duration: ' +
                    route.estimated_duration_minutes + ' minutes';

                const status = document.createElement('p');
                status.textContent = 'Status: Active';
                status.className = 'active';

                card.append(title, start, end, distance, duration, status);
                routeList.appendChild(card);
            });

        } catch (error) {
            loadingMessage.textContent = error.message;
            loadingMessage.className = 'message error';
        }
    }

    loadPassengerRoutes();
</script>

</body>
</html>
