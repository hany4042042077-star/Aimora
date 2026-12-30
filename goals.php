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
    <title>AIMORA | My Goals</title>
    <link rel="stylesheet" href="goals.css?v=2">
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

            <a href="goals.php" class="nav-item active">
                <img src="./images/Compass.svg" alt="">
                <span>Goals</span>
            </a>

            <a href="habits.php" class="nav-item">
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


    <main class="goals-main">

        <header class="page-header">
            <div>
                <h1>My Goals</h1>
                <p>Set your goals, track your progress, and make things happen.</p>
            </div>

            <div class="date-box">
                <span id="current-date">December 21, 2026</span>
            </div>
        </header>


        <div class="add-label">+ Add New Goal</div>


        <div class="goals-layout">

            <div class="left-column">

                <section class="goal-form">

                    <input type="text" id="goal-title" placeholder="Enter your goal...">
                    <textarea id="goal-description" placeholder="Describe your goal..."></textarea>
                    <input type="number" id="goal-progress" min="0" max="100" value="0" placeholder="Progress (0-100%)">                    
                    <div class="form-bottom">
                        <input type="text" id="goal-deadline" placeholder="Set deadline">                        
                        <button type="button" id="add-goal-btn">Add Goal</button>                    
                        <button type="button" id="cancel-edit-btn" style="display: none;">Cancel Edit</button>                    
                    </div>

                </section>


                <section class="active-goals">

                    <h2>My Active Goals</h2>

                    <div class="empty-goals" id="empty-goals">                        
                        <p>No active goals yet</p>
                        <span>Start by creating your first goal above.</span>
                    </div>

                </section>

            </div>


            <div class="right-column">

                <section class="focus-card">
                    <h2>Goal Focus</h2>
                    <p>Small steps create<br> meaningful progress</p>
                    <div class="focus-icon">
                        <svg viewBox="0 0 32 32" width="32" height="32"
                             fill="none" stroke="#C29A4E" stroke-width="2.2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="16" cy="16" r="13"/>
                            <path d="M16 5.5V10 M16 22V26.5 M5.5 16H10 M22 16H26.5"/>
                            <circle cx="16" cy="16" r="3"/>
                        </svg>
                    </div>                </section>


                <section class="milestones-card">
                    <h2>Goal Milestones</h2>
                    <p>Break big goals into smaller<br> steps</p>

                    <div class="milestone">
                        <span class="dot green"></span>
                        <span>Set a clear target</span>
                    </div>

                    <div class="milestone">
                        <span class="dot gold"></span>
                        <span>Create small steps</span>
                    </div>

                    <div class="milestone">
                        <span class="dot blue"></span>
                        <span>Track your progress</span>
                    </div>
                </section>


                <section class="reminder-card">
                    <h2>Goal Reminder</h2>
                    <p>Stay focus on what matters<br> most.</p>
                    <span class="star">☆</span>
                </section>

            </div>

        </div>

    </main>

</div>
<div id="goal-delete-modal" class="goal-modal">
    <div class="goal-modal-content">
        <h3>Delete Goal?</h3>
        <p>Are you sure you want to delete this goal?</p>

        <div class="goal-modal-actions">
            <button id="confirm-goal-delete">Delete</button>
            <button id="cancel-goal-delete">Cancel</button>
        </div>
    </div>
</div>
<script src="./script.js"></script>
</body>
</html>