// assets/js/task.js
document.addEventListener('DOMContentLoaded', () => {
    // Only run on dashboard
    if (!document.getElementById('task-list')) return;

    fetchTasks();

    const taskForm = document.getElementById('task-form');
    if (taskForm) {
        taskForm.addEventListener('submit', handleTaskSubmit);
    }

    const searchInput = document.getElementById('search-task');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(fetchTasks, 300));
    }

    const filterStatus = document.getElementById('filter-status');
    const sortTasks = document.getElementById('sort-tasks');
    
    if (filterStatus) filterStatus.addEventListener('change', fetchTasks);
    if (sortTasks) sortTasks.addEventListener('change', fetchTasks);
});

// Debounce helper for search
function debounce(func, timeout = 300){
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => { func.apply(this, args); }, timeout);
    };
}

async function fetchTasks() {
    const taskList = document.getElementById('task-list');
    taskList.innerHTML = '<div class="empty-state"><div class="spinner" style="display:block; border-color:var(--primary); border-top-color:transparent; margin:0 auto;"></div></div>';

    const search = document.getElementById('search-task')?.value || '';
    const status = document.getElementById('filter-status')?.value || 'all';
    const sort = document.getElementById('sort-tasks')?.value || 'newest';

    try {
        const response = await fetch(`api/get_tasks.php?search=${encodeURIComponent(search)}&status=${status}&sort=${sort}`);
        const data = await response.json();
        
        if (data.success) {
            renderTasks(data.tasks);
            updateDashboardStats(data.stats);
        } else {
            showToast('Failed to load tasks', 'error');
        }
    } catch (err) {
        showToast('Network error loading tasks', 'error');
    }
}

function renderTasks(tasks) {
    const taskList = document.getElementById('task-list');
    
    if (!tasks || tasks.length === 0) {
        taskList.innerHTML = `
            <div class="empty-state glass-card">
                <i class="fa-solid fa-clipboard-list"></i>
                <h3>No tasks found</h3>
                <p>You don't have any tasks matching your criteria.</p>
            </div>
        `;
        return;
    }

    taskList.innerHTML = tasks.map(task => `
        <div class="task-item glass-card ${task.status === 'completed' ? 'completed' : ''}" data-id="${task.id}">
            <div class="task-checkbox" onclick="toggleTaskStatus(${task.id}, '${task.status}')">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="task-content">
                <h4 class="task-title">${escapeHTML(task.title)}</h4>
                ${task.description ? `<p class="task-desc">${escapeHTML(task.description)}</p>` : ''}
                <div class="task-meta">
                    <span class="badge badge-priority-${task.priority}"><i class="fa-solid fa-flag"></i> ${task.priority}</span>
                    ${task.category ? `<span class="badge badge-category"><i class="fa-solid fa-tag"></i> ${escapeHTML(task.category)}</span>` : ''}
                    ${task.due_date ? `<span class="badge badge-date"><i class="fa-regular fa-calendar"></i> ${formatDate(task.due_date)}</span>` : ''}
                </div>
            </div>
            <div class="task-actions">
                <button class="icon-btn" onclick="editTask(${task.id})" title="Edit"><i class="fa-solid fa-pen"></i></button>
                <button class="icon-btn" onclick="confirmDelete(${task.id})" title="Delete" style="color: var(--danger)"><i class="fa-solid fa-trash"></i></button>
            </div>
        </div>
    `).join('');
}

function updateDashboardStats(stats) {
    if (!stats) return;
    
    const totalEl = document.getElementById('stat-total');
    const compEl = document.getElementById('stat-completed');
    const pendEl = document.getElementById('stat-pending');
    const progFill = document.getElementById('progress-fill');
    const progText = document.getElementById('progress-text');

    if (totalEl) totalEl.textContent = stats.total;
    if (compEl) compEl.textContent = stats.completed;
    if (pendEl) pendEl.textContent = stats.pending;

    if (progFill && progText) {
        const percent = stats.total > 0 ? Math.round((stats.completed / stats.total) * 100) : 0;
        progFill.style.width = `${percent}%`;
        progText.textContent = `${percent}% Completed`;
    }
}

