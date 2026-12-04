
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
            padding: 22px 7%;
        }

        header h2 span {
            color: #ffd166;
        }

        .container {
            padding: 40px 7%;
        }

        .container h1 {
            color: #173b67;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #173b67;
            margin-bottom: 12px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
        }

        .back {
            display: inline-block;
            margin-top: 30px;
            color: #173b67;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <header>
        <h2>Track<span>MyBus</span> | Admin Panel</h2>
    </header>

    <main class="container">
        <h1>Admin Dashboard</h1>
        <p class="subtitle">
            Welcome to the TrackMyBus administration panel.
        </p>

        <div class="cards">

            <div class="card">
                <h3>Manage Buses</h3>
                <p>View and manage public transit buses.</p>
            </div>

            <div class="card">
                <h3>Manage Drivers</h3>
                <p>View driver information and assignments.</p>
            </div>

            <div class="card">
                <h3>Manage Routes</h3>
                <p>View and manage available bus routes.</p>
            </div>

            <div class="card">
                <h3>System Overview</h3>
                <p>Monitor the public transit management system.</p>
            </div>

        </div>

        <a href="/" class="back">← Back to Home</a>
    </main>

</body>
</html>
