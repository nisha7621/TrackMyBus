# TrackMyBus – Public Transit Management System

TrackMyBus is a Laravel-based public transit management system with separate dashboards for Admin, Driver and Passenger users.

## Week 3 – Frontend Integration and System Implementation

### Completed Features

- Responsive Admin Dashboard.
- Admin dashboard showing all buses and bus routes.
- Add and delete bus routes and manage buses.
- Passenger Portal displaying available bus routes.
- Driver Portal displaying bus and route information.
- Role-based login for Admin, Driver and Passenger.
- Driver GPS location sharing.
- Passenger live bus location tracking using Leaflet and OpenStreetMap.
- Automatic bus location refresh on the passenger map.
- Approximate GPS-based ETA estimation.
- Route map showing Majestic to Electronic City.
- Loading messages and error handling.
- Mobile-responsive layouts.

### ETA Implementation

- Uses the driver's GPS location.
- Calculates approximate remaining distance to the destination.
- Estimates arrival time using an assumed average speed of 25 km/h.
- ETA is approximate and is not traffic-aware.

### GPS Tracking

- Driver location is sent periodically while GPS sharing is active.
- Passenger dashboard retrieves bus locations automatically.
- The map displays the latest available bus position.

### User Roles

1. **Admin:** Manages buses and routes and views system information.
2. **Driver:** Views bus information and shares GPS location.
3. **Passenger:** Views available routes, bus locations and estimated arrival time.

### Sample Demo Login Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@trackmybus.test | Admin@123 |
| Driver | driver@trackmybus.test | Driver@123 |
| Passenger | passenger@trackmybus.test | Passenger@123 |

These are development demo accounts. Change the passwords before any public deployment.

### Technology Stack

- Laravel 12
- PHP 8.2
- SQLite Database
- HTML, CSS and JavaScript
- Blade Templates
- Leaflet Maps
- OpenStreetMap

### Testing

- Tested Admin, Driver and Passenger login.
- Verified all three role dashboards.
- Verified bus and route information in the Admin Dashboard.
- Verified GPS location sharing and passenger map updates.
- Verified approximate ETA display.
- Laravel automated tests: 4 passed (7 assertions).

### Current Status

Week 3 core requirements implemented and tested:

- ETA estimate displayed.
- Admin Dashboard displays all buses currently in the database.
- Three user roles working.

### Future Improvements

- Update driver location every 30 seconds.
- Improve ETA accuracy using real road routes and traffic information.
- Add further security and deployment improvements.
