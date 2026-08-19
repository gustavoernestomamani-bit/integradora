

<?php $__env->startSection('content'); ?>

    <?php if($errors->any()): ?>
        <div class="mensaje-formulario error mostrar">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/herramientas/nuevo" method="POST">
        <?php echo csrf_field(); ?>

        <label for="nombre">Nombre de la herramienta</label>
        <input type="text" id="nombre" name="nombre">

        <label for="precio">Precio en Bs</label>
        <input type="number" id="precio" name="precio">

        <button type="submit">Registrar herramienta</button>
    </form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\computer\resources\views/herramientas/formulario.blade.php ENDPATH**/ ?>