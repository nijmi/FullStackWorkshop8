

<?php $__env->startSection('content'); ?>

<form method="post" action="?page=update&id=<?php echo e($student['id']); ?>">
<input type="text" name="name" value="<?php echo e($student['name']); ?>"><br>
<input type="email" name="email" value="<?php echo e($student['email']); ?>"><br>
<input type="text" name="course" value="<?php echo e($student['course']); ?>"><br>
<button>Update</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/edit.blade.php ENDPATH**/ ?>