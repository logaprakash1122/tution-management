<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-bottom: 1.5rem;
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #212529;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <a href="<?= base_url('admin/admission1') ?>" class="btn btn-secondary mb-3">⬅ Back to List</a>

        <!-- Personal Information Card -->
        <div class="card">
            <div class="card-header">
                👤 Personal Information
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $personal_info = [
                        'Name' => $student['student_name'],
                        'DOB' => $student['dob'],
                        'Gender' => $student['gender'],
                        'Aadhar Number' => $student['aadhar_number'],
                        'Religion' => $student['religion'],
                        'Nationality' => $student['nationality'],
                        'Address' => $student['address']
                    ];
                    foreach ($personal_info as $label => $value) {
                        echo '<div class="col-md-4 col-12 mb-3">
                                <div class="info-label">' . $label . ':</div>
                                <div class="info-value">' . htmlspecialchars($value) . '</div>
                              </div>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Academic Information Card -->
        <div class="card">
            <div class="card-header">
                📘 Academic Information
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $academic_info = [
                        'Class' => $student['class'],
                        'Subjects' => $student['subjects'],
                        'Mode' => $student['mode'],
                        'Batch Time' => $student['batch_time'],
                        'Admission Date' => $student['admission_date']
                    ];
                    foreach ($academic_info as $label => $value) {
                        echo '<div class="col-md-4 col-12 mb-3">
                                <div class="info-label">' . $label . ':</div>
                                <div class="info-value">' . htmlspecialchars($value) . '</div>
                              </div>';
                    }
                    ?>
                    <div class="col-md-4 col-12 mb-3">
                        <div class="info-label">Documents:</div>
                        <div class="info-value">
                            <?php
                            $docs = explode(',', $student['documents']);
                            foreach ($docs as $doc) {
                                echo htmlspecialchars(trim($doc)) . "<br>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Parent Information Card -->
        <div class="card">
            <div class="card-header">
                👪 Parent Information
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $parent_info = [
                        'Parent Name' => $student['parent_name'],
                        'Contact No' => $student['contact_no'],
                        'Alternate Contact' => $student['alt_contact'],
                        'Email' => $student['email']
                    ];
                    foreach ($parent_info as $label => $value) {
                        echo '<div class="col-md-4 col-12 mb-3">
                                <div class="info-label">' . $label . ':</div>
                                <div class="info-value">' . htmlspecialchars($value) . '</div>
                              </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
