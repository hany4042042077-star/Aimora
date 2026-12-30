document.addEventListener("DOMContentLoaded", function () {

    // ==============================
    // ELEMENTS
    // ==============================

    const taskInput = document.getElementById("task-input");
    const taskPriority = document.getElementById("task-priority");
    const taskDate = document.getElementById("task-date");
    const addTaskBtn = document.getElementById("add-task-btn");

    const todayTasks = document.getElementById("today-tasks");
    const upcomingTasks = document.getElementById("upcoming-tasks");

    const editModal = document.getElementById("edit-modal");
    const editTitle = document.getElementById("edit-title");
    const editPriority = document.getElementById("edit-priority");
    const editDate = document.getElementById("edit-date");

    const saveEditBtn = document.getElementById("save-edit-btn");
    const cancelEditBtn = document.getElementById("cancel-edit-btn");


    // ==============================
    // LOAD TASKS
    // ==============================

    let tasks = [];

    try {
        tasks = JSON.parse(localStorage.getItem("aimoraTasks")) || [];
        if (!Array.isArray(tasks)) tasks = [];
    } catch (error) {
        tasks = [];
    }

    let editingTaskIndex = null;


    // ==============================
    // DATE HELPER
    // ==============================

    function getTodayString() {
        const today = new Date();

        return today.getFullYear() + "-" +
            String(today.getMonth() + 1).padStart(2, "0") + "-" +
            String(today.getDate()).padStart(2, "0");
    }


    // ==============================
    // DAILY PROGRESS
    // ==============================

    function updateProgress() {

        const total = tasks.length;

        const completed = tasks.filter(
            task => task.completed
        ).length;

        const today = getTodayString();

        const planned = tasks.filter(task => {
            return !task.completed &&
                task.date &&
                task.date > today;
        }).length;

        const inProgress = total - completed - planned;

        const completedPercent = total
            ? Math.round(completed / total * 100)
            : 0;

        const inProgressPercent = total
            ? Math.round(inProgress / total * 100)
            : 0;

        const plannedPercent = total
            ? 100 - completedPercent - inProgressPercent
            : 0;

        const circles = [
            ["completed-progress", completedPercent, "#36766D"],
            ["in-progress-progress", inProgressPercent, "#C5A36A"],
            ["planned-progress", plannedPercent, "#71846A"]
        ];

        circles.forEach(([id, percent, color]) => {

            const circle = document.getElementById(id);

            if (!circle) return;

            const text = circle.querySelector("span");

            if (text) {
                text.textContent = percent + "%";
            }

            circle.style.background =
                `conic-gradient(${color} 0% ${percent}%, #D8DED3 ${percent}% 100%)`;

        });
    }


    // ==============================
    // UPDATE TASKS
    // ==============================

    function updateTasks() {

        localStorage.setItem(
            "aimoraTasks",
            JSON.stringify(tasks)
        );

        if (todayTasks) {
            todayTasks.innerHTML = "";
        }

        if (upcomingTasks) {
            upcomingTasks.innerHTML = "";
        }

        updateProgress();

        if (tasks.length === 0) {

            if (todayTasks) {
                todayTasks.textContent = "No tasks yet";
                todayTasks.classList.add("empty-tasks");
            }

            return;
        }

        if (todayTasks) {
            todayTasks.classList.remove("empty-tasks");
        }

        const today = getTodayString();
// TASK GROUPS
const pendingList = document.createElement("div");
pendingList.className = "pending-task-list";

const completedSection = document.createElement("div");
completedSection.className = "completed-section";

const completedToggle = document.createElement("button");
completedToggle.type = "button";
completedToggle.className = "completed-toggle";
completedToggle.innerHTML = `
    <span>Completed Tasks</span>
    <span id="completed-count">0</span>
    <span class="completed-arrow">⌄</span>
`;

const completedList = document.createElement("div");
completedList.className = "completed-task-list";
completedList.style.display = "none";

completedToggle.addEventListener("click", function () {
    const isOpen = completedList.style.display === "block";

    completedList.style.display = isOpen ? "none" : "block";
    completedToggle.setAttribute("aria-expanded", String(!isOpen));
});

completedSection.append(completedToggle, completedList);

if (todayTasks) {
    todayTasks.append(pendingList, completedSection);
}
let pendingCount = 0;
let completedCount = 0;        
tasks.forEach(function (task, index) {

            // FUTURE TASKS

            if (
                task.date &&
                task.date > today &&
                !task.completed
            ) {if (!upcomingTasks) return;

                const upcomingItem = document.createElement("div");
                upcomingItem.className = "upcoming-item upcoming-blue";

                const title = document.createElement("strong");
                title.textContent = task.title;

                const date = document.createElement("span");
                date.textContent = task.date;

                const editButton = document.createElement("button");
                editButton.type = "button";
                editButton.className = "edit-task-btn";                
                editButton.textContent = "Edit";

                editButton.addEventListener("click", function () {

                    if (
                        !editModal ||
                        !editTitle ||
                        !editPriority ||
                        !editDate
                    ) {
                        alert("Edit window could not be found.");
                        return;
                    }

                    editingTaskIndex = index;

                    editTitle.value = task.title;
                    editPriority.value = task.priority;
                    editDate.value = task.date || "";

                    editModal.style.display = "flex";

                });

                upcomingItem.append(
                    title,
                    date,
                    editButton
                );

                upcomingTasks.appendChild(upcomingItem);

                return;
            }


            // TODAY'S TASKS

            if (!todayTasks) return;

            const item = document.createElement("div");
            item.className = "task-item";

            const title = document.createElement("span");
            title.textContent = task.title;

            const details = document.createElement("small");

            details.textContent = task.priority +
                (task.date ? " · " + task.date : "");

            const completeButton = document.createElement("button");

            completeButton.type = "button";

            completeButton.textContent = task.completed
                ? "Completed"
                : "Mark Complete";

            completeButton.addEventListener("click", function () {

                tasks[index].completed = !tasks[index].completed;

                updateTasks();

            });

            item.append(
                title,
                details,
                completeButton
            );

            if (task.completed) {
                completedList.appendChild(item);
                completedCount++;
            } else {
                pendingList.appendChild(item);
                pendingCount++;
            }

        });
// UPDATE TASK GROUPS
const pendingHeading = document.createElement("h3");
pendingHeading.textContent = `Pending Tasks (${pendingCount})`;
pendingList.prepend(pendingHeading);

if (pendingCount === 0) {
    const emptyMessage = document.createElement("p");
    emptyMessage.textContent = "No pending tasks";
    pendingList.appendChild(emptyMessage);
}

const completedCountElement = completedToggle.querySelector("#completed-count");

if (completedCountElement) {
    completedCountElement.textContent = completedCount;
}
if (completedCount === 0) {
    completedToggle.style.display = "none";
} else {
    completedToggle.style.display = "flex";
} 
    }


    // ==============================
    // ADD NEW TASK
    // ==============================

    if (addTaskBtn) {

        addTaskBtn.addEventListener("click", function () {

            const title = taskInput.value.trim();
            const priority = taskPriority.value;

            if (!title) {
                alert("Please enter a task.");
                taskInput.focus();
                return;
            }

            if (!priority) {
                alert("Please select a priority.");
                return;
            }

            tasks.push({

                title: title,
                priority: priority,
                date: taskDate ? taskDate.value : "",
                completed: false

            });

            taskInput.value = "";
            taskPriority.value = "";

            updateTasks();

        });

    }


    // ==============================
    // SAVE EDIT
    // ==============================

    if (saveEditBtn) {

        saveEditBtn.addEventListener("click", function () {

            const newTitle = editTitle.value.trim();
            const newPriority = editPriority.value;
            const newDate = editDate.value;

            

            if (editingTaskIndex === null) return;tasks[editingTaskIndex].title = newTitle;
            tasks[editingTaskIndex].priority = newPriority;
            tasks[editingTaskIndex].date = newDate;

            editingTaskIndex = null;

            editModal.style.display = "none";

            updateTasks();

        });

    }


    // ==============================
    // CANCEL EDIT
    // ==============================

    if (cancelEditBtn) {

        cancelEditBtn.addEventListener("click", function () {

            editingTaskIndex = null;

            editModal.style.display = "none";

        });

    }


    // ==============================
    // DAILY REFLECTION
    // ==============================

    const reflectionInput = document.querySelector(
        ".reflection-input textarea"
    );

    if (reflectionInput) {

        reflectionInput.value =
            localStorage.getItem("aimoraDailyReflection") || "";

        reflectionInput.addEventListener("input", function () {

            localStorage.setItem(
                "aimoraDailyReflection",
                reflectionInput.value
            );

        });

    }


    // ==============================
    // INITIAL UPDATE
    // ==============================

    updateTasks();


// DASHBOARD GREETING AND DATE

const greetingElement = document.getElementById("greeting");
const dateElement = document.getElementById("current-date");
const dailyDateElement = document.getElementById("daily-current-date");
const habitsDateElement = document.getElementById("habits-current-date");
const insightsDateElement = document.getElementById("insights-current-date");
// GLOBAL DATE AND DASHBOARD GREETING

const today = new Date();

const formattedDate = today.toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric"
});
const weekDateElements = document.querySelectorAll(".week-dates .week-date");

