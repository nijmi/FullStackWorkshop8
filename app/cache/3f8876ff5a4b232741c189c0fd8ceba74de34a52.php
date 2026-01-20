<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Database</title>
</head>
<body>

<div class="mid-section">
    <h2>Student List</h2>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Student Email</th>
            <th>Student Course</th>
            <th>Actions</th>
        </tr>

        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($student['id']); ?></td>
                <td><?php echo e($student['name']); ?></td>
                <td><?php echo e($student['email']); ?></td>
                <td><?php echo e($student['course']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo e($student['id']); ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo e($student['id']); ?>"
                       onclick="return confirm('Are you sure you want to delete?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </table>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\workshop8\app\views/layouts/students.blade.php ENDPATH**/ ?>