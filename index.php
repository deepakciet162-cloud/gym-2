<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
    <!-- Background Video / Image Fallback -->
    <div class="absolute inset-0 z-0 bg-darkBg">
        <div class="absolute inset-0 bg-gradient-to-r from-darkBg via-darkBg/80 to-transparent z-10"></div>
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" alt="Gym" class="w-full h-full object-cover opacity-60 mix-blend-overlay">
        <!-- Optional: <video autoplay loop muted class="..."> fallback ideo</video> -->
    </div>
    
    <div class="container mx-auto px-6 lg:px-12 relative z-20 flex flex-col md:flex-row items-center pt-20">
        <div class="w-full md:w-2/3 text-white" data-aos="fade-right">
            <div class="inline-block px-4 py-2 rounded-full glass mb-6 text-neonGreen font-medium tracking-wide text-sm border border-neonGreen/30 shadow-neon">
                <i class="fa-solid fa-fire mr-2"></i> Elite Transformation Center
            </div>
            <h1 class="text-5xl md:text-7xl font-head font-black mb-6 leading-tight">
                UNLEASH YOUR <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-neonGreen to-electricBlue">TRUE POTENTIAL</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-xl font-light">
                Premium coaching, state-of-the-art facilities, and a community dedicated to excellence. The revolution in fitness starts inside you.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#programs" class="bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-4 px-10 rounded-full hover:shadow-neon transition-all hover:scale-[1.02] text-center text-lg">
                    Start Your Journey
                </a>
                <a href="#trainers" class="glass text-white font-bold py-4 px-10 rounded-full hover:bg-white/10 transition-all text-center text-lg hidden sm:block">
                    Meet Trainers
                </a>
            </div>

            <!-- Stats Counters -->
            <div class="flex gap-8 mt-16 border-t border-white/20 pt-8">
                <div data-aos="flip-up" data-aos-delay="200">
                    <h4 class="text-3xl font-head font-bold text-neonGreen mb-1">50+</h4>
                    <p class="text-sm text-gray-400">Expert Trainers</p>
                </div>
                <div data-aos="flip-up" data-aos-delay="300">
                    <h4 class="text-3xl font-head font-bold text-electricBlue mb-1">10k+</h4>
                    <p class="text-sm text-gray-400">Lives Changed</p>
                </div>
                <div data-aos="flip-up" data-aos-delay="400">
                    <h4 class="text-3xl font-head font-bold text-neonGreen mb-1">24/7</h4>
                    <p class="text-sm text-gray-400">Gym Access</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <a href="#about" class="text-white/50 hover:text-neonGreen transition-colors">
            <i class="fa-solid fa-chevron-down text-3xl"></i>
        </a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-white dark:bg-darkBg transition-colors relative overflow-hidden">
    <!-- Glow -->
    <div class="absolute top-1/2 -right-[200px] w-[400px] h-[400px] bg-electricBlue/10 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2 relative" data-aos="fade-right">
                <div class="glass-card p-4 rounded-3xl relative z-10 w-4/5">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=2070&auto=format&fit=crop" class="rounded-2xl shadow-xl w-full" alt="About Gym">
                </div>
                <div class="glass-card p-4 rounded-3xl absolute -bottom-10 -right-4 z-20 w-3/5" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=2069&auto=format&fit=crop" class="rounded-2xl shadow-xl w-full border-4 border-white dark:border-darkBg" alt="Training">
                </div>
            </div>
            
            <div class="w-full lg:w-1/2 mt-16 lg:mt-0" data-aos="fade-left">
                <div class="inline-block px-4 py-1 rounded-full bg-neonGreen/10 text-green-700 dark:text-neonGreen font-semibold mb-4 text-sm">
                    ABOUT FIT ACADEMY
                </div>
                <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">
                    Not Just a Gym.<br>A <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-500 to-neonGreen">Transformation</span> Hub.
                </h2>
                <p class="text-gray-600 dark:text-gray-400 mb-8 text-lg font-light">
                    We combine world-class facilities with science-backed training protocols to guarantee results. Whether your goal is to lose weight, build muscle, or increase athletic performance, our elite coaching staff will get you there.
                </p>
                <ul class="space-y-4 mb-10">
                    <li class="flex items-center text-gray-700 dark:text-gray-300 gap-3">
                        <div class="w-8 h-8 rounded-full bg-neonGreen/20 flex items-center justify-center text-neonGreen"><i class="fa-solid fa-check"></i></div>
                        Biomechanical Assessment
                    </li>
                    <li class="flex items-center text-gray-700 dark:text-gray-300 gap-3">
                        <div class="w-8 h-8 rounded-full bg-electricBlue/20 flex items-center justify-center text-electricBlue"><i class="fa-solid fa-check"></i></div>
                        Custom Nutrition Plans
                    </li>
                    <li class="flex items-center text-gray-700 dark:text-gray-300 gap-3">
                        <div class="w-8 h-8 rounded-full bg-neonGreen/20 flex items-center justify-center text-neonGreen"><i class="fa-solid fa-check"></i></div>
                        Premium Recovery Zone 
                    </li>
                </ul>
                <a href="#contact" class="inline-flex items-center text-lg font-bold text-gray-900 dark:text-white group">
                    Learn More 
                    <div class="w-10 h-10 rounded-full bg-neonGreen text-darkBg flex items-center justify-center ml-4 group-hover:scale-110 transition-transform shadow-neon">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section id="programs" class="py-24 bg-slate-50 dark:bg-slate-900 transition-colors">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">Our Elite Programs</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">Tailored workouts designed for maximum efficiency and unparalleled results.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="glass-card rounded-3xl p-8 hover:-translate-y-4 transition-all duration-300 group relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 right-0 w-32 h-32 bg-neonGreen/10 rounded-bl-full -z-10 group-hover:bg-neonGreen/20 transition-colors"></div>
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-400 to-neonGreen text-darkBg flex items-center justify-center text-3xl mb-6 shadow-md">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 font-head">Strength Mastery</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Build raw power and lean muscle with our periodized lifting protocols.</p>
                <a href="#" class="text-neonGreen font-semibold flex items-center gap-2 group-hover:gap-4 transition-all dark:text-neonGreen text-green-600">
                    Explore Program <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Card 2 -->
            <div class="glass-card rounded-3xl p-8 hover:-translate-y-4 transition-all duration-300 group relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 right-0 w-32 h-32 bg-electricBlue/10 rounded-bl-full -z-10 group-hover:bg-electricBlue/20 transition-colors"></div>
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-400 to-electricBlue text-darkBg flex items-center justify-center text-3xl mb-6 shadow-md">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 font-head">HIIT Burn</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">High-intensity intervals designed to torch fat and optimize cardiovascular health.</p>
                <a href="#" class="text-electricBlue font-semibold flex items-center gap-2 group-hover:gap-4 transition-all dark:text-electricBlue text-blue-600">
                    Explore Program <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 3 -->
            <div class="glass-card rounded-3xl p-8 hover:-translate-y-4 transition-all duration-300 group relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-purple-500/10 rounded-bl-full -z-10 group-hover:bg-purple-500/20 transition-colors"></div>
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-400 to-purple-600 text-white flex items-center justify-center text-3xl mb-6 shadow-md">
                    <i class="fa-solid fa-person-walking"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 font-head">Mobility & Core</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Enhance flexibility, prevent injuries, and build a rock-solid core foundation.</p>
                <a href="#" class="text-purple-600 dark:text-purple-400 font-semibold flex items-center gap-2 group-hover:gap-4 transition-all">
                    Explore Program <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Trainers Section -->
