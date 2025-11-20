<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack Products Marketplace</title>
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
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">leaderboard</span>
<span>Analytics</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark rounded-lg font-semibold" href="#">
<span class="material-icons text-primary">storefront</span>
<span>Marketplace</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Articles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">spa</span>
<span>Wellness</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">groups</span>
<span>Community</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">recommend</span>
<span>Recommendations</span>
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
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Planet</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Health</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Community</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Rewards</a>
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Products</a>
</nav>
<div class="flex items-center gap-6 ml-auto">
<button class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark">
<span class="material-icons">search</span>
</button>
<span class="text-text-light dark:text-text-dark font-medium">Hi, Sarah</span>
<div class="relative">
<button class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark">
<span class="material-icons">shopping_cart</span>
</button>
<span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-white text-xs font-bold">2</span>
</div>
</div>
</div>
</header>
<div class="flex-1 overflow-y-auto p-8">
<div class="mb-8">
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Eco-Friendly Marketplace</h1>
<p class="text-text-muted-light dark:text-text-muted-dark mt-1">Discover products that are good for you and the planet.</p>
</div>
<div class="bg-card-light dark:bg-card-dark p-4 rounded-xl shadow-sm mb-8 flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center gap-4">
<span class="font-semibold text-text-light dark:text-text-dark">Filters:</span>
<div class="relative">
<select class="pl-4 pr-8 py-2 border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark rounded-lg text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary">
<option>All Categories</option>
<option>Home &amp; Living</option>
<option>Personal Care</option>
<option>Fashion</option>
<option>Sustainable Tech</option>
</select>
<span class="material-icons absolute right-2 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark pointer-events-none">expand_more</span>
</div>
<div class="relative">
<select class="pl-4 pr-8 py-2 border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark rounded-lg text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary">
<option>Any Price</option>
<option>$0 - $25</option>
<option>$25 - $50</option>
<option>$50 - $100</option>
<option>$100+</option>
</select>
<span class="material-icons absolute right-2 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex items-center gap-4">
<span class="font-semibold text-text-light dark:text-text-dark">Sort by:</span>
<div class="relative">
<select class="pl-4 pr-8 py-2 border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark rounded-lg text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary">
<option>Popularity</option>
<option>Newest</option>
<option>Price: Low to High</option>
<option>Price: High to Low</option>
</select>
<span class="material-icons absolute right-2 top-1/2 -translate-y-1/2 text-text-muted-light dark:text-text-muted-dark pointer-events-none">expand_more</span>
</div>
</div>
</div>
<section class="mb-12">
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">Featured Products</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Smart Air Purifier" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1GztvU2P7ebdF1DRVa69DcpNc5j4-faZMDGioC92gaViO3JUIHnXaCZuBEYdxabB_5oKdvYBPgIHT5IC6pbs99rTfnSQq7YOKMimYN8YhCNwxptpuEqDz3M0CmI6O8gHdspYBQ57hwd3IiALhcT61nFdfh2PKh1Rw0-Y6iFf6TsGE6uia9nmRGt-WY5Or91Q0o4b7NlZ8vM5yD16kKXmgKJGaEXKGwIPKjTZiXBxnEj0w9NRr0c87DG6nIqjaqLWetFNlKqhEQw"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Smart Air Purifier</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Energy-efficient purifier with HEPA filter.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$89.99</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Add to Cart</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Reusable Glass Water Bottle" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuDqcBnciBCgLvL59-kJoytjS-jmw1NLTVrlc6ChYtWBx5aypS2U2FQlR58rmLfgoKyyn98y8ZIiu-PfT0zNUoEqk4Z0gRcuFLKSI5MZCm4jfSxPuJu05MrOtcWbSJ5ETzwHEHB1-Kvpf8TXUeepf550nlhSHjusGr_pqgpcEHk6Mg4v1_ZmNidfL8wbr2iFQaN7m4fQhK_I-D52bAcghiewNjrcmNKTL4Csz0Q5OMO--nAhrjDfD3eb69rdm0qPTICFCTN4OoXw"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Reusable Glass Bottle</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Durable borosilicate glass with bamboo lid.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$24.50</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Add to Cart</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Organic Cotton Tote Bag" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Organic Cotton Tote</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">A stylish and sturdy bag for everyday use.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$15.00</span>
<button class="px-4 py-2 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View Details</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Bamboo Toothbrush Set" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2utXyXBIdJklWMKuUOjbuhRAeG6Xwg6iGKqereOT3-puaLiiN2wvt2cg0YQnI396Fajal-EQdX5zqVxvozHemf2LnmUsqnFA6oZ6Lbnw7pvlOrYSq4v7gmFWf5hdbYkO1BIYaWA7Z2FZI7MqrwjIYhuTxkjj1zmmF_vWf4Jdtmf82-WIxBc4Oz_64lJ6sbOs3i0w7K8yP8H6wz8GasFdAvJthqyQpQKHjyM4UZUQhMm37z0msxKI9fjk7okdL9-qJ8LxLKLxnvQ"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Bamboo Toothbrush Set</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Set of 4 biodegradable toothbrushes.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$9.99</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Add to Cart</button>
</div>
</div>
</div>
</div>
</section>
<section class="mb-12">
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">New Arrivals</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Recycled Material Yoga Mat" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Recycled Yoga Mat</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Non-slip, eco-friendly mat for your daily practice.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$45.00</span>
<button class="px-4 py-2 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View Details</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Compost Bin" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrbr9rG4HCavv66og2S2pP_7Gl0TBWcVdURBAtheCNbN-Rp7wPWqqgip2KTYecWecvZFZVeTd5XPxLSlEie-_CBmMNGPsUte0TGdRXVpVewxFVJDZNQscV2DjgUsp_qsEzy_LR3d7Kn0PVtX8uNbmYCFyplvuI3wUesTnwdsjcMBlxl3Jg6qPOB8jOJWJlFXwVxiM4ljm5lq7RzTrtJxMkYzmxlrjdQRVJH7gqlg9BI3zwnoLRQeqRhYAzNwh8a36W52Ojp934DA"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Kitchen Compost Bin</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Sleek and odorless design for your countertop.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$35.99</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Add to Cart</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden flex flex-col">
<img alt="Organic Herb Garden Kit" class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcSYNyVTauMnJ-xquUcxL4V3x7J3QgS7mM4hChGcAK6hmbxThMgD0_YhQIViejCGbKrK0bEyyPfiYekc3QWeJ7q-UxW5Ag5cDunoey4tj28eDmcrDfoEM8m5fkrSJJoc7NK-hMR4VO0fewbjRpS3U0tQIJbkluKPh9XnRgGS3dOwp1PPJ3CsgWvvPSY3ZqV8-KVRY_KSEM0UOFmMp0-Vte1zCq7-t_C3jZRrWbyNkKWaJ9kCgguO6FbjijjNTlBbtvDEo2sYiQog"/>
<div class="p-4 flex flex-col flex-grow">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Organic Herb Garden Kit</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Grow your own fresh herbs right at home.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-xl text-primary">$29.99</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Add to Cart</button>
</div>
</div>
</div>
</div>
</section>
<section>
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">Shop by Category</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
<a class="relative rounded-xl overflow-hidden group h-40 flex items-center justify-center p-4 text-center bg-gray-500" href="#">
<img alt="Home &amp; Living" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-75 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2utXyXBIdJklWMKuUOjbuhRAeG6Xwg6iGKqereOT3-puaLiiN2wvt2cg0YQnI396Fajal-EQdX5zqVxvozHemf2LnmUsqnFA6oZ6Lbnw7pvlOrYSq4v7gmFWf5hdbYkO1BIYaWA7Z2FZI7MqrwjIYhuTxkjj1zmmF_vWf4Jdtmf82-WIxBc4Oz_64lJ6sbOs3i0w7K8yP8H6wz8GasFdAvJthqyQpQKHjyM4UZUQhMm37z0msxKI9fjk7okdL9-qJ8LxLKLxnvQ"/>
<h3 class="relative text-white font-bold text-xl">Home &amp; Living</h3>
</a>
<a class="relative rounded-xl overflow-hidden group h-40 flex items-center justify-center p-4 text-center bg-gray-500" href="#">
<img alt="Personal Care" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-75 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuDqcBnciBCgLvL59-kJoytjS-jmw1NLTVrlc6ChYtWBx5aypS2U2FQlR58rmLfgoKyyn98y8ZIiu-PfT0zNUoEqk4Z0gRcuFLKSI5MZCm4jfSxPuJu05MrOtcWbSJ5ETzwHEHB1-Kvpf8TXUeepf550nlhSHjusGr_pqgpcEHk6Mg4v1_ZmNidfL8wbr2iFQaN7m4fQhK_I-D52bAcghiewNjrcmNKTL4Csz0Q5OMO--nAhrjDfD3eb69rdm0qPTICFCTN4OoXw"/>
<h3 class="relative text-white font-bold text-xl">Personal Care</h3>
</a>
<a class="relative rounded-xl overflow-hidden group h-40 flex items-center justify-center p-4 text-center bg-gray-500" href="#">
<img alt="Fashion" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-75 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<h3 class="relative text-white font-bold text-xl">Fashion</h3>
</a>
<a class="relative rounded-xl overflow-hidden group h-40 flex items-center justify-center p-4 text-center bg-gray-500" href="#">
<img alt="Sustainable Tech" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-75 transition-all" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1GztvU2P7ebdF1DRVa69DcpNc5j4-faZMDGioC92gaViO3JUIHnXaCZuBEYdxabB_5oKdvYBPgIHT5IC6pbs99rTfnSQq7YOKMimYN8YhCNwxptpuEqDz3M0CmI6O8gHdspYBQ57hwd3IiALhcT61nFdfh2PKh1Rw0-Y6iFf6TsGE6uia9nmRGt-WY5Or91Q0o4b7NlZ8vM5yD16kKXmgKJGaEXKGwIPKjTZiXBxnEj0w9NRr0c87DG6nIqjaqLWetFNlKqhEQw"/>
<h3 class="relative text-white font-bold text-xl">Sustainable Tech</h3>
</a>
</div>
</section>
</div>
</main>
</div>

</body></html>