<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tuition Center Enquiry Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #e3f2fd;
    }

    .card {
      border-radius: 1rem;
    }

    .card-header {
      background: linear-gradient(135deg, #2196f3, #64b5f6);
      color: white;
      text-align: center;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
    }

    .section-header {
      background: linear-gradient(90deg, #bbdefb, #e3f2fd);
      color: #0d47a1;
      font-weight: 600;
      padding: 10px 20px;
      border-left: 6px solid #2196f3;
      border-radius: 0.75rem;
      font-size: 1.1rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-gradient {
      background: linear-gradient(135deg, #2196f3, #64b5f6);
      color: white;
      font-weight: bold;
      border: none;
      padding: 10px 25px;
      font-size: 1.1rem;
      border-radius: 0.6rem;
      box-shadow: 0 4px 10px rgba(33, 150, 243, 0.3);
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-gradient:hover {
      background: linear-gradient(135deg, #1e88e5, #42a5f5);
      transform: translateY(-2px);
    }

    textarea.form-control {
      resize: none;
    }

    .form-check-input {
      border: 2px solid #42a5f5;
    }
  </style>
</head>

<body>
  <?php if ($this->session->flashdata('success')): ?>
    <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3"
      style="z-index: 1055; right: 0; top: 0;">
      <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            <?= $this->session->flashdata('success'); ?>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
            aria-label="Close"></button>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="container py-5">
    <div class="card shadow-lg">
      <div class="card-header text-white">
        <h3>🎓 Tuition Center Enquiry Form</h3>
      </div>
      <div class="card-body p-4">

        <form method="post" action="<?= base_url('tution_center/index') ?>">

          <!-- Student Details -->
          <div class="section-header"><i class="bi bi-person-fill"></i> Student Details</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Student Name</label>
              <input type="text" name="StudentName" value="<?= set_value('StudentName'); ?>" class="form-control"
                placeholder="Enter student name" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="DOB" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Gender</label>
              <select name="Gender" class="form-select">
                <option selected disabled>Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Class / Grade</label>
              <input type="text" name="Class" class="form-control" required placeholder="e.g., Grade 8, Class 10">
            </div>
            <div class="col-md-6">
              <label class="form-label">School Name</label>
              <input type="text" name="SchoolName" class="form-control" placeholder="Enter school name">
            </div>
          </div>

          <hr class="my-4">

          <!-- Parent Details -->
          <div class="section-header"><i class="bi bi-people-fill"></i> Parent/Guardian Details</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Parent/Guardian Name</label>
              <input type="text" name="ParentName" class="form-control" required placeholder="Enter name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Relationship</label>
              <select name="Relationship" class="form-select">
                <option selected disabled>Select relationship</option>
                <option>Father</option>
                <option>Mother</option>
                <option>Guardian</option>
                <option>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Contact Number</label>
              <input type="tel" name="ContactNo" class="form-control" required placeholder="Enter contact number"
                maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" name="Email" id="email" class="form-control" placeholder="Enter email"
                oninput="filterEmail(this)" required>
              <small id="emailError" class="text-danger"></small>
            </div>
          </div>

          <hr class="my-4">

          <!-- Course Interest -->
          <div class="section-header"><i class="bi bi-journal-bookmark-fill"></i> Course / Subject Interest</div>
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Subjects Interested In</label><br>
              <div class="form-check form-check-inline">
                <input class="form-check-input" name="Subjects[]" type="checkbox" value="Math">
                <label class="form-check-label">Math</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" name="Subjects[]" type="checkbox" value="Science">
                <label class="form-check-label">Science</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" name="Subjects[]" type="checkbox" value="English">
                <label class="form-check-label">English</label>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Preferred Batch Timing</label>
              <select name="BatchTime" class="form-select">
                <option selected disabled>Select batch timing</option>
                <option>Morning</option>
                <option>Evening</option>
                <option>Weekend</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mode of Learning</label>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="Mode" value="Online">
                <label class="form-check-label">Online</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="Mode" value="Offline">
                <label class="form-check-label">Offline</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="Mode" value="Hybrid">
                <label class="form-check-label">Hybrid</label>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <!-- Address -->
          <div class="section-header"><i class="bi bi-geo-alt-fill"></i> Address Details</div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Residential Address</label>
              <textarea class="form-control" name="Address" rows="2" placeholder="Enter full address"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">City</label>
              <input type="text" name="City" class="form-control" placeholder="Enter city">
            </div>
            <div class="col-md-6">
              <label class="form-label">Pincode</label>
              <input type="number" name="Pincode" class="form-control" placeholder="Enter pincode" maxlength="6"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" required>
            </div>
          </div>

          <hr class="my-4">

          <!-- Additional Info -->
          <div class="section-header"><i class="bi bi-chat-left-dots-fill"></i> Additional Information</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">How Did You Hear About Us?</label>
              <select name="Source" class="form-select">
                <option selected disabled>Select one</option>
                <option>Google</option>
                <option>Facebook</option>
                <option>Referral</option>
                <option>Walk-in</option>
                <option>Other</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Any Specific Requirements or Questions?</label>
              <textarea class="form-control" name="Message" rows="3" placeholder="Your message..."></textarea>
            </div>
          </div>

          <div class="text-center mt-4">
            <input class="btn btn-gradient btn-lg px-4 text-white" type="submit" value="Submit" name="submit">
          </div>
        </form>

      </div>
    </div>
  </div>
  <script>
    function filterEmail(input) {
      // Force lowercase and remove unwanted characters
      let filtered = input.value.toLowerCase().replace(/[^a-z0-9@._\-+]/g, '');
      input.value = filtered;

      const error = document.getElementById('emailError');
      const emailRegex = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/;

      if (!emailRegex.test(filtered)) {
        error.textContent = "Enter a valid lowercase email address.";
      } else {
        error.textContent = "";
      }
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>