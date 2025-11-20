<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack Settings</title>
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
              "background-dark": "#111827", // Darker background
              "card-light": "#FFFFFF",
              "card-dark": "#1F2937", // Slightly lighter card
              "text-light": "#1F2937",
              "text-dark": "#E5E7EB",
              "text-muted-light": "#6B7280",
              "text-muted-dark": "#9CA3AF",
              "border-light": "#E5E7EB",
              "border-dark": "#374151" // Lighter border for contrast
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
<span>Statistics</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Articles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">workspace_premium</span>
<span>Rewards</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">people</span>
<span>Community</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">history</span>
<span>History</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 bg-background-light dark:bg-background-dark text-primary font-semibold rounded-lg" href="#">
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
<div class="flex items-center">
<button class="lg:hidden text-text-muted-light dark:text-text-muted-dark">
<span class="material-icons">menu</span>
</button>
<h1 class="text-2xl font-bold text-text-light dark:text-text-dark ml-4 lg:ml-0">Settings</h1>
</div>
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
<div class="max-w-4xl mx-auto space-y-8">
<div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-sm">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark mb-6 border-b border-border-light dark:border-border-dark pb-4">Account Settings</h2>
<div class="space-y-6">
<div class="flex items-center gap-6">
<img alt="User profile picture" class="h-20 w-20 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div>
<p class="font-semibold text-lg text-text-light dark:text-text-dark">Sarah Johnson</p>
<p class="text-text-muted-light dark:text-text-muted-dark">sarah.j@ecotrack.app</p>
<button class="mt-2 text-sm text-primary font-semibold hover:underline">Change Profile Picture</button>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-sm font-medium text-text-muted-light dark:text-text-muted-dark mb-1" for="name">Full Name</label>
<input class="w-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark rounded-lg px-4 py-2 focus:ring-primary focus:border-primary" id="name" type="text" value="Sarah Johnson"/>
</div>
<div>
<label class="block text-sm font-medium text-text-muted-light dark:text-text-muted-dark mb-1" for="email">Email Address</label>
<input class="w-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark rounded-lg px-4 py-2 focus:ring-primary focus:border-primary" id="email" type="email" value="sarah.j@ecotrack.app"/>
</div>
</div>
<div class="pt-4">
<button class="px-6 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Save Changes</button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-sm">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark mb-6 border-b border-border-light dark:border-border-dark pb-4">Notification Preferences</h2>
<div class="space-y-4">
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Email Notifications</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Receive updates and reports via email.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-primary transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark"><span class="inline-block h-5 w-5 translate-x-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span></button>
</div>
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Push Notifications</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Get real-time alerts on your devices.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-primary transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark"><span class="inline-block h-5 w-5 translate-x-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span></button>
</div>
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Community Alerts</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Notify me about new community challenges.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 dark:bg-gray-600 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark"><span class="inline-block h-5 w-5 translate-x-0 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span></button>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-sm">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark mb-6 border-b border-border-light dark:border-border-dark pb-4">Appearance &amp; Language</h2>
<div class="space-y-6">
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Theme</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Switch between light and dark mode.</p>
</div>
<div class="flex items-center gap-4 p-1 rounded-full bg-background-light dark:bg-background-dark">
<button class="px-4 py-1 text-sm font-medium rounded-full text-text-muted-dark dark:text-text-muted-dark">Light</button>
<button class="px-4 py-1 text-sm font-medium rounded-full bg-primary text-white">Dark</button>
</div>
</div>
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Language</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Select your preferred language.</p>
</div>
<div class="w-48">
<select class="w-full bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark rounded-lg px-4 py-2 focus:ring-primary focus:border-primary">
<option>English</option>
<option>Bahasa Indonesia</option>
</select>
</div>
</div>
</div>
</div>
<div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-sm">
<h2 class="text-xl font-semibold text-text-light dark:text-text-dark mb-6 border-b border-border-light dark:border-border-dark pb-4">Privacy Settings</h2>
<div class="space-y-4">
<div class="flex items-center justify-between">
<div>
<p class="font-medium text-text-light dark:text-text-dark">Public Profile</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Allow others to see your activity and achievements.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-primary transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:focus:ring-offset-background-dark"><span class="inline-block h-5 w-5 translate-x-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span></button>
</div>
<div class="pt-4 flex flex-col sm:flex-row sm:items-center sm:gap-6 space-y-4 sm:space-y-0">
<button class="w-full sm:w-auto px-6 py-2 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary/10 transition-colors">Export My Data</button>
<button class="w-full sm:w-auto px-6 py-2 border border-red-500 text-red-500 font-semibold rounded-lg text-sm hover:bg-red-500/10 transition-colors">Delete Account</button>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>