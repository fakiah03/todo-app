<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
$base_path = '';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container">
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h1>
            <p class="dashboard-date"><?php echo date('l, F j, Y'); ?></p>
        </div>
        <button class="btn btn-primary" onclick="openNewTaskModal()">
            <i class="fa-solid fa-plus"></i> New Task
        </button>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card glass-card">
            <div class="stat-icon primary"><i class="fa-solid fa-list-check"></i></div>
            <div class="stat-content">
                <h3>Total Tasks</h3>
                <div class="stat-value" id="stat-total">0</div>
            </div>
        </div>
        <div class="stat-card glass-card">
            <div class="stat-icon success"><i class="fa-solid fa-check-double"></i></div>
            <div class="stat-content">
                <h3>Completed</h3>
                <div class="stat-value" id="stat-completed">0</div>
            </div>
        </div>
        <div class="stat-card glass-card">
            <div class="stat-icon warning"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="stat-content">
                <h3>Pending</h3>
                <div class="stat-value" id="stat-pending">0</div>
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div class="progress-container glass-card" style="padding: 1.5rem;">
        <div class="progress-header">
            <span>Overall Progress</span>
            <span id="progress-text">0% Completed</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" id="progress-fill" style="width: 0%"></div>
        </div>
    </div>

    <!-- Controls -->
    <div class="task-controls">
        <div class="search-bar">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="search-task" class="form-control" placeholder="Search tasks...">
        </div>
        
        <div class="filter-group">
            <select id="filter-status" class="form-control">
                <option value="all">All Tasks</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="high">High Priority</option>
                <option value="today">Due Today</option>
                <option value="overdue">Overdue</option>
            </select>
            
            <select id="sort-tasks" class="form-control">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="due">Due Date</option>
                <option value="priority">Priority</option>
                <option value="alpha">Alphabetical</option>
            </select>
        </div>
    </div>

    <!-- Task List -->
    <div id="task-list" class="task-list">
        <!-- Rendered via JS -->
    </div>
</main>

<!-- Create/Edit Task Modal -->
<div class="modal" id="task-modal">
    <div class="glass-card modal-content">
        <div class="modal-header">
            <h2 id="modal-title">Create New Task</h2>
            <button class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="task-form">
            <input type="hidden" id="task-id" name="id">
            
            <div class="form-group">
                <label class="form-label" for="task-title">Title *</label>
                <input type="text" id="task-title" name="title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="task-desc">Description</label>
                <textarea id="task-desc" name="description" class="form-control"></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="task-category">Category</label>
                    <input type="text" id="task-category" name="category" class="form-control" placeholder="e.g. Work, Personal">
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="task-priority">Priority</label>
                    <select id="task-priority" name="priority" class="form-control">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="task-due">Due Date</label>
                <input type="date" id="task-due" name="due_date" class="form-control">
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" class="btn btn-outline modal-close" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <span>Save Task</span>
                    <i class="fa-solid fa-spinner spinner"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="delete-modal">
    <div class="glass-card modal-content" style="max-width: 400px; text-align: center;">
        <i class="fa-solid fa-triangle-exclamation" style="font-size: 3rem; color: var(--danger); margin-bottom: 1rem;"></i>
        <h2 style="margin-bottom: 0.5rem;">Delete Task?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Are you sure you want to delete this task? This action cannot be undone.</p>
        
        <div style="display: flex; justify-content: center; gap: 1rem;">
            <button class="btn btn-outline modal-close" data-dismiss="modal">Cancel</button>
            <button id="confirm-delete-btn" class="btn btn-danger" onclick="executeDelete()">
                <span>Delete</span>
                <i class="fa-solid fa-spinner spinner"></i>
            </button>
        </div>
    </div>
</div>

<script src="assets/js/task.js"></script>
<?php include 'includes/footer.php'; ?>
