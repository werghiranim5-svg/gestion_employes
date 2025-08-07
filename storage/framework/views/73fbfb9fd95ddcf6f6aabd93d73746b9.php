

<?php $__env->startSection('title', 'Modifier un Manager'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-3xl font-bold mb-6">Modifier un Manager</h1>

    <?php if($errors->any()): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.managers.update', $manager->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label class="block mb-2 font-semibold" for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="<?php echo e(old('nom', $manager->nom)); ?>" class="w-full border rounded px-3 py-2 mb-4" required>

        <label class="block mb-2 font-semibold" for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" value="<?php echo e(old('prenom', $manager->prenom)); ?>" class="w-full border rounded px-3 py-2 mb-4" required>

        <label class="block mb-2 font-semibold" for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo e(old('email', $manager->email)); ?>" class="w-full border rounded px-3 py-2 mb-4" required>
       

        <label class="block mb-2 font-semibold" for="departement">departement</label>
        <input type="text" name="departement" id="departement" value="<?php echo e(old('departement', $manager->departement)); ?>" class="w-full border rounded px-3 py-2 mb-4">

        

        <label class="block mb-2 font-semibold" for="password">Mot de passe (laisser vide pour ne pas changer)</label>
        <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2 mb-4" autocomplete="new-password">

        <label class="block mb-6 font-semibold" for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border rounded px-3 py-2 mb-6" autocomplete="new-password">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.managers.index')); ?>" class="ml-4 text-gray-600 hover:underline">Annuler</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/managers/edit.blade.php ENDPATH**/ ?>