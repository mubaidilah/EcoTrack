<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack Rewards</title>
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
<span>Statistics</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-background-light dark:hover:bg-background-dark rounded-lg" href="#">
<span class="material-icons">article</span>
<span>Articles</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 bg-background-light dark:bg-background-dark text-primary font-semibold rounded-lg" href="#">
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
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Planet</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Health</a>
<a class="text-text-muted-light dark:text-text-muted-dark hover:text-text-light dark:hover:text-text-dark" href="#">Community</a>
<a class="text-text-light dark:text-text-dark font-semibold border-b-2 border-primary pb-1" href="#">Rewards</a>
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
<div class="bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-sm text-center mb-8">
<h1 class="text-2xl font-semibold text-text-light dark:text-text-dark">Your Eco-Points Balance</h1>
<div class="flex items-center justify-center gap-4 mt-4">
<span class="material-icons text-primary text-5xl">emoji_events</span>
<p class="text-6xl font-bold text-primary">4,280</p>
</div>
<p class="text-text-muted-light dark:text-text-muted-dark mt-2">Points earned this month: 350</p>
<button class="mt-6 px-6 py-3 border border-primary text-primary font-semibold rounded-lg text-sm hover:bg-primary hover:text-white transition-colors">View History</button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-1 bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<h2 class="text-lg font-semibold text-text-light dark:text-text-dark mb-4">Ways to Earn Points</h2>
<ul class="space-y-4">
<li class="flex items-start gap-4 p-4 bg-background-light dark:bg-background-dark rounded-lg">
<div class="w-10 h-10 flex items-center justify-center bg-primary/20 rounded-full flex-shrink-0">
<span class="material-icons text-primary">task_alt</span>
</div>
<div>
<p class="font-semibold text-text-light dark:text-text-dark">Complete Daily Wellness Tasks</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">+10 points per task</p>
</div>
</li>
<li class="flex items-start gap-4 p-4 bg-background-light dark:bg-background-dark rounded-lg">
<div class="w-10 h-10 flex items-center justify-center bg-primary/20 rounded-full flex-shrink-0">
<span class="material-icons text-primary">eco</span>
</div>
<div>
<p class="font-semibold text-text-light dark:text-text-dark">Achieve Environmental Goals</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">+50 points for reducing waste</p>
</div>
</li>
<li class="flex items-start gap-4 p-4 bg-background-light dark:bg-background-dark rounded-lg">
<div class="w-10 h-10 flex items-center justify-center bg-primary/20 rounded-full flex-shrink-0">
<span class="material-icons text-primary">groups</span>
</div>
<div>
<p class="font-semibold text-text-light dark:text-text-dark">Join Community Challenges</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">Up to +200 points</p>
</div>
</li>
<li class="flex items-start gap-4 p-4 bg-background-light dark:bg-background-dark rounded-lg">
<div class="w-10 h-10 flex items-center justify-center bg-primary/20 rounded-full flex-shrink-0">
<span class="material-icons text-primary">rate_review</span>
</div>
<div>
<p class="font-semibold text-text-light dark:text-text-dark">Review Eco-Friendly Products</p>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark">+25 points per review</p>
</div>
</li>
</ul>
</div>
<div class="lg:col-span-2 bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm">
<div class="flex justify-between items-center mb-4">
<h2 class="text-lg font-semibold text-text-light dark:text-text-dark">Redeem Rewards</h2>
<a class="text-sm font-semibold text-primary" href="#">View All</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="border border-border-light dark:border-border-dark rounded-lg overflow-hidden flex flex-col">
<img alt="Eco-friendly water bottle" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuDqcBnciBCgLvL59-kJoytjS-jmw1NLTVrlc6ChYtWBx5aypS2U2FQlR58rmLfgoKyyn98y8ZIiu-PfT0zNUoEqk4Z0gRcuFLKSI5MZCm4jfSxPuJu05MrOtcWbSJ5ETzwHEHB1-Kvpf8TXUeepf550nlhSHjusGr_pqgpcEHk6Mg4v1_ZmNidfL8wbr2iFQaN7m4fQhK_I-D52bAcghiewNjrcmNKTL4Csz0Q5OMO--nAhrjDfD3eb69rdm0qPTICFCTN4OoXw"/>
<div class="p-4 flex-grow flex flex-col">
<h3 class="font-semibold text-text-light dark:text-text-dark">20% Off Eco-Products</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Get a discount on your next purchase of sustainable products.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-primary">1,000 pts</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Redeem</button>
</div>
</div>
</div>
<div class="border border-border-light dark:border-border-dark rounded-lg overflow-hidden flex flex-col">
<img alt="Trees in a forest" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDcvfcLwg9jc-3ZpjuqF12g0MsjyjWLJ3BjTOvAjBzvp-w94TeN-GStlGTCFSQdORGty_nrJwWacoWSTngX3cmOrjm4mitUFa9_XUDL-DYJ5gfZfiLMZ0IcII-Tthr98AfIiDndaExQqUTI8MLcqkQvlgHSbd97iD0Nkh7luOjvEh0SOKMlMwiaU2qRXOTmk4Q-gvjbrIi4_Gd4-OatUycc_GK87Cv_wDek4NufWVGrPlXfDI8SgRFyQegaBX5D_1RJh86vhA-RA"/>
<div class="p-4 flex-grow flex flex-col">
<h3 class="font-semibold text-text-light dark:text-text-dark">Plant a Tree Donation</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Donate to our partner to plant a tree and help reforestation efforts.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-primary">500 pts</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Redeem</button>
</div>
</div>
</div>
<div class="border border-border-light dark:border-border-dark rounded-lg overflow-hidden flex flex-col">
<img alt="Woman doing yoga outdoors" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwHtgI_TPlI3ZXZ77UnXKSgGvhqd4Y13S2xph7Cp1Jd0IYdtfrSNktHcCvXwxKL5m2K5Eeqx-rkxj5qXtJav-iRFj8AWiMhT04NcR7vEqkbR7qJ0HJQZaWfIA5hHbRQs751VmR4_-NyeZH5qCj3JhMEuTqTDmjS8yODiI-yQXO0OB1eHMUFCMegwnycA8YSCt8QqdNGlOH9Q9XfaigJa7FKi1dYGy6mS_gLxgBlIRuADTucjUTHGBJ_KooBq7fZMtqHnLL3Wng6A"/>
<div class="p-4 flex-grow flex flex-col">
<h3 class="font-semibold text-text-light dark:text-text-dark">Exclusive Wellness Content</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Unlock premium articles and videos on fitness and meditation.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-primary">750 pts</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Redeem</button>
</div>
</div>
</div>
<div class="border border-border-light dark:border-border-dark rounded-lg overflow-hidden flex flex-col">
<img alt="Healthy salad bowl" class="h-40 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcSYNyVTauMnJ-xquUcxL4V3x7J3QgS7mM4hChGcAK6hmbxThMgD0_YhQIViejCGbKrK0bEyyPfiYekc3QWeJ7q-UxW5Ag5cDunoey4tj28eDmcrDfoEM8m5fkrSJJoc7NK-hMR4VO0fewbjRpS3U0tQIJbkluKPh9XnRgGS3dOwp1PPJ3CsgWvvPSY3ZqV8-KVRY_KSEM0UOFmMp0-Vte1zCq7-t_C3jZRrWbyNkKWaJ9kCgguO6FbjijjNTlBbtvDEo2sYiQog"/>
<div class="p-4 flex-grow flex flex-col">
<h3 class="font-semibold text-text-light dark:text-text-dark">Digital Recipe Book</h3>
<p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1 flex-grow">Download our e-book with 20 healthy, sustainable recipes.</p>
<div class="flex justify-between items-center mt-4">
<span class="font-bold text-primary">1,200 pts</span>
<button class="px-4 py-2 bg-primary text-white font-semibold rounded-lg text-sm hover:bg-green-500 transition-colors">Redeem</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</div>

</body></html>