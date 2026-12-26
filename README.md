# 🧑‍💻👨‍💻👩‍💻 DevWebCamp

A full-stack event management platform built with PHP and MySQL using the MVC architecture.

DevWebCamp simulates a complete platform for managing a web development conference, including user authentication, event registration, conference and workshop selection, ticket generation, payments, and an administrative dashboard.

The project was built as a practical application of PHP, MVC, SQL, JavaScript, and modern frontend tooling.

## 📌 Features

* User registration and authentication
* Login and session management
* Different user roles and administrative access
* Event and conference management
* Workshop registration
* Conference schedule and speaker information
* Event registration with different packages
* Ticket generation
* Gift selection for attendees
* PayPal SDK payment integration (sandbox/test mode)
* Administrative dashboard
* User and registration management
* Dynamic event information
* Interactive maps using Leaflet
* Data visualization with Chart.js
* JavaScript interactions and notifications
* Responsive interface
* Asset optimization and compilation with Gulp and Sass

## 🏗️ Architecture

The application follows the **Model-View-Controller (MVC)** architecture.

The main structure is organized into:

* `controllers/` — Application controllers and request handling
* `models/` — Database models and application data
* `views/` — User interface and page templates
* `classes/` — Reusable application classes
* `includes/` — Shared application functionality
* `public/` — Public entry point and compiled assets
* `Router.php` — Application routing
* `vendor/` — Composer dependencies

The custom router handles GET and POST routes and renders the appropriate views and layouts depending on the requested URL.

## 🤖 Technologies

### 🧑‍🍳 Backend

* PHP 8
* MySQL
* MVC Architecture
* Composer
* PHPMailer
* PHP dotenv
* Intervention Image

### 🎨 Frontend

* JavaScript
* HTML5
* CSS3
* Sass
* BEM methodology
* Gulp
* SweetAlert2
* Swiper
* Leaflet
* Chart.js

### 💸 Payments

* PayPal SDK

## 🚣 Application Flow

Users can create an account and authenticate themselves before accessing the registration process.

Depending on the selected registration package, users can:

1. Complete their event registration.
2. Select conferences and workshops.
3. Choose an available gift.
4. Complete the corresponding payment process when required.
5. Obtain a generated event ticket.

The application also contains an administrative area for managing the platform's information and registrations.

## 🙋 Demo Accounts

Demo accounts must exist only in local or disposable test databases. This repository does not publish passwords or provide production administrator credentials.

When creating test data, use unique credentials, confirm the application does not expose them publicly, and do not reuse them outside the test environment. The repository should never contain a known administrator password.

## 💳 Payment Status

The PayPal integration is configured for **sandbox/testing** and must not be presented as live payment processing. It is not a production-ready payment flow: the PayPal button and capture are handled in the browser, and the server currently stores the returned package and payment identifiers without server-side PayPal verification.

Before enabling real charges, use PayPal live credentials, implement server-side order creation and verification/capture, remove test redirects and test accounts, and comply with the applicable payment and security requirements.

## 🧐 Live Demo

No public deployment URL is published in this repository. If a deployed instance exists, it must be listed only after confirming that demo credentials, test payment accounts, and production configuration are kept separate.

## ✅ Local Installation

### Requirements

* PHP 8+
* MySQL
* Composer
* Node.js
* npm

### 1. Clone the repository

```bash
git clone https://github.com/MichaelAcostaDev/DevWebCamp.git
cd DevWebCamp
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install JavaScript dependencies

```bash
npm install
```

### 4. Configure environment variables

Create the appropriate environment configuration for your local database and application credentials.

The project uses `phpdotenv` to load environment variables.

### 5. Build frontend assets

For development:

```bash
npm run dev
```

Gulp is used to process Sass, JavaScript, images, and other frontend assets.

### 6. Configure the database

Create the MySQL database and configure the application's database credentials according to your local environment.

## 🏛️ Project Structure

```text
DevWebCamp/
├── classes/
├── controllers/
├── includes/
├── models/
├── public/
├── src/
├── vendor/
├── views/
├── Router.php
├── composer.json
├── composer.lock
├── gulpfile.js
├── package.json
└── package-lock.json
```

## 🌐 What I Practiced

This project allowed me to work with several concepts involved in building a complete web application:

* MVC architecture
* Object-oriented PHP
* Routing
* Authentication and sessions
* Database-driven applications
* CRUD operations
* Form processing
* Payment integration
* External JavaScript libraries
* Administrative dashboards
* Frontend asset compilation
* Sass and BEM
* Responsive web development
* Deployment

## 📚 Course Attribution and Ownership

This project is based on a practical PHP course by [Juan Pablo De la Torre Valdez / Código con Juan](https://codigoconjuan.com/). The original course material and instructor-authored implementation provided the initial learning basis for the project.

Michael Acosta adapted, implemented, documented, and customized this repository, including the project structure and MVC integration, authentication and registration flows, administrative features, database-driven views, frontend assets, and deployment setup. This attribution does not imply that every part of the code is an original independent implementation.

## 🧑‍💻 Author

**Michael Acosta**

⭐ If you find it interesting, consider giving the repository a star, follow me on LinkedIn and give me feedback!

* GitHub: https://github.com/MichaelAcostaDev
* LinkedIn: https://www.linkedin.com/in/michael-acosta-dev/
