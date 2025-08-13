<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Students – Tuition Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }

        #mainWrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #contentWrapper {
            flex: 1;
            overflow-y: auto;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            transition: 0.3s ease;
            padding: 5px 10px;
        }
    </style>
</head>

<body class="bg-light p-2">
    <div id="mainWrapper">
        <!-- Breadcrumb/Header -->
        <nav aria-label="breadcrumb" class="bg-white shadow-sm py-2 px-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">🏠 Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">🎓 Admissions</a></li>
                <li class="breadcrumb-item active" aria-current="page">All Students</li>
            </ol>
        </nav>

        <!-- Content -->
        <div id="contentWrapper" class="container-fluid p-4">
            <!-- Header and Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">🎓 All Students</h4>
                <a href="<?= base_url('admin/admission') ?>" class="btn btn-success">➕ New Admission</a>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Admissions Table -->
            <div class="card shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>👤 Student</th>
                                    <th>👪 Parent Email</th>
                                    <th>🏫 Class</th>
                                    <th>📘 Course</th>
                                    <th>💰 Fees Status</th>
                                    <th>⚙️ Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($data) && is_array($data)) {
                                    foreach ($data as $row) {
                                        echo "<tr>";
                                        echo "<td>" . $row->student_name . "</td>";
                                        echo "<td>" . $row->email . "</td>";
                                        echo "<td>" . $row->class . "</td>";
                                        echo "<td>" . $row->subjects . "</td>";

                                        // Fees Status dropdown
                                        echo "<td>
                                        <select 
                                          class='form-select form-select-sm fees-status-dropdown' 
                                          data-student-id='{$row->id}'>
                                          <option value='Paid'" . ($row->fees_status === 'Paid' ? " selected" : "") . ">Paid</option>
                                          <option value='Pending'" . ($row->fees_status === 'Pending' ? " selected" : "") . ">Pending</option>
                                          <option value='Overdue'" . ($row->fees_status === 'Overdue' ? " selected" : "") . ">Overdue</option>
                                        </select>
                                      </td>";

                                        // Actions
                                        echo "<td>
                                                    <a class='btn btn-sm btn-primary mb-1' href='" . base_url('admin/admission_read?id=' . $row->id) . "'>View</a>
                                                    <a href='" . base_url('admin/admission_delete?id=' . $row->id) . "'
                                                       class='btn btn-sm btn-danger delete-btn mb-1'
                                                       onclick=\"return confirm('Are you sure you want to delete this student?');\">
                                                      Delete
                                                    </a>
                                                  </td>";

                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No student data available.</td></tr>";
                                }
                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- at the bottom, after loading bootstrap.bundle.js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function () {
            $('.fees-status-dropdown').on('change', function () {
                const studentId = $(this).data('student-id');
                const newStatus = $(this).val();

                $.ajax({
                    url: '<?= base_url("admin/update_fees_status") ?>',
                    type: 'POST',
                    data: { id: studentId, fees_status: newStatus },
                    success() {
                        alert('Status Updated');
                    },
                    error() {
                        alert('Failed to update fees status. Try again.');
                    }
                });
            });
        });
    </script>

</body>

</html>