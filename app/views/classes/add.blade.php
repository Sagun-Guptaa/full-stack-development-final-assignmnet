<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="form-container">
    <h2>Add New Class</h2>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label for="name">Class Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo isset($_POST['name']) ? escape($_POST['name']) : ''; ?>"
                   placeholder="e.g., 10-A">
            <small>Format: Grade-Section</small>
        </div>

        <div class="form-group">
            <label for="teacher">Teacher Name</label>
            <input type="text" id="teacher" name="teacher" 
                   value="<?php echo isset($_POST['teacher']) ? escape($_POST['teacher']) : ''; ?>"
                   placeholder="e.g., Mr. Sharma">
        </div>

        <div class="form-group">
            <label for="room_number">Room Number</label>
            <input type="text" id="room_number" name="room_number" 
                   value="<?php echo isset($_POST['room_number']) ? escape($_POST['room_number']) : ''; ?>"
                   placeholder="e.g., 101">
        </div>

        <div class="form-group">
            <label for="capacity">Class Capacity</label>
            <input type="number" id="capacity" name="capacity" min="0" max="100"
                   value="<?php echo isset($_POST['capacity']) ? escape($_POST['capacity']) : ''; ?>"
                   placeholder="e.g., 40">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Class</button>
            <a href="?page=classes-index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
