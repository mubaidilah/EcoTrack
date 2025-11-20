<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack - Articles &amp; Insights</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#34D399", // A vibrant green
            "background-light": "#F0FDF4",
            "background-dark": "#1F2937",
            "card-light": "#FFFFFF",
            "card-dark": "#374151",
            "text-light": "#374151",
            "text-dark": "#E5E7EB",
            "text-muted-light": "#6B7280",
            "text-muted-dark": "#9CA3AF",
            "border-light": "#E5E7EB",
            "border-dark": "#4B5563"
          },
          fontFamily: {
            display: ["Poppins", "sans-serif"],
          },
          borderRadius: {
            DEFAULT: "0.75rem", // 12px
            lg: '1rem', // 16px
            xl: '1.25rem' // 20px
          },
        },
      },
    };
  </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
<div class="flex h-screen overflow-hidden">
<aside class="w-64 flex-shrink-0 bg-card-light dark:bg-card-dark p-6 hidden lg:flex flex-col">
<div class="flex items-center gap-2 mb-10">
<span class="material-icons text-primary" style="font-size: 32px;">eco</span>
<span class="text-2xl font-bold text-text-light dark:text-text-dark">EcoTrack</span>
</div>
<nav class="flex flex-col space-y-2">
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">dashboard</span>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 bg-background-light dark:bg-background-dark text-primary font-semibold rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Articles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">leaderboard</span>
<span>Leaderboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">spa</span>
<span>Wellness</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">shopping_bag</span>
<span>Products</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">history</span>
<span>History</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">settings</span>
<span>Settings</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">notifications</span>
<span>Notifications</span>
</a>
</nav>
</aside>
<main class="flex-1 flex flex-col overflow-hidden">
<header class="flex-shrink-0 bg-card-light dark:bg-card-dark border-b border-border-light dark:border-border-dark">
<div class="flex items-center justify-between h-20 px-8">
<nav class="hidden md:flex items-center space-x-8">
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Home</a>
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Articles</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Health</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Community</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Rewards</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Products</a>
</nav>
<div class="flex items-center gap-6 ml-auto">
<button class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark">
<span class="material-icons">search</span>
</button>
<span class="text-text-light dark:text-text-dark font-medium">Hi, Sarah</span>
<div class="relative">
<button class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark">
<span class="material-icons">notifications</span>
</button>
<span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-white text-xs font-bold">3</span>
</div>
</div>
</div>
</header>
<div class="flex-1 overflow-y-auto p-8">
<div class="mb-8">
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Articles &amp; Insights</h1>
<p class="text-text-muted-light dark:text-text-muted-dark mt-1">Explore our curated content on environmental health and personal wellness.</p>
</div>
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm mb-8">
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="relative md:col-span-2">
<span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark">search</span>
<input class="w-full pl-10 pr-4 py-2.5 border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark rounded-lg focus:ring-primary focus:border-primary" placeholder="Search articles, guides..." type="text"/>
</div>
<div class="relative">
<span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark">filter_list</span>
<select class="w-full pl-10 pr-4 py-2.5 border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark rounded-lg focus:ring-primary focus:border-primary appearance-none">
<option>All Categories</option>
<option>Nutrition</option>
<option>Fitness</option>
<option>Eco-Lifestyle</option>
<option>Sustainability</option>
</select>
<span class="material-icons absolute right-3 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark pointer-events-none">expand_more</span>
</div>
</div>
</div>
<div class="space-y-10">
<section>
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-4">Latest Articles</h2>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Healthy salad bowl" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcSYNyVTauMnJ-xquUcxL4V3x7J3QgS7mM4hChGcAK6hmbxThMgD0_YhQIViejCGbKrK0bEyyPfiYekc3QWeJ7q-UxW5Ag5cDunoey4tj28eDmcrDfoEM8m5fkrSJJoc7NK-hMR4VO0fewbjRpS3U0tQIJbkluKPh9XnRgGS3dOwp1PPJ3CsgWvvPSY3ZqV8-KVRY_KSEM0UOFmMp0-Vte1zCq7-t_C3jZRrWbyNkKWaJ9kCgguO6FbjijjNTlBbtvDEo2sYiQog"/>
<div class="p-6 flex-grow flex flex-col">
<h3 class="text-lg font-semibold text-text-light dark:text-text-dark mb-2">The Ultimate Guide to a Plant-Based Diet</h3>
<p class="text-text-muted-light dark:text-text-muted-dark text-sm flex-grow">Discover the benefits of plant-based eating for your health and the planet. This guide covers everything you need to know to get started.</p>
<a class="mt-4 inline-block text-primary font-semibold text-sm hover:underline" href="#">Read More →</a>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Person doing yoga outdoors" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div class="p-6 flex-grow flex flex-col">
<h3 class="text-lg font-semibold text-text-light dark:text-text-dark mb-2">5 Morning Exercises to Boost Your Energy</h3>
<p class="text-text-muted-light dark:text-text-muted-dark text-sm flex-grow">Start your day right with these simple yet effective exercises. No equipment needed, just your motivation to feel great.</p>
<a class="mt-4 inline-block text-primary font-semibold text-sm hover:underline" href="#">Read More →</a>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Recycling bins" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
<div class="p-6 flex-grow flex flex-col">
<h3 class="text-lg font-semibold text-text-light dark:text-text-dark mb-2">Zero-Waste Living: A Beginner's Guide</h3>
<p class="text-text-muted-light dark:text-text-muted-dark text-sm flex-grow">Reducing your waste is easier than you think. Learn practical tips and swaps to begin your journey towards a zero-waste lifestyle.</p>
<a class="mt-4 inline-block text-primary font-semibold text-sm hover:underline" href="#">Read More →</a>
</div>
</div>
</div>
</section>
<section>
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-4">Popular Guides</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm p-4 flex items-start gap-4">
<img alt="Air purifier" class="w-24 h-24 object-cover rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1GztvU2P7ebdF1DRVa69DcpNc5j4-faZMDGioC92gaViO3JUIHnXaCZuBEYdxabB_5oKdvYBPgIHT5IC6pbs99rTfnSQq7YOKMimYN8YhCNwxptpuEqDz3M0CmI6O8gHdspYBQ57hwd3IiALhcT61nFdfh2PKh1Rw0-Y6iFf6TsGE6uia9nmRGt-WY5Or91Q0o4b7NlZ8vM5yD16kKXmgKJGaEXKGwIPKjTZiXBxnEj0w9NRr0c87DG6nIqjaqLWetFNlKqhEQw"/>
<div class="flex-1">
<span class="text-xs font-semibold uppercase text-primary">Sustainability</span>
<h3 class="font-semibold text-text-light dark:text-text-dark mt-1">Improving Your Home's Air Quality</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1">Simple steps and products that can help you breathe cleaner air indoors.</p>
<a class="mt-2 inline-block text-primary font-semibold text-sm hover:underline" href="#">Read Guide →</a>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm p-4 flex items-start gap-4">
<img alt="Organic vegetables" class="w-24 h-24 object-cover rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2utXyXBIdJklWMKuUOjbuhRAeG6Xwg6iGKqereOT3-puaLiiN2wvt2cg0YQnI396Fajal-EQdX5zqVxvozHemf2LnmUsqnFA6oZ6Lbnw7pvlOrYSq4v7gmFWf5hdbYkO1BIYaWA7Z2FZI7MqrwjIYhuTxkjj1zmmF_vWf4Jdtmf82-WIxBc4Oz_64lJ6sbOs3i0w7K8yP8H6wz8GasFdAvJthqyQpQKHjyM4UZUQhMm37z0msxKI9fjk7okdL9-qJ8LxLKLxnvQ"/>
<div class="flex-1">
<span class="text-xs font-semibold uppercase text-primary">Nutrition</span>
<h3 class="font-semibold text-text-light dark:text-text-dark mt-1">Meal Prepping for a Healthy Week</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1">Save time and eat healthier by planning your meals in advance. Get our top tips.</p>
<a class="mt-2 inline-block text-primary font-semibold text-sm hover:underline" href="#">Read Guide →</a>
</div>
</div>
</div>
</section>
<section>
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-4">Categories</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
<a class="block group" href="#">
<div class="relative rounded-xl overflow-hidden aspect-square">
<img alt="Nutrition" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcSYNyVTauMnJ-xquUcxL4V3x7J3QgS7mM4hChGcAK6hmbxThMgD0_YhQIViejCGbKrK0bEyyPfiYekc3QWeJ7q-UxW5Ag5cDunoey4tj28eDmcrDfoEM8m5fkrSJJoc7NK-hMR4VO0fewbjRpS3U0tQIJbkluKPh9XnRgGS3dOwp1PPJ3CsgWvvPSY3ZqV8-KVRY_KSEM0UOFmMp0-Vte1zCq7-t_C3jZRrWbyNkKWaJ9kCgguO6FbjijjNTlBbtvDEo2sYiQog"/>
<div class="absolute inset-0 bg-black/40"></div>
<h3 class="absolute bottom-4 left-4 text-white text-lg font-bold">Nutrition</h3>
</div>
</a>
<a class="block group" href="#">
<div class="relative rounded-xl overflow-hidden aspect-square">
<img alt="Fitness" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div class="absolute inset-0 bg-black/40"></div>
<h3 class="absolute bottom-4 left-4 text-white text-lg font-bold">Fitness</h3>
</div>
</a>
<a class="block group" href="#">
<div class="relative rounded-xl overflow-hidden aspect-square">
<img alt="Eco-Lifestyle" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
<div class="absolute inset-0 bg-black/40"></div>
<h3 class="absolute bottom-4 left-4 text-white text-lg font-bold">Eco-Lifestyle</h3>
</div>
</a>
<a class="block group" href="#">
<div class="relative rounded-xl overflow-hidden aspect-square">
<img alt="Sustainability" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrbr9rG4HCavv66og2S2pP_7Gl0TBWcVdURBAtheCNbN-Rp7wPWqqgip2KTYecWecvZFZVeTd5XPxLSlEie-_CBmMNGPsUte0TGdRXVpVewxFVJDZNQscV2DjgUsp_qsEzy_LR3d7Kn0PVtX8uNbmYCFyplvuI3wUesTnwdsjcMBlxl3Jg6qPOB8jOJWJlFXwVxiM4ljm5lq7RzTrtJxMkYzmxlrjdQRVJH7gqlg9BI3zwnoLRQeqRhYAzNwh8a36W52Ojp934DA"/>
<div class="absolute inset-0 bg-black/40"></div>
<h3 class="absolute bottom-4 left-4 text-white text-lg font-bold">Sustainability</h3>
</div>
</a>
</div>
</section>
</div>
</div>
</main>
</div>

</body></html>