# Online School Alumni Management System

## 1. Project Information

**Student Name:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147  
**Project Title:** Online School Alumni Management System  
**Course:** Business Information Technology  
**Year:** Year 3

## 2. Project Description

The Online School Alumni Management System is a web-based application developed to help an educational institution manage its alumni information, events, and donations.

The system provides a central platform where authorized users can register, log in, manage alumni records, organize events, record donations, and view reports.

The application was developed using HTML5, CSS3, JavaScript, PHP, and MySQL.

## 3. Main Features

### User Management
- User registration.
- Secure login and logout.
- Password hashing and verification.
- Profile information updates.
- Secure password changes.
- Session-based authentication.
- Role-based access control for Admin and Alumni users.

### Alumni Management
- Add new alumni.
- View all alumni records.
- Edit alumni information.
- Delete alumni records.
- Search alumni by name.
- Filter alumni by graduation year and course.
- Restrict alumni record management to administrators.

### Event Management
- Create new events.
- View available events.
- Edit event information.
- Delete events.
- Allow Alumni users to view events while restricting management operations to administrators.

### Donation Management
- Record new donations.
- View donation records.
- Edit existing donations.
- Delete donations.
- Associate donations with alumni and events.
- Allow general donations without an associated event.
- Allow Alumni users to view and add donations.
- Restrict donation editing and deletion to administrators.

### Dashboard and Reports
- View dashboard statistics.
- View alumni, events, and donation information.
- Generate reports.
- Print reports or save them as PDF.
- Restrict reports access to administrators.

### Asynchronous Functionality
- Fetch API integration for alumni management.
- Add alumni records without refreshing the page.
- Delete alumni records without refreshing the page.
- Search and filter alumni records.
- Exchange data using JSON.

## 4. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side interaction and validation |
| Fetch API | Asynchronous communication |
| PHP | Server-side programming |
| MySQL | Database management |
| PDO | Database connection and prepared statements |
| WAMP Server | Local development environment |
| Visual Studio Code | Code editor |
| Google Chrome | Application testing |

## 5. Project Structure

```text
online-school-alumni/
│
├── app/
│   ├── controllers/
│   │   ├── AlumniController.php
│   │   ├── AuthController.php
│   │   ├── DonationController.php
│   │   ├── EventController.php
│   │   └── ProfileController.php
│   │
│   ├── helpers/
│   │   ├── auth.php
│   │   ├── csrf.php
│   │   └── functions.php
│   │
│   └── models/
│       ├── Alumni.php
│       ├── Donation.php
│       ├── Event.php
│       └── User.php
│
├── config/
│   └── db.php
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
│   ├── images/
│   └── js/
│       └── alumni-api.js
│
├── views/
│   ├── alumni.php
│   ├── dashboard.php
│   ├── donations.php
│   ├── edit-alumni.php
│   ├── edit-donation.php
│   ├── edit-event.php
│   ├── events.php
│   ├── login.php
│   ├── profile.php
│   ├── register.php
│   └── reports.php
│
├── index.php
├── logout.php
├── README.md
└── TEST_PLAN.md
```

## 6. Database Design

The system uses a MySQL database named `alumni_management`.

It contains four main tables:

### Users
Stores user account information, including username, email, password hash, role, and creation date.

### Alumni
Stores alumni information, including full name, graduation year, course, phone number, and email.

### Events
Stores event information, including title, event date, venue, and description.

### Donations
Stores donation information, including alumni ID, event ID, donation amount, and donation date.

**Database relationships:**
- Each alumni record has a unique alumni ID.
- Each event has a unique event ID.
- Each donation belongs to an alumni record.
- A donation may be associated with an event or recorded as a general donation.
- Primary keys and foreign keys maintain relationships between the tables.

The database schema is provided in `database/schema.sql`, while sample records are provided in `database/seed.sql`.

## 7. Installation and Setup

Follow these steps to run the application locally.

