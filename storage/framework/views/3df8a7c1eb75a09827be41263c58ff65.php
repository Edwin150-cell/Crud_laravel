<?php $__env->startSection("contenido"); ?>

<div class="container">
    <div class="row">
        <div class="col">

            <h2>Detalles del producto a eliminar</h2>
            <h4>Una vez eliminado el producto, no podrá ser recuperado!!!!!</h4>

            <hr>

            <p><strong>Nombre:</strong> <?php echo e($producto->nombre); ?></p>
            <p><strong>Precio:</strong> <?php echo e($producto->precio); ?></p>
            <p><strong>Stock:</strong> <?php echo e($producto->stock); ?></p>

            <hr>

            <form action="<?php echo e(route('producto.destroy', $producto->id)); ?>" method="post">
                <?php echo csrf_field(); ?>
                <?php echo method_field("delete"); ?>

                <button class="btn btn-danger">
                    Eliminar
                </button>
            </form>

            <a href="<?php echo e(route('producto.index')); ?>" class="btn btn-info mt-3">
                Regresar
            </a>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make("layouts.main", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/laravel/crud/resources/views/crud/show.blade.php ENDPATH**/ ?>