<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Gestion Employés'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar fixée en haut -->
    <nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
        <div class="text-xl font-bold">Gestion Employés</div>
        <div>
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="mr-4 text-blue-600 hover:underline">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="text-blue-600 hover:underline">Register</a>
            <?php else: ?>
                <span class="mr-4">Bonjour, <?php echo e(Auth::user()->name); ?></span>

                <?php if(Auth::user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="mr-4 text-blue-600 hover:underline">Dashboard Admin</a>
                <?php elseif(Auth::user()->role === 'manager'): ?>
                    <a href="<?php echo e(route('manager.dashboard')); ?>" class="mr-4 text-blue-600 hover:underline">Dashboard Manager</a>
                <?php else: ?>
                    <a href="<?php echo e(route('employe.dashboard')); ?>" class="mr-4 text-blue-600 hover:underline">Dashboard Employé</a>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <button class="text-red-500 hover:underline">Déconnexion</button>
                </form>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Pour que le contenu ne soit pas caché sous la navbar fixe, on ajoute un padding top -->
    <main class="flex-1 container mx-auto p-4 pt-20">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-gray-200 text-center p-4">
        &copy; <?php echo e(date('Y')); ?> - Application Gestion_Employes
    </footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/layouts/app.blade.php ENDPATH**/ ?>