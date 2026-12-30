<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIMORA | My Habits</title>
    <link rel="stylesheet" href="habits.css">
</head>
<body>

<div class="dashboard-layout">

    <aside class="sidebar">

        <div class="sidebar-logo">
            <img src="./images/aimora-lotus.png" alt="AIMORA Logo">
            <span class="brand-name">AIMORA</span>
        </div>

        <nav class="sidebar-nav">

            <a href="dashboard.html" class="nav-item">
                <img src="./images/Home.svg" alt="">
                <span>Home</span>
            </a>

            <a href="daily-planner.php" class="nav-item">
                <img src="./images/Calendar.svg" alt="">
                <span>Daily Planner</span>
            </a>

            <a href="goals.php" class="nav-item">
                <img src="./images/Compass.svg" alt="">
                <span>Goals</span>
            </a>

            <a href="habits.php" class="nav-item active">
                <img src="./images/Repeat.svg" alt="">
                <span>Habits</span>
            </a>

            <a href="insights.php" class="nav-item">
                <img src="./images/bookmark.svg" alt="">
                <span>Insights</span>
            </a>

        </nav>
        <div class="sidebar-decoration">
    <img src="./images/sidebar-decoration.png" alt="">
</div>        

    </aside>

    <main class="habits-main">

        <header class="page-header">
            <div>
                <h1>My Habits</h1>
                <p>Build better habits, one day at a time.</p>
            </div>

            <div class="header-date">
            
                <strong id="habits-current-date"></strong>
            </div>
        </header>

        <div class="add-label">+ Add New Habit</div>

        <div class="habits-layout">

            <div class="left-column">

                <section class="habit-form">
                    <input type="text" id="habit-name-input" placeholder="Enter your habit...">

                    <div class="form-bottom">
                    <input type="text" id="habit-frequency-input" placeholder="Select Frequency">                        
                    <button type="button" id="add-habit-button">Add Habit</button>                    
                </div>
                </section>

                <section class="active-habits">
                    <h2>My Active Habits</h2>

                    <div class="empty-habits">
                        <p>No habits yet</p>
                        <span>Start by adding your first habit above.</span>
                    </div>
                </section>

            </div>

            <div class="right-column">

                <section class="habit-focus-card">
                    <h2>Habit Focus</h2>
                    <p>Small habits make a big<br> difference.</p>

                    <div class="feather-icon">♧</div>
                </section>

                <section class="habit-tracker-card">
                    <h2>Habit Tracker</h2>
                    <p>Build consistency through<br> small daily actions.</p>

                    <h3>Weekly Rhythm</h3>

                    <div class="week-days">
                        <span>S</span>
                        <span>S</span>
                        <span>M</span>
                        <span>T</span>
                        <span>W</span>
                        <span>T</span>
                        <span>F</span>
                    </div>
                </section>

                <section class="habit-reminder-card">
                    <h2>Habit Reminder</h2>
                    <span class="star">☆</span>
                </section>

            </div>

        </div>

    </main>

</div>

<script src="./script.js"></script>
</body>
</html>