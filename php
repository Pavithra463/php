<!DOCTYPE html>
<html>
<head>
    <title>Insert data in mysql database</title>
</head>
<body>
    <center>
        <h2>Insert Employee Data</h2>
        <form method="post" action="process.php">
            <table>
                <tr>
                    <td>First Name</td>
                    <td><input type="text" name="first_name" required></td>
                </tr>
                <tr>
                    <td>Last Name</td>
                    <td><input type="text" name="last_name" required></td>
                </tr>
                <tr>
                    <td>User City</td>
                    <td><input type="text" name="city" required></td>
                </tr>
                <tr>
                    <td>Email id</td>
                    <td><input type="email" name="email" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="SAVE">
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>
php1..
 <?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get data from form
$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$city_name = $_POST['city_name'] ?? '';
$email = $_POST['email'] ?? '';

// Connect to MySQL
$con = mysqli_connect("localhost", "root", "", "registration");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare insert query
$sql = "INSERT INTO student (first_name, last_name, city_name, email) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($con));
}

// Bind and execute
mysqli_stmt_bind_param($stmt, "ssss", $first_name, $last_name, $city_name, $email);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Values added Successfully!<br><br>";
    echo "First Name: " . htmlspecialchars($first_name) . "<br>";
    echo "Last Name: " . htmlspecialchars($last_name) . "<br>";
    echo "City: " . htmlspecialchars($city_name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
} else {
    echo "❌ Execute failed: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
 php2
<?php
// Connect to MySQL
$con = mysqli_connect("localhost", "root", "", "registration");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Run query
$sql = "SELECT * FROM student";
$result = mysqli_query($con, $sql);

// Check if query worked
if ($result === false) {
    die("Query failed: " . mysqli_error($con));
}

// Start HTML output
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Records</title>
  <style>
    table { border-collapse: collapse; width: 70%; margin: 20px auto; }
    td, th { border: 1px solid #ccc; padding: 10px; text-align: center; }
    .even { background-color: #f2f2f2; }
    .odd { background-color: #fff; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Student Records</h2>
  <table>
    <tr>
      <th>First Name</th>
      <th>Last Name</th>
      <th>City</th>
      <th>Email ID</th>
    </tr>

<?php
if (mysqli_num_rows($result) > 0) {
    $i = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $classname = ($i % 2 == 0) ? "even" : "odd";
        echo "<tr class='{$classname}'>";
        echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["city_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "</tr>";
        $i++;
    }
} else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
}
mysqli_close($con);
?>
  </table>
</body>
</html>
