<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Information</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
      padding: 40px;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      margin-bottom: 40px;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
    }
    .card-header {
      background-color: #4361ee;
      /* background: linear-gradient(135deg, #4e73df, #1cc88a); */
      color: white;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
    }
    .section-title {
      font-weight: bold;
      color: #4e73df;
      margin-top: 20px;
      font-size: 1.2rem;
    }
    .info {
      margin-bottom: 10px;
    }
    .info strong {
      color: #343a40;
    }
    .badge-subject {
      background-color: #1cc88a;
      font-size: 0.8rem;
      margin-right: 5px;
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="card">
      <div class="card-header">
        Student Information
      </div>
      <div class="card-body">

        <!-- Student Details -->
        <div class="section-title">👨‍🎓 Student Details</div>
        <div class="info"><strong>Name:</strong> <?= $student['StudentName'] ?></div>
        <div class="info"><strong>Date of Birth:</strong> <?= $student['DOB'] ?></div>
        <div class="info"><strong>Gender:</strong> <?= $student['Gender'] ?></div>
        <div class="info"><strong>Class/Grade:</strong> <?= $student['Class'] ?></div>
        <div class="info"><strong>School:</strong> <?= $student['SchoolName'] ?></div>

        <hr>

        <!-- Parent Details -->
        <div class="section-title">👪 Parent/Guardian Details</div>
        <div class="info"><strong>Name:</strong> <?= $student['ParentName'] ?></div>
        <div class="info"><strong>Relationship:</strong> <?= $student['Relationship'] ?></div>
        <div class="info"><strong>Contact Number:</strong> <?= $student['ContactNo'] ?></div>
        <div class="info"><strong>Email:</strong> <?= $student['Email'] ?></div>

        <hr>

        <!-- Course Interest -->
        <div class="section-title">📚 Course / Subject Interest</div>
        <div class="info"><strong>Subjects Interested In:</strong>
          <?php
          $subjects = explode(',', $student['Subjects']);
          foreach ($subjects as $subject) {
            echo '<span class="badge bg-success badge-subject">' . htmlspecialchars($subject) . '</span>';
          }
          ?>
        </div>
        <div class="info"><strong>Preferred Batch Timing:</strong> <?= $student['BatchTime'] ?></div>
        <div class="info"><strong>Mode of Learning:</strong> <?= $student['Mode'] ?></div>

        <hr>

        <!-- Address -->
        <div class="section-title">🏡 Address Details</div>
        <div class="info"><strong>Address:</strong> <?= $student['Address'] ?></div>
        <div class="info"><strong>City:</strong> <?= $student['City'] ?></div>
        <div class="info"><strong>Pincode:</strong> <?= $student['Pincode'] ?></div>

        <hr>

        <!-- Additional Info -->
        <div class="section-title">💬 Additional Information</div>
        <div class="info"><strong>Source:</strong> <?= $student['Source'] ?></div>
        <div class="info"><strong>Any Specific Requirements or Questions?:</strong> <?= $student['Message'] ?></div>

      </div>
    </div>
  </div>

</body>

</html>
