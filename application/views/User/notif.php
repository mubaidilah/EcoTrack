<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack Notifications</title>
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
<span class="material-icons">star_border</span>
<span>Seri Daties</span>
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
<a class="flex items-center gap-3 px-4 py-2 font-semibold text-primary bg-primary/10 dark:bg-primary/20 rounded-lg" href="#">
<span class="material-icons">notifications</span>
<span>Notifications</span>
</a>
</nav>
</aside>
<main class="flex-1 flex flex-col overflow-hidden">
<header class="flex-shrink-0 bg-card-light dark:bg-card-dark border-b border-border-light dark:border-border-dark">
<div class="flex items-center justify-between h-20 px-8">
<nav class="hidden md:flex items-center space-x-8">
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Home</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Planet</a>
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
<div class="max-w-4xl mx-auto">
<div class="flex justify-between items-center mb-6">
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Notifications</h1>
<button class="text-sm font-semibold text-primary hover:underline">Mark all as read</button>
</div>
<div class="flex items-center gap-4 mb-8">
<span class="text-sm font-medium text-text-muted-light dark:text-text-muted-dark">Filter by:</span>
<div class="flex items-center gap-2">
<button class="px-4 py-1.5 text-sm font-semibold bg-primary text-white rounded-full">All</button>
<button class="px-4 py-1.5 text-sm font-medium bg-card-light dark:bg-card-dark border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full transition-colors">Environment</button>
<button class="px-4 py-1.5 text-sm font-medium bg-card-light dark:bg-card-dark border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full transition-colors">Wellness</button>
<button class="px-4 py-1.5 text-sm font-medium bg-card-light dark:bg-card-dark border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full transition-colors">Community</button>
<button class="px-4 py-1.5 text-sm font-medium bg-card-light dark:bg-card-dark border border-border-light dark:border-border-dark text-text-muted-light dark:text-text-muted-dark hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full transition-colors">Rewards</button>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-2 rounded-xl shadow-sm">
<div class="space-y-2">
<div class="flex items-start gap-4 p-4 rounded-lg bg-primary/10 dark:bg-primary/20 relative">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-yellow-400/20 text-yellow-500 rounded-full">
<span class="material-icons text-xl">warning_amber</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">High Pollen Count Warning</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">The pollen count in your area is high. Consider staying indoors if you have allergies.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">2 minutes ago</p>
</div>
<span class="absolute top-4 right-4 h-2.5 w-2.5 rounded-full bg-primary"></span>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg bg-primary/10 dark:bg-primary/20 relative">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-blue-400/20 text-blue-500 rounded-full">
<span class="material-icons text-xl">water_drop</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">Wellness Reminder</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Time to hydrate! Don't forget to drink a glass of water.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">15 minutes ago</p>
</div>
<span class="absolute top-4 right-4 h-2.5 w-2.5 rounded-full bg-primary"></span>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg bg-primary/10 dark:bg-primary/20 relative">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-pink-400/20 text-pink-500 rounded-full">
<span class="material-icons text-xl">forum</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">New Message from EcoWarriors</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">"Hey everyone, who is joining the cleanup event this Saturday?"</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">1 hour ago</p>
</div>
<span class="absolute top-4 right-4 h-2.5 w-2.5 rounded-full bg-primary"></span>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-green-400/20 text-green-500 rounded-full">
<span class="material-icons text-xl">workspace_premium</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">You've earned a new badge!</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Congratulations! You've received the "Weekly Warrior" badge for completing all your wellness goals this week.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">3 hours ago</p>
</div>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-purple-400/20 text-purple-500 rounded-full">
<span class="material-icons text-xl">event</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">Community Event Invitation</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">You are invited to "Local Park Cleanup". Join us this Saturday at 10 AM.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">Yesterday</p>
</div>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-orange-400/20 text-orange-500 rounded-full">
<span class="material-icons text-xl">air</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">Air Quality Update</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Good news! The air quality in your area has improved to 'Good'.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">Yesterday</p>
</div>
</div>
<div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
<div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-red-400/20 text-red-500 rounded-full">
<span class="material-icons text-xl">fitness_center</span>
</div>
<div class="flex-1">
<p class="font-semibold text-text-light dark:text-text-dark">Workout Reminder</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Don't forget your 30-minute workout today to complete your daily goals.</p>
<p class="text-xs text-text-muted-light dark:text-text-muted-dark mt-1">2 days ago</p>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</div>

</body></html>