<section id="trainers" class="py-24 bg-white dark:bg-darkBg transition-colors relative overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16" data-aos="fade-up">
            <div class="max-w-2xl">
                <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">World-Class Coaches</h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg">Learn from industry leaders dedicated to your success.</p>
            </div>
            <a href="#" class="mt-6 md:mt-0 text-neonGreen font-semibold flex items-center gap-2 hover:gap-4 transition-all dark:text-neonGreen text-green-600">
                View All Trainers <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Trainer 1 -->
            <div class="group relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=2070&auto=format&fit=crop" class="w-full h-96 object-cover transition-transform duration-700 group-hover:scale-110" alt="Trainer">
                <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/50 to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full p-6 translate-y-6 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-2xl font-bold text-white mb-1 font-head">Marcus Vance</h3>
                    <p class="text-neonGreen mb-3 font-medium">Head Coach - Strength</p>
                    <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-neonGreen hover:text-darkBg transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-electricBlue hover:text-darkBg transition-colors"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <!-- Trainer 2 -->
            <div class="group relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?q=80&w=1974&auto=format&fit=crop" class="w-full h-96 object-cover transition-transform duration-700 group-hover:scale-110" alt="Trainer">
                <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/50 to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full p-6 translate-y-6 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-2xl font-bold text-white mb-1 font-head">Elena Rostova</h3>
                    <p class="text-electricBlue mb-3 font-medium">HIIT Specialist</p>
                    <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-electricBlue hover:text-darkBg transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Trainer 3 -->
            <div class="group relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="300">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" class="w-full h-96 object-cover transition-transform duration-700 group-hover:scale-110" alt="Trainer">
                <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/50 to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full p-6 translate-y-6 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-2xl font-bold text-white mb-1 font-head">David Chen</h3>
                    <p class="text-neonGreen mb-3 font-medium">Mobility Expert</p>
                    <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-neonGreen hover:text-darkBg transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Trainer 4 -->
            <div class="group relative overflow-hidden rounded-3xl" data-aos="fade-up" data-aos-delay="400">
                <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=2070&auto=format&fit=crop" class="w-full h-96 object-cover transition-transform duration-700 group-hover:scale-110" alt="Trainer">
                <div class="absolute inset-0 bg-gradient-to-t from-darkBg via-darkBg/50 to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 w-full p-6 translate-y-6 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-2xl font-bold text-white mb-1 font-head">Sarah Jones</h3>
                    <p class="text-purple-400 mb-3 font-medium">Nutritionist</p>
                    <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-purple-500 hover:text-darkBg transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-24 bg-slate-50 dark:bg-slate-900 transition-colors">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">Invest In Yourself</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg mb-8">Simple, transparent pricing. No hidden fees.</p>
            
            <!-- Toggle -->
            <div class="flex items-center justify-center gap-4">
                <span class="text-gray-600 dark:text-gray-400 font-medium font-head">Monthly</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="pricingToggle" class="sr-only peer">
                    <div class="w-14 h-7 bg-gray-300 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-gray-600 peer-checked:bg-neonGreen shadow-inner"></div>
                </label>
                <span class="text-gray-900 dark:text-white font-bold font-head">Yearly <span class="text-neonGreen text-sm ml-1">-20%</span></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Plan 1 -->
            <div class="glass-card rounded-3xl p-8 border border-gray-200 dark:border-white/10 hover:-translate-y-2 transition-transform duration-300 flex flex-col" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 font-head">Pro</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm">Everything you need to get started.</p>
                <div class="mb-8">
                    <span class="text-4xl font-black text-gray-900 dark:text-white font-head" id="priceBasic">$49</span>
                    <span class="text-gray-500 dark:text-gray-400">/mo</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Full Gym Access</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Group Classes</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Locker Room Access</li>
                </ul>
                <a href="#" class="w-full block text-center border border-gray-300 dark:border-white/20 text-gray-900 dark:text-white font-bold py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">Choose Pro</a>
            </div>

            <!-- Plan 2 (Highlighted) -->
            <div class="glass-card rounded-3xl p-8 border border-neonGreen shadow-neon transform md:-translate-y-4 relative flex flex-col" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-gradient-to-r from-neonGreen to-green-500 text-darkBg text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider">
                    Most Popular
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 font-head">Elite</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm">For severe transformations.</p>
                <div class="mb-8">
                    <span class="text-4xl font-black text-gray-900 dark:text-white font-head" id="pricePro">$99</span>
                    <span class="text-gray-500 dark:text-gray-400">/mo</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Everything in Pro</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> 2 Personal Training Sessions</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Custom Nutrition Plan</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Recovery Area Access</li>
                </ul>
                <a href="#" class="w-full block text-center bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-3 rounded-xl hover:shadow-neon transition-all hover:scale-[1.02]">Choose Elite</a>
            </div>

            <!-- Plan 3 -->
            <div class="glass-card rounded-3xl p-8 border border-gray-200 dark:border-white/10 hover:-translate-y-2 transition-transform duration-300 flex flex-col" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 font-head">VIP Max</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm">The ultimate elite experience.</p>
                <div class="mb-8">
                    <span class="text-4xl font-black text-gray-900 dark:text-white font-head" id="priceVip">$199</span>
                    <span class="text-gray-500 dark:text-gray-400">/mo</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Everything in Elite</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Unlimited Personal Training</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Meal Prep Services</li>
                    <li class="flex items-center text-gray-600 dark:text-gray-300 gap-3"><i class="fa-solid fa-check text-neonGreen"></i> Dedicated Locker</li>
                </ul>
                <a href="#" class="w-full block text-center border border-gray-300 dark:border-white/20 text-gray-900 dark:text-white font-bold py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">Choose VIP</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="py-24 bg-white dark:bg-darkBg transition-colors relative overflow-hidden">
    <div class="absolute bottom-0 -left-[200px] w-[400px] h-[400px] bg-neonGreen/10 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">Success Stories</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">Real results from people who committed to the process.</p>
        </div>

        <div class="swiper testimonial-swiper pb-16" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="glass-card rounded-3xl p-8 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="https://i.pravatar.cc/150?u=a042581f4e29026024d" class="w-16 h-16 rounded-full border-2 border-neonGreen" alt="Client">
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white font-head">James Wilson</h4>
                                <div class="flex text-neonGreen text-sm">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 italic flex-grow">"I dropped 40lbs in 6 months. The trainers here don't just tell you what to do, they educate you on why you're doing it. The community is unmatched."</p>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="glass-card rounded-3xl p-8 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="https://i.pravatar.cc/150?u=a04258114e29026702d" class="w-16 h-16 rounded-full border-2 border-electricBlue" alt="Client">
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white font-head">Mia Thompson</h4>
                                <div class="flex text-electricBlue text-sm">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 italic flex-grow">"The HIIT Burn program transformed my cardiovascular health. I went from struggling on a mile run to completing a half marathon. Amazing facilities!"</p>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="glass-card rounded-3xl p-8 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="https://i.pravatar.cc/150?u=a04258114e29026708c" class="w-16 h-16 rounded-full border-2 border-neonGreen" alt="Client">
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white font-head">Chris Evans</h4>
                                <div class="flex text-neonGreen text-sm">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 italic flex-grow">"Best gym I've ever joined. The VIP Max plan is worth every penny. The nutritional planning took all the guesswork out of my daily routine."</p>
                    </div>
                </div>
                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <div class="glass-card rounded-3xl p-8 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="https://i.pravatar.cc/150?u=a042581f4e29026024h" class="w-16 h-16 rounded-full border-2 border-purple-500" alt="Client">
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white font-head">Jessica Lee</h4>
                                <div class="flex text-purple-500 text-sm">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 italic flex-grow">"Mobility courses helped me recover from a major back injury. The trainers are incredibly knowledgeable and attentive to form."</p>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact" class="py-24 bg-slate-50 dark:bg-slate-900 transition-colors relative">
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="flex flex-col lg:flex-row gap-16">
            <div class="w-full lg:w-1/2" data-aos="fade-right">
                <h2 class="text-4xl lg:text-5xl font-head font-bold text-gray-900 dark:text-white mb-6">Ready to <span class="text-transparent bg-clip-text bg-gradient-to-r from-neonGreen to-green-500">Transform?</span></h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg mb-10">Drop us a message and our team will get back to you to schedule your free consultation.</p>
                
                <form class="space-y-6">
                    <div class="relative group">
                        <input type="text" id="name" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-neonGreen dark:focus:border-neonGreen transition-colors peer" placeholder=" ">
                        <label for="name" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-neonGreen transition-all duration-300">Full Name</label>
                    </div>
                    <div class="relative group">
                        <input type="email" id="email" class="float-label-input w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-neonGreen dark:focus:border-neonGreen transition-colors peer" placeholder=" ">
                        <label for="email" class="float-label absolute left-0 top-3 text-gray-500 dark:text-gray-400 cursor-text peer-focus:text-neonGreen transition-all duration-300">Email Address</label>
                    </div>
                    <div class="relative group">
                        <select id="goal" class="w-full bg-transparent border-b-2 border-gray-300 dark:border-white/20 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-neonGreen dark:focus:border-neonGreen transition-colors pb-2 cursor-pointer appearance-none">
                            <option value="" disabled selected class="text-gray-900">Select Primary Goal</option>
                            <option value="weightloss" class="text-gray-900">Weight Loss</option>
                            <option value="muscle" class="text-gray-900">Build Muscle</option>
                            <option value="endurance" class="text-gray-900">Endurance</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-0 top-4 text-gray-500 dark:text-gray-400 pointer-events-none"></i>
                    </div>
                    <div class="relative group mt-8">
                        <button type="button" class="bg-gradient-to-r from-neonGreen to-green-500 text-darkBg font-bold py-4 px-10 rounded-full hover:shadow-neon transition-all hover:scale-[1.02] inline-flex items-center gap-2">
                            Send Message <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="w-full lg:w-1/2" data-aos="fade-left">
                <!-- Map Placeholder -->
                <div class="w-full h-[400px] rounded-3xl overflow-hidden glass-card relative group">
                    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=2074&auto=format&fit=crop" class="w-full h-full object-cover opacity-80" alt="Map">
                    <div class="absolute inset-0 bg-darkBg/40 group-hover:bg-darkBg/20 transition-colors flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-neonGreen text-darkBg flex items-center justify-center text-3xl shadow-neon animate-pulse">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
