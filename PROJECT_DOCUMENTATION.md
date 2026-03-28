# Su25 Real Estate Application Documentation

Documentation for the Su25 Real Estate management system.

## 1. Project Overview

Su25 Real Estate is a robust platform built for managing property listings, agents, customers, and financial transactions. It provides a seamless interface for both visitors (frontend) and administrators (backend).

## 2. Technical Stack

- **Framework:** Laravel 12.0
- **PHP Version:** 8.2+
- **Database:** MySQL
- **Frontend Tooling:** Vite
- **Authentication:** Laravel Passport (API), Session-based (Web)
- **Templating:** Blade

## 3. Core Modules

### Frontend (Public Site)

- **Home:** Featured properties and search capabilities.
- **About:** Information about the real estate platform.
- **Property Listing:** Browsing properties with filters.
- **Property Detail:** Comprehensive view of a specific property.
- **Agents:** List of available real estate agents.
- **Blog:** News and updates.
- **Contact:** Inquiry form.

### Backend (Admin Panel)

- **Dashboard:** Overview of system statistics.
- **Property Management:** CRUD operations for property listings (Create, Read, Update, Delete, Image Upload).
- **Agent Management:** Managing real estate agents.
- **Customer Management:** Managing registered customers.
- **Order Management:** Tracking property-related orders.
- **Transaction Management:** Financial record keeping.

## 4. Key Directory Structure

su25_real_estate_app/
├── app/
│ ├── Http/Controllers/
│ │ ├── backend/ # Admin logic
│ │ └── frontend/ # Public logic
│ └── Models/ # Database entities (User, Property)
├── database/
│ ├── migrations/ # Schema definitions
│ └── seeders/ # Initial data
├── resources/
│ ├── views/
│ │ ├── Backend/ # Admin templates
│ │ └── Frontend/ # Public templates
│ └── css/ # Stylesheets
├── routes/
│ └── web.php # URL routing
└── public/
└── uploads/ # Property images

## 5. Route Summary (Web)

| Purpose         | URL               | Method              |
| --------------- | ----------------- | ------------------- |
| Frontend Home   | `/`               | GET                 |
| Admin Login     | `/login`          | GET/POST            |
| Admin Dashboard | `/dashboard`      | GET                 |
| Property Admin  | `/admin/property` | GET/POST/PUT/DELETE |
| Agent Admin     | `/admin/agents`   | GET                 |

```

```
