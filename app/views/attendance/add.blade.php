<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="form-container">
    <h2>Record Attendance</h2>
    
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo escape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label for="student_id">Student <span class="required">*</span></label>
            <select id="student_id" name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php foreach ($students as $student): ?>
                <option value="<?php echo $student['id']; ?>" 
                        <?php echo (isset($_POST['student_id']) && $_POST['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                    <?php echo escape($student['name']) . ' (' . escape($student['roll_no']) . ')'; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="attendance_date">Date <span class="required">*</span></label>
            <input type="date" id="attendance_date" name="attendance_date" required 
                   value="<?php echo isset($_POST['attendance_date']) ? escape($_POST['attendance_date']) : date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label for="status">Status <span class="required">*</span></label>
            <select id="status" name="status" required>
                <option value="present" <?php echo (isset($_POST['status']) && $_POST['status'] == 'present') ? 'selected' : ''; ?>>Present</option>
                <option value="absent" <?php echo (isset($_POST['status']) && $_POST['status'] == 'absent') ? 'selected' : ''; ?>>Absent</option>
                <option value="leave" <?php echo (isset($_POST['status']) && $_POST['status'] == 'leave') ? 'selected' : ''; ?>>Leave</option>
            </select>
        </div>

        <div class="form-group">
            <label for="remarks">Remarks</label>
            <textarea id="remarks" name="remarks" placeholder="e.g., Sick leave, Medical emergency"><?php echo isset($_POST['remarks']) ? escape($_POST['remarks']) : ''; ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Record Attendance</button>
            <a href="?page=attendance-index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
