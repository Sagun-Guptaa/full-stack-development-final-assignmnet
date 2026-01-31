<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="form-container">
    <h2>Edit Grade</h2>
    
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo escape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if ($grade): ?>
    <form method="POST" class="form">
        <div class="form-group">
            <label for="student_id">Student <span class="required">*</span></label>
            <select id="student_id" name="student_id" required>
                <?php foreach ($students as $student): ?>
                <option value="<?php echo $student['id']; ?>" 
                        <?php echo ($grade['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                    <?php echo escape($student['name']) . ' (' . escape($student['roll_no']) . ')'; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="subject">Subject <span class="required">*</span></label>
            <input type="text" id="subject" name="subject" required 
                   value="<?php echo escape($grade['subject']); ?>"
                   placeholder="e.g., Mathematics">
        </div>

        <div class="form-group">
            <label for="marks">Marks (0-100) <span class="required">*</span></label>
            <input type="number" id="marks" name="marks" min="0" max="100" required 
                   value="<?php echo escape($grade['marks']); ?>"
                   placeholder="Enter marks">
            <small>Grade will be auto-calculated (A: 90+, B: 80-89, C: 70-79, D: 60-69, F: Below 60)</small>
        </div>

        <div class="form-group">
            <label for="exam_date">Exam Date</label>
            <input type="date" id="exam_date" name="exam_date" 
                   value="<?php echo escape($grade['exam_date']); ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Grade</button>
            <a href="?page=grades-index" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php else: ?>
    <div class="alert alert-danger">
        Grade not found.
    </div>
    <a href="?page=grades-index" class="btn btn-secondary">Back to Grades</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
