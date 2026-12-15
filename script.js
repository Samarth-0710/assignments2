$(document).ready(function () {
  var $form = $("#registrationForm");
  var educationCounter = 1;
  var currentYear = new Date().getFullYear();

  function setError(fieldId, inputSelector, message) {
    $("#error_" + fieldId).text(message);
    $(inputSelector).addClass("input-error");
  }

  function clearError(fieldId, inputSelector) {
    $("#error_" + fieldId).text("");
    $(inputSelector).removeClass("input-error");
  }

  function setEntryError($entry, errorClass, inputSelector, message) {
    $entry.find("." + errorClass).text(message);
    $entry.find(inputSelector).addClass("input-error");
  }

  function clearEntryError($entry, errorClass, inputSelector) {
    $entry.find("." + errorClass).text("");
    $entry.find(inputSelector).removeClass("input-error");
  }

  function isValidDobAbove18(dobValue) {
    var parts = dobValue.split("-");
    if (parts.length !== 3) {
      return { valid: false, message: "Please enter a valid Date of Birth." };
    }

    var year = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10);
    var day = parseInt(parts[2], 10);
    var dobDate = new Date(year, month - 1, day);

    if (
      isNaN(dobDate.getTime()) ||
      dobDate.getFullYear() !== year ||
      dobDate.getMonth() !== month - 1 ||
      dobDate.getDate() !== day
    ) {
      return { valid: false, message: "Please enter a valid Date of Birth." };
    }

    var today = new Date();
    today.setHours(0, 0, 0, 0);

    if (dobDate > today) {
      return { valid: false, message: "Date of Birth cannot be in the future." };
    }

    // Applicant must be strictly older than 18 years (month & day inclusive).
    var eighteenYearsAgo = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
    if (dobDate >= eighteenYearsAgo) {
      return {
        valid: false,
        message: "Registration is allowed only for applicants above 18 years of age."
      };
    }

    return { valid: true, message: "" };
  }

  function validateField(fieldId) {
    var value = "";
    var isValid = true;

    if (fieldId === "gender") {
      var selectedGender = $('input[name="gender"]:checked').val();
      if (!selectedGender) {
        setError("gender", "#gender_group", "Please select your gender.");
        return false;
      }
      clearError("gender", "#gender_group");
      return true;
    }

    if (fieldId === "profile_photo") {
      var fileInput = $("#profile_photo")[0];
      if (fileInput && fileInput.files && fileInput.files.length > 0) {
        var file = fileInput.files[0];
        var allowedTypes = ["image/jpeg", "image/png", "image/webp"];
        if ($.inArray(file.type, allowedTypes) === -1) {
          setError("profile_photo", "#profile_photo", "Only JPG, PNG, or WEBP images are allowed.");
          return false;
        }
        if (file.size > 2 * 1024 * 1024) {
          setError("profile_photo", "#profile_photo", "Image size must not exceed 2 MB.");
          return false;
        }
      }
      clearError("profile_photo", "#profile_photo");
      return true;
    }

    var $input = $("#" + fieldId);
    if (!$input.length) {
      return true;
    }

    value = $.trim($input.val());

    switch (fieldId) {
      case "full_name":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Full Name is required.");
          isValid = false;
        }
        break;

      case "dob":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Date of Birth is required.");
          isValid = false;
        } else {
          var dobCheck = isValidDobAbove18(value);
          if (!dobCheck.valid) {
            setError(fieldId, "#" + fieldId, dobCheck.message);
            isValid = false;
          }
        }
        break;

      case "email":
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Email Address is required.");
          isValid = false;
        } else if (!emailPattern.test(value)) {
          setError(fieldId, "#" + fieldId, "Please enter a valid email address.");
          isValid = false;
        }
        break;

      case "mobile":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Mobile Number is required.");
          isValid = false;
        } else if (!/^\d{10}$/.test(value)) {
          setError(fieldId, "#" + fieldId, "Mobile Number must contain exactly 10 digits.");
          isValid = false;
        }
        break;

      case "pin_code":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "PIN Code is required.");
          isValid = false;
        } else if (!/^\d{6}$/.test(value)) {
          setError(fieldId, "#" + fieldId, "PIN Code must contain exactly 6 digits.");
          isValid = false;
        }
        break;

      case "address":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Address is required.");
          isValid = false;
        }
        break;

      case "city":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "City is required.");
          isValid = false;
        }
        break;

      case "state":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Please select a State.");
          isValid = false;
        }
        break;

      case "usn":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "USN / Registration Number is required.");
          isValid = false;
        }
        break;

      case "college":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "College Name is required.");
          isValid = false;
        }
        break;

      case "department":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Please select a Course / Department.");
          isValid = false;
        }
        break;

      case "semester":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Please select your Current Semester.");
          isValid = false;
        }
        break;

      case "reason":
        if (value === "") {
          setError(fieldId, "#" + fieldId, "Reason for Applying is required.");
          isValid = false;
        }
        break;
    }

    if (isValid) {
      clearError(fieldId, "#" + fieldId);
    }

    return isValid;
  }

  function validateEducationEntry($entry) {
    var firstInvalid = null;

    var qual = $.trim($entry.find(".edu-qualification").val());
    if (qual === "") {
      setEntryError($entry, "edu-error-qualification", ".edu-qualification", "Please select a Qualification.");
      firstInvalid = firstInvalid || $entry.find(".edu-qualification");
    } else {
      clearEntryError($entry, "edu-error-qualification", ".edu-qualification");
    }

    var inst = $.trim($entry.find(".edu-institution").val());
    if (inst === "") {
      setEntryError($entry, "edu-error-institution", ".edu-institution", "Institution / College Name is required.");
      firstInvalid = firstInvalid || $entry.find(".edu-institution");
    } else {
      clearEntryError($entry, "edu-error-institution", ".edu-institution");
    }

    var board = $.trim($entry.find(".edu-board").val());
    if (board === "") {
      setEntryError($entry, "edu-error-board", ".edu-board", "Board / University is required.");
      firstInvalid = firstInvalid || $entry.find(".edu-board");
    } else {
      clearEntryError($entry, "edu-error-board", ".edu-board");
    }

    var yearVal = $.trim($entry.find(".edu-year").val());
    var yearNum = Number(yearVal);
    if (yearVal === "" || !/^\d{4}$/.test(yearVal) || yearNum < 1950 || yearNum > currentYear) {
      setEntryError($entry, "edu-error-year", ".edu-year", "Enter a valid Year (1950–" + currentYear + ").");
      firstInvalid = firstInvalid || $entry.find(".edu-year");
    } else {
      clearEntryError($entry, "edu-error-year", ".edu-year");
    }

    var scoreVal = $.trim($entry.find(".edu-score").val());
    var scoreNum = Number(scoreVal);
    if (scoreVal === "") {
      setEntryError($entry, "edu-error-score", ".edu-score", "Percentage / CGPA is required.");
      firstInvalid = firstInvalid || $entry.find(".edu-score");
    } else if (isNaN(scoreNum) || scoreNum < 0 || scoreNum > 100) {
      setEntryError($entry, "edu-error-score", ".edu-score", "Enter a valid Percentage (0–100) or CGPA (0–10).");
      firstInvalid = firstInvalid || $entry.find(".edu-score");
    } else {
      clearEntryError($entry, "edu-error-score", ".edu-score");
    }

    return firstInvalid;
  }

  function updateEducationNumbers() {
    $("#educationContainer .education-entry").each(function (idx) {
      $(this).find(".education-entry-title").text("Education #" + (idx + 1));
    });
  }

  function buildEducationEntry(index) {
    return (
      '<div class="education-entry" data-index="' + index + '">' +
        '<div class="education-entry-header">' +
          '<span class="education-entry-title">Education #' + (index + 1) + '</span>' +
          '<button type="button" class="btn btn-danger-outline btn-sm remove-education-btn">Remove</button>' +
        '</div>' +
        '<div class="form-grid">' +
          '<div class="form-group">' +
            '<label for="edu_qualification_' + index + '">Qualification <span class="required">*</span></label>' +
            '<select id="edu_qualification_' + index + '" name="edu_qualification[]" class="edu-qualification" required>' +
              '<option value="">-- Select Qualification --</option>' +
              '<option value="SSLC">SSLC</option>' +
              '<option value="PUC">PUC</option>' +
              '<option value="Diploma">Diploma</option>' +
              '<option value="Degree">Degree</option>' +
              '<option value="Other">Other</option>' +
            '</select>' +
            '<small class="error-message edu-error-qualification"></small>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="edu_institution_' + index + '">Institution / College Name <span class="required">*</span></label>' +
            '<input type="text" id="edu_institution_' + index + '" name="edu_institution[]" class="edu-institution" placeholder="Enter school or college name" maxlength="150" required>' +
            '<small class="error-message edu-error-institution"></small>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="edu_board_' + index + '">Board / University <span class="required">*</span></label>' +
            '<input type="text" id="edu_board_' + index + '" name="edu_board[]" class="edu-board" placeholder="e.g., CBSE, KSEAB, VTU" maxlength="120" required>' +
            '<small class="error-message edu-error-board"></small>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="edu_year_' + index + '">Year of Passing <span class="required">*</span></label>' +
            '<input type="number" id="edu_year_' + index + '" name="edu_year[]" class="edu-year" min="1950" max="' + currentYear + '" placeholder="e.g., 2024" required>' +
            '<small class="error-message edu-error-year"></small>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="edu_score_' + index + '">Percentage / CGPA <span class="required">*</span></label>' +
            '<input type="number" id="edu_score_' + index + '" name="edu_score[]" class="edu-score" step="0.01" min="0" max="100" placeholder="e.g., 89.5 or 9.04" required>' +
            '<small class="field-hint">Enter Percentage (0–100) or CGPA (0–10).</small>' +
            '<small class="error-message edu-error-score"></small>' +
          '</div>' +
        '</div>' +
      '</div>'
    );
  }

  if ($form.length) {
    var fieldsToValidate = [
      "full_name",
      "dob",
      "gender",
      "email",
      "mobile",
      "pin_code",
      "address",
      "city",
      "state",
      "usn",
      "college",
      "department",
      "semester",
      "reason",
      "profile_photo"
    ];

    $("#full_name, #dob, #email, #mobile, #pin_code, #address, #city, #state, #usn, #college, #department, #semester, #reason").on("input change blur", function () {
      validateField($(this).attr("id"));
    });

    $('input[name="gender"]').on("change", function () {
      validateField("gender");
    });

    $("#profile_photo").on("change", function () {
      validateField("profile_photo");
    });

    $("#addEducationBtn").on("click", function () {
      var $newEntry = $(buildEducationEntry(educationCounter));
      educationCounter += 1;
      $("#educationContainer").append($newEntry);
      updateEducationNumbers();
    });

    $(document).on("click", ".remove-education-btn", function () {
      $(this).closest(".education-entry").remove();
      updateEducationNumbers();
    });

    $(document).on("input change blur", ".edu-qualification, .edu-institution, .edu-board, .edu-year, .edu-score", function () {
      var $entry = $(this).closest(".education-entry");
      var $el = $(this);

      if ($el.hasClass("edu-qualification")) {
        if ($.trim($el.val()) === "") {
          setEntryError($entry, "edu-error-qualification", ".edu-qualification", "Please select a Qualification.");
        } else {
          clearEntryError($entry, "edu-error-qualification", ".edu-qualification");
        }
      } else if ($el.hasClass("edu-institution")) {
        if ($.trim($el.val()) === "") {
          setEntryError($entry, "edu-error-institution", ".edu-institution", "Institution / College Name is required.");
        } else {
          clearEntryError($entry, "edu-error-institution", ".edu-institution");
        }
      } else if ($el.hasClass("edu-board")) {
        if ($.trim($el.val()) === "") {
          setEntryError($entry, "edu-error-board", ".edu-board", "Board / University is required.");
        } else {
          clearEntryError($entry, "edu-error-board", ".edu-board");
        }
      } else if ($el.hasClass("edu-year")) {
        var yr = $.trim($el.val());
        if (yr === "" || !/^\d{4}$/.test(yr) || Number(yr) < 1950 || Number(yr) > currentYear) {
          setEntryError($entry, "edu-error-year", ".edu-year", "Enter a valid Year (1950–" + currentYear + ").");
        } else {
          clearEntryError($entry, "edu-error-year", ".edu-year");
        }
      } else if ($el.hasClass("edu-score")) {
        var sc = $.trim($el.val());
        var scNum = Number(sc);
        if (sc === "") {
          setEntryError($entry, "edu-error-score", ".edu-score", "Percentage / CGPA is required.");
        } else if (isNaN(scNum) || scNum < 0 || scNum > 100) {
          setEntryError($entry, "edu-error-score", ".edu-score", "Enter a valid Percentage (0–100) or CGPA (0–10).");
        } else {
          clearEntryError($entry, "edu-error-score", ".edu-score");
        }
      }
    });

    $form.on("submit", function (event) {
      var allValid = true;
      var firstErrorElement = null;

      $.each(fieldsToValidate, function (_, fieldId) {
        var valid = validateField(fieldId);
        if (!valid) {
          allValid = false;
          if (!firstErrorElement) {
            firstErrorElement = fieldId === "gender" ? $("#gender_group") : $("#" + fieldId);
          }
        }
      });

      $("#educationContainer .education-entry").each(function () {
        var invalidInEntry = validateEducationEntry($(this));
        if (invalidInEntry) {
          allValid = false;
          if (!firstErrorElement) {
            firstErrorElement = invalidInEntry;
          }
        }
      });

      if (!allValid) {
        event.preventDefault();
        if (firstErrorElement && firstErrorElement.length) {
          $("html, body").animate(
            { scrollTop: firstErrorElement.offset().top - 90 },
            250
          );
          firstErrorElement.trigger("focus");
        }
      }
    });

    $("#resetBtn").on("click", function () {
      $("#educationContainer .education-entry").slice(1).remove();
      updateEducationNumbers();
      $(".error-message").text("");
      $(".input-error").removeClass("input-error");
    });
  }

  $("#printBtn").on("click", function () {
    window.print();
  });

  $("#currentYear").text(new Date().getFullYear());
});
