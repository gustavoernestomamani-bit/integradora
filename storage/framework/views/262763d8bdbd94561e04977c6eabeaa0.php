

<?php $__env->startSection('titulo', 'DS_COMPUTER | Reservas'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="reservas">
        <h2>Solicitudes Recibidas</h2>

        <?php if($reservas->isEmpty()): ?>
            <p>Todavía no hay reservas registradas.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>CI</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $reservas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reserva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($reserva->nombre); ?></td>
                            <td><?php echo e($reserva->ci); ?></td>
                            <td><?php echo e($reserva->telefono); ?></td>
                            <td><?php echo e($reserva->correo); ?></td>
                            <td><?php echo e($reserva->servicio); ?></td>
                            <td><?php echo e($reserva->fecha); ?></td>
                            <td><?php echo e($reserva->stock); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\computer\resources\views/reservas.blade.php ENDPATH**/ ?>