<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Admin - MELODI'); ?></title>

    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('favicon.svg')); ?>?v=2">
    <link rel="icon" type="image/png" sizes="64x64" href="<?php echo e(asset('favicon.png')); ?>?v=2">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-dark text-brown-100 font-sans antialiased" x-data="{ sidebarOpen: true, mobileSidebar: false }">
    <div class="flex min-h-screen">
        
        <aside class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-dark-100 border-r border-brown-800/30 transform transition-transform duration-300 lg:translate-x-0"
               :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            
            <div class="h-20 shrink-0 flex items-center justify-center border-b border-brown-800/30">
                <a href="<?php echo e(route('backend.dashboard')); ?>" class="text-gold-500 font-serif text-xl tracking-[0.3em] font-bold">M E L O D I</a>
            </div>

            
            <nav class="flex-1 min-h-0 overflow-y-auto overscroll-contain p-4 pb-6 space-y-1">
                <a href="<?php echo e(route('backend.dashboard')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.dashboard') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Dashboard
                </a>

                <a href="<?php echo e(route('backend.kategori.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.kategori.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Kategori
                </a>

                <a href="<?php echo e(route('backend.acara.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.acara.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Acara
                </a>

                <a href="<?php echo e(route('backend.user.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.user.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Users
                </a>


                <a href="<?php echo e(route('backend.bundling.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.bundling.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Paket Bundling
                </a>

                <a href="<?php echo e(route('backend.spk.bobot')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.spk.bobot*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                    Bobot &amp; Responden AHP
                </a>

                <a href="<?php echo e(route('backend.spk.penilaian')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.spk.penilaian*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Penilaian Paket
                </a>

                <a href="<?php echo e(route('backend.spk.perhitungan')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.spk.perhitungan*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Hasil &amp; Ranking
                </a>

                <a href="<?php echo e(route('backend.booking.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.booking.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Booking
                </a>

                <a href="<?php echo e(route('backend.review.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('backend.review.*') ? 'active' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    Review
                </a>

                <div class="pt-6 mt-6 border-t border-brown-800/30">

                    <a href="<?php echo e(route('home')); ?>" class="sidebar-link">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Website
                    </a>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-link w-full">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        
        <div x-show="mobileSidebar" @click="mobileSidebar = false"
             class="fixed inset-0 bg-black/60 z-40 lg:hidden" x-transition.opacity></div>

        
        <div class="flex-1 lg:ml-64 min-w-0" style="min-width: 0;">
            
            <header class="h-20 bg-dark-100/80 backdrop-blur-md border-b border-brown-800/30 flex items-center justify-between px-6 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden text-brown-300 hover:text-gold-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-lg font-serif text-brown-100"><?php echo e($header ?? 'Dashboard'); ?></h1>
                </div>

                <div class="flex items-center gap-4">
                    <?php if(isset($headerActions)): ?>
                        <?php echo e($headerActions); ?>

                    <?php endif; ?>
                    <a href="<?php echo e(route('backend.profile.edit')); ?>" class="flex items-center gap-3 group">
                        <span class="text-sm text-brown-400 group-hover:text-gold-400 transition-colors"><?php echo e(Auth::user()->nama); ?></span>
                        <div class="w-8 h-8 bg-gold-500/20 rounded-full flex items-center justify-center border border-gold-500/30 overflow-hidden group-hover:border-gold-500/60 transition-colors">
                            <?php if(Auth::user()->foto): ?>
                                <img src="<?php echo e(asset('storage/' . Auth::user()->foto)); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-gold-400 text-xs font-bold"><?php echo e(strtoupper(substr(Auth::user()->nama, 0, 1))); ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            </header>

            
            <?php if(session('success')): ?>
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                     class="mx-6 mt-4 bg-green-900/30 border border-green-700/30 text-green-400 px-6 py-3 rounded-lg">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <main class="p-6">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\Sari DSL Manullang\Downloads\event_organizer-main\resources\views/layouts/backend.blade.php ENDPATH**/ ?>