const weekStart = new Date(today);
weekStart.setDate(today.getDate() - ((today.getDay() + 1) % 7));

weekDateElements.forEach((element, index) => {
    const date = new Date(weekStart);
    date.setDate(weekStart.getDate() + index);

    element.textContent = String(date.getDate()).padStart(2, "0");

    element.classList.toggle(
        "selected-day",
        date.toDateString() === today.toDateString()
    );
});
if (dateElement) {
    dateElement.textContent = formattedDate;
}

if (dailyDateElement) {
    dailyDateElement.textContent = formattedDate;
}

if (habitsDateElement) {
    habitsDateElement.textContent = formattedDate;
}

if (insightsDateElement) {
    insightsDateElement.textContent = formattedDate;
}

if (greetingElement) {
    const currentHour = today.getHours();

    if (currentHour < 12) {
        greetingElement.textContent = "Good Morning!";
    } else if (currentHour < 18) {
        greetingElement.textContent = "Good Afternoon!";
    } else {
        greetingElement.textContent = "Good Evening!";
    }
}

// INSIGHTS STATISTICS

const insightsCompletedTasks = document.getElementById("insights-completed-tasks");
const insightsActiveGoals = document.getElementById("insights-active-goals");
const insightsActiveHabits = document.getElementById("insights-active-habits");

