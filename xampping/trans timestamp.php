<?php
// Database connection
$host = "localhost";
$user = "your_db_username";
$password = "your_db_password";
$database = "your_database_name";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch transactions
$sql = "SELECT transaction_number, customer_name, amount, status, created_at FROM transactions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Status</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #333;
            color: white;
        }
        .complete { color: green; font-weight: bold; }
        .incomplete { color: orange; font-weight: bold; }
        .canceled { color: red; font-weight: bold; }
        .reversed { color: purple; font-weight: bold; }
    </style>
</head>
<body>

<h2>Transaction Status Table</h2>

<table>
    <tr>
        <th>Transaction Number</th>
        <th>Customer Name</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['transaction_number']) . "</td>";
            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
            echo "<td>$" . number_format($row['amount'], 2) . "</td>";
            echo "<td class='" . $row['status'] . "'>" . strtoupper($row['status']) . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No transactions found</td></tr>";
    }
    ?>

</table>

</body>
</html>

<?php
$conn->close();
?>
