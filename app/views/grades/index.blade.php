<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="dashboard-content">
    <div class="actions">
        <a href="?page=grades-add" class="btn btn-primary">+ Add Grade</a>
        <a href="?page=index" class="btn btn-secondary">Back to Students</a>
    </div>

    <div class="table-wrapper">
        <?php if (!empty($grades)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Student Name</th>
                        <th>Roll No</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Exam Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?php echo escape($grade['id']); ?></td>
                        <td><?php echo escape($grade['name']); ?></td>
                        <td><?php echo escape($grade['roll_no']); ?></td>
                        <td><?php echo escape($grade['subject']); ?></td>
                        <td><?php echo escape($grade['marks']); ?></td>
                        <td>
                            <span class="attendance-badge <?php echo ($grade['grade'] == 'A' || $grade['grade'] == 'B') ? 'bg-success' : 'bg-warning'; ?>">
                                <?php echo escape($grade['grade']); ?>
                            </span>
                        </td>
                        <td><?php echo escape($grade['exam_date']); ?></td>
                        <td class="actions">
                            <a href="?page=grades-edit&id=<?php echo $grade['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="?page=grades-delete&id=<?php echo $grade['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No grades found. <a href="?page=grades-add">Add a grade</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
