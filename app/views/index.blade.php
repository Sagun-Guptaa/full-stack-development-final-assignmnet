<?php include __DIR__ . '/layout.blade.php'; ?>
<div class="dashboard-content">
    <div class="actions">
        <a href="?page=add" class="btn btn-primary">+ Add New Student</a>
        <a href="?page=search" class="btn btn-secondary">Advanced Search</a>
    </div>

    <div class="search-box">
        <input type="text" id="autocomplete" placeholder="Search student by name..." autocomplete="off">
        <div id="autocomplete-results" class="autocomplete-results"></div>
    </div>

    <div class="table-wrapper">
        <?php if (!empty($students)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Class</th>
                        <th>Avg Grade</th>
                        <th>Attendance %</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo escape($student['id']); ?></td>
                        <td><?php echo escape($student['name']); ?></td>
                        <td><?php echo escape($student['roll_no']); ?></td>
                        <td><?php echo escape($student['class']); ?></td>
                        <td>
                            <span class="grade-badge">
                                <?php 
                                    $avg = $student['average_grade'];
                                    echo $avg > 0 ? number_format($avg, 2) : 'N/A';
                                ?>
                            </span>
                        </td>
                        <td>
                            <span class="attendance-badge <?php echo ($student['attendance_percentage'] >= 75) ? 'bg-success' : 'bg-warning'; ?>">
                                <?php echo number_format($student['attendance_percentage'], 1); ?>%
                            </span>
                        </td>
                        <td class="actions">
                                     <a href="?page=edit&id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                     <a href="?page=delete&id=<?php echo $student['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete <?php echo escape($student['name']); ?>?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No students found. <a href="?page=add">Add the first student</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="/assets/js/autocomplete.js"></script>

<?php include __DIR__ . '/footer.blade.php'; ?>
