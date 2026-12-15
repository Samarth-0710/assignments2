<?php
$currentYear = date('Y');
$maxEligibleDob = (new DateTimeImmutable('today'))->modify('-18 years -1 day')->format('Y-m-d');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Student Registration Form — Web Technology Lab Assignment 2">
  <title>Student Registration Form | WT Lab Assignment 2</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container header-content">
      <div>
        <h1>Student Registration Form</h1>
        <p class="header-subtitle">Web Technology Lab — Assignment 2 (Online Application Portal)</p>
      </div>
      <nav class="header-nav" aria-label="Primary navigation">
        <a href="index.php" class="active">Registration Form</a>
      </nav>
    </div>
  </header>

  <main class="container main-content">
    <div class="card">
      <div class="form-intro">
        <h2>Application Form</h2>
        <p>Please fill in your personal, academic, and additional details carefully. Fields marked with <span class="required">*</span> are mandatory.</p>
      </div>

      <form id="registrationForm" action="process.php" method="POST" enctype="multipart/form-data" novalidate>
        <!-- Section 1: Personal Details -->
        <section class="form-section">
          <div class="section-header">
            <h3>1. Personal Details</h3>
          </div>
          <hr class="section-divider">

          <div class="form-grid">
            <div class="form-group">
              <label for="full_name">Full Name <span class="required">*</span></label>
              <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" maxlength="100" required>
              <small class="error-message" id="error_full_name"></small>
            </div>

            <div class="form-group">
              <label for="dob">Date of Birth <span class="required">*</span></label>
              <input type="date" id="dob" name="dob" max="<?php echo $maxEligibleDob; ?>" required>
              <small class="field-hint">Applicant must be strictly above 18 years of age.</small>
              <small class="error-message" id="error_dob"></small>
            </div>

            <div class="form-group">
              <label>Gender <span class="required">*</span></label>
              <div class="radio-group" id="gender_group">
                <label class="radio-label"><input type="radio" name="gender" value="Male" required> Male</label>
                <label class="radio-label"><input type="radio" name="gender" value="Female"> Female</label>
                <label class="radio-label"><input type="radio" name="gender" value="Other"> Other</label>
              </div>
              <small class="error-message" id="error_gender"></small>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="required">*</span></label>
              <input type="email" id="email" name="email" placeholder="example@domain.com" maxlength="120" required>
              <small class="error-message" id="error_email"></small>
            </div>

            <div class="form-group">
              <label for="mobile">Mobile Number <span class="required">*</span></label>
              <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number" maxlength="10" inputmode="numeric" required>
              <small class="error-message" id="error_mobile"></small>
            </div>

            <div class="form-group">
              <label for="pin_code">PIN Code <span class="required">*</span></label>
              <input type="text" id="pin_code" name="pin_code" placeholder="6-digit PIN code" maxlength="6" inputmode="numeric" required>
              <small class="error-message" id="error_pin_code"></small>
            </div>

            <div class="form-group full-width">
              <label for="address">Address <span class="required">*</span></label>
              <textarea id="address" name="address" rows="3" placeholder="House No., Street, Locality" maxlength="250" required></textarea>
              <small class="error-message" id="error_address"></small>
            </div>

            <div class="form-group">
              <label for="city">City <span class="required">*</span></label>
              <input type="text" id="city" name="city" placeholder="Enter your city" maxlength="80" required>
              <small class="error-message" id="error_city"></small>
            </div>

            <div class="form-group">
              <label for="state">State <span class="required">*</span></label>
              <select id="state" name="state" required>
                <option value="">-- Select State --</option>
                <option value="Andhra Pradesh">Andhra Pradesh</option>
                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                <option value="Assam">Assam</option>
                <option value="Bihar">Bihar</option>
                <option value="Chhattisgarh">Chhattisgarh</option>
                <option value="Delhi">Delhi</option>
                <option value="Goa">Goa</option>
                <option value="Gujarat">Gujarat</option>
                <option value="Haryana">Haryana</option>
                <option value="Himachal Pradesh">Himachal Pradesh</option>
                <option value="Jharkhand">Jharkhand</option>
                <option value="Karnataka">Karnataka</option>
                <option value="Kerala">Kerala</option>
                <option value="Madhya Pradesh">Madhya Pradesh</option>
                <option value="Maharashtra">Maharashtra</option>
                <option value="Manipur">Manipur</option>
                <option value="Meghalaya">Meghalaya</option>
                <option value="Mizoram">Mizoram</option>
                <option value="Nagaland">Nagaland</option>
                <option value="Odisha">Odisha</option>
                <option value="Punjab">Punjab</option>
                <option value="Rajasthan">Rajasthan</option>
                <option value="Sikkim">Sikkim</option>
                <option value="Tamil Nadu">Tamil Nadu</option>
                <option value="Telangana">Telangana</option>
                <option value="Tripura">Tripura</option>
                <option value="Uttar Pradesh">Uttar Pradesh</option>
                <option value="Uttarakhand">Uttarakhand</option>
                <option value="West Bengal">West Bengal</option>
                <option value="Other">Other</option>
              </select>
              <small class="error-message" id="error_state"></small>
            </div>
          </div>
        </section>

        <!-- Section 2: Academic Details -->
        <section class="form-section">
          <div class="section-header">
            <h3>2. Academic Details</h3>
          </div>
          <hr class="section-divider">

          <div class="form-grid">
            <div class="form-group">
              <label for="usn">USN / Registration Number <span class="required">*</span></label>
              <input type="text" id="usn" name="usn" placeholder="e.g., 1BI24CS001" maxlength="30" required>
              <small class="error-message" id="error_usn"></small>
            </div>

            <div class="form-group">
              <label for="college">College Name <span class="required">*</span></label>
              <input type="text" id="college" name="college" placeholder="Enter your college name" maxlength="150" required>
              <small class="error-message" id="error_college"></small>
            </div>

            <div class="form-group">
              <label for="department">Course / Department <span class="required">*</span></label>
              <select id="department" name="department" required>
                <option value="">-- Select Course / Department --</option>
                <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                <option value="Information Science and Engineering">Information Science and Engineering</option>
                <option value="Artificial Intelligence and Machine Learning">Artificial Intelligence and Machine Learning</option>
                <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                <option value="Electrical and Electronics Engineering">Electrical and Electronics Engineering</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
                <option value="Civil Engineering">Civil Engineering</option>
                <option value="Other">Other</option>
              </select>
              <small class="error-message" id="error_department"></small>
            </div>

            <div class="form-group">
              <label for="semester">Current Semester <span class="required">*</span></label>
              <select id="semester" name="semester" required>
                <option value="">-- Select Semester --</option>
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
                <option value="3rd Semester">3rd Semester</option>
                <option value="4th Semester">4th Semester</option>
                <option value="5th Semester">5th Semester</option>
                <option value="6th Semester">6th Semester</option>
                <option value="7th Semester">7th Semester</option>
                <option value="8th Semester">8th Semester</option>
              </select>
              <small class="error-message" id="error_semester"></small>
            </div>
          </div>

          <div class="edu-subsection">
            <div class="edu-subsection-header">
              <h4>Educational Qualifications <span class="required">*</span></h4>
              <button type="button" id="addEducationBtn" class="btn btn-outline-primary btn-sm">+ Add Another Education</button>
            </div>

            <div id="educationContainer">
              <div class="education-entry" data-index="0">
                <div class="education-entry-header">
                  <span class="education-entry-title">Education #1</span>
                </div>
                <div class="form-grid">
                  <div class="form-group">
                    <label for="edu_qualification_0">Qualification <span class="required">*</span></label>
                    <select id="edu_qualification_0" name="edu_qualification[]" class="edu-qualification" required>
                      <option value="">-- Select Qualification --</option>
                      <option value="SSLC">SSLC</option>
                      <option value="PUC">PUC</option>
                      <option value="Diploma">Diploma</option>
                      <option value="Degree">Degree</option>
                      <option value="Other">Other</option>
                    </select>
                    <small class="error-message edu-error-qualification"></small>
                  </div>

                  <div class="form-group">
                    <label for="edu_institution_0">Institution / College Name <span class="required">*</span></label>
                    <input type="text" id="edu_institution_0" name="edu_institution[]" class="edu-institution" placeholder="Enter school or college name" maxlength="150" required>
                    <small class="error-message edu-error-institution"></small>
                  </div>

                  <div class="form-group">
                    <label for="edu_board_0">Board / University <span class="required">*</span></label>
                    <input type="text" id="edu_board_0" name="edu_board[]" class="edu-board" placeholder="e.g., CBSE, KSEAB, VTU" maxlength="120" required>
                    <small class="error-message edu-error-board"></small>
                  </div>

                  <div class="form-group">
                    <label for="edu_year_0">Year of Passing <span class="required">*</span></label>
                    <input type="number" id="edu_year_0" name="edu_year[]" class="edu-year" min="1950" max="<?php echo $currentYear; ?>" placeholder="e.g., 2024" required>
                    <small class="error-message edu-error-year"></small>
                  </div>

                  <div class="form-group">
                    <label for="edu_score_0">Percentage / CGPA <span class="required">*</span></label>
                    <input type="number" id="edu_score_0" name="edu_score[]" class="edu-score" step="0.01" min="0" max="100" placeholder="e.g., 89.5 or 9.04" required>
                    <small class="field-hint">Enter Percentage (0–100) or CGPA (0–10).</small>
                    <small class="error-message edu-error-score"></small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Section 3: Additional Information -->
        <section class="form-section">
          <div class="section-header">
            <h3>3. Additional Information</h3>
          </div>
          <hr class="section-divider">

          <div class="form-grid">
            <div class="form-group full-width">
              <label for="reason">Reason for Applying <span class="required">*</span></label>
              <textarea id="reason" name="reason" rows="4" placeholder="Briefly describe your reason for applying" maxlength="600" required></textarea>
              <small class="error-message" id="error_reason"></small>
            </div>

            <div class="form-group full-width">
              <label for="profile_photo">Upload Profile Photograph <span class="optional-tag">(Optional)</span></label>
              <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/webp">
              <small class="field-hint">Accepted formats: JPG, PNG, or WEBP (Max size: 2 MB).</small>
              <small class="error-message" id="error_profile_photo"></small>
            </div>
          </div>
        </section>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Submit Application</button>
          <button type="reset" id="resetBtn" class="btn btn-secondary">Reset</button>
        </div>
      </form>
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
