
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TrackMyBus - Public Transit</title>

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

        /* Navigation */
        nav {
            background: #173b67;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            font-size: 25px;
        }

        nav span {
            color: #ffd166;
        }

        nav p {
            font-size: 14px;
        }

        /* Hero section */
        .hero {
            text-align: center;
            padding: 65px 20px;
            background: #e5efff;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 15px;
            color: #173b67;
        }

        .hero p {
            font-size: 17px;
            color: #555;
            line-height: 1.6;
        }

        /* Portal section */
        .container {
            padding: 45px 7%;
        }

        .container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #173b67;
        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        /* Clickable cards */
        .card {
            display: block;
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }

        .card h3 {
            color: #173b67;
            margin-bottom: 12px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
        }

        /* Footer */
        footer {
            text-align: center;
            background: #173b67;
            color: white;
            padding: 18px;
            margin-top: 40px;
        }

        /* Mobile responsive */
        @media (max-width: 600px) {
            nav {
                text-align: center;
                justify-content: center;
            }

            .hero h1 {
                font-size: 28px;
            }

            .container {
                padding: 30px 5%;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <h2>Track<span>MyBus</span></h2>
        <p>Public Transit Management System</p>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to TrackMyBus</h1>

        <p>
            A smarter way to manage and track public transportation.
        </p>
    </section>

    <!-- Portal Section -->
    <section class="container">

        <h2>Our Portals</h2>

        <div class="cards">

            <!-- Admin Dashboard -->
            <a href="/admin" class="card">
                <h3>Admin Dashboard</h3>
                <p>
                    Manage buses, drivers and public
                    transit operations.
                </p>
            </a>

            <!-- Driver Panel -->
            <a href="/driver" class="card">
                <h3>Driver Panel</h3>
                <p>
                    View assigned routes and manage
                    your bus details.
                </p>
            </a>

            <!-- Passenger Portal -->
            <a href="/passenger" class="card">
                <h3>Passenger Portal</h3>
                <p>
                    View bus information and check
                    route details.
                </p>
            </a>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>
            © 2026 TrackMyBus |
            Public Transit Management System
        </p>
    </footer>

</body>
</html>
