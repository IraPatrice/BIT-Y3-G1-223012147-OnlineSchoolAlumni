# ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM

# SOFTWARE TEST PLAN

**Student Name:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147  
**Project Title:** Online School Alumni Management System  
**Course Code:** BT80531  
**Course Title:** Web Programming  
**Academic Year:** Year 3

## 1. Introduction

This test plan describes the tests performed to verify that the Online School Alumni Management System works correctly, securely, and reliably.

The testing covers user authentication, alumni management, event management, donations, API communication, security, profile management, reports, and role-based access control.

## 2. Test Cases

| Test ID | Feature | Test Description | Expected Result | Actual Result |
|---|---|---|---|---|
| TC01 | Registration | Register with valid information | Account created successfully | Pass |
| TC02 | Registration | Register with an invalid email | Registration rejected | Pass |
| TC03 | Login | Login with correct credentials | User redirected to dashboard | Pass |
| TC04 | Login | Login with incorrect password | Access denied with an error message | Pass |
| TC05 | Alumni | Register a new alumnus | Alumni record saved | Pass |
| TC06 | Alumni | Submit invalid alumni information | Validation error displayed | Pass |
| TC07 | Alumni | Edit an existing alumnus | Alumni information updated | Pass |
| TC08 | Alumni | Delete an alumnus | Alumni record deleted | Pass |
| TC09 | Alumni Search | Search using an alumnus's name | Matching records displayed | Pass |
| TC10 | Alumni Filters | Filter by graduation year and course | Matching records displayed | Pass |
| TC11 | Events | Create, edit, and delete an event | Event operations completed | Pass |
| TC12 | Donations | Create, edit, and delete a donation | Donation operations completed | Pass |
| TC13 | API | Retrieve and manage alumni using Fetch API | JSON data returned and supported operations completed | Pass |
| TC14 | Security | Submit a request with an invalid CSRF token | Request rejected with HTTP 403 | Pass |
| TC15 | Profile | Update profile and change password | Profile and password updated | Pass |
| TC16 | Reports | Print or save reports as PDF | Report displayed and printable | Pass |
| TC17 | Responsive Design | Open the application on different screen sizes | Pages adjust to different screen sizes | Pass |
| TC18 | Role-Based Access | Test Admin and Alumni permissions for alumni, events, donations, and reports | Admin management options available; restricted options hidden or access denied for Alumni | Pass |
| TC19 | API Security | Attempt POST, PUT, and DELETE requests using an Alumni account | All unauthorized write requests rejected with HTTP 403 | Pass |

## 3. API Security Test Results

The API write-protection tests were performed using an authenticated Alumni account.

| HTTP Method | Expected Status | Actual Status | Result |
|---|---:|---:|---|
| POST | 403 | 403 | Pass |
| PUT | 403 | 403 | Pass |
| DELETE | 403 | 403 | Pass |

The tests confirmed that Alumni users can retrieve alumni records through GET requests but cannot create, update, or delete records through the API. These operations are restricted to administrators.

## 4. Testing Summary

The application was tested using Google Chrome and the local WAMP development environment.

The confirmed tests covered:

- User registration and login.
- Alumni creation, editing, deletion, searching, and filtering.
- Event creation, editing, and deletion.
- Donation creation, editing, and deletion.
- Fetch API communication.
- Invalid input validation.
- CSRF token protection.
- Profile updates and password changes.
- Report generation and printing.
- Responsive design.
- Role-based access control.
- API write protection for POST, PUT, and DELETE requests.

All 19 listed test cases have passed based on the recorded tests.

## 5. Conclusion

The Online School Alumni Management System successfully completed the functional and security tests documented in this test plan.

The application provides an organized way to manage alumni information, school events, donations, user accounts, and reports.

Testing confirmed that the system supports its main functions and applies important security controls, including authentication, authorization, CSRF protection, and API write restrictions.

Further deployment testing, backup and recovery verification, and final project demonstration should be completed before final submission.

**Prepared by:** IRADUKUNDA PATRICE  
**Registration Number:** 223012147