if (insightsCompletedTasks || insightsActiveGoals || insightsActiveHabits) {

    const savedTasks = JSON.parse(localStorage.getItem("aimoraTasks") || "[]");
    const savedGoals = JSON.parse(localStorage.getItem("aimoraGoals") || "[]");
    const savedHabits = JSON.parse(localStorage.getItem("aimoraHabits") || "[]");
    const goalProgressFill = document.querySelector(".goal-progress-card .progress-fill");
    const goalProgressValue = document.querySelector(".goal-progress-card .progress-value");
    
    const totalGoalProgress = savedGoals.reduce((sum, goal) => {
        return sum + (Number(goal.progress) || 0);
    }, 0);
    
    const averageGoalProgress = savedGoals.length > 0
        ? Math.round(totalGoalProgress / savedGoals.length)
        : 0;
    
    if (goalProgressFill) {
        goalProgressFill.style.width = averageGoalProgress + "%";
    }
    
    if (goalProgressValue) {
        goalProgressValue.textContent = averageGoalProgress + "%";
    }    
    if (insightsCompletedTasks) {
        insightsCompletedTasks.textContent =
            savedTasks.filter(task => task.completed).length;
    }

    if (insightsActiveGoals) {
        insightsActiveGoals.textContent = savedGoals.length;
    }

    if (insightsActiveHabits) {
        insightsActiveHabits.textContent = savedHabits.length;
    }
}

// WEEKLY OVERVIEW CHART

const weeklyBars = document.querySelectorAll(".bar-item");

