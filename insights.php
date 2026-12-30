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
    <title>AIMORA | Insights</title>
    <link rel="stylesheet" href="insights.css">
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

            <a href="habits.php" class="nav-item">
                <img src="./images/Repeat.svg" alt="">
                <span>Habits</span>
            </a>

            <a href="insights.php" class="nav-item active">
                <img src="./images/bookmark.svg" alt="">
                <span>Insights</span>
            </a>
        </nav>

        <div class="sidebar-decoration">
            <img src="./images/sidebar-decoration.png" alt="">
        </div>
    </aside>

    <main class="insights-main">

        <header class="page-header">
            <div>
                <h1>Your Progress</h1>
                <p>A clear view of your growth and achievements.</p>
            </div>

            <div class="header-date">
                <strong id="insights-current-date"></strong>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <h3>Complete Tasks</h3>
                <strong id="insights-completed-tasks">0</strong>            
            </div>

            <div class="stat-card">
                <h3>Active Goals</h3>
                <strong id="insights-active-goals">0</strong>            
            </div>

            <div class="stat-card">
                <h3>Active Habits</h3>
                <strong id="insights-active-habits">0</strong>            
            </div>
        </section>

        <section class="weekly-section">
            <h2>Weekly Overview</h2>

            <div class="weekly-card">
                <h3>Your activity this week</h3>

                <div class="bar-chart">
                    <div class="chart-y-labels">
                        <span>100%</span>
                        <span>50%</span>
                        <span>0%</span>
                    </div>

                    <div class="chart-content">
                        <div class="chart-grid-lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <div class="bars">
                            <div class="bar-item">
                                <span class="bar-value">60%</span>
                                <div class="bar bar-1"></div>
                                <span class="bar-day">Sat</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">50%</span>
                                <div class="bar bar-2"></div>
                                <span class="bar-day">Sun</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">40%</span>
                                <div class="bar bar-3"></div>
                                <span class="bar-day">Mon</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">55%</span>
                                <div class="bar bar-4"></div>
                                <span class="bar-day">Tue</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">65%</span>
                                <div class="bar bar-5"></div>
                                <span class="bar-day">Wed</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">35%</span>
                                <div class="bar bar-6"></div>
                                <span class="bar-day">Thu</span>
                            </div>

                            <div class="bar-item">
                                <span class="bar-value">80%</span>
                                <div class="bar bar-7"></div>
                                <span class="bar-day">Fri</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bottom-grid">

            <div class="goal-progress-card">
                <h2>Goal Progress</h2>
                <p>Overall Progress</p>

                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>

                <span class="progress-value">50%</span>
            </div>

            <div class="habit-consistency-card">
                <h2>Habit Consistency</h2>
                <p>Your weekly habit activity</p>

                <div class="line-chart">
                    <svg viewBox="0 0 420 125" preserveAspectRatio="none">
                        <line x1="10" y1="105" x2="410" y2="105" class="line-baseline"/>

                        <polyline
                            points="10,78 72,56 132,73 192,40 252,57 312,25 372,47"
                            class="habit-line"
                        />

                        <circle cx="10" cy="78" r="4"/>
                        <circle cx="72" cy="56" r="4"/>
                        <circle cx="132" cy="73" r="4"/>
                        <circle cx="192" cy="40" r="4"/>
                        <circle cx="252" cy="57" r="4"/>
                        <circle cx="312" cy="25" r="4"/>
                        <circle cx="372" cy="47" r="4"/>
                    </svg>
                </div>

                <div class="line-days">
                    <span>Sat</span>
                    <span>Sun</span>
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                </div>
            </div>

        </section>

    </main>
</div>
<script src="./script.js"></script>
</body>
</html>