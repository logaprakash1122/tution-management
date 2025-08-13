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
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: #3b82f6;
            color: white;
        }

        /* 
        .sidebar a.nav-link[href$="admin/admission"] {
            color:rgb(253, 253, 253);
            font-weight: bold;
            background-color:rgb(32, 77, 150);
        } */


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

<body>
    <nav class="sidebar" id="sidebar">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('admin/index') ?>">📋 Dashboard</a>
            </li>
            <!-- Admissions Dropdown -->
            <li class="nav-item">
                <a class="nav-link " data-bs-toggle="collapse" href="#admissionsSubmenu" role="button"
                    aria-expanded="false" aria-controls="admissionsSubmenu">
                    🎓 Admissions
                </a>
                <div class="collapse ps-3" id="admissionsSubmenu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/admission') ?>">➕ Admission Form</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/admission1') ?>">📄 Admission
                                Details</a>
                        </li>
                    </ul>
                </div>
            </li>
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
                <a class="nav-link active" data-bs-toggle="collapse" href="#admissionsSubme" role="button"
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#sidebarToggle').on('click', function () {
            $('#sidebar').toggleClass('open');
            $('#overlay').toggleClass('show');
        });

        // Hide sidebar when overlay is clicked
        $('#overlay').on('click', function () {
            $('#sidebar').removeClass('open');
            $(this).removeClass('show');
        });
    </script>
</body>

</html>