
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
        }

        header span {
            color: #ffd166;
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
        <h2>Track<span>MyBus</span> | Driver Panel</h2>
    </header>

    <main class="container">
        <h1>Driver Dashboard</h1>

        <p class="subtitle">
            Welcome to the TrackMyBus driver portal.
        </p>

        <div class="cards">

            <div class="card">
                <h3>My Assigned Bus</h3>
                <p>View your assigned bus information.</p>
            </div>

            <div class="card">
                <h3>My Routes</h3>
                <p>View your assigned public transit routes.</p>
            </div>

            <div class="card">
                <h3>Trip Information</h3>
                <p>View your scheduled trip details.</p>
            </div>

            <div class="card">
                <h3>Driver Profile</h3>
                <p>View your driver profile information.</p>
            </div>

        </div>

        <a href="/" class="back">← Back to Home</a>
    </main>

</body>
</html>
