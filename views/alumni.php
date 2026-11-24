
<?php

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/controllers/AlumniController.php';

requireLogin();

$isAdmin = isAdmin();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    requireAdmin();

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {

        $message = 'Invalid security token. Please try again.';

    } else {

        try {

            if (isset($_POST['delete_id'])) {

                if (AlumniController::destroy($_POST['delete_id'])) {
                    $message = 'Alumnus deleted successfully!';
                } else {
                    $message = 'Alumnus could not be deleted.';
                }

            } else {

                if (AlumniController::store($_POST)) {
                    $message = 'Alumnus registered successfully!';
                } else {
                    $message = 'Please enter valid information.';
                }

            }

        } catch (PDOException $e) {

            error_log('Alumni management error: ' . $e->getMessage());

            $message = 'Unable to complete the operation. This alumnus may have donations linked to their record.';
        }
    }
}

$alumniList = AlumniController::index();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Alumni - Alumni Management System</title>

    <meta name="csrf-token"
          content="<?php echo e(generateCsrfToken()); ?>">

    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<div class="page-container">

    <header class="page-header">

        <div>
            <p class="welcome-label">ALUMNI COMMUNITY</p>
            <h1>Alumni Management</h1>
            <p>Manage and maintain your school's alumni records.</p>
        </div>

        <a href="dashboard.php" class="back-link">
            Back to Dashboard
        </a>

    </header>

    <div id="alumniMessage"
         class="success-message"
         <?php echo $message ? '' : 'hidden'; ?>>

        <?php echo e($message); ?>

    </div>

    <!-- ADD ALUMNI FORM: ADMIN ONLY -->

    <?php if ($isAdmin): ?>

        <section class="content-card">

            <h2>Register New Alumnus</h2>

            <form method="POST"
                  class="alumni-form"
                  id="alumniForm">

                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo e(generateCsrfToken()); ?>">

                <div class="form-grid">

                    <div>
                        <label>Full Name</label>

                        <input type="text"
                               name="full_name"
                               placeholder="Enter full name"
                               required>
                    </div>

                    <div>
                        <label>Graduation Year</label>

                        <input type="number"
                               name="graduation_year"
                               min="1901"
                               max="2155"
                               placeholder="Example: 2023"
                               required>
                    </div>

                    <div>
                        <label>Course</label>

                        <input type="text"
                               name="course"
                               placeholder="Enter course"
                               required>
                    </div>

                    <div>
                        <label>Phone Number</label>

                        <input type="text"
                               name="phone"
                               placeholder="Enter phone number">
                    </div>

                    <div class="full-width">
                        <label>Email Address</label>

                        <input type="email"
                               name="email"
                               placeholder="Enter email address"
                               required>
                    </div>

                </div>

                <button type="submit"
                        class="btn-primary"
                        id="registerButton">

                    Register Alumnus

                </button>

            </form>

        </section>

    <?php endif; ?>

    <!-- ALUMNI DIRECTORY -->

    <section class="content-card">

        <div class="directory-heading">

            <div>
                <h2>Alumni Directory</h2>
                <p>View and manage registered alumni members.</p>
            </div>

            <span class="record-count" id="recordCount">
                <?php echo count($alumniList); ?> Alumni
            </span>

        </div>

        <!-- SEARCH AND FILTERS -->

        <div class="filter-bar">

            <input type="search"
                   id="alumniSearch"
                   placeholder="Search by name, email or phone...">

            <select id="yearFilter">
                <option value="">All Graduation Years</option>
            </select>

            <select id="courseFilter">
                <option value="">All Courses</option>
            </select>

        </div>

        <!-- ALUMNI TABLE -->

        <div class="table-wrapper">

            <table id="alumniTable">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Graduation Year</th>
                        <th>Course</th>
                        <th>Phone</th>
                        <th>Email</th>

                        <?php if ($isAdmin): ?>
                            <th>Actions</th>
                        <?php endif; ?>

                    </tr>

                </thead>

                <tbody id="alumniTableBody">

                    <?php foreach ($alumniList as $alumni): ?>

                        <tr
                            data-id="<?php echo e($alumni['alumni_id']); ?>"
                            data-year="<?php echo e($alumni['graduation_year']); ?>"
                            data-course="<?php echo e($alumni['course']); ?>">

                            <td>
                                <?php echo e($alumni['alumni_id']); ?>
                            </td>

                            <td>
                                <strong>
                                    <?php echo e($alumni['full_name']); ?>
                                </strong>
                            </td>

                            <td>
                                <span class="year-badge">
                                    <?php echo e($alumni['graduation_year']); ?>
                                </span>
                            </td>

                            <td><?php echo e($alumni['course']); ?></td>

                            <td><?php echo e($alumni['phone']); ?></td>

                            <td><?php echo e($alumni['email']); ?></td>

                            <?php if ($isAdmin): ?>

                                <td class="action-cell">

                                    <a class="edit-link"
                                       href="edit-alumni.php?id=<?php echo e($alumni['alumni_id']); ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          class="delete-form">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?php echo e(generateCsrfToken()); ?>">

                                        <input type="hidden"
                                               name="delete_id"
                                               value="<?php echo e($alumni['alumni_id']); ?>">

                                        <button type="submit"
                                                class="delete-button">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <p id="noResults"
               class="no-results"
               hidden>

                No alumni records match your search.

            </p>

        </div>

    </section>

    <footer class="dashboard-footer">
        Online School Alumni Management System
    </footer>

