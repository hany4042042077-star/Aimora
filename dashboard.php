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
    <title>AIMORA | Dashboard</title>
    <link rel="stylesheet" href="./dashboard.css">
</head>
<body>

<div class="dashboard-layout">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="./images/aimora-lotus.png" alt="AIMORA Logo">
            <span class="brand-name">AIMORA</span>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.html" class="nav-item active">
                <img class="nav-icon" src="./images/Home.svg" alt="">               
                <span>Home</span>
            </a>

            <a href="daily-planner.php" class="nav-item">
                <img class="nav-icon" src="./images/Calendar.svg" alt="">               
                <span>Daily Planner</span>
            </a>

            <a href="goals.php" class="nav-item">
                <img class="nav-icon" src="./images/Compass.svg" alt="">               
                <span>Goals</span>
            </a>

            <a href="habits.php" class="nav-item">
                <img class="nav-icon" src="./images/Repeat.svg" alt="">               
                <span>Habits</span>
            </a>

            <a href="insights.php" class="nav-item">
                <img class="nav-icon" src="./images/bookmark.svg" alt="">                
                <span>Insights</span>
            </a>
        </nav>

        <div class="sidebar-decoration">
            <img src="./images/sidebar-decoration.png" alt="">
        </div>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div class="welcome-heading">
                <h1 id="greeting">Good morning!</h1>                
                <p>Every small step brings you closer to your dreams.</p>
            </div>

            <div class="header-date">
                <span>Today</span>
                <strong id="current-date">December 23, 2026</strong>
            </div>
        </header>

        <section class="dashboard-content">

            <div class="dashboard-left">

                <div class="dashboard-cards">

                    <article class="dashboard-card focus-card">
                        <div class="card-heading">
                            <h2>Today's Focus</h2>
                            <span class="card-icon">✦</span>
                        </div>

                        <p class="card-subtitle">Make today meaningful</p>

                        <div class="focus-list">
                            <label class="focus-item">
                                <input type="checkbox" checked>
                                <span>Complete important tasks</span>
                            </label>
                        
                            <label class="focus-item">
                                <input type="checkbox">
                                <span>Stay focused on priorities</span>
                            </label>
                        
                            <label class="focus-item">
                                <input type="checkbox">
                                <span>Make time for yourself</span>
                            </label>
                        </div>                            
                        
                        
                    </article>

                    <article class="dashboard-card goals-card">
                        <div class="card-heading">
                            <h2>Goals Overview</h2>
                            <span class="card-icon">◎</span>
                        </div>

                        <p class="card-subtitle">Your dreams in progress</p>

                        <div class="goal-stat">
                            <strong>04</strong>
                            <span>Active Goals</span>
                        </div>

                        <div class="progress-label">
                            <span>Overall Progress</span>
                            <strong>65%</strong>
                        </div>

                        <div class="progress-track">
                            <div class="progress-fill" style="width:65%"></div>
                        </div>
                    </article>
                    <article class="dashboard-card habit-card">
                        <div class="card-heading">
                            <h2>Habit Tracker</h2>
                            <span class="card-icon">✧</span>
                        </div>

                        <p class="card-subtitle">Build your best routine</p>

                        <div class="habit-stat">
                            <strong>03</strong>
                            <span>Active Habits</span>
                        </div>

                        <div class="habit-days">
                            <span class="completed">M</span>
                            <span class="completed">T</span>
                            <span class="completed">W</span>
                            <span>T</span>
                            <span>F</span>
                            <span>S</span>
                            <span>S</span>
                        </div>
                    </article>

                    <article class="dashboard-card weekly-card">
                        <div class="card-heading">
                            <h2>Weekly Progress</h2>
                            <span class="card-icon">◷</span>
                        </div>

                        <p class="card-subtitle">Your productivity this week</p>

                        <div class="weekly-stat">
                            <strong>78%</strong>
                            <span>Weekly Completion</span>
                        </div>

                        <div class="progress-track">
                            <div class="progress-fill" style="width:78%"></div>
                        </div>
                    </article>

                </div>

                <section class="schedule-card">
                    <div class="section-heading">
                        <h2>Today's Schedule</h2>
                        <a href="daily-planner.php">View All →</a>
                    </div>

                    <div class="schedule-item">
                        <span class="schedule-time">09:00 AM</span>
                        <span class="schedule-dot"></span>
                        <div>
                            <strong>Morning Planning</strong>
                            <p>Organize your day</p>
                        </div>
                    </div>

                    <div class="schedule-item">
                        <span class="schedule-time">11:00 AM</span>
                        <span class="schedule-dot"></span>
                        <div>
                            <strong>Focused Work</strong>
                            <p>Work on your priorities</p>
                        </div>
                    </div>

                    <div class="schedule-item">
                        <span class="schedule-time">02:00 PM</span>
                        <span class="schedule-dot"></span>
                        <div>
                            <strong>Personal Time</strong>
                            <p>Take a refreshing break</p>
                        </div>
                    </div>
                </section>

            </div>

            <div class="dashboard-right">

                <section class="notebook-card">
                    <img
                    src="./images/Group 4.png"                        
                    alt="AIMORA Notebook"
                        class="notebook-image"
                    >
                </section>                    
                

                    <section class="quick-actions-card">
                    <h2>Quick Actions</h2>
                    <a href="daily-planner.php" class="quick-action">
                        <span>＋</span>
                        <span>Add New Task</span>
                    </a>

                    <a href="goals.php" class="quick-action">
                        <span>◎</span>
                        <span>Set a New Goal</span>
                    </a>

                    <a href="habits.php" class="quick-action">
                        <span>✧</span>
                        <span>Track a Habit</span>
                    </a>
                </section>

            </div>

        </section>

        

    </main>

</div>

<script src="./script.js"></script>
</body>
</html>