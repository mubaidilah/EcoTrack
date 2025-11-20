<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoTrack - Environmental Health</title>

<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<style type="text/tailwindcss">
.material-symbols-outlined {
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24;
}
</style>

<script id="tailwind-config">
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
        colors: {
            "primary": "#13ec13",
            "background-light": "#f6f8f6",
            "background-dark": "#102210",
        },
        fontFamily: {
            "display": ["Manrope"]
        },
        borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
        },
      },
    },
}
</script>

</head>

<body class="font-display bg-background-light dark:bg-background-dark">

<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="flex min-h-screen">

<!-- Sidebar -->
<aside class="w-64 flex-shrink-0 bg-white dark:bg-black/20 p-4 flex flex-col justify-between border-r border-gray-200/50 dark:border-gray-800/50">

    <div class="flex flex-col gap-4">

        <div class="flex items-center gap-4 text-[#111811] dark:text-white px-3 py-2">
            <div class="size-8">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold">EcoTrack</h2>
        </div>

        <!-- Menu -->
        <div class="flex flex-col gap-2 mt-6">
            <a class="flex items-center gap-3 px-3 py-2 text-[#618961] dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <p class="text-sm font-medium">Dashboard</p>
            </a>

            <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-[#111811] dark:text-white" href="#">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">eco</span>
                <p class="text-sm font-medium">Environmental Health</p>
            </a>

            <a class="flex items-center gap-3 px-3 py-2 text-[#618961] dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" href="#">
                <span class="material-symbols-outlined">favorite</span>
                <p class="text-sm font-medium">Wellness</p>
            </a>

            <a class="flex items-center gap-3 px-3 py-2 text-[#618961] dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" href="#">
                <span class="material-symbols-outlined">settings</span>
                <p class="text-sm font-medium">Settings</p>
            </a>
        </div>

    </div>

    <!-- Bottom Profile -->
    <div class="flex flex-col gap-4">
        <div class="flex gap-3 items-center">
            <div class="bg-center bg-no-repeat bg-cover rounded-full size-10" style='background-image:url("https://lh3.googleusercontent.com/aida-public/AB6AXuDoY2cfmvL...");'></div>
            <div class="flex flex-col">
                <h1 class="text-base font-medium">Alex Johnson</h1>
                <p class="text-sm text-[#618961] dark:text-gray-400">alex.j@example.com</p>
            </div>
        </div>
        <button class="h-10 px-4 bg-primary text-[#111811] rounded-lg font-bold">Upgrade Plan</button>
    </div>

</aside>

<!-- MAIN -->
<main class="flex-1 flex flex-col">

<header class="flex items-center justify-between border-b border-gray-200/50 px-10 py-3 bg-white dark:bg-black/20">

    <div class="flex items-center gap-8">
        <label class="flex flex-col min-w-40 h-10 max-w-sm">
            <div class="flex items-stretch rounded-lg h-full">
                <div class="text-[#618961] flex items-center justify-center pl-4 bg-[#f0f4f0] dark:bg-white/5 rounded-l-lg">
                    <span class="material-symbols-outlined">search</span>
                </div>
                <input class="form-input flex-1 bg-[#f0f4f0] dark:bg-white/5 rounded-r-lg px-4" placeholder="Search"/>
            </div>
        </label>
    </div>

    <div class="flex items-center gap-3">
        <button class="h-10 px-2.5 bg-[#f0f4f0] dark:bg-white/10 rounded-lg"><span class="material-symbols-outlined">notifications</span></button>
        <button class="h-10 px-2.5 bg-[#f0f4f0] dark:bg-white/10 rounded-lg"><span class="material-symbols-outlined">help</span></button>
        <div class="size-10 rounded-full bg-cover bg-center" style='background-image:url("https://lh3.googleusercontent.com/aida-public/AB6AXuBa8gwuiM...")'></div>
    </div>

</header>

<!-- CONTENT START -->
<div class="flex-1 overflow-y-auto p-10">

<div class="max-w-7xl mx-auto space-y-8">

<p class="text-4xl font-black">Environmental Health</p>

<div class="flex-1 overflow-y-auto p-10">
<div class="max-w-7xl mx-auto space-y-8">
<!-- PageHeading -->
<div class="flex flex-wrap justify-between gap-3">
<p class="text-[#111811] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em] min-w-72">Environmental Health</p>
</div>
<!-- Section 1: Global Impact -->
<section>
<h2 class="text-[#111811] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Global Environmental Impact</h2>
<div class="bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<div class="flex gap-3 pb-4 overflow-x-auto">
<div class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-primary/30 pl-4 pr-4">
<p class="text-[#111811] dark:text-white text-sm font-medium leading-normal">Air Quality</p>
</div>
<div class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-[#f0f4f0] dark:bg-white/10 pl-4 pr-4">
<p class="text-[#111811] dark:text-white/70 text-sm font-medium leading-normal">Water Quality</p>
</div>
<div class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-[#f0f4f0] dark:bg-white/10 pl-4 pr-4">
<p class="text-[#111811] dark:text-white/70 text-sm font-medium leading-normal">Deforestation</p>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 bg-gray-100 dark:bg-gray-800/50 rounded-lg h-96 flex items-center justify-center">
<img class="w-full h-full object-cover rounded-lg" data-alt="Interactive world map showing global air quality data with color-coded hotspots." data-location="World" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBWM69VOpPKQ2i6rXve8RS6hlMGvAr7FQiAGCNBb6qoFf6kXLEUDtHkOV3jfXVGfrfgPEW4xUpWACMEkRRVonALd9jsIqBJJzMumSBv45A1hxlkpSOGh1ijzP0H11sYEmzjGtRXwlFoVSRxQrSoTgYK421QlVZqinYgQLQg9WyJF3ha3wUyRQDqzDKCFhRd5cyN3TcFeU_GxQ72eJ9qZX35JcNZQhpXZfMbLGsBgz9XZ_Dro-ds_vF4hU-fsJz9QsQ1bT54JmIeRw"/>
</div>
<div class="flex flex-col gap-4">
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Global Average AQI</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">42</p>
<p class="text-green-600 dark:text-green-400 text-xs">Good</p>
</div>
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Annual Deforestation</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">10M ha</p>
<p class="text-orange-500 text-xs">Rate increased by 2%</p>
</div>
<div class="bg-background-light dark:bg-background-dark p-4 rounded-lg">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Clean Water Access</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">74%</p>
<p class="text-blue-500 text-xs">Global Population</p>
</div>
<p class="text-xs text-gray-400 dark:text-gray-500 text-center pt-2">Data provided by WHO &amp; World Bank</p>
</div>
</div>
</div>
</section>
<!-- Section 2: Personal Carbon Footprint -->
<section>
<h2 class="text-[#111811] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Your Carbon Footprint</h2>
<div class="grid grid-cols-1 md:grid-cols-5 gap-6">
<div class="md:col-span-3 bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm flex flex-col justify-between">
<div>
<p class="text-[#618961] dark:text-gray-400 text-sm">This Month's CO2e</p>
<p class="text-[#111811] dark:text-white text-4xl font-bold">350 kg</p>
<p class="text-sm text-[#618961] dark:text-gray-400">15% below national average</p>
</div>
<div class="mt-4">
<img class="w-full h-auto object-contain" data-alt="Line chart showing personal carbon footprint trend over the last 6 months." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvBaLyhd5jC7TuagyCQuaogxIprpwFnME-OUF1QOBfbtR0tWrzfwQZducy37IbrQnwKhuULQd8XCEnD635Z90UM6UUxVXW9dgT2_13leuW4DIYYAhkFAsBbEwCZWrIC4Slfu1ltj5e9vYEyo8k8cWxc0GQTOfxuO9qgcup6AL5BRJG-G5HQnmrmjvFklpPNkoz07vekNlWyNefgNeI5Ugnvjn231hnOhWkmI6k1oBm63jwlhQxw9T8A34iNZoASlLd2lBUSI9-IQ"/>
</div>
</div>
<div class="md:col-span-2 bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<h3 class="text-[#111811] dark:text-white font-bold mb-4">Emission Sources</h3>
<div class="flex items-center justify-center">
<img class="w-48 h-48 object-contain" data-alt="Donut chart showing breakdown of carbon emissions: Travel 40%, Energy 35%, Food 20%, Other 5%." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAzrSdAQ3Zpyjft_9ktWTMWCZdBLzXiBjIRhMSEHM3jbTvHgfhoxxcS-Bo1H3hJeXFuRoRSpJeY2ppNssHehxJgfQtT7E4uisZPd6HkAG3-xrEFWdTsi3vdRMeCoEv_g19kSGIu1iojrijDyxCm2cS-O8RJnUM8qFlk1pm0FOuTKXNMMEulJxKKZiVqfawRMf3kQgSb4DtkupglVy_TxeJ6c9EjkwuzWO_l8qtHUc3ioIE90OrMEVxex2zuiCSqhfgctlAVWqz_UQ"/>
</div>
<div class="mt-4 space-y-2 text-sm">
<div class="flex justify-between items-center"><span class="flex items-center gap-2"><span class="size-2 rounded-full bg-blue-500"></span>Travel</span><span class="font-semibold text-[#111811] dark:text-white">40%</span></div>
<div class="flex justify-between items-center"><span class="flex items-center gap-2"><span class="size-2 rounded-full bg-green-500"></span>Energy</span><span class="font-semibold text-[#111811] dark:text-white">35%</span></div>
<div class="flex justify-between items-center"><span class="flex items-center gap-2"><span class="size-2 rounded-full bg-orange-500"></span>Food</span><span class="font-semibold text-[#111811] dark:text-white">20%</span></div>
<div class="flex justify-between items-center"><span class="flex items-center gap-2"><span class="size-2 rounded-full bg-gray-400"></span>Other</span><span class="font-semibold text-[#111811] dark:text-white">5%</span></div>
</div>
</div>
</div>
</section>
<!-- Section 3: Local Environment -->
<section>
<h2 class="text-[#111811] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Your Local Environment: San Francisco, CA</h2>
<div class="space-y-6">
<div class="bg-orange-100 dark:bg-orange-900/40 border-l-4 border-orange-500 text-orange-800 dark:text-orange-200 p-4 rounded-r-lg" role="alert">
<p class="font-bold">Air Quality Alert</p>
<p>AQI is currently Unhealthy for Sensitive Groups. Limit outdoor activity.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<div class="bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Local AQI</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">102</p>
<p class="text-orange-500 text-xs">Unhealthy for Sensitive Groups</p>
</div>
<div class="bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Water Quality</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">Excellent</p>
<p class="text-blue-500 text-xs">Source: SF Public Utilities</p>
</div>
<div class="bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<h3 class="text-[#618961] dark:text-gray-400 text-sm font-semibold">Pollen Levels</h3>
<p class="text-[#111811] dark:text-white text-3xl font-bold">Low</p>
<p class="text-green-600 dark:text-green-400 text-xs">Grass and tree pollen</p>
</div>
</div>
<div class="bg-white dark:bg-black/20 p-6 rounded-xl shadow-sm">
<h3 class="text-[#111811] dark:text-white font-bold mb-4">Community Initiatives</h3>
<div class="space-y-4">
<div class="flex justify-between items-center p-3 bg-background-light dark:bg-background-dark rounded-lg">
<div>
<p class="font-semibold text-[#111811] dark:text-white">Golden Gate Park Cleanup</p>
<p class="text-sm text-[#618961] dark:text-gray-400">Monthly volunteer event</p>
</div>
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-primary text-[#111811] dark:text-black text-xs font-bold leading-normal tracking-[0.015em]">
<span class="truncate">Join</span>
</button>
</div>
<div class="flex justify-between items-center p-3 bg-background-light dark:bg-background-dark rounded-lg">
<div>
<p class="font-semibold text-[#111811] dark:text-white">Bay Area Reforestation Project</p>
<p class="text-sm text-[#618961] dark:text-gray-400">Plant native trees</p>
</div>
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-primary/20 text-[#111811] dark:text-white dark:bg-white/10 text-xs font-bold leading-normal tracking-[0.015em]">
<span class="truncate">Learn More</span>
</button>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
</main>
</div>
</div>
</body></html>
