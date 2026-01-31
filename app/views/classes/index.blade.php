<?php include __DIR__ . '/../layout.blade.php'; ?>

<div class="dashboard-content">
    <div class="actions">
        <a href="?page=classes-add" class="btn btn-primary">+ Add New Class</a>
        <a href="?page=index" class="btn btn-secondary">Back to Students</a>
    </div>

    <div class="table-wrapper">
        <?php if (!empty($classes)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Class Name</th>
                        <th>Teacher</th>
                        <th>Room No</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $class): ?>
                    <tr>
                        <td><?php echo escape($class['id']); ?></td>
                        <td><?php echo escape($class['name']); ?></td>
                        <td><?php echo escape($class['teacher'] ?? '-'); ?></td>
                        <td><?php echo escape($class['room_number'] ?? '-'); ?></td>
                        <td><?php echo escape($class['capacity'] ?? '-'); ?></td>
                        <td class="actions">
                            <a href="?page=classes-edit&id=<?php echo $class['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="?page=classes-delete&id=<?php echo $class['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No classes found. <a href="?page=classes-add">Add the first class</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.blade.php'; ?>