async function handleTaskSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type="submit"]');
    const taskId = document.getElementById('task-id').value;
    
    btn.classList.add('loading');
    
    const formData = new FormData(form);
    const url = taskId ? 'api/update_task.php' : 'api/create_task.php';

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeModal('task-modal');
            form.reset();
            document.getElementById('task-id').value = '';
            showToast(data.message, 'success');
            fetchTasks(); // Reload tasks dynamically
        } else {
            showToast(data.message || 'Error saving task', 'error');
        }
    } catch (err) {
        showToast('Network error', 'error');
    } finally {
        btn.classList.remove('loading');
    }
}

async function toggleTaskStatus(id, currentStatus) {
    const newStatus = currentStatus === 'completed' ? 'pending' : 'completed';
    
    const formData = new FormData();
    formData.append('id', id);
    formData.append('status', newStatus);
    formData.append('toggle_status', '1'); // specific flag for toggle

    try {
        const response = await fetch('api/update_task.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            fetchTasks(); // Reload UI
        } else {
            showToast(data.message || 'Error updating status', 'error');
        }
    } catch (err) {
        showToast('Network error', 'error');
    }
}

async function editTask(id) {
    try {
        const response = await fetch(`api/get_tasks.php?id=${id}`);
        const data = await response.json();
        
        if (data.success && data.task) {
            const task = data.task;
            
            document.getElementById('task-id').value = task.id;
            document.getElementById('task-title').value = task.title;
            document.getElementById('task-desc').value = task.description || '';
            document.getElementById('task-category').value = task.category || '';
            document.getElementById('task-priority').value = task.priority;
            document.getElementById('task-due').value = task.due_date || '';
            
            document.getElementById('modal-title').textContent = 'Edit Task';
            openModal('task-modal');
        } else {
            showToast('Failed to fetch task details', 'error');
        }
    } catch (err) {
        showToast('Network error', 'error');
    }
}

// Global functions for inline onclick handlers
let deleteTaskId = null;
window.confirmDelete = (id) => {
    deleteTaskId = id;
    openModal('delete-modal');
}

window.executeDelete = async () => {
    if (!deleteTaskId) return;
    
    const btn = document.getElementById('confirm-delete-btn');
    if (btn) btn.classList.add('loading');
    
    try {
        const formData = new FormData();
        formData.append('id', deleteTaskId);
        formData.append('delete_task', '1');
        
        const response = await fetch('api/delete_task.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeModal('delete-modal');
            showToast('Task deleted successfully', 'success');
            fetchTasks();
        } else {
            showToast(data.message || 'Error deleting task', 'error');
        }
    } catch (err) {
        showToast('Network error', 'error');
    } finally {
        if (btn) btn.classList.remove('loading');
        deleteTaskId = null;
    }
}

window.openNewTaskModal = () => {
    const form = document.getElementById('task-form');
    if (form) form.reset();
    document.getElementById('task-id').value = '';
    document.getElementById('modal-title').textContent = 'Create New Task';
    openModal('task-modal');
}

// Make functions globally available for HTML inline handlers
window.toggleTaskStatus = toggleTaskStatus;
window.editTask = editTask;

// Utility to escape HTML and prevent XSS
function escapeHTML(str) {
    if (!str) return '';
    return str.replace(/[&<>'"]/g, 
        tag => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            "'": '&#39;',
            '"': '&quot;'
        }[tag])
    );
}

// Utility to format date
function formatDate(dateString) {
    if (!dateString) return '';
    // Format YYYY-MM-DD string cleanly without timezone issues
    const parts = dateString.split('-');
    if (parts.length === 3) {
        const date = new Date(parts[0], parts[1] - 1, parts[2]);
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return date.toLocaleDateString(undefined, options);
    }
    return dateString;
}
