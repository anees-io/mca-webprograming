<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "aneess";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $book_no = trim($_POST['book_no']);
    $title = trim($_POST['title']);
    $edition = trim($_POST['edition']);
    $publisher = trim($_POST['publisher']);

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO book_details (Book_no, Title, Edition, Publisher) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $book_no, $title, $edition, $publisher);

    try {
        if ($stmt->execute()) {
            $safe_book_no = htmlspecialchars($book_no, ENT_QUOTES, 'UTF-8');
            $message = "<p class='msg success'>✅ Book added successfully!<br>📘 Book No: <b>{$safe_book_no}</b></p>";
        }
    } catch (mysqli_sql_exception $e) {
        // Handle duplicate primary key error (MySQL error code 1062)
        if ($e->getCode() === 1062) {
            $message = "<p class='msg error'>❌ Book No <b>" . htmlspecialchars($book_no) . "</b> already exists.</p>";
        } else {
            $message = "<p class='msg error'>❌ Error inserting data: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            text-align: center;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 50%;
            min-width: 350px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #e0e0e0;
        }
        .form-table td:first-child {
            font-weight: bold;
            width: 35%;
        }
        input[type="text"], input[type="number"] {
            width: 95%;
            padding: 5px;
        }
        .center {
            text-align: center;
        }
        .msg {
            font-weight: bold;
            margin-bottom: 15px;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

    <h2>BOOK INFORMATION</h2>

    <!-- Display feedback message -->
    <?php echo $message; ?>

    <!-- Form to Add Book -->
    <form method="post" action="">
        <table class="form-table">
            <tr>
                <td>Book No:</td>
                <td><input type="number" name="book_no" required></td>
            </tr>
            <tr>
                <td>Title:</td>
                <td><input type="text" name="title" required></td>
            </tr>
            <tr>
                <td>Edition:</td>
                <td><input type="text" name="edition" required></td>
            </tr>
            <tr>
                <td>Publisher:</td>
                <td><input type="text" name="publisher" required></td>
            </tr>
            <tr>
                <td colspan="2" class="center">
                    <input type="submit" name="submit" value="Add Book">
                </td>
            </tr>
        </table>
    </form>

    <br><hr><br>

    <!-- Display All Books -->
    <h3>All Book Details</h3>

    <table>
        <tr>
            <th>Book No</th>
            <th>Title</th>
            <th>Edition</th>
            <th>Publisher</th>
        </tr>

        <?php
        $result = $conn->query("SELECT Book_no, Title, Edition, Publisher FROM book_details ORDER BY Book_no ASC");

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['Book_no'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row['Title'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row['Edition'], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row['Publisher'], ENT_QUOTES, 'UTF-8') . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='center'>No books found</td></tr>";
        }

        $conn->close();
        ?>
    </table>

</body>
</html>

