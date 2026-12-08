<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Tracker - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="STK-20250918-WA0001 (3).webp" alt="College Logo">
            <h2>College Tracker</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#dashboard" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> <span>Appointments</span></a></li>
            <li><a href="labs.php"><i class="fas fa-flask"></i> <span>Labs</span></a></li>
            <li><a href="classrooms.php"><i class="fas fa-chalkboard"></i> <span>Classrooms</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-header">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
            <div class="user-profile">
                <img src="college.jpg" alt="User">
                <div>
                    <h4><?php echo $_SESSION['user']; ?></h4>
                    <p>Student</p>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-cards" id="dashboard">
            <div class="card">
                <div class="card-icon" style="background-color: rgba(58, 143, 188, 0.2); color: var(--secondary);">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="card-info">
                    <h3>5</h3>
                    <p>Upcoming Appointments</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="background-color: rgba(245, 166, 35, 0.2); color: var(--accent);">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="card-info">
                    <h3>3</h3>
                    <p>Lab Sessions</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="background-color: rgba(40, 167, 69, 0.2); color: var(--success);">
                    <i class="fas fa-book"></i>
                </div>
                <div class="card-info">
                    <h3>2</h3>
                    <p>Extra Classes</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="background-color: rgba(220, 53, 69, 0.2); color: var(--danger);">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="card-info">
                    <h3>1</h3>
                    <p>Pending Requests</p>
                </div>
            </div>
        </div>

        <!-- Branch Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Select Branch</h2>
                <p>Choose your department</p>
            </div>
            <div class="branches-grid">
                <div class="branch-card"><i class="fas fa-laptop-code"></i><h3>CSE</h3><p>12 Faculty</p></div>
                <div class="branch-card"><i class="fas fa-bolt"></i><h3>EEE</h3><p>8 Faculty</p></div>
                <div class="branch-card"><i class="fas fa-cogs"></i><h3>Mechanical</h3><p>10 Faculty</p></div>
                <div class="branch-card"><i class="fas fa-atom"></i><h3>Civil</h3><p>7 Faculty</p></div>
            </div>
        </div>
    </div>
<script>
document.querySelectorAll('.branch-card').forEach(card=>{
    card.addEventListener('click', ()=>{
        alert('You selected ' + card.querySelector('h3').textContent + ' branch');
    });
});
</script>
</body>
</html>
