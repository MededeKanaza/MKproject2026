<?php
$conn = new mysqli(
    "fdb1031.laromanahost.com",
    "4754166_fortanssemble",
    "Strongtogether@2026",
    "4754166_fortanssemble"
);

$students = $conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'];
$messages = $conn->query("SELECT COUNT(*) AS c FROM guestbook")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Finder | Strong Together</title>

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

.search-area{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

input{
    flex:1;
    min-width:250px;
    padding:14px;
    border:1px solid #ccc;
    border-radius:12px;
    font-size:1rem;
}

button{
    padding:14px 24px;
    background:#22c55e;
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

button:hover{
    background:#16a34a;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
    margin-top:10px;
}

.card{
    background:#f8fffa;
    padding:15px;
    border-radius:14px;
    border:1px solid #d1fae5;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}

.card strong{
    display:block;
    margin-bottom:8px;
    color:#166534;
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
        <a href="guestbook.php">Guest Book</a>
        <a href="Student_Directory.php">Student Directory</a>
        <a href="book_finder.php" class="active">Book Finder</a>
    </div>

</nav>

<!-- =========================
     CONTENT
========================= -->
<div class="container">


<h1>Book Finder</h1>

<div class="box">
    <strong>Students:</strong> <?php echo $students; ?> |
    <strong>Messages:</strong> <?php echo $messages; ?>
</div>

<div class="box">
    <div class="search-area">
        <input id="q" placeholder="Search books...">
        <button onclick="search()">Search</button>
    </div>
</div>

<div class="box">
    <div id="results"></div>
</div>

</div>

<!-- =========================
     FOOTER
========================= -->
<footer>
    Strong Together © Designed by Medede Kanaza
</footer>

<script>
async function search(){

    let q = document.getElementById("q").value.trim();
    let r = document.getElementById("results");

    if(q === ""){
        r.innerHTML = "Please enter a book title.";
        return;
    }

    r.innerHTML = "Loading...";

    try{

        let res = await fetch(
            "https://openlibrary.org/search.json?q="
            + encodeURIComponent(q)
            + "&limit=10"
        );

        let data = await res.json();

        if(data.docs.length === 0){
            r.innerHTML = "No books found.";
            return;
        }

        let html = "<div class='grid'>";

        data.docs.forEach(b => {

            html += `
            <div class='card'>
                <strong>${b.title || "No title"}</strong>
                ${b.author_name?.[0] || "Unknown Author"}
            </div>
            `;
        });

        html += "</div>";

        r.innerHTML = html;

    }catch(error){

        r.innerHTML = "Error loading books.";

    }
}
</script>

</body>
</html>