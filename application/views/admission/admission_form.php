<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Admission Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-2">

    <!-- 📍 Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-white p-2 rounded shadow-sm">
            <li class="breadcrumb-item"><a href="#">🏠 Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#">🎓 Admissions</a></li>
            <li class="breadcrumb-item active" aria-current="page">Admission form</li>
        </ol>
    </nav>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 🎓 Admission Form -->
    <div class="card shadow rounded-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">🎓 Admission Form</h5>
        </div>
        <div class="card-body">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs mb-3" id="admissionTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="personal-tab" data-bs-toggle="tab" href="#personal" role="tab">👤
                        Personal Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="academic-tab" data-bs-toggle="tab" href="#academic" role="tab">📘 Academic
                        Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="parent-tab" data-bs-toggle="tab" href="#parent" role="tab">👪 Parent
                        Info</a>
                </li>
            </ul>

            <!-- Form -->
            <!-- Form Start -->
            <form method="POST" action="<?= base_url('admin/save_admission') ?>" enctype="multipart/form-data">
                <div class="tab-content" id="admissionTabContent">

                    <!-- 👤 Personal Info Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <h5 class="text-primary mb-3">👤 Personal Info</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Student Name</label>
                                <input type="text" name="student_name" class="form-control"
                                    value="<?= set_value('student_name') ?>" value="<?= set_value('student_name') ?>"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                <?= form_error('student_name', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="dob" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Choose...</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Aadhar Number</label>
                                <input type="text" name="aadhar_number" class="form-control"
                                    value="<?= set_value('aadhar_number') ?>" pattern="\d*" maxlength="12"
                                    inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <?= form_error('aadhar_number', '<div class="text-danger small">', '</div>') ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nationality</label>
                                <input type="text" name="nationality" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-primary" onclick="nextTab('academic')">Next →</button>
                        </div>
                    </div>

                    <!-- 📘 Academic Info Tab -->
                    <div class="tab-pane fade" id="academic" role="tabpanel">
                        <h5 class="text-primary mb-3">📘 Academic Info</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Class</label>
                                <input type="text" name="class" class="form-control" value="<?= set_value('class') ?>">
                                <?= form_error('class', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Subjects</label>
                                <input type="text" name="subjects" class="form-control"
                                    value="<?= set_value('subjects') ?>">
                                <?= form_error('subjects', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mode of Learning</label>
                                <select name="mode" class="form-select">
                                    <option value="">Select Mode</option>
                                    <option <?= set_select('mode', 'Online') ?>>Online</option>
                                    <option <?= set_select('mode', 'Offline') ?>>Offline</option>
                                </select>
                                <?= form_error('mode', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Batch Time</label>
                                <input type="text" name="batch_time" class="form-control"
                                    value="<?= set_value('batch_time') ?>">
                                <?= form_error('batch_time', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Admission Date</label>
                                <input type="date" name="admission_date" class="form-control"
                                    value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Upload Documents</label>
                                <input type="file" name="documents[]" class="form-control" multiple>
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="prevTab('personal')">←
                                Previous</button>
                            <button type="button" class="btn btn-primary" onclick="nextTab('parent')">Next →</button>
                        </div>
                    </div>

                    <!-- 👪 Parent Info Tab -->
                    <div class="tab-pane fade" id="parent" role="tabpanel">
                        <h5 class="text-primary mb-3">👪 Parent Info</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Parent Name</label>
                                <input type="text" name="parent_name" class="form-control"
                                    value="<?= set_value('parent_name') ?>"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                <?= form_error('parent_name', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Contact No</label>
                                <input type="text" name="contact_no" class="form-control"
                                    value="<?= set_value('contact_no') ?>" pattern="\d*" maxlength="10"
                                    inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <?= form_error('contact_no', '<div class="text-danger small">', '</div>') ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Alternate Contact</label>
                                <input type="text" name="alt_contact" class="form-control"
                                    value="<?= set_value('contact_no') ?>" pattern="\d*" maxlength="10"
                                    inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>"
                                    oninput="this.value = this.value.toLowerCase()">
                                <?= form_error('email', '<div class="text-danger small">', '</div>') ?>
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="prevTab('academic')">←
                                Previous</button>
                            <button type="submit" name="submit" class="btn btn-success">✅ Submit Admission</button>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function nextTab(id) {
            let nextTab = new bootstrap.Tab(document.querySelector('#' + id + '-tab'));
            nextTab.show();
        }

        function prevTab(id) {
            let prevTab = new bootstrap.Tab(document.querySelector('#' + id + '-tab'));
            prevTab.show();
        }
    </script>
</body>

</html>