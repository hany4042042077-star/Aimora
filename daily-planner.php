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
    <title>AIMORA | Daily Planner</title>
    <link rel="stylesheet" href="./daily-planner.css">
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

            <a href="daily-planner.php" class="nav-item active">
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

            <a href="insights.php" class="nav-item">
                <img src="./images/bookmark.svg" alt="">
                <span>Insights</span>
            </a>

        </nav>

        <div class="sidebar-decoration">
            <img src="./images/sidebar-decoration.png" alt="">
        </div>

    </aside>


    <main class="dashboard-main daily-main">

        <header class="daily-header">

            <div>
                <h1>Daily Planner</h1>
                <p>Make time for what matters.</p>
            </div>

            <div class="header-date">
                <span>Today</span>
                <strong id="daily-current-date"></strong>
            </div>
        </header>


        <section class="daily-content">

            <div class="daily-left">

                <section class="task-form-card">

                    <h2>+ Add New Task</h2>

                    <p>Your next move starts here.</p>

                    <input
                        type="text"
                        id="task-input"
                        placeholder="Enter your task..."
                    >

                    <div class="task-form-bottom">

                        <select id="task-priority">
                            <option value="">Select Priority...</option>
                            <option value="High">High Priority</option>
                            <option value="Medium">Medium Priority</option>
                            <option value="Low">Low Priority</option>
                        </select>

                        <input
                            type="date"
                            id="task-date"
                            aria-label="Select date"
                        >

                        <button id="add-task-btn" type="button">
                            Add Task
                        </button>

                    </div>

                </section>


                <section class="today-card">

                    <h2>Today's Tasks</h2>

                    <div id="today-tasks" class="empty-tasks">
                        No tasks yet
                    </div>

                </section>


                <section class="daily-progress-card">

                    <h2>Daily Progress</h2>

                    <div class="progress-circles">
                    
                        <div class="progress-item">
                            <div id="completed-progress" class="progress-circle completed-circle">
                                <span>50%</span>
                            </div>
                            <p>Completed</p>
                        </div>
                    
                        <div class="progress-item">
                            <div id="in-progress-progress" class="progress-circle progress-gold">
                                <span>30%</span>
                            </div>
                            <p>In Progress</p>
                        </div>
                    
                        <div class="progress-item">
                            <div id="planned-progress" class="progress-circle progress-green">
                                <span>20%</span>
                            </div>
                            <p>Planned</p>
                        </div>
                    
                    </div>


                <section class="reflection-card">

                    

                    <h2>Daily Reflection</h2>

                    <div class="reflection-input">
                        <textarea
                        id="daily-reflection"
                        placeholder="What went well today? What can you improve tomorrow?"
                    ></textarea>


                        <span class="reflection-icon">✎</span>
                    </div>

                </section>

            </div>


            <div class="daily-right">

                <section class="week-card">

                    <h2>This Week</h2>

                    <div class="week-days">
                        <span>Sat</span>
                        <span>Sun</span>
                        <span>Mon</span>
                        <span>Tue</span>
                        <span>Wed</span>
                        <span>Thu</span>
                        <span>Fri</span>
                    </div>

                    <div class="week-dates">
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                        <span class="week-date"></span>
                    </div>

                    <p class="persian-date">1405 Jul 28</p>

                </section>


                <section class="upcoming-card">
                    <h2>Upcoming Tasks</h2>
                    <div id="upcoming-tasks"></div>
                </section>
                </div>

        </section>
        

    </main>

</div>

<script src="./script.js"></script>

<div id="edit-modal" class="edit-modal">
    <div class="edit-modal-content">

        <h2>Edit Task</h2>
        <p>Make changes to your task.</p>

        <label for="edit-title">Task Title</label>
        <input type="text" id="edit-title" placeholder="Enter task title">

        <label for="edit-priority">Priority</label>
        <select id="edit-priority">
            <option value="">Select Priority</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select>

        <label for="edit-date">Date</label>
        <input type="date" id="edit-date">

        <div class="edit-modal-buttons">
            <button type="button" id="save-edit-btn">Save Changes</button>
            <button type="button" id="cancel-edit-btn">Cancel</button>
        </div>

    </div>
</div>

</body>
</html>