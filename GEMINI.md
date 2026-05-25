# Project: Laporan Kegiatan Mahasiswa (Student Activity Report)

This project is a web-based application built with Laravel to manage and track student activities. It allows for the creation, updating, and reporting of various student achievements, competitions, and certifications.

## Project Overview

- **Framework:** Laravel (v13.x)
- **Frontend:** Vite, Tailwind CSS 4
- **Database:** SQLite (default: `database/database.sqlite`)
- **Key Models:**
    - `Kegiatan`: Represents a student activity. Includes fields for activity details, participants, costs, and associated documents (Assignment Letter, Proof of Activity, Report).
- **Architecture:** Standard Laravel MVC with Resource Controllers and Blade templating.

## Core Features

- **Activity Management:** CRUD operations for student activities.
- **Bulk Entry:** Supports adding multiple activities at once by providing a list of names (separated by new lines).
- **Document Management:** Upload and track status of mandatory documents (PDF, JPG, PNG).
- **Dashboard Statistics:** Summary statistics for activities (accessible via the root route).
- **Search and Filtering:** Filter activities by category, level, date range, or keywords.

## Building and Running

### Prerequisites
- PHP ^8.3
- Node.js & NPM
- Composer

### Initial Setup
To set up the project for the first time:
```bash
composer run setup
```
This command installs PHP and JS dependencies, sets up the `.env` file, generates the application key, runs migrations, and builds frontend assets.

### Development
To start the development environment (Server, Queue, Vite):
```bash
composer run dev
```

### Testing
To run the test suite:
```bash
composer run test
```

## Development Conventions

- **Models:** Use Eloquent models for database interactions. The `Kegiatan` model uses an `array` cast for the `anggota` (members) field.
- **Controllers:** Prefer Resource Controllers. `KegiatanController` handles filtering and bulk creation logic.
- **Storage:** Use the `public` disk for file uploads. Files are organized into subdirectories under `kegiatan/`.
- **Views:** Blade templates located in `resources/views`. Layouts are stored in `resources/views/layouts`.
- **Styling:** Use Tailwind CSS 4 classes directly in Blade templates.
- **Testing:** Feature tests are located in `tests/Feature`. Use `RefreshDatabase` for clean test states. Mock Vite in tests to avoid frontend build requirements during PHPUnit runs.
