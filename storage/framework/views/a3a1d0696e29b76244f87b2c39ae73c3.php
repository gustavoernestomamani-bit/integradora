

<?php $__env->startSection('content'); ?>

    <p>Ferretería El Tornillo donde si le falta un tornillo nostros lo tenemos.</p>

    <p>Hay <?php echo e(count($herramientas)); ?> herramientas en el inventario.</p>

    <ul>
        <?php $__currentLoopData = $herramientas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $herramienta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($herramienta->nombre); ?> - Bs <?php echo e($herramienta->precio); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <p>Inventario atendido por [Gustavo ernesto mamani cutipa]</p>

    <a href="/herramientas/nuevo">Registrar nueva herramienta</a>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\computer\resources\views/herramientas/lista.blade.php ENDPATH**/ ?>