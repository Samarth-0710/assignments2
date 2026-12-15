<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/**
 * Trim submitted input safely without altering characters prematurely.
 */
function clean_input($value) {
    return is_string($value) ? trim($value) : '';
}

/**
 * Escape values for safe HTML rendering.
 */
function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$fullName   = clean_input($_POST['full_name'] ?? '');
$dob        = clean_input($_POST['dob'] ?? '');
$gender     = clean_input($_POST['gender'] ?? '');
$email      = clean_input($_POST['email'] ?? '');
$mobile     = clean_input($_POST['mobile'] ?? '');
$address    = clean_input($_POST['address'] ?? '');
$city       = clean_input($_POST['city'] ?? '');
$state      = clean_input($_POST['state'] ?? '');
$pinCode    = clean_input($_POST['pin_code'] ?? '');
$usn        = clean_input($_POST['usn'] ?? '');
$college    = clean_input($_POST['college'] ?? '');
$department = clean_input($_POST['department'] ?? '');
$semester   = clean_input($_POST['semester'] ?? '');
$reason     = clean_input($_POST['reason'] ?? '');

$eduQualifications = is_array($_POST['edu_qualification'] ?? null) ? $_POST['edu_qualification'] : [];
$eduInstitutions   = is_array($_POST['edu_institution'] ?? null) ? $_POST['edu_institution'] : [];
$eduBoards         = is_array($_POST['edu_board'] ?? null) ? $_POST['edu_board'] : [];
$eduYears          = is_array($_POST['edu_year'] ?? null) ? $_POST['edu_year'] : [];
$eduScores         = is_array($_POST['edu_score'] ?? null) ? $_POST['edu_score'] : [];

$errors = [];

if ($fullName === '') {
    $errors[] = 'Full Name is required.';
}

$computedAgeText = '';
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $dob);
    $today = new DateTimeImmutable('today');
    if (!$dobObj || $dobObj->format('Y-m-d') !== $dob) {
        $errors[] = 'Please enter a valid Date of Birth.';
    } elseif ($dobObj > $today) {
        $errors[] = 'Date of Birth cannot be in the future.';
    } else {
        // Strictly older than 18 years: DOB must be before today minus 18 years (exact month & day).
        $eighteenYearsAgo = $today->modify('-18 years');
        if ($dobObj >= $eighteenYearsAgo) {
            $errors[] = 'Registration is allowed only for applicants above 18 years of age.';
        } else {
            $ageDiff = $dobObj->diff($today);
            $computedAgeText = $ageDiff->y . ' years';
        }
    }
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid Gender.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid Email Address.';
}

if (!preg_match('/^\d{10}$/', $mobile)) {
    $errors[] = 'Mobile Number must contain exactly 10 digits.';
}

if ($address === '') {
    $errors[] = 'Address is required.';
}

if ($city === '') {
    $errors[] = 'City is required.';
}

if ($state === '') {
    $errors[] = 'State is required.';
}

if (!preg_match('/^\d{6}$/', $pinCode)) {
    $errors[] = 'PIN Code must contain exactly 6 digits.';
}

if ($usn === '') {
    $errors[] = 'USN / Registration Number is required.';
}

if ($college === '') {
    $errors[] = 'College Name is required.';
}

if ($department === '') {
    $errors[] = 'Course / Department is required.';
}

if ($semester === '') {
    $errors[] = 'Current Semester is required.';
}

$educationEntries = [];
$entryCount = count($eduQualifications);
$allowedQualifications = ['SSLC', 'PUC', 'Diploma', 'Degree', 'Other'];
$currentYearInt = (int) date('Y');

if ($entryCount === 0) {
    $errors[] = 'At least one Educational Qualification entry is required.';
} else {
    for ($i = 0; $i < $entryCount; $i++) {
        $entryNum = $i + 1;
        $qual  = clean_input($eduQualifications[$i] ?? '');
        $inst  = clean_input($eduInstitutions[$i] ?? '');
        $board = clean_input($eduBoards[$i] ?? '');
        $year  = clean_input($eduYears[$i] ?? '');
        $score = clean_input($eduScores[$i] ?? '');

        if (!in_array($qual, $allowedQualifications, true)) {
            $errors[] = "Education #{$entryNum}: Please select a valid Qualification.";
        }
        if ($inst === '') {
            $errors[] = "Education #{$entryNum}: Institution / College Name is required.";
        }
        if ($board === '') {
            $errors[] = "Education #{$entryNum}: Board / University is required.";
        }
        if (!preg_match('/^\d{4}$/', $year) || (int) $year < 1950 || (int) $year > $currentYearInt) {
            $errors[] = "Education #{$entryNum}: Year of Passing must be between 1950 and {$currentYearInt}.";
        }
        if ($score === '' || !is_numeric($score) || (float) $score < 0 || (float) $score > 100) {
            $errors[] = "Education #{$entryNum}: Percentage / CGPA must be a valid number between 0 and 100.";
        }

        $educationEntries[] = [
            'qualification' => $qual,
            'institution'   => $inst,
            'board'         => $board,
            'year'          => $year,
            'score'         => $score,
        ];
    }
}

if ($reason === '') {
    $errors[] = 'Reason for Applying is required.';
}

$photoDataUri = '';
$photoName = 'Not uploaded';

