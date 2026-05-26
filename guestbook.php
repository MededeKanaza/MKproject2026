<?php
// =========================
// DATABASE CONNECTION
// =========================
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    "fdb1031.laromanahost.com",
    "4754166_fortanssemble",
    "Strongtogether@2026",
    "4754166_fortanssemble"
);

$conn->set_charset("utf8mb4");

// =========================
// ADD MESSAGE
// =========================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_message'])) {

    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($message)) {

        $stmt = $conn->prepare(
            "INSERT INTO guestbook (name, message) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $name, $message);
        $stmt->execute();
        $stmt->close();
    }

    // Prevent duplicate form submit
    header("Location: guestbook.php");
    exit;
}

// =========================
// DELETE MESSAGE (SAFE)
// =========================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {

    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM guestbook WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: guestbook.php");
    exit;
}

// =========================
// FETCH DATA
// =========================
$result = $conn->query(
    "SELECT * FROM guestbook ORDER BY created_at DESC"
);

$count = $conn->query(
    "SELECT COUNT(*) AS c FROM students"
)->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Guest Book | Strong Together</title>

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
   PAGE CONTENT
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

input,
textarea{
    width:100%;
    padding:14px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:12px;
    font-size:1rem;
    resize:vertical;
}

textarea{
    min-height:120px;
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

/* =========================
   MESSAGE BOX
========================= */
.msg{
    background:#f8fffa;
    border-left:5px solid #22c55e;
    padding:18px;
    margin-top:15px;
    border-radius:12px;
}

.msg strong{
    color:#166534;
    font-size:1.05rem;
}

.msg-time{
    color:#666;
    font-size:0.9rem;
    margin-top:8px;
}

.delete-form{
    margin-top:12px;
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
        <a href="paycheck.html">Salary Calculator</a>
        <a href="mortgage.html">Mortgage Calculator</a>
        <a href="guestbook.php" class="active">Guest Book</a>
        <a href="Student_Directory.php">Student Directory</a>
        <a href="book_finder.php">Book Finder</a>
    </div>

</nav>

<!-- =========================
     CONTENT
========================= -->
<div class="container">

<h1>Guest Book</h1>

<div class="box">
    <strong>Total Students:</strong> <?php echo $count; ?>
</div>

<!-- MESSAGE FORM -->
<div class="box">

<form method="POST">

    <input
        type="text"
        name="name"
        placeholder="Your Name"
        required
    >

    <textarea
        name="message"
        placeholder="Write your message..."
        required
    ></textarea>

    <button type="submit" name="submit_message">
        Submit Message
    </button>

</form>

</div>

<!-- MESSAGES -->
<div class="box">

<h2>Messages</h2>

<?php if ($result->num_rows > 0): ?>

    <?php while($row = $result->fetch_assoc()): ?>

        <div class="msg">

            <strong>
                <?php echo htmlspecialchars($row['name']); ?>
            </strong>

            <br><br>

            <?php echo nl2br(htmlspecialchars($row['message'])); ?>

            <?php if(isset($row['created_at'])): ?>
                <div class="msg-time">
                    <?php echo htmlspecialchars($row['created_at']); ?>
                </div>
            <?php endif; ?>

            <!-- SAFE DELETE -->
            <form
                method="POST"
                class="delete-form"
                onsubmit="return confirm('Delete this message?');"
            >
                <input
                    type="hidden"
                    name="delete_id"
                    value="<?php echo $row['id']; ?>"
                >

                <button
                    type="submit"
                    class="delete-btn"
                >
                    Delete
                </button>
            </form>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No messages yet.</p>

<?php endif; ?>

</div>

</div>

<!-- =========================
     FOOTER
========================= -->
<footer>
    Strong Together © Designed by Medede Kanaza
</footer>

</body>
</html>

<?php $conn->close(); ?>