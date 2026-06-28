<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="m-auto">
        <div class="card mt-4 mx-auto" style="width: 50%;">
            <div class="card-body">
                <div class="text-center">
                    <h3>Selamat Datang, di aplikasi praktikum web 2</h3>
                    <p>Silahkan Login dengan username dan password anda</p>
                </div>

                <div class="form mt-4">
                    

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('auth.loginStore')); ?>" method="post">
                        <?php echo csrf_field(); ?>

                        <div class="form-group mt-3">
                            <label for="">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="silahkan masukan username anda">
                            <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group mt-3">
                            <label for="">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="silahkan masukan password anda">
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group float-end mt-3">
                            <a href="<?php echo e(route('auth.registerView')); ?>" class="btn btn-success">Register</a>
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\DATABASE\htdocs\kuliah\SEM6\praktikum\resources\views/welcome.blade.php ENDPATH**/ ?>