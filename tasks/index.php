<?php
$page_title = "Task Management";
include '../includes/header.php';
?>

<h2>Task Management System</h2>

<div class="row">
    <div class="col-md-6">
        <h4>Add New Task</h4>
        <form id="taskForm">
            <div class="mb-3">
                <label for="taskTitle" class="form-label">Task Title</label>
                <input type="text" class="form-control" id="taskTitle" name="title" required>
            </div>
            <button type="submit" class="btn btn-primary" id="submitBtn">Add Task</button>
            <div id="loadingIndicator" class="d-none ms-2 spinner-border spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </form>
        
        <div id="formMessage" class="mt-3"></div>
    </div>
    
    <div class="col-md-6">
        <h4>Current Tasks</h4>
        <div id="tasksList">
            <!-- Tasks will be loaded here via AJAX -->
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Load tasks when page loads
    loadTasks();
    
    // Handle form submission
    $('#taskForm').on('submit', function(e) {
        e.preventDefault();
        
        var title = $('#taskTitle').val().trim();
        
        if(title === '') {
            showMessage('Please enter a task title.', 'error');
            return;
        }
        
        // Show loading indicator
        $('#submitBtn').prop('disabled', true);
        $('#loadingIndicator').removeClass('d-none');
        
        $.ajax({
            url: 'ajax_handler.php',
            type: 'POST',
            data: {
                action: 'add_task',
                title: title
            },
            success: function(response) {
                var result = JSON.parse(response);
                
                if(result.success) {
                    showMessage(result.message, 'success');
                    $('#taskTitle').val(''); // Clear the input
                    loadTasks(); // Reload tasks
                } else {
                    showMessage(result.message, 'error');
                }
            },
            error: function() {
                showMessage('An error occurred while adding the task.', 'error');
            },
            complete: function() {
                // Hide loading indicator
                $('#submitBtn').prop('disabled', false);
                $('#loadingIndicator').addClass('d-none');
            }
        });
    });
});

function loadTasks() {
    $.ajax({
        url: 'ajax_handler.php',
        type: 'POST',
        data: {
            action: 'get_tasks'
        },
        success: function(response) {
            $('#tasksList').html(response);
        },
        error: function() {
            $('#tasksList').html('<div class="alert alert-danger">Error loading tasks.</div>');
        }
    });
}

function toggleTaskStatus(taskId, currentStatus) {
    // Show loading indicator near the task
    $('#statusToggle_' + taskId).prop('disabled', true);
    $('#loading_' + taskId).removeClass('d-none');
    
    $.ajax({
        url: 'ajax_handler.php',
        type: 'POST',
        data: {
            action: 'toggle_status',
            id: taskId,
            status: currentStatus
        },
        success: function(response) {
            var result = JSON.parse(response);
            
            if(result.success) {
                loadTasks(); // Reload tasks to reflect changes
            } else {
                showMessage(result.message, 'error');
                // Re-enable button if error
                $('#statusToggle_' + taskId).prop('disabled', false);
                $('#loading_' + taskId).addClass('d-none');
            }
        },
        error: function() {
            showMessage('An error occurred while updating the task status.', 'error');
            // Re-enable button if error
            $('#statusToggle_' + taskId).prop('disabled', false);
            $('#loading_' + taskId).addClass('d-none');
        }
    });
}

function deleteTask(taskId) {
    if(confirm('Are you sure you want to delete this task?')) {
        // Show loading indicator
        $('#deleteBtn_' + taskId).prop('disabled', true);
        $('#loading_delete_' + taskId).removeClass('d-none');
        
        $.ajax({
            url: 'ajax_handler.php',
            type: 'POST',
            data: {
                action: 'delete_task',
                id: taskId
            },
            success: function(response) {
                var result = JSON.parse(response);
                
                if(result.success) {
                    showMessage(result.message, 'success');
                    loadTasks(); // Reload tasks
                } else {
                    showMessage(result.message, 'error');
                    // Re-enable button if error
                    $('#deleteBtn_' + taskId).prop('disabled', false);
                    $('#loading_delete_' + taskId).addClass('d-none');
                }
            },
            error: function() {
                showMessage('An error occurred while deleting the task.', 'error');
                // Re-enable button if error
                $('#deleteBtn_' + taskId).prop('disabled', false);
                $('#loading_delete_' + taskId).addClass('d-none');
            }
        });
    }
}

function showMessage(message, type) {
    var alertClass = type === 'error' ? 'alert-danger' : 'alert-success';
    var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                    message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                    
    $('#formMessage').html(alertHtml);
    
    // Auto-hide success messages after 5 seconds
    if(type !== 'error') {
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
}
</script>

<?php
include '../includes/footer.php';
?>