if (weeklyBars.length > 0) {

    const allTasks = JSON.parse(
        localStorage.getItem("aimoraTasks") || "[]"
    );

    const dayNames = ["Sat", "Sun", "Mon", "Tue", "Wed", "Thu", "Fri"];

    const today = new Date();
    const weekStart = new Date(today);
    const dayOffset = (today.getDay() + 1) % 7;

    weekStart.setDate(today.getDate() - dayOffset);
    weekStart.setHours(0, 0, 0, 0);

    weeklyBars.forEach((item, index) => {

        const dayDate = new Date(weekStart);
        dayDate.setDate(weekStart.getDate() + index);

        const dateString =
            dayDate.getFullYear() + "-" +
            String(dayDate.getMonth() + 1).padStart(2, "0") + "-" +
            String(dayDate.getDate()).padStart(2, "0");

        const dailyTasks = allTasks.filter(task => task.date === dateString);

        const completedTasks = dailyTasks.filter(task => task.completed).length;

        const percentage = dailyTasks.length === 0
            ? 0
            : Math.round((completedTasks / dailyTasks.length) * 100);

        const value = item.querySelector(".bar-value");
        const bar = item.querySelector(".bar");
        const day = item.querySelector(".bar-day");

        if (value) value.textContent = percentage + "%";
        if (bar) bar.style.height = (percentage * 1.5) + "px";
        if (day) day.textContent = dayNames[index];
    });
}
// GOALS FUNCTIONALITY

const goalTitle = document.getElementById("goal-title");
const goalDescription = document.getElementById("goal-description");
const goalDeadline = document.getElementById("goal-deadline");
const goalProgress = document.getElementById("goal-progress");
const addGoalButton = document.getElementById("add-goal-btn");
const cancelEditButton = document.getElementById("cancel-edit-btn");
if (cancelEditButton) {
    cancelEditButton.addEventListener("click", function () {
        editingGoalIndex = null;

        goalTitle.value = "";
        goalDescription.value = "";
        goalDeadline.value = "";       
        addGoalButton.textContent = "Add Goal";
        cancelEditButton.style.display = "none";
    });
}const emptyGoals = document.getElementById("empty-goals");
const activeGoalsSection = document.querySelector(".active-goals");

let goals = [];

try {
    const savedGoals = JSON.parse(localStorage.getItem("aimoraGoals") || "[]");
    goals = Array.isArray(savedGoals) ? savedGoals : [];
} catch (error) {
    goals = [];
}
let editingGoalIndex = null;
let deletingGoalIndex = null;

const goalDeleteModal = document.getElementById("goal-delete-modal");
const confirmGoalDelete = document.getElementById("confirm-goal-delete");
const cancelGoalDelete = document.getElementById("cancel-goal-delete");
if (cancelGoalDelete) {
    cancelGoalDelete.addEventListener("click", function () {
        goalDeleteModal.style.display = "none";
        deletingGoalIndex = null;
    });
}

if (confirmGoalDelete) {
    confirmGoalDelete.addEventListener("click", function () {
        if (deletingGoalIndex !== null) {
            goals.splice(deletingGoalIndex, 1);
            localStorage.setItem("aimoraGoals", JSON.stringify(goals));
            displayGoals();
            deletingGoalIndex = null;
        }

        goalDeleteModal.style.display = "none";
    });
}
function displayGoals() {
    
    
    if (!activeGoalsSection) return;

    activeGoalsSection.querySelectorAll(".goal-item").forEach(card => {
        card.remove();
    });

    if (emptyGoals) {
        emptyGoals.style.display = goals.length === 0 ? "block" : "none";
    }

    goals.forEach((goal, index) => {        
        const goalCard = document.createElement("div");
        goalCard.className = "goal-item";

        const heading = document.createElement("h3");
        heading.textContent = goal.title;

        const descriptionText = document.createElement("p");
        descriptionText.textContent = goal.description;

        const deadlineText = document.createElement("span");
        deadlineText.textContent = goal.deadline
            ? "Deadline: " + goal.deadline
            : "";

            const editButton = document.createElement("button");
            editButton.textContent = "Edit";
            editButton.className = "edit-goal-btn";
            
            editButton.addEventListener("click", function () {
                editingGoalIndex = index;
            
                goalTitle.value = goal.title;
                goalDescription.value = goal.description;
                goalDeadline.value = goal.deadline;
                goalProgress.value = goal.progress || 0;
            
                addGoalButton.textContent = "Update Goal";
                cancelEditButton.style.display = "inline-block";                
                goalTitle.focus();
            });
            
            const deleteButton = document.createElement("button");
            deleteButton.textContent = "Delete";
            deleteButton.className = "delete-goal-btn";
            
            deleteButton.addEventListener("click", function () {
                deletingGoalIndex = index;
                goalDeleteModal.style.display = "flex";
            });
            
            goalCard.append(
                heading,
                descriptionText,
                deadlineText,
                editButton,
                deleteButton
            );        activeGoalsSection.appendChild(goalCard);
    });
}

