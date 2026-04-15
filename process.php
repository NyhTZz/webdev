<?php
// ══════════════════════════════════════════════════════════════════
//  process.php  —  Handles student registration form submission
// ══════════════════════════════════════════════════════════════════

// ── PART 6 ▸ Custom function ────────────────────────────────────
/**
 * formatStudentCard()
 *
 * Accepts a label and a value, returns a styled HTML row that is
 * reused for every field in the summary card below.
 *
 * @param string $label  The field name shown on the left
 * @param string $value  The field value shown on the right
 * @return string        Formatted HTML string
 */
function formatStudentCard(string $label, string $value): string {
    return "
    <tr>
        <th class='text-muted fw-normal' style='width:38%;padding:.55rem .75rem;'>$label</th>
        <td style='padding:.55rem .75rem; font-weight:500;'>$value</td>
    </tr>";
}


// ── PART 3 ▸ Retrieve & sanitize via htmlspecialchars() ─────────
$student_id = htmlspecialchars(trim($_POST['student_id'] ?? ''));
$full_name  = htmlspecialchars(trim($_POST['full_name']  ?? ''));
$email      = htmlspecialchars(trim($_POST['email']      ?? ''));
$age        = htmlspecialchars(trim($_POST['age']        ?? ''));
$course     = htmlspecialchars(trim($_POST['course']     ?? ''));
$gender     = htmlspecialchars(trim($_POST['gender']     ?? ''));
$terms      = isset($_POST['terms']) ? true : false;


// ── PART 4 ▸ Validate inputs ────────────────────────────────────
$errors = [];

if ($student_id === '') {
    $errors[] = 'Student ID is required.';
}

if ($full_name === '') {
    $errors[] = 'Full Name is required.';
}

// Email: empty check + filter_var() format check
if ($email === '') {
    $errors[] = 'Email address is required.';
} elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email address is not valid.';
}

if ($age === '') {
    $errors[] = 'Age is required.';
} elseif (!is_numeric($age) || (int)$age < 1 || (int)$age > 120) {
    $errors[] = 'Age must be a number between 1 and 120.';
}

if ($course === '') {
    $errors[] = 'Please select a course.';
}

if ($gender === '') {
    $errors[] = 'Please select a gender.';
}

if (!$terms) {
    $errors[] = 'You must agree to the Terms and Conditions.';
}


// ── PART 5 ▸ Control structures ─────────────────────────────────

// if / else classify student if < 18 = Minor or else Adult
$age_int    = (int)$age;
$age_status = '';

if ($age_int < 18) {
    $age_status = '🔵 Minor';
} else {
    $age_status = '🟢 Adult';
}

// switch to expand the course abbreviation to its full name
$course_full = '';

switch ($course) {
    case 'BSIT':
        $course_full = 'Bachelor of Science in Information Technology';
        break;
    case 'BSCS':
        $course_full = 'Bachelor of Science in Computer Science';
        break;
    case 'BSIS':
        $course_full = 'Bachelor of Science in Information Systems';
        break;
    default:
        $course_full = 'Unknown Course';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent:      #2563eb;
            --accent-dark: #1d4ed8;
            --surface:     #f8fafc;
            --border:      #e2e8f0;
            --text:        #1e293b;
            --muted:       #64748b;
        }
        body {
            background: var(--surface);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .result-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(0,0,0,.07);
            max-width: 620px;
            width: 100%;
            overflow: hidden;
        }
        /* success header */
        .card-header-success {
            background: var(--accent);
            padding: 1.75rem 2rem;
            color: #fff;
        }
        .card-header-success h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 .2rem;
        }
        .card-header-success p { margin: 0; opacity: .82; font-size: .9rem; }

        /* error header */
        .card-header-error {
            background: #dc2626;
            padding: 1.75rem 2rem;
            color: #fff;
        }
        .card-header-error h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 .2rem;
        }
        .card-header-error p { margin: 0; opacity: .82; font-size: .9rem; }

        .card-body-inner { padding: 2rem; }
        .section-label {
            font-family: 'Syne', sans-serif;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            padding-bottom: .35rem;
            margin: 1.5rem 0 .85rem;
        }
        .section-label:first-child { margin-top: 0; }
        table { font-size: .9rem; }
        .badge-minor  { background: #dbeafe; color: #1d4ed8; }
        .badge-adult  { background: #dcfce7; color: #166534; }
        .btn-back {
            background: var(--accent);
            border: none;
            border-radius: .5rem;
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            padding: .65rem 1.75rem;
            text-decoration: none;
            display: inline-block;
            transition: background .2s;
        }
        .btn-back:hover { background: var(--accent-dark); color: #fff; }
    </style>
</head>
<body>


<div class="result-card">
<?php if (!empty($errors)): ?>
    <!-- Error-->
    <div class="card-header-error">
        <h1>⚠ Submission Failed</h1>
        <p>Please fix the errors below and try again.</p>
    </div>
    <div class="card-body-inner">
        <ul class="mb-4">
            <?php foreach ($errors as $err): ?>
                <li class="text-danger mb-1"><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="index.php" class="btn-back">← Back to Form</a>
    </div>

<?php else: ?>
    <!-- Success-->
    <div class="card-header-success">
        <h1>✓ Registration Successful</h1>
        <p>Your information has been received. Below is your summary.</p>
    </div>

    <div class="card-body-inner">

        <!--formatStudentCard()s called for every row -->

        <!--Identification -->
        <div class="section-label">A — Identification</div>
        <table class="table table-borderless mb-0">
            <?= formatStudentCard('Student ID', $student_id) ?>
            <?= formatStudentCard('Full Name',  $full_name) ?>
        </table>

        <!--Contact & Personal Info -->
        <div class="section-label">B — Contact &amp; Personal Info</div>
        <table class="table table-borderless mb-0">
            <?= formatStudentCard('Email', $email) ?>
            <?php
                // if/else for Minor or Adult badge
                $badge_class  = ($age_int < 18) ? 'badge-minor' : 'badge-adult';
                $age_display  = "$age &nbsp;<span class='badge rounded-pill $badge_class'>" . htmlspecialchars($age_status) . "</span>";
                echo formatStudentCard('Age', $age_display);
            ?>
            <?= formatStudentCard('Gender', $gender) ?>
        </table>

        <!--Academic Info -->
        <div class="section-label">C — Academic Info</div>
        <table class="table table-borderless mb-0">
            <?php
                //switches fuull course name
                echo formatStudentCard('Course Code', $course);
                echo formatStudentCard('Full Course',  $course_full);
            ?>
        </table>

        <!-- Agreement -->
        <div class="section-label">D — Agreement</div>
        <table class="table table-borderless mb-4">
            <?= formatStudentCard('Terms Agreed', $terms ? '✅ Yes' : '❌ No') ?>
        </table>

        <a href="index.php" class="btn-back">← Back to Form</a>
    </div>

<?php endif; ?>

</div>

</body>
</html>