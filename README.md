# ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM

## 1. Project Information

**Student Name:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147  
**Course Code:** BT80531  
**Course Title:** Web Programming  
**Academic Level:** Year 3  
**Project Title:** Online School Alumni Management System

## 2. Project Description

The Online School Alumni Management System is a web-based application developed to help schools manage alumni information, school events, donations, and reports.

The system provides an organized platform where administrators can manage alumni records and school activities, while alumni users can access relevant information and manage their own profiles.

The application is developed using PHP, MySQL, HTML, CSS, and JavaScript.

## 3. Project Objectives

The main objectives are:

- To manage alumni information electronically.
- To allow administrators to register, update, search, and delete alumni records.
- To manage school events and donations.
- To provide secure user authentication and authorization.
- To generate reports for administrative purposes.
- To provide an API for retrieving and managing alumni information.

## 4. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side functionality |
| PHP | Server-side programming |
| MySQL | Database management |
| PDO | Database connectivity |
| Fetch API | Asynchronous communication |
| WAMP Server | Local development environment |
| Visual Studio Code | Code editor |
| Google Chrome | Application testing |

## 5. Main System Features

### User Authentication
- User registration.
- Secure login and logout.
- Password hashing.
- Session management.
- Role-based access control.

### Alumni Management
- Register new alumni.
- View alumni records.
- Edit alumni information.
- Delete alumni records.
- Search alumni.
- Filter alumni by graduation year and course.

### Event Management
- Create events.
- View events.
- Update event information.
- Delete events.

### Donation Management
- Record donations.
- View donation records.
- Update donations.
- Delete donations.

### Dashboard
- Display system statistics.
- Provide navigation to system features.
- Display relevant management information.

### Profile Management
- Update personal information.
- Change account password.

### Reports
- Generate system reports.
- Print reports.
- Save reports as PDF through the browser.

### API Integration
The system provides a JSON-based alumni API.

Supported HTTP methods:

| Method | Function |
|---|---|
| GET | Retrieve alumni records |
| POST | Create an alumni record |
| PUT | Update an alumni record |
| DELETE | Delete an alumni record |

The Fetch API allows supported operations to be performed without refreshing the page.

## 6. User Roles and Permissions

The system has two user roles:

**Administrator**
- Access the dashboard.
- View and manage alumni records.
- Manage events.
- Manage donations.
- Access reports.
- Manage personal profile.

**Alumni**
- Access the dashboard.
- View alumni records.
- View events.
- View donations.
- Add donations.
- Update personal profile and password.
- Cannot access administrator-only management operations.

## 7. Security Features

The system implements the following security measures:

- Password hashing using PHP password hashing functions.
- PDO prepared statements to help prevent SQL injection.
- Server-side input validation.
- Output escaping using `htmlspecialchars()`.
- CSRF token protection.
- Session-based authentication.
- Session ID regeneration after successful login.
- Secure session cookie settings.
- Role-based authorization.
- API write protection for unauthorized users.
- Database error logging without exposing technical details to users.
- Local database credentials excluded from GitHub.

## 8. Project Folder Structure

```text
online-school-alumni/
│
├── app/
│   ├── controllers/
│   ├── helpers/
│   └── models/
│
├── config/
│   ├── db.php
│   └── db.example.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── api/
│   │   └── alumni.php
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── screenshots/
│
├── views/
│
├── index.php
├── logout.php
├── .gitignore
├── README.md
└── TEST_PLAN.md
```

## 9. Installation and Setup

### Requirements

- WAMP Server.
- PHP.
- MySQL.
- Visual Studio Code or another code editor.
- Google Chrome or another modern browser.

### Step 1: Install WAMP Server

Install and start WAMP Server.

Ensure Apache and MySQL services are running.

### Step 2: Copy the Project

Copy the project folder into:

```text
C:\wamp64\www\
```

The project location should be:

```text
C:\wamp64\www\online-school-alumni
```

### Step 3: Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create a database named:

```text
alumni_management
```

Import the following files in order:

1. `database/schema.sql`
2. `database/seed.sql`

### Step 4: Configure Database Connection

Inside the `config` folder, copy:

```text
db.example.php
```

Rename the copied file to:

```text
db.php
```

Open `db.php` and configure your local database connection:

```php
$host = "127.0.0.1";
$port = "3307";
$dbname = "alumni_management";
$username = "root";
$password = "";
```

Adjust the port and credentials to match your MySQL configuration.

**Important:** The actual `config/db.php` file contains local database credentials and is excluded from GitHub using `.gitignore`. Do not upload this file.

### Step 5: Open the Application

Open your browser and visit:

```text
http://localhost/online-school-alumni/
```

The login page can also be accessed through:

```text
http://localhost/online-school-alumni/views/login.php
```

Register an account or log in using an existing account.

## 10. Database Design

The application uses MySQL with four main tables:

| Table | Description |
|---|---|
| users | Stores user accounts and roles |
| alumni | Stores alumni information |
| events | Stores school event information |
| donations | Stores donation records |

Primary keys and foreign keys are used to maintain relationships between the database tables.

## 11. Testing

The application was tested using Google Chrome and WAMP Server.

Testing covered:

- User registration and authentication.
- Alumni management.
- Alumni searching and filtering.
- Event management.
- Donation management.
- Fetch API operations.
- Input validation.
- CSRF protection.
- Profile and password management.
- Report generation.
- Responsive design.
- Role-based access control.
- API security.

The API security tests confirmed that POST, PUT, and DELETE requests made by an Alumni account are rejected with HTTP 403.

The complete test results are documented in:

```text
TEST_PLAN.md
```

## 12. Screenshots and Evidence

The `screenshots` folder contains evidence of the application's main features and security testing.

The evidence includes:

1. Login page.
2. Administrator dashboard.
3. Alumni management.
4. Events management.
5. Donations management.
6. Reports.
7. Alumni restricted access.
8. Fetch API operation.
9. API security response (HTTP 403).

## 13. Limitations

- The application is currently configured for local development using WAMP Server.
- Online deployment has not yet been implemented.
- Payment processing is not integrated.
- Email notification functionality is not implemented.

## 14. Future Improvements

Future improvements may include:

- Online hosting and deployment.
- Email notifications.
- Online donation payment integration.
- Advanced reporting and analytics.
- Additional user management functionality.
- Automated software testing.

## 15. Conclusion

The Online School Alumni Management System provides a centralized platform for managing alumni records, events, donations, and reports.

The project demonstrates the practical application of web programming concepts using PHP, MySQL, HTML, CSS, and JavaScript.

It also demonstrates important software development and security practices, including authentication, authorization, input validation, database protection, and API security.

---

**Prepared by:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147  
**Course:** BT80531 – Web Programming