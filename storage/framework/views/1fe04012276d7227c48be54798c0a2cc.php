<?php $__env->startSection("contenido"); ?>
    <div class="container">
        <div class="row">
            <div class="col">
                <h2>Crear nuevo producto</h2>

                <form action="<?php echo e(route("producto.store")); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field("post"); ?>
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <div class="form-group">
                        <label for="precio">Precio</label>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01">
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" required>
                    </div>

                    <button class="btn btn-primary mt-3">Guardar</button>

                    <a href="<?php echo e(route("producto.index")); ?>" class="btn btn-info mt-3">Regresar</a>
                </form>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("layouts.main", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/laravel/crud/resources/views/crud/create.blade.php ENDPATH**/ ?>