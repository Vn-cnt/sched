<?php

$conn = new mysqli("127.0.0.1","root","","v_map");

$result = $conn->query("SELECT * FROM date_requests ORDER BY created_at DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Responses</title>
    <style>
        table{
            border-collapse:collapse;
            width:100%;
        }

        th,td{
            border:1px solid #ccc;
            padding:10px;
        }

        th{
            background:#ff5e8a;
            color:white;
        }
    </style>
</head>

<body>

<h2>Date Responses</h2>

<table>

<tr>
    <th>Date</th>
    <th>Time</th>
    <th>Activity</th>
    <th>Note</th>
    <th>Submitted</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= htmlspecialchars($row['available_date']) ?></td>
    <td><?= htmlspecialchars($row['available_time']) ?></td>
    <td><?= htmlspecialchars($row['activity']) ?></td>
    <td><?= htmlspecialchars($row['additional_note']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>

<?php endwhile; ?>

</table>

</body>
</html>