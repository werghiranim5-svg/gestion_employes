

<?php $__env->startSection('title', 'Ajouter un employé'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-6 py-6">
    <h2 class="text-2xl font-bold mb-6">Ajouter un employé</h2>

    
    <?php if($errors->any()): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-6">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.employes.store')); ?>" method="POST" class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="nom" placeholder="Nom" value="<?php echo e(old('nom')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="text" name="prenom" placeholder="Prénom" value="<?php echo e(old('prenom')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="email" name="email" placeholder="Email" value="<?php echo e(old('email')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="password" name="password" placeholder="Mot de passe" required
                class="w-full p-2 border rounded" />

            <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" required
                class="w-full p-2 border rounded" />

            <input type="number" step="0.01" name="salaire" placeholder="Salaire" value="<?php echo e(old('salaire')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="text" name="departement" placeholder="Département" value="<?php echo e(old('departement')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="text" name="poste" placeholder="Poste" value="<?php echo e(old('poste')); ?>" required
                class="w-full p-2 border rounded" />

            <input type="date" name="date_embauche" value="<?php echo e(old('date_embauche')); ?>" required
                class="w-full p-2 border rounded" />
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Créer
            </button>
            <a href="<?php echo e(route('admin.employes.index')); ?>" class="ml-2 text-gray-600 hover:underline">Annuler</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/employes/create.blade.php ENDPATH**/ ?>