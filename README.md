# TrackMyBus – Public Transit Management System

TrackMyBus is a public transportation management system developed as part of a Full Stack Development Internship project.

The project aims to provide separate interfaces for administrators, drivers, and passengers to support public transit management.

## Project Overview

The initial version focuses on project setup, user interface structure, and navigation between the three main sections.

## Main Modules

### 1. Admin Dashboard
- Manage buses
- Manage drivers
- Manage routes
- View system overview

### 2. Driver Panel
- View assigned bus
- View routes
- Access trip information
- View driver profile

### 3. Passenger Portal
- View buses
- Explore bus routes
- Access bus tracking section
- View travel information

## Technology Stack

- **Backend:** PHP, Laravel 12
- **Frontend:** HTML, CSS, Blade Templates
- **Development Environment:** XAMPP, Visual Studio Code
- **Version Control:** Git and GitHub

## Installation and Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/nisha7621/TrackMyBus.git
   ```

2. Navigate to the project directory:

   ```bash
   cd TrackMyBus
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create the environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

7. Open the application in your browser:

   `http://127.0.0.1:8000`

## Current Development Status

**Week 1 – Project Setup and UI Skeleton**

- Laravel project initialized.
- Admin Dashboard UI created.
- Driver Panel UI created.
- Passenger Portal UI created.
- Routes and homepage navigation configured.
- Application tested locally.
- Project uploaded to GitHub.

## Repository

https://github.com/nisha7621/TrackMyBus

## Note

This is the initial UI skeleton. Dynamic features such as live GPS tracking, database-driven bus information, and real-time updates are planned for later development stages.

## Week 2 – Backend API Development

### Bus Route Management API

Implemented REST API endpoints for managing bus routes.

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/bus-routes` | List all bus routes |
| POST | `/api/bus-routes` | Create a bus route |
| GET | `/api/bus-routes/{id}` | View a bus route |
| PUT/PATCH | `/api/bus-routes/{id}` | Update a bus route |
| DELETE | `/api/bus-routes/{id}` | Delete a bus route |

### Database
- Database: SQLite (development)
- Table: `bus_routes`
- Database migrations created using Laravel.

### Testing
Run the feature tests using:

```bash
php artisan test --filter=BusRouteApiTest
```

Two API feature tests passed, covering bus route creation, database persistence, and retrieval.

### API Testing
The endpoints were tested locally using PowerShell HTTP requests. Created bus route data was successfully retrieved from the database.

### Current Status
Week 2 backend API implementation completed locally. Changes are available on the `feat/cynaris-trackmybus-backend` branch.