if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['profile_photo'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'There was an error uploading the profile photograph.';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Profile photograph must not exceed 2 MB.';
    } else {
        $imageInfo = @getimagesize($file['tmp_name']);
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if ($imageInfo === false || !in_array($imageInfo['mime'], $allowedMimeTypes, true)) {
            $errors[] = 'Profile photograph must be a valid JPG, PNG, or WEBP image.';
        } else {
            $rawData = file_get_contents($file['tmp_name']);
            if ($rawData !== false) {
                $photoDataUri = 'data:' . $imageInfo['mime'] . ';base64,' . base64_encode($rawData);
                $photoName = basename($file['name']);
            }
        }
    }
}

$submittedAt = date('d M Y, h:i A');
$currentYear = date('Y');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Registration Confirmation — Web Technology Lab Assignment 2">
  <title><?php echo empty($errors) ? 'Registration Confirmation' : 'Validation Errors'; ?> | Student Registration Form</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container header-content">
      <div>
        <h1>Student Registration Form</h1>
        <p class="header-subtitle">Web Technology Lab — Assignment 2 (Application Confirmation)</p>
      </div>
      <nav class="header-nav" aria-label="Primary navigation">
        <a href="index.php">Registration Form</a>
      </nav>
    </div>
  </header>

  <main class="container main-content">
    <div class="card">
      <?php if (!empty($errors)): ?>
        <div class="status-banner status-error">
          <h2>Submission Could Not Be Processed</h2>
          <p>Please correct the following validation errors and submit the form again:</p>
        </div>

        <ul class="server-error-list">
          <?php foreach ($errors as $error): ?>
            <li><?php echo esc($error); ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="form-actions">
          <a href="index.php" class="btn btn-primary">Back to Form</a>
        </div>
      <?php else: ?>
        <div class="status-banner status-success">
          <h2>Registration Successful</h2>
          <p>Your application details have been validated and formatted below for confirmation. (Submitted on <?php echo esc($submittedAt); ?> — displayed for confirmation only and not stored in a database.)</p>
        </div>

        <?php if ($photoDataUri !== ''): ?>
          <div class="photo-preview-box">
            <img src="<?php echo esc($photoDataUri); ?>" alt="Uploaded profile photograph of <?php echo esc($fullName); ?>" class="uploaded-photo">
            <div>
              <strong>Uploaded Photograph</strong>
              <p><?php echo esc($photoName); ?></p>
            </div>
          </div>
        <?php endif; ?>

        <section class="confirmation-section">
          <div class="section-header">
            <h3>1. Personal Details</h3>
          </div>
          <div class="table-wrap">
            <table class="summary-table">
              <tbody>
                <tr><th>Full Name</th><td><?php echo esc($fullName); ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo esc($dob); ?> (Age: <?php echo esc($computedAgeText); ?>)</td></tr>
                <tr><th>Gender</th><td><?php echo esc($gender); ?></td></tr>
                <tr><th>Email Address</th><td><?php echo esc($email); ?></td></tr>
                <tr><th>Mobile Number</th><td><?php echo esc($mobile); ?></td></tr>
                <tr><th>Address</th><td><?php echo nl2br(esc($address)); ?></td></tr>
                <tr><th>City</th><td><?php echo esc($city); ?></td></tr>
                <tr><th>State</th><td><?php echo esc($state); ?></td></tr>
                <tr><th>PIN Code</th><td><?php echo esc($pinCode); ?></td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="confirmation-section">
          <div class="section-header">
            <h3>2. Academic Details</h3>
          </div>
          <div class="table-wrap">
            <table class="summary-table">
              <tbody>
                <tr><th>USN / Registration Number</th><td><?php echo esc($usn); ?></td></tr>
                <tr><th>College Name</th><td><?php echo esc($college); ?></td></tr>
                <tr><th>Course / Department</th><td><?php echo esc($department); ?></td></tr>
                <tr><th>Current Semester</th><td><?php echo esc($semester); ?></td></tr>
              </tbody>
            </table>
          </div>

          <h4 class="confirmation-subheading">Educational Qualifications</h4>
          <div class="table-wrap">
            <table class="summary-table education-summary-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Qualification</th>
                  <th>Institution / College Name</th>
                  <th>Board / University</th>
                  <th>Year of Passing</th>
                  <th>Percentage / CGPA</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($educationEntries as $idx => $edu): ?>
                  <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td><?php echo esc($edu['qualification']); ?></td>
                    <td><?php echo esc($edu['institution']); ?></td>
                    <td><?php echo esc($edu['board']); ?></td>
                    <td><?php echo esc($edu['year']); ?></td>
                    <td><?php echo esc($edu['score']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

        <section class="confirmation-section">
          <div class="section-header">
            <h3>3. Additional Information</h3>
          </div>
          <div class="table-wrap">
            <table class="summary-table">
              <tbody>
                <tr><th>Reason for Applying</th><td><?php echo nl2br(esc($reason)); ?></td></tr>
                <tr><th>Profile Photograph</th><td><?php echo esc($photoName); ?></td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <div class="form-actions confirmation-actions">
          <button type="button" id="printBtn" class="btn btn-primary">Print Confirmation</button>
          <a href="index.php" class="btn btn-secondary">Back to Form</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container footer-content">
      <span>&copy; <span id="currentYear"><?php echo $currentYear; ?></span> Student Registration Form</span>
      <span>Web Technology Lab — Assignment 2</span>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