</div>

<script src="../public/js/alumni-api.js"></script>

<script>

const canManageAlumni = <?php echo json_encode($isAdmin); ?>;

const searchInput = document.getElementById('alumniSearch');
const yearFilter = document.getElementById('yearFilter');
const courseFilter = document.getElementById('courseFilter');
const tableBody = document.getElementById('alumniTableBody');
const noResults = document.getElementById('noResults');
const recordCount = document.getElementById('recordCount');
const alumniForm = document.getElementById('alumniForm');
const messageBox = document.getElementById('alumniMessage');
const registerButton = document.getElementById('registerButton');

function showMessage(message, isError = false) {

    messageBox.textContent = message;
    messageBox.hidden = false;

    if (isError) {
        messageBox.style.backgroundColor = '#fee2e2';
        messageBox.style.color = '#991b1b';
    } else {
        messageBox.style.backgroundColor = '';
        messageBox.style.color = '';
    }
}

function createCell(value) {

    const cell = document.createElement('td');
    cell.textContent = value ?? '';

    return cell;
}

function renderAlumni(alumniList) {

    tableBody.replaceChildren();

    alumniList.forEach(alumni => {

        const row = document.createElement('tr');

        row.dataset.id = alumni.alumni_id;
        row.dataset.year = alumni.graduation_year;
        row.dataset.course = alumni.course;

        row.appendChild(createCell(alumni.alumni_id));

        const nameCell = document.createElement('td');
        const name = document.createElement('strong');

        name.textContent = alumni.full_name;
        nameCell.appendChild(name);

        row.appendChild(nameCell);

        const yearCell = document.createElement('td');
        const yearBadge = document.createElement('span');

        yearBadge.className = 'year-badge';
        yearBadge.textContent = alumni.graduation_year;

        yearCell.appendChild(yearBadge);
        row.appendChild(yearCell);

        row.appendChild(createCell(alumni.course));
        row.appendChild(createCell(alumni.phone));
        row.appendChild(createCell(alumni.email));

        if (canManageAlumni) {

            const actionCell = document.createElement('td');
            actionCell.className = 'action-cell';

            const editLink = document.createElement('a');

            editLink.className = 'edit-link';
            editLink.href = 'edit-alumni.php?id=' +
                encodeURIComponent(alumni.alumni_id);
            editLink.textContent = 'Edit';

            const deleteForm = document.createElement('form');

            deleteForm.method = 'POST';
            deleteForm.className = 'delete-form';

            const csrfInput = document.createElement('input');

            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            const deleteInput = document.createElement('input');

            deleteInput.type = 'hidden';
            deleteInput.name = 'delete_id';
            deleteInput.value = alumni.alumni_id;

            const deleteButton = document.createElement('button');

            deleteButton.type = 'submit';
            deleteButton.className = 'delete-button';
            deleteButton.textContent = 'Delete';

            deleteForm.appendChild(csrfInput);
            deleteForm.appendChild(deleteInput);
            deleteForm.appendChild(deleteButton);

            actionCell.appendChild(editLink);
            actionCell.appendChild(deleteForm);

            row.appendChild(actionCell);
        }

        tableBody.appendChild(row);
    });

    recordCount.textContent = alumniList.length + ' Alumni';

    updateFilters(alumniList);
    filterAlumni();
}

