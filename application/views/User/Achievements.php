<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack Achievements</title>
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
<style>
        .progress-ring__circle {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>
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
<span class="material-icons">emoji_events</span>
<span>Achievements</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Articles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">storefront</span>
<span>Marketplace</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">people</span>
<span>Community</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">settings</span>
<span>Settings</span>
</a>
</nav>
</aside>
<main class="flex-1 flex flex-col overflow-hidden">
<header class="flex-shrink-0 bg-card-light dark:bg-card-dark border-b border-border-light dark:border-border-dark">
<div class="flex items-center justify-between h-20 px-8">
<nav class="hidden md:flex items-center space-x-8">
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Home</a>
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Achievements</a>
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
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark mb-6">Your Achievements &amp; Stats</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 space-y-8">
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<div class="flex justify-between items-center mb-4">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark">Your Milestones</h2>
<a class="text-sm font-semibold text-primary" href="#">View All</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg flex flex-col items-center text-center">
<span class="material-icons text-primary text-4xl mb-2">local_fire_department</span>
<p class="font-semibold text-text-light dark:text-text-dark">21 Days</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Longest Streak</p>
</div>
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg flex flex-col items-center text-center">
<span class="material-icons text-primary text-4xl mb-2">workspace_premium</span>
<p class="font-semibold text-text-light dark:text-text-dark">12,500</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Total Eco-Points</p>
</div>
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg flex flex-col items-center text-center">
<span class="material-icons text-primary text-4xl mb-2">co2</span>
<p class="font-semibold text-text-light dark:text-text-dark">50 kg</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">CO₂ Reduced</p>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<div class="flex justify-between items-center mb-6">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark">Badges Collection</h2>
<div class="flex items-center gap-2">
<button class="w-8 h-8 flex items-center justify-center rounded-full bg-background-light dark:bg-background-dark text-text-muted-light dark:text-text-muted-dark"><span class="material-icons">chevron_left</span></button>
<button class="w-8 h-8 flex items-center justify-center rounded-full bg-background-light dark:bg-background-dark text-text-muted-light dark:text-text-muted-dark"><span class="material-icons">chevron_right</span></button>
</div>
</div>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 text-center">
<div class="flex flex-col items-center">
<div class="w-24 h-24 rounded-full bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center mb-2 border-4 border-yellow-300">
<span class="material-icons text-yellow-500 text-5xl">directions_walk</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">10k Steps</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">Achieved 5 times</p>
</div>
<div class="flex flex-col items-center">
<div class="w-24 h-24 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center mb-2 border-4 border-blue-300">
<span class="material-icons text-blue-500 text-5xl">water_drop</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">Hydration Hero</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">Weekly Goal</p>
</div>
<div class="flex flex-col items-center">
<div class="w-24 h-24 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center mb-2 border-4 border-green-300">
<span class="material-icons text-green-500 text-5xl">recycling</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">Recycler</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">100 items recycled</p>
</div>
<div class="flex flex-col items-center">
<div class="w-24 h-24 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center mb-2 border-4 border-purple-300">
<span class="material-icons text-purple-500 text-5xl">self_improvement</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">Mindful Minute</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">7-day streak</p>
</div>
<div class="flex flex-col items-center opacity-40">
<div class="w-24 h-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center mb-2 border-4 border-gray-300">
<span class="material-icons text-gray-500 text-5xl">park</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">Tree Planter</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">Locked</p>
</div>
<div class="flex flex-col items-center opacity-40">
<div class="w-24 h-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center mb-2 border-4 border-gray-300">
<span class="material-icons text-gray-500 text-5xl">energy_savings_leaf</span>
</div>
<p class="font-semibold text-sm text-text-light dark:text-text-dark">Energy Saver</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark">Locked</p>
</div>
</div>
</div>
</div>
<div class="lg:col-span-1 space-y-8">
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<div class="flex justify-between items-center mb-4">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark">Historical Data</h2>
<div class="flex items-center gap-2 text-sm">
<span>This Year</span>
<span class="material-icons text-sm">arrow_drop_down</span>
</div>
</div>
<div>
<img alt="Chart showing eco-points over time" class="w-full h-auto rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
</div>
<div class="mt-6 space-y-4">
<div class="flex justify-between items-center">
<p class="text-sm font-medium text-text-light dark:text-text-dark">Eco-Points Earned</p>
<p class="font-semibold text-primary">+1,200 this month</p>
</div>
<div class="flex justify-between items-center">
<p class="text-sm font-medium text-text-light dark:text-text-dark">Habits Completed</p>
<p class="font-semibold text-text-light dark:text-text-dark">85%</p>
</div>
<div class="flex justify-between items-center">
<p class="text-sm font-medium text-text-light dark:text-text-dark">Carbon Footprint</p>
<p class="font-semibold text-red-500">-5% this month</p>
</div>
</div>
<button class="mt-6 w-full px-5 py-2.5 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View Full Report</button>
</div>
<div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark mb-4">Next Achievement</h2>
<div class="flex items-center gap-4">
<div class="w-16 h-16 flex-shrink-0 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center border-4 border-indigo-200">
<span class="material-icons text-indigo-500 text-4xl">volunteer_activism</span>
</div>
<div>
<p class="font-semibold text-text-light dark:text-text-dark">Community Helper</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Join 2 more community events</p>
</div>
</div>
<div class="mt-4">
<div class="flex justify-between text-sm font-medium text-text-muted-light dark:text-text-muted-dark mb-1">
<span>Progress</span>
<span>1/3 Events</span>
</div>
<div class="w-full bg-background-light dark:bg-background-dark rounded-full h-2.5">
<div class="bg-primary h-2.5 rounded-full" style="width: 33%"></div>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</div>

</body></html>