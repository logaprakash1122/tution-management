<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enquiry Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body,
        html {
            height: 100%;
            background-color: rgb(255, 255, 255);
            font-family: 'Arial', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            height: 100%;
            width: 250px;
            background-color: #1e3a8a;
            color: white;
            padding-top: 60px;
            transition: left 0.3s ease;
            z-index: 1050;
        }

        .sidebar.open {
            left: 0;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #3b82f6;
        }

        .sidebar .nav-link.active {
            background-color: #2563eb;
        }

        /* Header */
        .header {
            background-color: #1e3a8a;
            padding: 15px 20px;
            color: white;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .header .title-container {
            position: relative;
            width: 100%;
            text-align: center;
        }

        .toggle-btn {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            background-color: #1e3a8a;
            border: none;
            border-radius: 50%;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 18px;
            color: white;
        }

        .content {
            padding: 20px;
        }

        .content .table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .content .table th,
        .content .table td {
            padding: 12px;
            text-align: center;
        }

        .content .table th {
            background-color: #2563eb;
            color: white;
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 1045;
        }

        .overlay.show {
            display: block;
        }

        @media (max-width: 576px) {
            .header h2 {
                font-size: 18px;
            }
        }
    </style>
</head>

<body class="p-2">

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="<?= base_url('admin/index') ?>">📋 Dashboard</a>
            </li>

            <!-- Admissions Dropdown -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#admissionsSubmenu" role="button"
                    aria-expanded="false" aria-controls="admissionsSubmenu">
                    🎓 Admissions
                </a>
                <div class="collapse ps-3" id="admissionsSubmenu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/admission') ?>">➕ Admission Form</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/admission1') ?>">📄 Admission Details</a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- masters -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#admissionsSubmen" role="button"
                    aria-expanded="false" aria-controls="admissionsSubmenu">
                    🗂 Masters
                </a>
                <div class="collapse ps-3" id="admissionsSubmen">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/masters_course') ?>">📋 Course</a>
                        </li>

                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#admissionsSubme" role="button"
                    aria-expanded="false" aria-controls="admissionsSubmen">
                    ⚙️ Settings
                </a>
                <div class="collapse ps-3" id="admissionsSubme">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/settings') ?>">🔧General Settings</a>
                        </li>

                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('admin/logout') ?>">🚪 Logout</a>
            </li>
        </ul>
    </nav>


    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Header -->
    <header class="header">
        <div class="title-container">
            <button class="toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h2 class="mb-0">📋 Enquiry Admin Panel</h2>
        </div>
    </header>
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-white p-2 rounded shadow-sm">
            <li class="breadcrumb-item active"><a href="#">🏠 Dashboard</a></li>
        </ol>
    </nav>
    <!-- Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">📋 Enquiry List</h4>
        </div>
        <main class="">

            <div class="card shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Parent Name</th>
                                    <th>Contact No</th>
                                    <th>Mode</th>
                                    <th>Batch Time</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($data as $row) {
                                    echo "<tr>";
                                    echo "<td>" . $i . "</td>";
                                    echo "<td>" . $row->StudentName . "</td>";
                                    echo "<td>" . $row->Class . "</td>";
                                    echo "<td>" . $row->Subjects . "</td>";
                                    echo "<td>" . $row->ParentName . "</td>";
                                    echo "<td>" . $row->ContactNo . "</td>";
                                    echo "<td>" . $row->Mode . "</td>";
                                    echo "<td>" . $row->BatchTime . "</td>";
                                    echo "<td>" . date('d-M-Y', strtotime($row->Date)) . "</td>";

                                    echo "<td>
                                        <select class='form-select status-dropdown' data-student-id='{$row->id}' style='font-size: 14px; min-width: 150px;'>
                                            <option value='New' " . ($row->status == 'New' ? 'selected' : '') . ">New</option>
                                            <option value='Followed Up' " . ($row->status == 'Followed Up' ? 'selected' : '') . ">Followed Up</option>
                                        </select>
                                    </td>";
                                    echo '<td>
                                        <a class="btn btn-sm btn-primary mb-1" href="' . base_url('tution_center/add2?id=' . $row->id) . '">View</a>
                                        <a class="btn btn-sm btn-warning mb-1" href="' . base_url('admin/update_data?id=' . $row->id) . '">Update</a>
                                        <button class="btn btn-sm btn-danger mb-1 delete-button" data-id="' . $row->id . '">Delete</button>
                                      </td>';
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Sidebar toggle
            $('#sidebarToggle').on('click', function () {
                $('#sidebar').toggleClass('open');
                $('#overlay').toggleClass('show');
            });

            // Hide sidebar when overlay is clicked
            $('#overlay').on('click', function () {
                $('#sidebar').removeClass('open');
                $(this).removeClass('show');
            });

            // Status update
            $('.status-dropdown').on('change', function () {
                var studentId = $(this).data('student-id');
                var newStatus = $(this).val();

                $.ajax({
                    url: '<?php echo base_url("admin/update_status"); ?>',
                    type: 'POST',
                    data: {
                        id: studentId,
                        status: newStatus
                    },
                    success: function (response) {
                        alert('Status updated successfully');
                    },
                    error: function () {
                        alert('Failed to update status.');
                    }
                });
            });

            // Delete student record
            $('.delete-button').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var row = $(this).closest('tr');

                if (confirm('Are you sure you want to delete this record?')) {
                    $.ajax({
                        url: '<?= base_url('admin/delete_data') ?>',
                        type: 'POST',
                        data: { id: id },
                        success: function (response) {
                            if (response === 'success') {
                                row.fadeOut(500, function () {
                                    $(this).remove();
                                });
                            } else {
                                alert('Error deleting data.');
                            }
                        },
                        error: function () {
                            alert('An error occurred while deleting the data.');
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>