function updateFilters(alumniList) {

    const selectedYear = yearFilter.value;
    const selectedCourse = courseFilter.value;

    const years = [...new Set(
        alumniList.map(alumni => String(alumni.graduation_year))
    )].sort();

    const courses = [...new Set(
        alumniList.map(alumni => alumni.course)
    )].sort();

    yearFilter.replaceChildren(
        new Option('All Graduation Years', '')
    );

    courseFilter.replaceChildren(
        new Option('All Courses', '')
    );

    years.forEach(year => {
        yearFilter.add(new Option(year, year));
    });

    courses.forEach(course => {
        courseFilter.add(new Option(course, course));
    });

    yearFilter.value = years.includes(selectedYear) ? selectedYear : '';
    courseFilter.value = courses.includes(selectedCourse) ? selectedCourse : '';
}

function filterAlumni() {

    const search = searchInput.value.toLowerCase().trim();
    const selectedYear = yearFilter.value;
    const selectedCourse = courseFilter.value;

    const rows = Array.from(
        tableBody.querySelectorAll('tr')
    );

    let visibleCount = 0;

    rows.forEach(row => {

        const text = row.textContent.toLowerCase();

        const matchesSearch = text.includes(search);

        const matchesYear =
            selectedYear === '' || row.dataset.year === selectedYear;

        const matchesCourse =
            selectedCourse === '' || row.dataset.course === selectedCourse;

        const visible =
            matchesSearch && matchesYear && matchesCourse;

        row.hidden = !visible;

        if (visible) {
            visibleCount++;
        }
    });

    noResults.hidden = visibleCount !== 0;
}

async function loadAlumni() {

    try {

        const alumni = await AlumniAPI.getAll();

        renderAlumni(alumni);

    } catch (error) {

        showMessage(error.message, true);
    }
}

// Register alumni using Fetch API: ADMIN ONLY

if (canManageAlumni && alumniForm) {

    alumniForm.addEventListener('submit', async function(event) {

        event.preventDefault();

        registerButton.disabled = true;
        registerButton.textContent = 'Registering...';

        const formData = new FormData(alumniForm);

        const data = {
            full_name: formData.get('full_name'),
            graduation_year: formData.get('graduation_year'),
            course: formData.get('course'),
            phone: formData.get('phone'),
            email: formData.get('email')
        };

        try {

            const result = await AlumniAPI.create(data);

            alumniForm.reset();

            await loadAlumni();

            showMessage(result.message);

        } catch (error) {

            showMessage(error.message, true);

        } finally {

            registerButton.disabled = false;
            registerButton.textContent = 'Register Alumnus';
        }
    });
}

// Delete alumni using Fetch API: ADMIN ONLY

if (canManageAlumni) {

    tableBody.addEventListener('submit', async function(event) {

        const form = event.target.closest('.delete-form');

        if (!form) {
            return;
        }

        event.preventDefault();

        if (!confirm('Are you sure you want to delete this alumnus?')) {
            return;
        }

        const id = form.querySelector(
            'input[name="delete_id"]'
        ).value;

        const button = form.querySelector('button');

        button.disabled = true;
        button.textContent = 'Deleting...';

        try {

            const result = await AlumniAPI.delete(id);

            await loadAlumni();

            showMessage(result.message);

        } catch (error) {

            showMessage(error.message, true);

            button.disabled = false;
            button.textContent = 'Delete';
        }
    });
}

// Search and filters: AVAILABLE TO ALL USERS

searchInput.addEventListener('input', filterAlumni);
yearFilter.addEventListener('change', filterAlumni);
courseFilter.addEventListener('change', filterAlumni);

// Load records from the PHP API

loadAlumni();

</script>

</body>
</html>
