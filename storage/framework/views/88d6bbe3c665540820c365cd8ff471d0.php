<?php $__env->startSection("contenido"); ?>
    <div class="container">
        <div class="row mt-4">
            <div class="col">

                <h2>Productos con Laravel</h2>
                <?php if(session('success')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <hr>
                <a href="<?php echo e(route('producto.create')); ?>" class="btn btn-primary">Agregar un nuevo producto</a>
                <hr>
                <table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->nombre); ?></td>
                                <td><?php echo e($item->precio); ?></td>
                                <td><?php echo e($item->stock); ?></td>
                                <td>
                                    <a href="<?php echo e(route("producto.edit", $item->id)); ?>" class="btn btn-warning">
                                        Editar
                                    </a>
                                </td>
                                <td>
                                    <a href="<?php echo e(route("producto.show", $item->id)); ?>" class="btn btn-danger">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <?php echo e($productos->links()); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("layouts.main", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/laravel/crud/resources/views/crud/index.blade.php ENDPATH**/ ?>