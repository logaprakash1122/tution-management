<html>

<head>
  <meta charset="UTF-8">
  <title>Settings - Tuition Panel (Full Screen)</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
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

    #tabContentWrapper {
      flex: 1;
      overflow-y: auto;
    }
  </style>
</head>

<body class="bg-light p-2">

  <div id="mainWrapper">
    <!-- Breadcrumb/Header -->
    <nav aria-label="breadcrumb" class="bg-white shadow-sm py-2 px-3">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="#">🏠 Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">⚙️ Settings</a></li>
        <li class="breadcrumb-item active" aria-current="page">General Settings</li>
      </ol>
    </nav>
    <?php if ($this->session->flashdata('message')): ?>
      <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?= $this->session->flashdata('message'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <?= $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
     <?php if ($this->session->flashdata('danger')): ?>
      <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <?= $this->session->flashdata('danger'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
     <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?= $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <!-- Full-width Tabs and Content -->
    <div class="container-fluid d-flex flex-column p-0 mt-2">
      <!-- Tab Navigation -->
      <ul class="nav nav-tabs mb-0" role="tablist">
        <li class="nav-item">
          <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
            🔧 General Settings
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#user" type="button" role="tab">
            👥 User Management
          </button>
        </li>
      </ul>

      <!-- Tab Content -->
      <div id="tabContentWrapper" class="tab-content bg-white p-4 rounded-bottom shadow-sm">
        <!-- General Settings Tab -->
        <div class="tab-pane fade show active" id="general" role="tabpanel">
          <h5 class="mb-3 text-primary">🔧 General Settings</h5>
          <form id="generalSettingsForm" method="post" enctype="multipart/form-data"
            action="<?= base_url('admin/saveSettings') ?>">

            <div class="mb-3">
              <label class="form-label">Tution Name</label>
              <input type="text" class="form-control" id="tutionName" name="tutionName"
                placeholder="Enter institute name" required value="<?= $settings['tution_name'] ?? '' ?>">
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tution Code</label>
                <input type="text" class="form-control" id="tutionCode" name="tutionCode"
                  placeholder="Enter institute code" required value="<?= $settings['tution_code'] ?? '' ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Logo Upload</label>
                <input type="file" class="form-control" name="logoUpload" id="logoUpload">
                <?php if (!empty($settings['logo'])): ?>
                  <img src="<?= base_url($settings['logo']) ?>" alt="Logo" height="60" class="mt-2">
                <?php endif; ?>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea class="form-control" id="address" name="address" rows="2"
                placeholder="Institute address"><?= $settings['address'] ?? '' ?></textarea>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Contact Email</label>
                <input type="email" class="form-control" name="email" required id="email"
                  placeholder="email@example.com" value="<?= $settings['email'] ?? '' ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" required id="phone" placeholder="Phone number"
                  maxlength="10" value="<?= $settings['phone'] ?? '' ?>">
              </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">💾 Save Settings</button>
            <button type="button" class="btn btn-success mt-2" data-bs-toggle="modal" data-bs-target="#settingsModal"
              onclick="loadSettingsPreview()">👁️ Show Details</button>

          </form>

          <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="settingsModalLabel">Tution Basic Details</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <p><strong>Tution Name:</strong> <span id="previewTutionName"></span></p>
                  <p><strong>Tution Code:</strong> <span id="previewTutionCode"></span></p>
                  <p><strong>Address:</strong> <span id="previewAddress"></span></p>
                  <p><strong>Email:</strong> <span id="previewEmail"></span></p>
                  <p><strong>Phone:</strong> <span id="previewPhone"></span></p>

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- User Management Tab -->
        <div class="tab-pane fade" id="user" role="tabpanel">
          <h5 class="mb-3 text-primary">👥 User Management</h5>
          <form method="POSt" action="<?= base_url('admin/add_admin') ?>">
            <?= form_error('email', '<small class="text-danger">', '</small>'); ?>
            <div class="mb-3">
              <label class="form-label">Admin Name</label>
              <input type="text" name="admin_name" class="form-control" placeholder="Admin user name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Admin Email</label>
              <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
            </div>

            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="Newpassword" class="form-control" placeholder="New password">
              <?= form_error('Newpassword', '<small class="text-danger">', '</small>'); ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm New Password</label>
              <input type="password" name="Confrimpassword" class="form-control" placeholder="Confirm password">
              <?= form_error('Confrimpassword', '<small class="text-danger">', '</small>'); ?>
            </div>

            <!-- <div class="mb-3">
              <label class="form-label">Role</label>
              <select class="form-select">
                <option selected>Select role</option>
                <option>Super Admin</option>
                <option>Manager</option>
                <option>Staff</option>
              </select>
            </div> -->
            <button class="btn btn-secondary mb-4">➕ Add Admin</button>
          </form>
          <hr>

          <h6 class="text-success mb-3">🔐 Current Admin Change Password </h6>
          <form method="POST" action="<?= base_url('admin/changePassword') ?>">
            <div class="mb-3">
              <label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control" placeholder="Current password" required>
            </div>
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" placeholder="New password" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm New Password</label>
              <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
            </div>
            <button class="btn btn-warning">🔒 Update Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function loadSettingsPreview() {
      fetch("<?= base_url('admin/getSettings') ?>")
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            const settings = data.data;

            const fieldMap = {
              tution_name: "previewTutionName",
              tution_code: "previewTutionCode",
              address: "previewAddress",
              email: "previewEmail",
              phone: "previewPhone"
            };

            Object.entries(fieldMap).forEach(([dbField, spanId]) => {
              const el = document.getElementById(spanId);
              if (el) el.innerText = settings[dbField] || "(not set)";
            });

            const previewBox = document.getElementById("settingsPreview");
            if (previewBox) previewBox.classList.remove("d-none");
          } else {
            alert("No data found.");
          }
        })
        .catch(error => {
          console.error("Error loading settings:", error);
          alert("Failed to load settings.");
        });
    }
  </script>
</body>
</body>

</html>