1. Install and open WAMP Server.
2. Start Apache and MySQL services.
3. Copy the `online-school-alumni` project folder into the WAMP `www` directory.
4. Open phpMyAdmin.
5. Create a database named `alumni_management`.
6. Import `database/schema.sql`.
7. Import `database/seed.sql`.
8. Open `config/db.php` and confirm that the database connection settings match your local MySQL configuration.
9. Save the configuration file.
10. Open the application in your browser.

**Application URL:**

```text
http://localhost/online-school-alumni/
```

**Database configuration example:**

```php
$host = "127.0.0.1";
$port = "3307";
$dbname = "alumni_management";
$username = "root";
$password = "";
```

Use the port and credentials configured on your own WAMP installation. For production deployment, use a dedicated database account and a secure password.

## 8. Application Pages

| Page | Description |
|---|---|
| Register | Creates a user account |
| Login | Authenticates users |
| Dashboard | Displays system statistics |
| Alumni | Displays and manages alumni records |
| Events | Displays and manages events |
| Donations | Displays and manages donations |
| Reports | Displays and prints reports (Admin only) |
| Profile | Updates account information and password |
| Logout | Ends the user session |

## 9. User Roles and Permissions

The application supports two user roles:

**Administrator**
- Manage alumni records.
- Create, edit, and delete events.
- View, add, edit, and delete donations.
- Access reports.
- View dashboard statistics.

**Alumni**
- View dashboard information.
- View alumni records.
- View events.
- View and add donations.
- Update their own profile and password.
- Cannot access administrator-only management operations or reports.

## 10. API Documentation

The system includes a JSON API endpoint for alumni management.

**Endpoint:**

```text
http://localhost/online-school-alumni/public/api/alumni.php
```

Supported HTTP methods:

| Method | Purpose |
|---|---|
| GET | Retrieve alumni records |
| POST | Create an alumni record |
| PUT | Update an alumni record |
| DELETE | Delete an alumni record |

The API uses JSON responses and integrates with JavaScript Fetch API.

Write operations require a valid CSRF token and administrator authorization.

## 11. Security Features

The application includes the following security measures:

- Passwords are protected using PHP `password_hash()`.
- Password verification uses `password_verify()`.
- PDO prepared statements help prevent SQL injection.
- User sessions protect authenticated pages.
- Session cookies use HttpOnly and SameSite settings.
- Strict session mode is enabled.
- CSRF tokens protect form submissions and API write operations.
- `htmlspecialchars()` is used through the `e()` helper to escape output and help prevent XSS.
- Server-side validation checks submitted information.
- Role-based authorization restricts administrator operations.
- Password changes require verification of the current password.
- Technical database errors are logged instead of being displayed to users.

## 12. Testing

The application was tested using Google Chrome and the local WAMP environment.

Testing included:

- Database connection.
- User registration and login.
- Invalid email registration.
- Incorrect password login.
- Alumni creation, editing, deletion, searching, and filtering.
- Invalid alumni information.
- Event creation, editing, and deletion.
- Donation creation, editing, and deletion.
- Profile updates and password changes.
- JSON API responses.
- Fetch API operations without page refresh.
- Invalid CSRF token rejection.
- Admin and Alumni role permissions.
- Reports printing and saving as PDF.
- Responsive display on different screen sizes.

A separate `TEST_PLAN.md` file contains the system test cases and their results. Tests that have not been performed are identified accordingly.

## 13. Project Limitations

- The application is currently designed for local development using WAMP.
- It requires an active MySQL database connection.
- The alumni Fetch API functionality is implemented for the local application.
- Online deployment and external hosting are not included in the current implementation.
- The system does not currently include online donation payment processing.

## 14. Future Improvements

Possible improvements include:

- Email notifications for alumni and events.
- Online donation payment integration.
- Advanced reporting and data export.
- Improved administrator account management.
- Online hosting and deployment.
- Automated database backup and recovery.

## 15. Conclusion

The Online School Alumni Management System provides a centralized way to manage alumni information, events, and donations. It demonstrates the practical application of HTML, CSS, JavaScript, PHP, MySQL, database relationships, CRUD operations, Fetch API, and web security techniques.

The project also provides an opportunity to apply the knowledge and skills acquired during the Business Information Technology programme.

---

**Developed by:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147  
**Project:** Online School Alumni Management System