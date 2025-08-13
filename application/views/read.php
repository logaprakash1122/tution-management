<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>User Table</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f4f8;
      padding: 40px;
    }

    table {
      width: 80%;
      margin: 0 auto;
      border-collapse: collapse;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
    }

    th,
    td {
      padding: 16px 20px;
      text-align: left;
    }

    th {
      background-color: #007acc;
      color: white;
      font-size: 18px;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #e0f0ff;
    }

    caption {
      caption-side: top;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      padding: 10px;
      color: #333;
    }

    .btn {
      display: inline-block;
      padding: 6px 12px;
      background-color: #28a745;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      font-size: 14px;
      border: none;
      transition: background-color 0.2s ease;
    }

    .btn:hover {
      background-color: #218838;
      color: white;
    }
  </style>
</head>

<body>

  <table>
    <caption>User Data</caption>
    <thead>
      <t>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Update</th>
        </tr>
    </thead>
    <tbody>
    <?php
  $i = 1;
  foreach ($data as $row) {
    echo "<tr>";
    echo "<td>" . $i . "</td>";
    echo "<td>" . $row->first_name . "</td>";
    echo "<td>" . $row->last_name . "</td>";
    echo "<td>" . $row->email . "</td>";
    echo "<td><a class=btn href='" . base_url('Crud2/update_record?id=' . $row->id) . "'>update</a></td>";
    echo "</tr>";
    $i++;
  }
?>
    </tbody>
  </table>

</body>

</html>