<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Enquiry Form Update</title>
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
  </style>
</head>

<body>

  <div class="container py-5">
    <?php foreach ($data as $row): ?>
      <div class="card shadow-lg mb-4">
        <div class="card-header text-white">
          <h3>🎓 Enquiry Form Update</h3>
        </div>
        <div class="card-body p-4">
          <form method="post">
            <!-- Optional: CSRF Protection -->
            <!-- <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" /> -->

            <!-- Student Details -->
            <div class="section-header"><i class="bi bi-person-fill"></i> Student Details</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Student Name</label>
                <input type="text" name="StudentName" value="<?= htmlspecialchars($row->StudentName, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter student name">
              </div>
              <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="DOB" value="<?= date('Y-m-d', strtotime($row->DOB)) ?>" class="form-control">
              </div>
              <div class="col-md-3">
                <label class="form-label">Gender</label>
                <select class="form-select" name="Gender">
                  <option value="" disabled <?= empty($row->Gender) ? 'selected' : '' ?>>Select Gender</option>
                  <option value="Male" <?= $row->Gender == 'Male' ? 'selected' : '' ?>>Male</option>
                  <option value="Female" <?= $row->Gender == 'Female' ? 'selected' : '' ?>>Female</option>
                  <option value="Other" <?= $row->Gender == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Class / Grade</label>
                <input type="text" name="Class" value="<?= htmlspecialchars($row->Class, ENT_QUOTES) ?>"
                  class="form-control" placeholder="e.g., Grade 8, Class 10">
              </div>
              <div class="col-md-6">
                <label class="form-label">School Name</label>
                <input type="text" name="SchoolName" value="<?= htmlspecialchars($row->SchoolName, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter school name">
              </div>
            </div>

            <hr class="my-4">

            <!-- Parent Details -->
            <div class="section-header"><i class="bi bi-people-fill"></i> Parent/Guardian Details</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Parent/Guardian Name</label>
                <input type="text" name="ParentName" value="<?= htmlspecialchars($row->ParentName, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter name">
              </div>
              <div class="col-md-6">
                <label class="form-label">Relationship</label>
                <select class="form-select" name="Relationship">
                  <option value="" disabled <?= empty($row->Relationship) ? 'selected' : '' ?>>Select relationship</option>
                  <option value="Father" <?= $row->Relationship == 'Father' ? 'selected' : '' ?>>Father</option>
                  <option value="Mother" <?= $row->Relationship == 'Mother' ? 'selected' : '' ?>>Mother</option>
                  <option value="Guardian" <?= $row->Relationship == 'Guardian' ? 'selected' : '' ?>>Guardian</option>
                  <option value="Other" <?= $row->Relationship == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Contact Number</label>
                <input type="tel" name="ContactNo" value="<?= htmlspecialchars($row->ContactNo, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter contact number" maxlength="10"
                  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="Email" value="<?= htmlspecialchars($row->Email, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  oninput="filterEmail(this)"
                  title="Please enter a valid email address">
                  <small id="emailError" class="text-danger"></small>
              </div>
            </div>

            <hr class="my-4">

            <!-- Course Interest -->
            <div class="section-header"><i class="bi bi-journal-bookmark-fill"></i> Course / Subject Interest</div>
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label">Subjects Interested In</label><br>
                <?php
                $selected_subjects = explode(',', $row->Subjects);
                $subjects = ['Math', 'Science', 'English'];
                foreach ($subjects as $subject):
                  ?>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" name="Subjects[]" type="checkbox" value="<?= $subject ?>"
                      <?= in_array($subject, $selected_subjects) ? 'checked' : '' ?>>
                    <label class="form-check-label"><?= $subject ?></label>
                  </div>
                <?php endforeach; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label">Preferred Batch Timing</label>
                <select name="BatchTime" class="form-select">
                  <option value="" disabled <?= empty($row->BatchTime) ? 'selected' : '' ?>>Select batch timing</option>
                  <option value="Morning" <?= $row->BatchTime == 'Morning' ? 'selected' : '' ?>>Morning</option>
                  <option value="Evening" <?= $row->BatchTime == 'Evening' ? 'selected' : '' ?>>Evening</option>
                  <option value="Weekend" <?= $row->BatchTime == 'Weekend' ? 'selected' : '' ?>>Weekend</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Mode of Learning</label>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="Mode" value="Online" <?= ($row->Mode == 'Online') ? 'checked' : '' ?>>
                  <label class="form-check-label">Online</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="Mode" value="Offline" <?= ($row->Mode == 'Offline') ? 'checked' : '' ?>>
                  <label class="form-check-label">Offline</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="Mode" value="Hybrid" <?= ($row->Mode == 'Hybrid') ? 'checked' : '' ?>>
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
                <textarea class="form-control" name="Address"
                  rows="2"><?= htmlspecialchars($row->Address, ENT_QUOTES) ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="City" value="<?= htmlspecialchars($row->City, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter city">
              </div>
              <div class="col-md-6">
                <label class="form-label">Pincode</label>
                <input type="number" name="Pincode" value="<?= htmlspecialchars($row->Pincode, ENT_QUOTES) ?>"
                  class="form-control" placeholder="Enter pincode">
              </div>
            </div>

            <hr class="my-4">

            <!-- Additional Info -->
            <div class="section-header"><i class="bi bi-chat-left-dots-fill"></i> Additional Information</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">How Did You Hear About Us?</label>
                <select class="form-select" name="Source">
                  <option value="" disabled <?= empty($row->Source) ? 'selected' : '' ?>>Select one</option>
                  <option value="Google" <?= $row->Source == 'Google' ? 'selected' : '' ?>>Google</option>
                  <option value="Facebook" <?= $row->Source == 'Facebook' ? 'selected' : '' ?>>Facebook</option>
                  <option value="Referral" <?= $row->Source == 'Referral' ? 'selected' : '' ?>>Referral</option>
                  <option value="Walk-in" <?= $row->Source == 'Walk-in' ? 'selected' : '' ?>>Walk-in</option>
                  <option value="Other" <?= $row->Source == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Any Specific Requirements or Questions?</label>
                <textarea class="form-control" name="Message"
                  rows="3"><?= htmlspecialchars($row->Message, ENT_QUOTES) ?></textarea>
              </div>
            </div>

            <div class="text-center mt-4">
              <input class="btn btn-gradient btn-lg px-4 text-white" type="submit" value="Update" name="update">
            </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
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