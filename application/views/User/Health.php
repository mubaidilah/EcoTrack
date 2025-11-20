<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack - Seri Datles</title>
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
<a class="flex items-center gap-3 px-4 py-2 bg-background-light dark:bg-background-dark text-primary font-semibold rounded-lg" href="#">
<span class="material-icons">star</span>
<span>Seri Datles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">leaderboard</span>
<span>Cestvnists</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Artivel beduits</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">inventory_2</span>
<span>Costel loctits</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">inbox</span>
<span>Box Adviies</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">history</span>
<span>Restem Jatlrdas</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">recommend</span>
<span>Recmamdabits</span>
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
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Health</a>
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
<div class="max-w-7xl mx-auto">
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark mb-2">Seri Datles</h1>
<p class="text-text-muted-light dark:text-text-muted-dark mb-8">Track your progress in environmental and wellness challenges.</p>
<section class="mb-12">
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">Active Challenges</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm flex flex-col">
<div class="flex items-center gap-4 mb-4">
<div class="w-12 h-12 flex items-center justify-center bg-primary/20 rounded-full">
<span class="material-icons text-primary text-3xl">local_florist</span>
</div>
<div>
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">30-Day Green Commute</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Reduce your carbon footprint.</p>
</div>
</div>
<div>
<div class="flex justify-between text-sm mb-1 text-text-muted-light dark:text-text-muted-dark">
<span>Progress</span>
<span class="font-medium text-text-light dark:text-text-dark">75%</span>
</div>
<div class="w-full bg-background-light dark:bg-background-dark rounded-full h-2.5">
<div class="bg-primary h-2.5 rounded-full" style="width: 75%"></div>
</div>
</div>
<div class="mt-6 flex justify-between items-center">
<span class="text-sm text-text-muted-light dark:text-text-muted-dark"><span class="material-icons text-sm align-middle mr-1">timer</span>8 days left</span>
<button class="px-5 py-2.5 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View Details</button>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm flex flex-col">
<div class="flex items-center gap-4 mb-4">
<div class="w-12 h-12 flex items-center justify-center bg-blue-500/20 rounded-full">
<span class="material-icons text-blue-500 text-3xl">water_drop</span>
</div>
<div>
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Mindful Hydration</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Stay hydrated for 2 weeks.</p>
</div>
</div>
<div>
<div class="flex justify-between text-sm mb-1 text-text-muted-light dark:text-text-muted-dark">
<span>Progress</span>
<span class="font-medium text-text-light dark:text-text-dark">40%</span>
</div>
<div class="w-full bg-background-light dark:bg-background-dark rounded-full h-2.5">
<div class="bg-blue-500 h-2.5 rounded-full" style="width: 40%"></div>
</div>
</div>
<div class="mt-6 flex justify-between items-center">
<span class="text-sm text-text-muted-light dark:text-text-muted-dark"><span class="material-icons text-sm align-middle mr-1">timer</span>12 days left</span>
<button class="px-5 py-2.5 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View Details</button>
</div>
</div>
</div>
</section>
<section class="mb-12">
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">Completed Series</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="bg-card-light dark:bg-card-dark p-5 rounded-xl shadow-sm flex flex-col items-center text-center">
<div class="w-16 h-16 flex items-center justify-center bg-primary/20 rounded-full mb-3">
<span class="material-icons text-primary text-4xl">recycling</span>
</div>
<h3 class="font-semibold text-text-light dark:text-text-dark">Zero-Waste Week</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1">Completed: 2 weeks ago</p>
<button class="mt-4 w-full px-4 py-2 border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark font-semibold rounded-lg text-sm hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">View Details</button>
</div>
<div class="bg-card-light dark:bg-card-dark p-5 rounded-xl shadow-sm flex flex-col items-center text-center">
<div class="w-16 h-16 flex items-center justify-center bg-primary/20 rounded-full mb-3">
<span class="material-icons text-primary text-4xl">self_improvement</span>
</div>
<h3 class="font-semibold text-text-light dark:text-text-dark">Digital Detox</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1">Completed: 1 month ago</p>
<button class="mt-4 w-full px-4 py-2 border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark font-semibold rounded-lg text-sm hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">View Details</button>
</div>
</div>
</section>
<section>
<h2 class="text-2xl font-semibold text-text-light dark:text-text-dark mb-6">Recommended Series</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden">
<img alt="Person gardening" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
<div class="p-6">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Urban Gardening Start</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 mb-4">Start your own edible garden at home.</p>
<button class="w-full px-5 py-2.5 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-primary/90 transition-colors">Start Challenge</button>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden">
<img alt="Healthy meal" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcSYNyVTauMnJ-xquUcxL4V3x7J3QgS7mM4hChGcAK6hmbxThMgD0_YhQIViejCGbKrK0bEyyPfiYekc3QWeJ7q-UxW5Ag5cDunoey4tj28eDmcrDfoEM8m5fkrSJJoc7NK-hMR4VO0fewbjRpS3U0tQIJbkluKPh9XnRgGS3dOwp1PPJ3CsgWvvPSY3ZqV8-KVRY_KSEM0UOFmMp0-Vte1zCq7-t_C3jZRrWbyNkKWaJ9kCgguO6FbjijjNTlBbtvDEo2sYiQog"/>
<div class="p-6">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Plant-Based Eating</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 mb-4">Discover delicious and healthy recipes.</p>
<button class="w-full px-5 py-2.5 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-primary/90 transition-colors">Start Challenge</button>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark rounded-xl shadow-sm overflow-hidden">
<img alt="Person meditating outdoors" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div class="p-6">
<h3 class="font-semibold text-lg text-text-light dark:text-text-dark">Outdoor Mindfulness</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 mb-4">Connect with nature and find your peace.</p>
<button class="w-full px-5 py-2.5 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-primary/90 transition-colors">Start Challenge</button>
</div>
</div>
</div>
</section>
</div>
</div>
</main>
</div>

</body></html>