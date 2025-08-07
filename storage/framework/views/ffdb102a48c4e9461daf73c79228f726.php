

<?php $__env->startSection('content'); ?>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-xl font-bold mb-4">Modifier un employé</h1>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>- <?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.employes.update', $employe->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <input type="text" name="nom" placeholder="Nom" value="<?php echo e(old('nom', $employe->nom)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="prenom" placeholder="Prénom" value="<?php echo e(old('prenom', $employe->prenom)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="email" name="email" placeholder="Email" value="<?php echo e(old('email', $employe->email)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="poste" placeholder="Poste" value="<?php echo e(old('poste', $employe->poste)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="number" step="0.01" name="salaire" placeholder="Salaire" value="<?php echo e(old('salaire', $employe->salaire)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="departement" placeholder="Département" value="<?php echo e(old('departement', $employe->departement)); ?>" required class="w-full p-2 border rounded mb-2" />

            <input type="date" name="date_embauche" placeholder="Date d'embauche" value="<?php echo e(old('date_embauche', $employe->date_embauche)); ?>" required class="w-full p-2 border rounded mb-2" />

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
            <a href="<?php echo e(route('admin.employes.index')); ?>" class="ml-2 text-gray-600 hover:underline">
                Annuler
            </a>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/employes/edit.blade.php ENDPATH**/ ?>