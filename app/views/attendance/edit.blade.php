<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="form-container">
    <h2>Edit Attendance</h2>
    
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo escape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if ($attendance): ?>
    <form method="POST" class="form">
        <div class="form-group">
            <label for="student_id">Student <span class="required">*</span></label>
            <select id="student_id" name="student_id" required>
                <?php foreach ($students as $student): ?>
                <option value="<?php echo $student['id']; ?>" 
                        <?php echo ($attendance['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                    <?php echo escape($student['name']) . ' (' . escape($student['roll_no']) . ')'; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="attendance_date">Date <span class="required">*</span></label>
            <input type="date" id="attendance_date" name="attendance_date" required 
                   value="<?php echo escape($attendance['attendance_date']); ?>">
        </div>

        <div class="form-group">
            <label for="status">Status <span class="required">*</span></label>
            <select id="status" name="status" required>
                <option value="present" <?php echo ($attendance['status'] == 'present') ? 'selected' : ''; ?>>Present</option>
                <option value="absent" <?php echo ($attendance['status'] == 'absent') ? 'selected' : ''; ?>>Absent</option>
                <option value="leave" <?php echo ($attendance['status'] == 'leave') ? 'selected' : ''; ?>>Leave</option>
            </select>
        </div>

        <div class="form-group">
            <label for="remarks">Remarks</label>
            <textarea id="remarks" name="remarks" placeholder="e.g., Sick leave, Medical emergency"><?php echo escape($attendance['remarks'] ?? ''); ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Attendance</button>
            <a href="?page=attendance-index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php else: ?>
    <div class="alert alert-danger">
        Attendance record not found.
    </div>
    <a href="?page=attendance-index" class="btn btn-secondary">Back to Attendance</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
