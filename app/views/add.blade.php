<?php include __DIR__ . '/layout.blade.php'; ?>

<div class="form-container">
    <h2>Add New Student</h2>
    
    <form method="POST" class="form">
        <!-- ✅ CSRF Token for security -->
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo isset($_POST['name']) ? escape($_POST['name']) : ''; ?>"
                   placeholder="Enter student name">
            <small>Letters and spaces only</small>
        </div>

        <div class="form-group">
            <label for="roll_no">Roll Number <span class="required">*</span></label>
            <input type="text" id="roll_no" name="roll_no" required 
                   value="<?php echo isset($_POST['roll_no']) ? escape($_POST['roll_no']) : ''; ?>"
                   placeholder="e.g., 001">
        </div>

        <div class="form-group">
            <label for="class">Class <span class="required">*</span></label>
            <input type="text" id="class" name="class" required 
                   value="<?php echo isset($_POST['class']) ? escape($_POST['class']) : ''; ?>"
                   placeholder="e.g., 10-A">
        </div>

        <div class="form-group">
            <label for="grade">Grade <span class="required">*</span></label>
            <select id="grade" name="grade" required>
                <option value="">-- Select Grade --</option>
                <option value="A" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A') ? 'selected' : ''; ?>>A (90-100)</option>
                <option value="B" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B') ? 'selected' : ''; ?>>B (80-89)</option>
                <option value="C" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C') ? 'selected' : ''; ?>>C (70-79)</option>
                <option value="D" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'D') ? 'selected' : ''; ?>>D (60-69)</option>
                <option value="F" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'F') ? 'selected' : ''; ?>>F (Below 60)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="attendance">Attendance (%) <span class="required">*</span></label>
            <input type="number" id="attendance" name="attendance" min="0" max="100" required 
                   value="<?php echo isset($_POST['attendance']) ? escape($_POST['attendance']) : ''; ?>"
                   placeholder="0-100">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="?page=index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/footer.blade.php'; ?>
