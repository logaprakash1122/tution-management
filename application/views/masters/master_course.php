<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Course Master</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
    }

    body {
      background-color: #f8f9fa;
    }

    .modal-footer button {
      margin-top: -5px;
    }

    .card {
      border-radius: 1rem;
    }

    .table-responsive {
      overflow-x: auto;
    }
  </style>
</head>

<body class="bg-light p-2">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-white p-2 rounded shadow-sm">
      <li class="breadcrumb-item"><a href="#">🏠 Dashboard</a></li>
      <li class="breadcrumb-item"><a href="#">🎓 Masters</a></li>
      <li class="breadcrumb-item active" aria-current="page">Course</li>
    </ol>
  </nav>

  <div class="container-fluid px-3">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Available Courses Section -->
    <div class="mb-4">
      <h5 class="mb-3">📚 Available Courses:</h5>
      <div class="row row-cols-1 row-cols-md-3 g-3">

        <!-- Course Card: Maths -->
        <div class="col">
          <div class="card h-100 border-primary">
            <div class="card-body">
              <h6 class="card-title text-primary">Maths</h6>
              <p class="mb-1"><strong>Class Taken:</strong> Class 6-12</p>
              <p class="mb-1"><strong>Duration:</strong> 3 Months</p>
              <p class="card-text"><strong>Description:</strong> Covers algebra, geometry, and basic calculus to build a strong foundation.</p>
            </div>
          </div>
        </div>

        <!-- Course Card: Science -->
        <div class="col">
          <div class="card h-100 border-success">
            <div class="card-body">
              <h6 class="card-title text-success">Science</h6>
              <p class="mb-1"><strong>Class Taken:</strong>Class 6-12</p>
              <p class="mb-1"><strong>Duration:</strong> 4 Months</p>
              <p class="card-text"><strong>Description:</strong> Includes physics basics, chemistry experiments, and biology topics.</p>
            </div>
          </div>
        </div>

        <!-- Course Card: English -->
        <div class="col">
          <div class="card h-100 border-warning">
            <div class="card-body">
              <h6 class="card-title text-warning">English</h6>
              <p class="mb-1"><strong>Class Taken:</strong> Class 6-12</p>
              <p class="mb-1"><strong>Duration:</strong> 2.5 Months</p>
              <p class="card-text"><strong>Description:</strong> Focuses on grammar, vocabulary, writing, and comprehension skills.</p>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Add Course Button and Modal -->
    <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCourseModal">
      ➕ Add New Course
    </button>

    <div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="addCourseModalLabel">➕ Add New Course</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST" action="<?= base_url('admin/course_save') ?>">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Course name</label>
                  <select name="course_name" class="form-select" required>
                    <option value="" disabled selected>Select Course</option>
                    <option value="Maths">Maths</option>
                    <option value="Science">Science</option>
                    <option value="English">English</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Class</label>
                  <input type="text" name="class" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Course Code</label>
                  <input type="text" name="course_code" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Description</label>
                  <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Start Date</label>
                  <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">End Date</label>
                  <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Monthly Fee (₹)</label>
                  <input type="number" name="fees" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Batch Timing</label>
                  <select name="batch_timing" class="form-select" required>
                    <option value="" disabled selected>Select timing</option>
                    <option value="8AM - 10AM">8AM - 10AM</option>
                    <option value="12PM-2PM">12PM - 2PM</option>
                    <option value="4PM-6PM">4PM - 6PM</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Batch Status</label>
                  <select name="batch_status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="Start Soon">Start Soon</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success">💾 Save Course</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Status Alert -->
    <div id="status-alert" class="alert alert-success alert-dismissible fade d-none" role="alert">
      ✅ Batch status updated successfully.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Course Table -->
    <div class="card shadow-sm rounded-4">
      <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">📋 Existing Courses</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0 table-hover">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Course Name</th>
                <th>Class</th>
                <th>Code</th>
                <th>Description</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Monthly Fee (₹)</th>
                <th>Batch Timing</th>
                <th>Batch Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1;
              if (!empty($data) && is_array($data)) {
                foreach ($data as $row) {
                  echo '<tr>';
                  echo "<td>" . $i . "</td>";
                  echo '<td>' . $row->course_name . '</td>';
                  echo '<td>' . $row->class . '</td>';
                  echo '<td>' . $row->course_code . '</td>';
                  echo '<td>' . $row->description . '</td>';
                  echo '<td>' . $row->start_date . '</td>';
                  echo '<td>' . $row->end_date . '</td>';
                  echo '<td>' . $row->fees . '</td>';
                  echo '<td>' . $row->batch_timing . '</td>';
                  echo '<td>';
                  echo '<select class="form-control form-select batch-status-dropdown" data-course-id="' . $row->id . '">';
                  echo '<option value="Start Soon" ' . ($row->batch_status == 'Start Soon' ? 'selected' : '') . '>Start Soon</option>';
                  echo '<option value="On going" ' . ($row->batch_status == 'On going' ? 'selected' : '') . '>On going</option>';
                  echo '<option value="Ending Soon" ' . ($row->batch_status == 'Ending Soon' ? 'selected' : '') . '>Ending Soon</option>';
                  echo '</select>';
                  echo '</td>';
                  echo '</tr>';
                  $i++;
                }
              } else {
                echo '<tr><td colspan="10" class="text-center text-muted">No courses found.</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(function () {
      $('.batch-status-dropdown').on('change', function () {
        const courseId = $(this).data('course-id');
        const newStatus = $(this).val();

        $.ajax({
          url: '<?= base_url("admin/update_batch_status") ?>',
          type: 'POST',
          data: { id: courseId, batch_status: newStatus },
          success() {
            alert('Status Updated');
          },
          error() {
            alert('Failed to update status. Try again.');
          }
        });
      });
    });
  </script>

</body>

</html>