displayGoals();

if (addGoalButton && activeGoalsSection) {
    addGoalButton.addEventListener("click", function () {
        const title = goalTitle.value.trim();
        const description = goalDescription.value.trim();
        const deadline = goalDeadline.value.trim();
        const progress = Math.min(100, Math.max(0, Number(goalProgress.value) || 0));        
        if (!title) {
            alert("Please enter your goal.");
            goalTitle.focus();
            return;
        }

        if (editingGoalIndex !== null) {
            goals[editingGoalIndex] = {
                title: title,
                description: description,
                deadline: deadline,
                progress: progress
            };
        } else {
            goals.push({
                title: title,
                description: description,
                deadline: deadline,
                progress: progress
            });
        }
        
        editingGoalIndex = null;
        addGoalButton.textContent = "Add Goal";
        cancelEditButton.style.display = "none";        
        localStorage.setItem("aimoraGoals", JSON.stringify(goals));

        displayGoals();

        goalTitle.value = "";
        goalDescription.value = "";
        goalDeadline.value = "";
        goalProgress.value = "";
    });
}
// HABITS FUNCTIONALITY

const habitNameInput = document.getElementById("habit-name-input");
const habitFrequencyInput = document.getElementById("habit-frequency-input");
const addHabitButton = document.getElementById("add-habit-button");
const activeHabitsSection = document.querySelector(".active-habits");

    let habits = JSON.parse(localStorage.getItem("aimoraHabits")) || [];
    function displayHabits() {    
    if (!activeHabitsSection) return;    
    const emptyMessage = activeHabitsSection.querySelector(".empty-habits");

    document.querySelectorAll(".habit-item").forEach(item => item.remove());

    if (habits.length === 0) {
        emptyMessage.style.display = "block";
        return;
    }

    emptyMessage.style.display = "none";

    habits.forEach((habit, index) => {
        const habitItem = document.createElement("div");
        habitItem.className = "habit-item";
        const today = new Date();
        const dateString = today.getFullYear() + "-" +
            String(today.getMonth() + 1).padStart(2, "0") + "-" +
            String(today.getDate()).padStart(2, "0");
        
            const isCompletedToday =
            Array.isArray(habit.completedDates) &&
            habit.completedDates.includes(dateString);
        
        habitItem.innerHTML = `
            <span>${habit.name}</span>
            <span>${habit.frequency}</span>
            <button type="button" class="complete-habit" data-index="${index}">
                ${isCompletedToday ? "Completed Today ✓" : "Done Today"}
            </button>
            <button type="button" class="delete-habit" data-index="${index}">×</button>
        `;
        
        activeHabitsSection.appendChild(habitItem);
        });
}
if (addHabitButton) {
    addHabitButton.addEventListener("click", function() {
    const name = habitNameInput.value.trim();
    const frequency = habitFrequencyInput.value.trim();

    if (!name) {
        alert("Please enter a habit name.");
        return;
    }

    habits.push({
        name: name,
        frequency: frequency || "Daily"
    });

    localStorage.setItem("aimoraHabits", JSON.stringify(habits));

    habitNameInput.value = "";
    habitFrequencyInput.value = "";

    displayHabits();
});
}
activeHabitsSection?.addEventListener("click", function(event) {    
    if (event.target.classList.contains("complete-habit")) {
        const index = Number(event.target.dataset.index);
    
        const today = new Date();
        const dateString = today.getFullYear() + "-" +
            String(today.getMonth() + 1).padStart(2, "0") + "-" +
            String(today.getDate()).padStart(2, "0");
    
        if (!Array.isArray(habits[index].completedDates)) {
            habits[index].completedDates = [];
        }
    
        if (!habits[index].completedDates.includes(dateString)) {
            habits[index].completedDates.push(dateString);
        }
    
        localStorage.setItem("aimoraHabits", JSON.stringify(habits));
        displayHabits();
        return;
    }    
    if (event.target.classList.contains("delete-habit")) {
        const index = Number(event.target.dataset.index);

        habits.splice(index, 1);

        localStorage.setItem("aimoraHabits", JSON.stringify(habits));

        displayHabits();
    }
});

