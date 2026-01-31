<?php include __DIR__ . '/layout.blade.php'; ?>

<div class="form-container">
    <h2>Edit Student Information</h2>
    
    <?php if ($student): ?>
    <form method="POST" class="form">
        <!-- ✅ CSRF Token for security -->
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo escape($student['name']); ?>"
                   placeholder="Enter student name">
        </div>

        <div class="form-group">
            <label for="roll_no">Roll Number <span class="required">*</span></label>
            <input type="text" id="roll_no" name="roll_no" required 
                   value="<?php echo escape($student['roll_no']); ?>"
                   placeholder="e.g., 001">
        </div>

        <div class="form-group">
            <label for="class">Class <span class="required">*</span></label>
            <input type="text" id="class" name="class" required 
                   value="<?php echo escape($student['class']); ?>"
                   placeholder="e.g., 10-A">
        </div>

        <div class="form-group">
            <label for="grade">Grade <span class="required">*</span></label>
            <select id="grade" name="grade" required>
                <option value="A" <?php echo ($student['grade'] == 'A') ? 'selected' : ''; ?>>A (90-100)</option>
                <option value="B" <?php echo ($student['grade'] == 'B') ? 'selected' : ''; ?>>B (80-89)</option>
                <option value="C" <?php echo ($student['grade'] == 'C') ? 'selected' : ''; ?>>C (70-79)</option>
                <option value="D" <?php echo ($student['grade'] == 'D') ? 'selected' : ''; ?>>D (60-69)</option>
                <option value="F" <?php echo ($student['grade'] == 'F') ? 'selected' : ''; ?>>F (Below 60)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="attendance">Attendance (%) <span class="required">*</span></label>
            <input type="number" id="attendance" name="attendance" min="0" max="100" required 
                   value="<?php echo escape($student['attendance']); ?>"
                   placeholder="0-100">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="?page=index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php else: ?>
    <div class="alert alert-danger">
        Student not found.
    </div>
    <a href="?page=index" class="btn btn-secondary">Back to Dashboard</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.blade.php'; ?>
