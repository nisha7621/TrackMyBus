
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Panel - TrackMyBus</title>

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
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        header span {
            color: #ffd166;
        }

        header a, .back {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 40px 7%;
        }

        h1 {
            color: #173b67;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .card, .routes-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .card h3, .routes-section h2 {
            color: #173b67;
            margin-bottom: 12px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 12px;
            font-weight: bold;
        }

        .route-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .route-item {
            border: 1px solid #e1e8f0;
            border-radius: 8px;
            padding: 18px;
        }

        .route-item h3 {
            color: #173b67;
            margin-bottom: 10px;
        }

        .route-item p {
            color: #666;
            margin: 7px 0;
            line-height: 1.4;
        }

        .active-label {
            color: #18794e;
            font-weight: bold;
        }

        .message {
            color: #666;
            padding: 15px 0;
        }

        .error {
            color: #b42318;
        }

        .back {
            display: inline-block;
            margin-top: 30px;
            color: #173b67;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 5%;
            }

            header {
                padding: 18px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Track<span>MyBus</span> | Driver Panel</h2>
    <a href="/">Home</a>
</header>

<main class="container">
    <h1>Driver Dashboard</h1>

    <p class="subtitle">
        Welcome to the TrackMyBus driver portal.
    </p>

    <div class="cards">
        <div class="card">
            <h3>My Assigned Bus</h3>
            <p>Bus assignment information will be available in a future update.</p>
            <span class="status">Coming Soon</span>
        </div>

        <div class="card">
            <h3>My Routes</h3>
            <p>View currently available active bus routes below.</p>
            <span class="status">Available</span>
        </div>

        <div class="card">
            <h3>Trip Information</h3>
            <p>Scheduled trip details will be available in a future update.</p>
            <span class="status">Coming Soon</span>
        </div>

        <div class="card">
            <h3>Driver Profile</h3>
            <p>Driver profile information will be available in a future update.</p>
            <span class="status">Coming Soon</span>
        </div>
    </div>

    <section class="routes-section">
        <h2>Available Active Routes</h2>
        <p class="subtitle">Route information retrieved from the TrackMyBus database.</p>

        <p id="loadingMessage" class="message">Loading routes...</p>
        <div id="routeList" class="route-list"></div>
    </section>

    <a href="/" class="back">← Back to Home</a>
</main>

<script>
    async function loadDriverRoutes() {
        const routeList = document.getElementById('routeList');
        const loadingMessage = document.getElementById('loadingMessage');

        try {
            const response = await fetch('/api/bus-routes');

            if (!response.ok) {
                throw new Error('Unable to retrieve routes.');
            }

            const routes = await response.json();
            const activeRoutes = routes.filter(route => route.is_active);

            loadingMessage.textContent = '';

            if (activeRoutes.length === 0) {
                loadingMessage.textContent = 'No active routes are currently available.';
                return;
            }

            activeRoutes.forEach(route => {
                const card = document.createElement('div');
                card.className = 'route-item';

                const title = document.createElement('h3');
                title.textContent = route.route_name;

                const start = document.createElement('p');
                start.textContent = 'From: ' + route.start_location;

                const end = document.createElement('p');
                end.textContent = 'To: ' + route.end_location;

                const distance = document.createElement('p');
                distance.textContent = 'Distance: ' + route.distance_km + ' km';

                const duration = document.createElement('p');
                duration.textContent = 'Estimated Duration: ' +
                    route.estimated_duration_minutes + ' minutes';

                const status = document.createElement('p');
                status.className = 'active-label';
                status.textContent = 'Active Route';

                card.append(title, start, end, distance, duration, status);
                routeList.appendChild(card);
            });

        } catch (error) {
            loadingMessage.textContent =
                'Unable to load routes. Please refresh the page and try again.';
            loadingMessage.classList.add('error');
        }
    }

    loadDriverRoutes();
</script>

</body>
</html>
