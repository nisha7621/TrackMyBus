
# TrackMyBus – Public Transit Management System

## Project Overview
TrackMyBus is a Laravel-based public transit management system that helps administrators manage buses and routes, drivers share GPS locations, and passengers view bus locations and estimated arrival times.

## Main Features

### Admin
- View all buses and routes.
- View bus details, including registration number, type, capacity and status.
- Manage bus and route information.

### Driver
- Driver login and dashboard.
- Start and stop GPS sharing.
- Send the driver's current location to the system every **30 seconds** while GPS sharing is active.

### Passenger
- Passenger login and dashboard.
- View available bus routes.
- View bus positions on a live map.
- Map positions refresh every 10 seconds.
- View approximate GPS-based estimated arrival time and remaining distance.

## Technology Stack
- Laravel 12
- PHP 8.2
- SQLite
- JavaScript
- Blade templates
- Leaflet maps
- OpenStreetMap

## Demo Login Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@trackmybus.test | Admin@123 |
| Driver | driver@trackmybus.test | Driver@123 |
| Passenger | passenger@trackmybus.test | Passenger@123 |

These are demonstration credentials. Change them before any real deployment.

## Demo Bus and Route
- Bus ID: BUS001
- Registration: KA01AB1234
- Type: Electric
- Capacity: 50
- Route: Majestic to Electronic City
- Distance: 20 km
- Estimated duration: 60 minutes

## GPS and ETA Notes
- Driver GPS sharing requires browser location permission and the driver page to remain open.
- GPS updates are sent every 30 seconds while sharing is active.
- The passenger map refreshes location data every 10 seconds.
- ETA is an approximation based on GPS position, straight-line distance and an assumed speed of 25 km/h.
- ETA is not traffic-aware and does not use real road-routing calculations.
- The displayed route line is an approximate connection between the route endpoints.

## Running the Project

1. Install project dependencies:

   `composer install`

2. Install frontend dependencies:

   `npm install`

3. Configure the `.env` file and SQLite database.

4. Run migrations:

   `php artisan migrate`

5. Start the Laravel server:

   `php artisan serve`

6. Open:

   `http://127.0.0.1:8000`

## Project Structure

- `app/Models` – Application models.
- `app/Http/Controllers` – Application controllers.
- `database/migrations` – Database migrations.
- `resources/views` – Blade dashboard pages.
- `routes/web.php` – Web routes.
- `routes/api.php` – GPS API routes.

## Future Improvements
- Real road-based routing.
- Traffic-aware ETA calculations.
- Stronger API authentication and authorization.
- Deployment to a public hosting platform.
- More advanced driver and passenger features.

## Project Status
Week 4 final implementation and demonstration checks: driver GPS sharing, passenger live map, approximate ETA, and Admin, Driver and Passenger dashboards.
