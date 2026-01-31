<?php include __DIR__ . '/layout.blade.php'; ?>

<div class="search-container">
    <h2>Advanced Search</h2>
    
    <form method="GET" class="form search-form">
        <div class="form-row">
            <div class="form-group">
                <label for="name">Student Name</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo isset($_GET['name']) ? escape($_GET['name']) : ''; ?>"
                       placeholder="Search by name">
            </div>

            <div class="form-group">
                <label for="roll_no">Roll Number</label>
                <input type="text" id="roll_no" name="roll_no" 
                       value="<?php echo isset($_GET['roll_no']) ? escape($_GET['roll_no']) : ''; ?>"
                       placeholder="Search by roll number">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="class">Class</label>
                <select id="class" name="class">
                    <option value="">-- All Classes --</option>
                    <?php foreach ($classes as $class_item): ?>
                    <option value="<?php echo escape($class_item['class']); ?>" 
                            <?php echo (isset($_GET['class']) && $_GET['class'] == $class_item['class']) ? 'selected' : ''; ?>>
                        <?php echo escape($class_item['class']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="grade">Grade</label>
                <select id="grade" name="grade">
                    <option value="">-- All Grades --</option>
                    <option value="A" <?php echo (isset($_GET['grade']) && $_GET['grade'] == 'A') ? 'selected' : ''; ?>>A</option>
                    <option value="B" <?php echo (isset($_GET['grade']) && $_GET['grade'] == 'B') ? 'selected' : ''; ?>>B</option>
                    <option value="C" <?php echo (isset($_GET['grade']) && $_GET['grade'] == 'C') ? 'selected' : ''; ?>>C</option>
                    <option value="D" <?php echo (isset($_GET['grade']) && $_GET['grade'] == 'D') ? 'selected' : ''; ?>>D</option>
                    <option value="F" <?php echo (isset($_GET['grade']) && $_GET['grade'] == 'F') ? 'selected' : ''; ?>>F</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="attendance_min">Attendance From (%)</label>
                <input type="number" id="attendance_min" name="attendance_min" min="0" max="100"
                       value="<?php echo isset($_GET['attendance_min']) ? escape($_GET['attendance_min']) : ''; ?>"
                       placeholder="Min">
            </div>

            <div class="form-group">
                <label for="attendance_max">Attendance To (%)</label>
                <input type="number" id="attendance_max" name="attendance_max" min="0" max="100"
                       value="<?php echo isset($_GET['attendance_max']) ? escape($_GET['attendance_max']) : ''; ?>"
                       placeholder="Max">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="?page=search" class="btn btn-secondary">Clear</a>
        </div>
    </form>

    <div class="results">
        <?php if ($searched): ?>
            <?php if (!empty($searchResults)): ?>
                <h3>Search Results (<?php echo count($searchResults); ?> found)</h3>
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
                        <?php foreach ($searchResults as $student): ?>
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
                                              onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">
                    No students found matching your search criteria.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/footer.blade.php'; ?>
