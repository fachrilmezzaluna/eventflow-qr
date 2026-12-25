# Passync — Real-Time Event Management & QR Check-in System

A full-stack event management and live check-in platform built with **Laravel (PHP OOP & MVC)** and **Node.js (Socket.io)**. Designed to handle event creation, automated PDF ticket generation with unique QR codes, and real-time multi-device check-in synchronization without double-scanning conflicts.

## Key Features
- **Event & Ticket Management (Laravel):** Create events, manage ticket quotas, handle attendee registrations, and export attendance reports.
- **Automated PDF & QR Generation:** Generates downloadable PDF tickets embedded with unique, cryptographically signed QR codes using clean PHP OOP Service Classes.
- **Real-Time Check-in Engine (Node.js):** Processes simultaneous QR code scans from multiple staff devices and prevents duplicate ticket entries in real time.
- **Live Admin Dashboard:** Displays instant attendee counts and check-in logs via WebSocket without refreshing the page.

## Tech Stack
- **Backend Core:** PHP 8.x, Laravel (MVC, Service Pattern, Eloquent ORM)
- **Real-Time Service:** Node.js, Express, Socket.io
- **Database & Broker:** MySQL / PostgreSQL, Redis (Pub/Sub for Laravel ↔ Node.js communication)
- **Frontend:** Blade / Tailwind CSS (or Vue/React via Inertia.js)
- **Tools:** Vite, Composer, NPM, Docker (optional)

## Architecture Overview
1. **Laravel** handles all core business logic, authentication, database transactions, and PDF/QR generation.
2. When a staff member scans a QR code, **Laravel** validates the ticket inside a database transaction (preventing race conditions) and publishes a `ticket.checked_in` event to **Redis**.
3. **Node.js** subscribes to the Redis channel and immediately broadcasts the updated attendance metrics to all connected admin dashboards via **Socket.io**.