displayHabits();
// HABIT CONSISTENCY CHART
const habitChart = document.querySelector(".habit-consistency-card");

if (habitChart) {
    const habitLine = habitChart.querySelector(".habit-line");
    const habitCircles = habitChart.querySelectorAll("circle");

    const savedHabits = JSON.parse(
        localStorage.getItem("aimoraHabits") || "[]"
    );

    const dayNames = ["Sat", "Sun", "Mon", "Tue", "Wed", "Thu", "Fri"];
    const today = new Date();

    const weekStart = new Date(today);
    const dayOffset = (today.getDay() + 1) % 7;

    weekStart.setDate(today.getDate() - dayOffset);
    weekStart.setHours(0, 0, 0, 0);

    const points = [];
    const xPositions = [10, 72, 132, 192, 252, 312, 372];

    for (let i = 0; i < 7; i++) {
        const date = new Date(weekStart);
        date.setDate(weekStart.getDate() + i);

        const dateString =
            date.getFullYear() + "-" +
            String(date.getMonth() + 1).padStart(2, "0") + "-" +
            String(date.getDate()).padStart(2, "0");

        const completedCount = savedHabits.filter(habit =>
            Array.isArray(habit.completedDates) &&
            habit.completedDates.includes(dateString)
        ).length;

        const percentage = savedHabits.length === 0
            ? 0
            : Math.round((completedCount / savedHabits.length) * 100);

        const y = 105 - (percentage / 100) * 80;

        points.push(`${xPositions[i]},${y}`);

        if (habitCircles[i]) {
            habitCircles[i].setAttribute("cy", y);
            habitCircles[i].setAttribute("cx", xPositions[i]);
        }

        const dayLabels = habitChart.querySelectorAll(".line-days span");
        if (dayLabels[i]) {
            dayLabels[i].textContent = dayNames[i];
        }
    }

    if (habitLine) {
        habitLine.setAttribute("points", points.join(" "));
    }
}
    // DASHBOARD CARDS
(function () {
    if (!document.querySelector(".goals-card")) return;

    const read = key => {
        try {
            const data = JSON.parse(localStorage.getItem(key));
            return Array.isArray(data) ? data : [];
        } catch (e) { return []; }
    };
    const setText = (selector, value) => {
        const el = document.querySelector(selector);
        if (el) el.textContent = value;
    };
    const setBar = (selector, percent) => {
        const el = document.querySelector(selector);
        if (el) el.style.width = percent + "%";
    };
    const two = n => String(n).padStart(2, "0");
    const toText = d => d.getFullYear() + "-" + two(d.getMonth() + 1) + "-" + two(d.getDate());

    // Goals
    const goals = read("aimoraGoals");
    const goalPercent = goals.length
        ? Math.round(goals.reduce((sum, g) => sum + (Number(g.progress) || 0), 0) / goals.length)
        : 0;
    setText(".goals-card .goal-stat strong", two(goals.length));
    setText(".goals-card .progress-label strong", goalPercent + "%");
    setBar(".goals-card .progress-fill", goalPercent);

    // Week: Saturday to Friday
    const start = new Date();
    start.setDate(start.getDate() - ((start.getDay() + 1) % 7));
    const weekDays = [0, 1, 2, 3, 4, 5, 6].map(i => {
        const d = new Date(start);
        d.setDate(start.getDate() + i);
        return toText(d);
    });

    // Weekly tasks
    const week = read("aimoraTasks").filter(t => weekDays.includes(t.date));
    const weekPercent = week.length
        ? Math.round(week.filter(t => t.completed).length / week.length * 100)
        : 0;
    setText(".weekly-stat strong", weekPercent + "%");
    setBar(".weekly-card .progress-fill", weekPercent);

    // Habits
    const habits = read("aimoraHabits");
    setText(".habit-stat strong", two(habits.length));
    const letters = ["S", "S", "M", "T", "W", "T", "F"];
    document.querySelectorAll(".habit-days span").forEach((el, i) => {
        el.textContent = letters[i];
        el.classList.toggle("completed", habits.some(h =>
            Array.isArray(h.completedDates) && h.completedDates.includes(weekDays[i])));
    });
})();
});
