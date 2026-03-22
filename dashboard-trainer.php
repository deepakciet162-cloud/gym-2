<?php 
$pageTitle = "Trainer Dashboard";
include 'includes/header.php'; 
?>

<!-- Dashboard Layout -->
<div class="flex h-screen bg-slate-50 dark:bg-darkBg transition-colors overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-darkCard border-r border-gray-200 dark:border-darkBorder flex-shrink-0 hidden md:flex flex-col transition-colors z-20">
        <div class="h-20 flex items-center px-6 border-b border-gray-200 dark:border-darkBorder">
            <a href="index.php" class="flex items-center gap-2 group">
                <i class="fa-solid fa-bolt text-2xl text-neonGreen group-hover:text-electricBlue transition-colors drop-shadow-neon"></i>
                <span class="text-xl font-head font-black tracking-tight text-gray-900 dark:text-white">FIT<span class="text-neonGreen">Coach</span></span>
            </a>
        </div>
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-neonGreen/10 text-neonGreen font-semibold">
                <i class="fa-solid fa-users w-5"></i> My Clients
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-solid fa-clipboard-list w-5"></i> Assign Workouts
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-solid fa-calendar-days w-5"></i> Schedule
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <i class="fa-regular fa-message w-5"></i> Messages <span class="ml-auto bg-neonGreen text-darkBg text-xs font-bold px-2 py-0.5 rounded-full">3</span>
            </a>
        </div>
        <div class="p-4 border-t border-gray-200 dark:border-darkBorder">
            <a href="auth.php?action=login" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-20 bg-white/80 dark:bg-darkBg/80 backdrop-blur-md border-b border-gray-200 dark:border-darkBorder flex items-center justify-between px-6 z-10 transition-colors">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-gray-500 dark:text-gray-400 hover:text-neonGreen">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-head font-bold text-gray-900 dark:text-white hidden sm:block">Trainer Portal</h1>
            </div>
            
            <div class="flex items-center gap-6">
                <button id="themeToggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 transition-all text-gray-600 dark:text-gray-300">
                    <i id="themeIcon" class="fa-solid fa-moon"></i>
                </button>
                <div class="relative cursor-pointer group">
                    <i class="fa-solid fa-bell text-gray-600 dark:text-gray-300 text-xl group-hover:text-neonGreen transition-colors"></i>
                </div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=150&auto=format&fit=crop" class="w-10 h-10 rounded-full border-2 border-neonGreen object-cover" alt="Profile">
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 dark:text-white font-head leading-none mb-1">Marcus V.</p>
                        <p class="text-xs text-neonGreen font-medium leading-none">Head Coach</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Body -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 relative">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5 pointer-events-none dark:opacity-20 z-0"></div>
            
            <div class="relative z-10">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-head font-bold text-gray-900 dark:text-white">Active Clients</h2>
                    <button class="bg-gradient-to-r from-neonGreen to-green-500 text-darkBg text-sm font-bold py-2 px-4 rounded-lg hover:shadow-neon transition-all flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Add Client
                    </button>
                </div>
                
                <!-- Client Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Client 1 -->
                    <div class="glass-card rounded-2xl p-6 border-l-4 border-neonGreen relative overflow-hidden group hover:shadow-lg transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=a042581f4e29026024d" class="w-12 h-12 rounded-full border-2 border-neonGreen object-cover" alt="Client">
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white leading-tight font-head">James Wilson</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Strength Mastery</p>
                                </div>
                            </div>
                            <button class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/10 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-neonGreen hover:text-darkBg transition-colors">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </div>
                        
                        <div class="mb-5 flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Goal: <span class="text-gray-900 dark:text-white font-medium">Build Muscle</span></span>
                            <span class="text-gray-600 dark:text-gray-400">Streak: <span class="text-yellow-500 font-medium"><i class="fa-solid fa-star text-xs mr-1"></i>5 days</span></span>
                        </div>

                        <div class="flex gap-2">
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-neonGreen hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm">
                                View Logs
                            </button>
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-electricBlue hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm">
                                Message
                            </button>
                        </div>
                    </div>

                    <!-- Client 2 -->
                    <div class="glass-card rounded-2xl p-6 border-l-4 border-electricBlue relative overflow-hidden group hover:shadow-lg transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=a04258114e29026702d" class="w-12 h-12 rounded-full border-2 border-electricBlue object-cover" alt="Client">
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white leading-tight font-head">Mia Thompson</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">HIIT Burn</p>
                                </div>
                            </div>
                            <button class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/10 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-neonGreen hover:text-darkBg transition-colors">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </div>
                        
                        <div class="mb-5 flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Goal: <span class="text-gray-900 dark:text-white font-medium">Weight Loss</span></span>
                            <span class="text-gray-600 dark:text-gray-400">Status: <span class="text-green-500 font-medium">On Track</span></span>
                        </div>

                        <div class="flex gap-2">
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-neonGreen hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm">
                                View Logs
                            </button>
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-electricBlue hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm flex items-center justify-center gap-2">
                                Message <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Client 3 -->
                     <div class="glass-card rounded-2xl p-6 border-l-4 border-purple-500 relative overflow-hidden group hover:shadow-lg transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=a042581f4e29026024h" class="w-12 h-12 rounded-full border-2 border-purple-500 object-cover" alt="Client">
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white leading-tight font-head">Jessica Lee</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Mobility & Core</p>
                                </div>
                            </div>
                            <button class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/10 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-neonGreen hover:text-darkBg transition-colors">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </div>
                        
                        <div class="mb-5 flex items-center justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Goal: <span class="text-gray-900 dark:text-white font-medium">Recovery</span></span>
                            <span class="text-gray-600 dark:text-gray-400">Next Session: <span class="font-medium text-purple-500">Tomorrow</span></span>
                        </div>

                        <div class="flex gap-2">
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-neonGreen hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm">
                                View Logs
                            </button>
                            <button class="flex-1 bg-gray-100 dark:bg-white/5 hover:bg-electricBlue hover:text-darkBg text-gray-700 dark:text-gray-300 font-semibold py-2 rounded-lg transition-colors text-sm">
                                Message
                            </button>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>
</div>

<script>
    // Theme Toggle Logic
    const htmlElement = document.documentElement;
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    
    // Default config logic
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        htmlElement.classList.add('dark');
        if(themeIcon) { themeIcon.classList.remove('fa-moon'); themeIcon.classList.add('fa-sun'); }
    }

    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
             if (htmlElement.classList.contains('dark')) {
                htmlElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                htmlElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        });
    }
</script>

</body>
</html>
