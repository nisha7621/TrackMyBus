<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TrackMyBus</title>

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

        header h2 span {
            color: #ffd166;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            padding: 35px 5%;
            max-width: 1400px;
            margin: auto;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h1 {
            color: #173b67;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #687782;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .card, .panel {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #687782;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card h2 {
            color: #173b67;
            font-size: 28px;
        }

        .panel {
            margin-bottom: 25px;
        }

        .panel h2 {
            color: #173b67;
            margin-bottom: 18px;
        }

        .route-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5df;
            border-radius: 7px;
            font-size: 14px;
        }

        button {
            padding: 12px 18px;
            background: #173b67;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #24558c;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
        }

        th {
            background: #f4f7fb;
            color: #173b67;
        }

        .status {
            color: #16834a;
            font-weight: bold;
        }

        .delete-btn {
            background: #dc3545;
            padding: 8px 12px;
        }

        .delete-btn:hover {
            background: #b52a37;
        }

        .message {
            margin-top: 15px;
            font-size: 14px;
        }

        .success {
            color: #16834a;
        }

        .error {
            color: #dc3545;
        }

        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
        }

        .module h3 {
            color: #173b67;
            margin-bottom: 10px;
        }

        .module p {
            color: #687782;
            line-height: 1.5;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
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

            .card, .panel {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Track<span>MyBus</span> | Admin Panel</h2>
    <a href="/">Home</a>
</header>

<main class="container">

    <section class="welcome">
        <h1>Admin Dashboard</h1>
        <p>Welcome! Manage your public transit system from here.</p>
    </section>

    <section class="stats">
        <div class="card">
            <h3>Total Buses</h3>
            <h2>--</h2>
        </div>

        <div class="card">
            <h3>Total Drivers</h3>
            <h2>--</h2>
        </div>

        <div class="card">
            <h3>Total Routes</h3>
            <h2 id="totalRoutes">0</h2>
        </div>

        <div class="card">
            <h3>Active Routes</h3>
            <h2 id="activeRoutes">0</h2>
        </div>
    </section>

    <section class="panel">
        <h2>Add New Bus Route</h2>

        <form class="route-form" id="routeForm">

            <input type="text" id="route_name"
                placeholder="Route Name" required>

            <input type="text" id="start_location"
                placeholder="Starting Location" required>

            <input type="text" id="end_location"
                placeholder="Ending Location" required>

            <input type="number" id="distance_km"
                placeholder="Distance (km)"
                step="0.01" min="0.01" required>

            <input type="number" id="estimated_duration_minutes"
                placeholder="Duration (minutes)"
                min="1" required>

            <button type="submit" id="addRouteButton">
                Add Route
            </button>

        </form>

        <p id="routeMessage" class="message"></p>
    </section>

    <section class="panel">
        <h2>Bus Route Management</h2>

        <p id="loadingMessage">Loading bus routes...</p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Route Name</th>
                        <th>Starting Point</th>
                        <th>Destination</th>
                        <th>Distance</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="routeTableBody">
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2>System Management</h2>

        <div class="modules">

            <div class="module">
                <h3>Manage Buses</h3>
                <p>View and manage public transit buses.</p>
            </div>

            <div class="module">
                <h3>Manage Drivers</h3>
                <p>View driver details and assignments.</p>
            </div>

            <div class="module">
                <h3>Manage Routes</h3>
                <p>Manage available public bus routes.</p>
            </div>

            <div class="module">
                <h3>System Overview</h3>
                <p>Monitor the transit management system.</p>
            </div>

        </div>
    </section>

    <a href="/" class="back">← Back to Home</a>

</main>

<script>
    const API_URL = '/api/bus-routes';

    const routeForm = document.getElementById('routeForm');
    const routeTableBody = document.getElementById('routeTableBody');
    const routeMessage = document.getElementById('routeMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const addRouteButton = document.getElementById('addRouteButton');

    function showMessage(message, type) {
        routeMessage.textContent = message;
        routeMessage.className = 'message ' + type;
    }

    async function loadRoutes() {
        loadingMessage.textContent = 'Loading bus routes...';

        try {
            const response = await fetch(API_URL);

            if (!response.ok) {
                throw new Error('Unable to load bus routes.');
            }

            const routes = await response.json();

            routeTableBody.replaceChildren();

            document.getElementById('totalRoutes').textContent = routes.length;

            const activeCount = routes.filter(
                route => route.is_active
            ).length;

            document.getElementById('activeRoutes').textContent = activeCount;

            if (routes.length === 0) {
                loadingMessage.textContent = 'No bus routes available yet.';
                return;
            }

            loadingMessage.textContent = '';

            routes.forEach(route => {
                const row = document.createElement('tr');

                const values = [
                    route.route_name,
                    route.start_location,
                    route.end_location,
                    route.distance_km + ' km',
                    route.is_active ? 'Active' : 'Inactive'
                ];

                values.forEach((value, index) => {
                    const cell = document.createElement('td');
                    cell.textContent = value;

                    if (index === 4 && route.is_active) {
                        cell.className = 'status';
                    }

                    row.appendChild(cell);
                });

                const actionCell = document.createElement('td');
                const deleteButton = document.createElement('button');

                deleteButton.textContent = 'Delete';
                deleteButton.className = 'delete-btn';

                deleteButton.addEventListener('click', () => {
                    deleteRoute(route.id);
                });

                actionCell.appendChild(deleteButton);
                row.appendChild(actionCell);

                routeTableBody.appendChild(row);
            });

        } catch (error) {
            loadingMessage.textContent = error.message;
        }
    }

    routeForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        addRouteButton.disabled = true;
        addRouteButton.textContent = 'Saving...';

        showMessage('Saving bus route...', '');

        const routeData = {
            route_name: document.getElementById('route_name').value,
            start_location: document.getElementById('start_location').value,
            end_location: document.getElementById('end_location').value,
            distance_km: Number(document.getElementById('distance_km').value),
            estimated_duration_minutes: Number(
                document.getElementById('estimated_duration_minutes').value
            ),
            is_active: true
        };

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(routeData)
            });

            const result = await response.json();

            if (!response.ok) {
                const validationErrors = result.errors
                    ? Object.values(result.errors).flat().join(' ')
                    : result.message || 'Unable to save route.';

                throw new Error(validationErrors);
            }

            showMessage('Bus route added successfully!', 'success');

            routeForm.reset();

            await loadRoutes();

        } catch (error) {
            showMessage(error.message, 'error');
        } finally {
            addRouteButton.disabled = false;
            addRouteButton.textContent = 'Add Route';
        }
    });

    async function deleteRoute(id) {
        if (!confirm('Are you sure you want to delete this route?')) {
            return;
        }

        try {
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to delete bus route.');
            }

            showMessage('Bus route deleted successfully!', 'success');

            await loadRoutes();

        } catch (error) {
            showMessage(error.message, 'error');
        }
    }

    loadRoutes();
</script>

</body>
</html>
