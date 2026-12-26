
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackMyBus - Admin Dashboard</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        header {
            background: #123b65;
            color: white;
            padding: 22px 5%;
        }
        header h1 { margin: 0 0 6px; }
        nav { margin-top: 14px; }
        nav a {
            color: white;
            margin-right: 18px;
            text-decoration: none;
        }
        main { max-width: 1200px; margin: auto; padding: 24px; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .card, .panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }
        .stat-number { font-size: 30px; font-weight: bold; margin-top: 10px; }
        .panel { margin-bottom: 24px; }
        h2 { margin-top: 0; color: #123b65; }
        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            align-items: end;
        }
        input, select, button {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background: #1769aa;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover { background: #104d80; }
        .delete-btn { background: #dc2626; padding: 8px; }
        .message { margin: 12px 0; font-weight: bold; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        th { background: #eff6ff; }
        .status { color: #15803d; font-weight: bold; }
        .inactive { color: #dc2626; font-weight: bold; }
        .back { color: #1769aa; text-decoration: none; }
        @media (max-width: 600px) {
            main { padding: 14px; }
            header { padding: 18px; }
        }
    </style>
</head>
<body>
<header>
    <h1>TrackMyBus Admin Dashboard</h1>
    <p>Public Transit Management System</p>
    <nav>
        <a href="/">Home</a>
        <a href="/admin">Admin</a>
        <a href="/driver">Driver</a>
        <a href="/passenger">Passenger</a>
    </nav>
</header>

<main>
    <h2>System Overview</h2>

    <section class="stats">
        <div class="card">
            Total Buses
            <div class="stat-number" id="busCount">0</div>
        </div>
        <div class="card">
            Active Buses
            <div class="stat-number" id="activeBusCount">0</div>
        </div>
        <div class="card">
            Total Routes
            <div class="stat-number" id="routeCount">0</div>
        </div>
        <div class="card">
            Active Routes
            <div class="stat-number" id="activeRouteCount">0</div>
        </div>
    </section>

    <section class="panel">
        <h2>Add New Bus</h2>
        <form id="busForm">
            <input name="bus_number" placeholder="Bus Number (BUS-101)" required>
            <input name="registration_number" placeholder="Registration (KA01AB1234)" required>
            <select name="bus_type" required>
                <option value="">Select Bus Type</option>
                <option value="AC">AC</option>
                <option value="Non-AC">Non-AC</option>
                <option value="Electric">Electric</option>
            </select>
            <input name="capacity" type="number" min="1" placeholder="Passenger Capacity" required>
            <button type="submit">Add Bus</button>
        </form>
        <div class="message" id="busMessage" role="status"></div>
    </section>

    <section class="panel">
        <h2>All Buses</h2>
        <p id="busLoading">Loading buses...</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Bus Number</th>
                        <th>Registration</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="busTable"></tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2>Add New Bus Route</h2>
        <form id="routeForm">
            <input name="route_name" placeholder="Route Name" required>
            <input name="start_location" placeholder="Starting Location" required>
            <input name="end_location" placeholder="Destination" required>
            <input name="distance_km" type="number" step="0.01" min="0.01" placeholder="Distance (km)" required>
            <input name="estimated_duration_minutes" type="number" min="1" placeholder="Duration (minutes)" required>
            <button type="submit">Add Route</button>
        </form>
        <div class="message" id="routeMessage" role="status"></div>
    </section>

    <section class="panel">
        <h2>All Bus Routes</h2>
        <p id="routeLoading">Loading routes...</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Route</th>
                        <th>Start</th>
                        <th>Destination</th>
                        <th>Distance</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="routeTable"></tbody>
            </table>
        </div>
    </section>

    <p><a class="back" href="/">Back to Home</a></p>
</main>

<script>
const busTable = document.getElementById('busTable');
const routeTable = document.getElementById('routeTable');

async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            ...options.headers
        }
    });

    const data = await response.json();

    if (!response.ok) {
        const errors = data.errors
            ? Object.values(data.errors).flat().join(' ')
            : data.message || 'Something went wrong.';
        throw new Error(errors);
    }

    return data;
}

function addCell(row, value) {
    const cell = document.createElement('td');
    cell.textContent = value ?? '';
    row.appendChild(cell);
}

function addDeleteButton(row, url, reloadFunction, label) {
    const cell = document.createElement('td');
    const button = document.createElement('button');
    button.textContent = 'Delete';
    button.className = 'delete-btn';

    button.addEventListener('click', async () => {
        if (!confirm('Are you sure you want to delete this ' + label + '?')) return;

        try {
            await apiRequest(url, { method: 'DELETE' });
            await reloadFunction();
        } catch (error) {
            alert(error.message);
        }
    });

    cell.appendChild(button);
    row.appendChild(cell);
}

async function loadBuses() {
    const loading = document.getElementById('busLoading');
    loading.textContent = 'Loading buses...';

    try {
        const buses = await apiRequest('/api/buses');
        busTable.replaceChildren();

        buses.forEach(bus => {
            const row = document.createElement('tr');
            addCell(row, bus.bus_number);
            addCell(row, bus.registration_number);
            addCell(row, bus.bus_type);
            addCell(row, bus.capacity);

            const status = document.createElement('td');
            status.textContent = bus.is_active ? 'Active' : 'Inactive';
            status.className = bus.is_active ? 'status' : 'inactive';
            row.appendChild(status);

            addDeleteButton(row, '/api/buses/' + bus.id, loadBuses, 'bus');
            busTable.appendChild(row);
        });

        document.getElementById('busCount').textContent = buses.length;
        document.getElementById('activeBusCount').textContent =
            buses.filter(bus => bus.is_active).length;

        loading.textContent = buses.length ? '' : 'No buses added yet.';
    } catch (error) {
        loading.textContent = 'Could not load buses: ' + error.message;
    }
}

async function loadRoutes() {
    const loading = document.getElementById('routeLoading');
    loading.textContent = 'Loading routes...';

    try {
        const routes = await apiRequest('/api/bus-routes');
        routeTable.replaceChildren();

        routes.forEach(route => {
            const row = document.createElement('tr');
            addCell(row, route.route_name);
            addCell(row, route.start_location);
            addCell(row, route.end_location);
            addCell(row, route.distance_km + ' km');
            addCell(row, route.estimated_duration_minutes + ' min');

            addDeleteButton(row, '/api/bus-routes/' + route.id, loadRoutes, 'route');
            routeTable.appendChild(row);
        });

        document.getElementById('routeCount').textContent = routes.length;
        document.getElementById('activeRouteCount').textContent =
            routes.filter(route => route.is_active).length;

        loading.textContent = routes.length ? '' : 'No routes added yet.';
    } catch (error) {
        loading.textContent = 'Could not load routes: ' + error.message;
    }
}

document.getElementById('busForm').addEventListener('submit', async event => {
    event.preventDefault();
    const form = event.target;
    const message = document.getElementById('busMessage');
    const values = Object.fromEntries(new FormData(form).entries());
    values.capacity = Number(values.capacity);
    values.is_active = true;

    try {
        await apiRequest('/api/buses', {
            method: 'POST',
            body: JSON.stringify(values)
        });
        message.textContent = 'Bus added successfully!';
        message.style.color = 'green';
        form.reset();
        await loadBuses();
    } catch (error) {
        message.textContent = error.message;
        message.style.color = 'red';
    }
});

document.getElementById('routeForm').addEventListener('submit', async event => {
    event.preventDefault();
    const form = event.target;
    const message = document.getElementById('routeMessage');
    const values = Object.fromEntries(new FormData(form).entries());
    values.distance_km = Number(values.distance_km);
    values.estimated_duration_minutes = Number(values.estimated_duration_minutes);

    try {
        await apiRequest('/api/bus-routes', {
            method: 'POST',
            body: JSON.stringify(values)
        });
        message.textContent = 'Route added successfully!';
        message.style.color = 'green';
        form.reset();
        await loadRoutes();
    } catch (error) {
        message.textContent = error.message;
        message.style.color = 'red';
    }
});

loadBuses();
loadRoutes();
</script>
</body>
</html>
