<?php
// =====================
// DATABASE CONNECTION
// =====================
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    "fdb1031.laromanahost.com",
    "4754166_fortanssemble",
    "Strongtogether@2026",
    "4754166_fortanssemble"
);

$conn->set_charset("utf8mb4");

// =====================
// ADD STUDENT
// =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_student'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!empty($name) && !empty($email) && !empty($course)) {

        // CHECK DUPLICATE EMAIL
        $check = $conn->prepare(
            "SELECT id FROM students WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {

            $stmt = $conn->prepare(
                "INSERT INTO students (name, email, course)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $course
            );

            $stmt->execute();
            $stmt->close();
        }

        $check->close();
    }

    header("Location: Student_Directory.php");
    exit;
}

// =====================
// DELETE STUDENT
// =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {

    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare(
        "DELETE FROM students WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: Student_Directory.php");
    exit;
}

// =====================
// FETCH STUDENTS
// =====================
$result = $conn->query(
    "SELECT * FROM students ORDER BY id DESC"
);

$count = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Student Directory | Strong Together</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#f0fdf4;
    color:#14532d;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

/* =========================
   STRONG TOGETHER NAVBAR
========================= */
.navbar{
    background:#eef6ef;
    padding:22px 28px;
    border-bottom:4px solid #22c55e;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.logo{
    font-size:2.5rem;
    font-weight:900;
    color:#14532d;
}

.logo span{
    color:#22c55e;
}

.nav-links{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:18px;
}

.nav-links a{
    text-decoration:none;
    color:#14532d;
    font-weight:700;
    font-size:1rem;
    padding:16px 22px;
    border-radius:40px;
    transition:0.3s;
}

.nav-links a:hover{
    background:#22c55e;
    color:white;
}

.nav-links a.active{
    background:#22c55e;
    color:white;
}

/* =========================
   CONTENT
========================= */
.container{
    max-width:1100px;
    width:100%;
    margin:auto;
    padding:25px;
    flex:1;
}

h1{
    margin-bottom:20px;
    font-size:2rem;
}

.box{
    background:white;
    padding:20px;
    margin-top:20px;
    border-radius:18px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

input{
    width:100%;
    padding:14px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:12px;
    font-size:1rem;
}

button{
    background:#22c55e;
    color:white;
    border:none;
    padding:14px;
    width:100%;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
    font-size:1rem;
    transition:0.3s;
}

button:hover{
    background:#16a34a;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th{
    background:#dcfce7;
    color:#14532d;
    padding:14px;
    text-align:left;
}

td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fffa;
}

.delete-btn{
    background:#dc2626;
    width:auto;
    padding:10px 18px;
    border-radius:10px;
}

.delete-btn:hover{
    background:#b91c1c;
}

/* =========================
   FOOTER
========================= */
footer{
    background:#14532d;
    color:white;
    text-align:center;
    padding:18px;
    margin-top:auto;
}

/* =========================
   MOBILE
========================= */
@media(max-width:900px){

    .navbar{
        flex-direction:column;
        align-items:flex-start;
    }

    .nav-links{
        width:100%;
        justify-content:flex-start;
    }

    .nav-links a{
        padding:12px 18px;
    }

    .logo{
        font-size:2rem;
    }

    table{
        display:block;
        overflow-x:auto;
    }
}

</style>

</head>

<body>

<!-- =========================
     NAVBAR
========================= -->
<nav class="navbar">

    <div class="logo">
        Strong <span>Together</span>
    </div>

    <div class="nav-links">
        <a href="index.html">Home</a>

        <a href="paycheck.html">
            Salary Calculator
        </a>

        <a href="mortgage.html">
            Mortgage Calculator
        </a>

        <a href="guestbook.php">
            Guest Book
        </a>

        <a href="Student_Directory.php"
           class="active">
           Student Directory
        </a>

        <a href="book_finder.php">
            Book Finder
        </a>
    </div>

</nav>

<!-- =========================
     CONTENT
========================= -->
<div class="container">

<h1>Student Directory</h1>

<!-- ADD STUDENT -->
<div class="box">

<form method="POST">

    <input type="hidden"
           name="add_student"
           value="1">

    <input type="text"
           name="name"
           placeholder="Student Name"
           required>

    <input type="email"
           name="email"
           placeholder="Student Email"
           required>

    <input type="text"
           name="course"
           placeholder="Course Name"
           required>

    <button type="submit">
        Add Student
    </button>

</form>

</div>

<!-- STUDENT TABLE -->
<div class="box">

<h2>
    Total Students:
    <?php echo $count; ?>
</h2>

<table>

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php if ($count > 0): ?>

    <?php while($row = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php
                echo htmlspecialchars($row['name']);
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars($row['email']);
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars($row['course']);
                ?>
            </td>

            <td>

                <form method="POST"
                      onsubmit="return confirm('Delete this student?');">

                    <input type="hidden"
                           name="delete_id"
                           value="<?php echo $row['id']; ?>">

                    <button class="delete-btn"
                            type="submit">
                            Delete
                    </button>

                </form>

            </td>

        </tr>

    <?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="4">
        No students found.
    </td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

<footer>
    Strong Together © Designed by Medede Kanaza
</footer>

</body>
</html>

<?php $conn->close(); ?>