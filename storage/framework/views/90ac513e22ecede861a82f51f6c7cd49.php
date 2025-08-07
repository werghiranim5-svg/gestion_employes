

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white shadow rounded p-6">
            <h2>Total employés</h2>
            <p class="text-3xl font-bold"><?php echo e($totalEmployes); ?></p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Total managers</h2>
            <p class="text-3xl font-bold"><?php echo e($totalManagers); ?></p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Salaires totaux</h2>
            <p class="text-3xl font-bold"><?php echo e(number_format($salairesTotal, 2, ',', ' ')); ?> €</p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Congés en attente</h2>
            <p class="text-3xl font-bold text-yellow-600"><?php echo e($congesEnAttente); ?></p>
        </div>
    </div>

    <div class="mb-6 space-x-4">
    <button onclick="location.href='<?php echo e(route('admin.employes.create')); ?>'" 
        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Ajouter un nouvel employé
    </button>
   <button onclick="location.href='<?php echo e(route('admin.managers.create')); ?>'" 
    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
    Ajouter un manager
   </button>

</div>


    
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>