<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="dashboard-content">
    <div class="actions">
        <a href="?page=attendance-add" class="btn btn-primary">+ Record Attendance</a>
        <a href="?page=index" class="btn btn-secondary">Back to Students</a>
    </div>

    <div class="table-wrapper">
        <?php if (!empty($attendance)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Student Name</th>
                        <th>Roll No</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance as $record): ?>
                    <tr>
                        <td><?php echo escape($record['id']); ?></td>
                        <td><?php echo escape($record['name']); ?></td>
                        <td><?php echo escape($record['roll_no']); ?></td>
                        <td><?php echo escape($record['attendance_date']); ?></td>
                        <td>
                            <span class="attendance-badge <?php 
                                echo ($record['status'] == 'present') ? 'bg-success' : 
                                     ($record['status'] == 'absent' ? 'bg-danger' : 'bg-warning');
                            ?>">
                                <?php echo ucfirst(escape($record['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo escape($record['remarks'] ?? '-'); ?></td>
                        <td class="actions">
                            <a href="?page=attendance-edit&id=<?php echo $record['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="?page=attendance-delete&id=<?php echo $record['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No attendance records found. <a href="?page=attendance-add">Record attendance</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
