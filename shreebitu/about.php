<?php
require_once 'includes/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MODFIRE</title>
    <meta name="description" content="Learn more about MODFIRE, our mission, and the team behind the premium cloud app catalog.">
    
    <!-- External Assets -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?php echo $assets_url; ?>images/logo.png">

</head>
<body class="flex h-screen overflow-hidden overflow-x-hidden theme-transition" style="background: var(--bg-primary); color: var(--text-primary)">

    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-full relative z-10 w-full overflow-hidden theme-transition">
        <?php 
        $page_title = 'About Us';
        $breadcrumb_html = '
            <div class="flex items-center gap-2 text-sm" style="color: var(--text-tertiary)">
                <a href="index.php" class="hover:opacity-70 font-medium transition-colors" style="color: var(--color-brand-500)">Store</a>
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                <span class="font-bold uppercase tracking-widest text-[11px]" style="color: var(--text-primary)">Our Story</span>
            </div>';

        ob_start(); ?>
        <form action="index.php" method="GET" class="relative group w-full max-w-md">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span class="material-symbols-outlined text-[20px] transition-colors" style="color: var(--text-tertiary)">search</span>
            </div>
            <input type="text" name="search" placeholder="Search for applications..." 
                class="w-full border-none rounded-2xl py-2.5 pl-12 pr-4 text-sm font-medium transition-all outline-none shadow-sm"
                style="background: var(--bg-tertiary); color: var(--text-primary)">
        </form>
        <?php 
        $header_custom_content = ob_get_clean();
        include 'includes/header.php'; 
        ?>

        <!-- Content Container -->
        <div class="flex-1 overflow-y-auto custom-scroll">
            <div class="max-w-4xl mx-auto mt-12 md:mt-16 px-4 md:px-8 lg:px-10 pb-20">
                
                <div class="text-center mb-16 animate-fade-in-up" style="opacity:0">
                    <h1 class="text-4xl md:text-6xl font-black tracking-tight mb-6" style="color: var(--text-primary)">Mission & Vision</h1>
                    <p class="text-lg md:text-xl leading-relaxed max-w-2xl mx-auto font-medium" style="color: var(--text-secondary)">MODFIRE is a community-driven platform dedicated to providing the best software and apps with a focus on safety, speed, and accessibility.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20 stagger-children">
                    <!-- Vision -->
                    <div class="p-8 md:p-10 rounded-[40px] border shadow-sm theme-transition animate-fade-in-up" style="opacity:0; background: var(--bg-secondary); border-color: var(--border-primary)">
                        <div class="w-16 h-16 rounded-3xl flex items-center justify-center mb-8" style="background: var(--color-brand-50); color: var(--color-brand-600)">
                            <span class="material-symbols-outlined text-[32px]">rocket_launch</span>
                        </div>
                        <h3 class="text-2xl font-bold mb-4" style="color: var(--text-primary)">Our Vision</h3>
                        <p class="leading-relaxed" style="color: var(--text-secondary)">To become the world's most trusted independent app catalog, empowering developers to reach their audience without barriers and users to download with complete peace of mind.</p>
                    </div>

                    <!-- Values -->
                    <div class="p-8 md:p-10 rounded-[40px] border shadow-sm theme-transition animate-fade-in-up" style="opacity:0; background: var(--bg-secondary); border-color: var(--border-primary)">
                        <div class="w-16 h-16 rounded-3xl flex items-center justify-center mb-8" style="background: rgba(34,197,94,0.1); color: var(--color-success)">
                            <span class="material-symbols-outlined text-[32px]">security</span>
                        </div>
                        <h3 class="text-2xl font-bold mb-4" style="color: var(--text-primary)">Core Values</h3>
                        <p class="leading-relaxed" style="color: var(--text-secondary)">Safety first, transparency always, and performance without compromise. We believe in a web where software is accessible to everyone, safely and quickly.</p>
                    </div>
                </div>

                <!-- Founder Banner -->
                <div class="rounded-[48px] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl animate-fade-in-up" style="opacity:0; background: linear-gradient(135deg, var(--color-brand-900), var(--color-brand-700)); box-shadow: var(--shadow-glow)">
                    <div class="relative z-10">
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Built by Bitu Talukdar</h2>
                        <p class="text-indigo-100 text-lg mb-10 opacity-80 max-w-xl mx-auto">MODFIRE was founded with the goal of creating a clean, ad-free, and straightforward way to access essential software.</p>
                        <div class="flex justify-center gap-4">
                            <a href="index.php" class="bg-white text-indigo-900 px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-indigo-50 transition-all shadow-xl active:scale-95">Explore Marketplace</a>
                        </div>
                    </div>
                    <!-- Decorative elements -->
                    <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
                </div>
            </div>
        <?php include 'includes/footer.php'; ?>
        </div>
    </main>

</body>
</html>