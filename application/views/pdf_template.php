<html>
<head>
    <style>
        h1 { color: navy; }
        table { border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid black; padding: 6px; }
    </style>
</head>
<body>
    <h1><?= $title ?></h1>
    <p>Date: <?= date('Y-m-d') ?></p>
    
    <table>
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $item['name'] ?></td>
                <td><?= $item['amount'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
