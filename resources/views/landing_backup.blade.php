<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KantinKU - Modern Digital School Canteen Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .glassmorphism {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #FF8A00, #FFD36E);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #FF8A00 0%, #FFD36E 100%);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .rotate-animation {
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(255, 138, 0, 0.3);
        }
        
        .food-card {
            transition: all 0.3s ease;
        }
        
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .timeline-dot {
            position: relative;
        }
        
        .timeline-dot::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, #FF8A00, #FFD36E);
            transform: translateY(-50%);
        }
        
        .timeline-dot:last-child::after {
            display: none;
        }
        
        .counter-animation {
            transition: all 0.5s ease;
        }
        
        .testimonial-card {
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #FF8A00, #FFD36E);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .cta-button {
            background: linear-gradient(135deg, #FF8A00, #FFD36E);
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 138, 0, 0.3);
        }
        
        .floating-element {
            position: absolute;
            animation: float 4s ease-in-out infinite;
        }
        
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(255, 138, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 211, 110, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 138, 0, 0.05) 0%, transparent 50%);
        }
    </style>
</head>
<body class="bg-white overflow-x-hidden" x-data="{ mobileMenu: false, showFoodModal: false, selectedFood: null }">
    
    <!-- Floating Background Elements -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="floating-element top-20 left-10 text-4xl opacity-20">🍔</div>
        <div class="floating-element top-40 right-20 text-3xl opacity-15" style="animation-delay: 1s;">🍕</div>
        <div class="floating-element bottom-20 left-20 text-4xl opacity-20" style="animation-delay: 2s;">🥤</div>
        <div class="floating-element bottom-40 right-10 text-3xl opacity-15" style="animation-delay: 3s;">🍟</div>
        <div class="floating-element top-60 left-1/2 text-4xl opacity-20" style="animation-delay: 1.5s;">🌮</div>
    </div>

    <!-- Floating Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 glassmorphism px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 hero-gradient rounded-xl flex items-center justify-center">
                    <i class="fas fa-utensils text-white text-lg"></i>
                </div>
                <span class="text-2xl font-bold gradient-text">KantinKU</span>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="nav-link text-gray-700 hover:text-orange-600 font-medium">Home</a>
                <a href="#menu" class="nav-link text-gray-700 hover:text-orange-600 font-medium">Menu</a>
                <a href="#features" class="nav-link text-gray-700 hover:text-orange-600 font-medium">Features</a>
                <a href="#testimonials" class="nav-link text-gray-700 hover:text-orange-600 font-medium">Testimonials</a>
                <a href="#about" class="nav-link text-gray-700 hover:text-orange-600 font-medium">About</a>
            </div>

            <!-- CTA Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-600 font-medium transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="cta-button text-white px-6 py-2 rounded-full font-semibold">
                    Order Now
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="mobileMenu = !mobileMenu" class="md:hidden text-gray-700">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-transition class="md:hidden mt-4 glassmorphism rounded-2xl p-4">
            <div class="flex flex-col space-y-4">
                <a href="#home" class="text-gray-700 hover:text-orange-600 font-medium">Home</a>
                <a href="#menu" class="text-gray-700 hover:text-orange-600 font-medium">Menu</a>
                <a href="#features" class="text-gray-700 hover:text-orange-600 font-medium">Features</a>
                <a href="#testimonials" class="text-gray-700 hover:text-orange-600 font-medium">Testimonials</a>
                <a href="#about" class="text-gray-700 hover:text-orange-600 font-medium">About</a>
                <div class="flex space-x-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="cta-button text-white px-4 py-2 rounded-full text-sm font-semibold">Order Now</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center px-6 pt-20 bg-pattern">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-8">
                <!-- Badge -->
                <div class="inline-flex items-center space-x-2 bg-orange-100 text-orange-700 px-4 py-2 rounded-full">
                    <span class="w-2 h-2 bg-orange-500 rounded-full pulse-animation"></span>
                    <span class="text-sm font-semibold">Modern Digital School Canteen</span>
                </div>

                <!-- Headline -->
                <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                    Order School Meals<br>
                    <span class="gradient-text">Faster & Smarter</span>
                </h1>

                <!-- Description -->
                <p class="text-xl text-gray-600 leading-relaxed">
                    Skip the queue, customize your meals, and enjoy your favorite school dishes with our modern digital ordering platform. Built for students, by students.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}" class="cta-button text-white px-8 py-4 rounded-full font-semibold text-lg inline-flex items-center justify-center space-x-2">
                        <span>Order Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <button class="border-2 border-orange-500 text-orange-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-orange-50 transition inline-flex items-center justify-center space-x-2">
                        <i class="fas fa-play-circle"></i>
                        <span>Watch Demo</span>
                    </button>
                </div>

                <!-- Social Proof -->
                <div class="flex items-center space-x-8">
                    <div class="flex -space-x-2">
                        <img src="https://picsum.photos/seed/user1/40/40" class="w-10 h-10 rounded-full border-2 border-white">
                        <img src="https://picsum.photos/seed/user2/40/40" class="w-10 h-10 rounded-full border-2 border-white">
                        <img src="https://picsum.photos/seed/user3/40/40" class="w-10 h-10 rounded-full border-2 border-white">
                        <img src="https://picsum.photos/seed/user4/40/40" class="w-10 h-10 rounded-full border-2 border-white">
                    </div>
                    <div>
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-sm text-gray-600">Loved by 500+ students</p>
                    </div>
                </div>
            </div>

            <!-- Right Content - Phone Mockup -->
            <div class="relative">
                <!-- Phone Frame -->
                <div class="relative mx-auto w-80 h-[600px] bg-gray-900 rounded-[3rem] p-4 shadow-2xl float-animation">
                    <div class="w-full h-full bg-white rounded-[2.5rem] overflow-hidden relative">
                        <!-- Phone Screen -->
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-50 to-yellow-50">
                            <!-- App Header -->
                            <div class="glassmorphism px-4 py-3 flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 hero-gradient rounded-lg flex items-center justify-center">
                                        <i class="fas fa-utensils text-white text-sm"></i>
                                    </div>
                                    <span class="font-semibold text-sm">KantinKU</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-search text-gray-600 text-sm"></i>
                                    <i class="fas fa-shopping-cart text-gray-600 text-sm"></i>
                                </div>
                            </div>

                            <!-- Food Cards -->
                            <div class="px-4 py-4 space-y-3">
                                <div class="bg-white rounded-2xl p-3 shadow-sm">
                                    <div class="flex space-x-3">
                                        <img src="https://picsum.photos/seed/nasigoreng/60/60" class="w-15 h-15 rounded-xl object-cover">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-sm">Nasi Goreng Spesial</h3>
                                            <p class="text-xs text-gray-500">Warung Bu Eni</p>
                                            <div class="flex items-center justify-between mt-1">
                                                <span class="text-orange-600 font-bold text-sm">Rp 15.000</span>
                                                <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-full">Bestseller</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-2xl p-3 shadow-sm">
                                    <div class="flex space-x-3">
                                        <img src="https://picsum.photos/seed/mieayam/60/60" class="w-15 h-15 rounded-xl object-cover">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-sm">Mie Ayam Bakso</h3>
                                            <p class="text-xs text-gray-500">Warung Pak Budi</p>
                                            <div class="flex items-center justify-between mt-1">
                                                <span class="text-orange-600 font-bold text-sm">Rp 18.000</span>
                                                <button class="bg-orange-500 text-white text-xs px-3 py-1 rounded-full">+ Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Status Card -->
                                <div class="bg-gradient-to-r from-orange-500 to-yellow-500 rounded-2xl p-3 text-white">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs opacity-90">Your order is</p>
                                            <p class="font-bold">Ready to pickup!</p>
                                        </div>
                                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                            <i class="fas fa-bell text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements Around Phone -->
                <div class="absolute -top-10 -right-10 w-20 h-20 bg-yellow-200 rounded-full opacity-50 rotate-animation"></div>
                <div class="absolute -bottom-10 -left-10 w-16 h-16 bg-orange-200 rounded-full opacity-50 rotate-animation" style="animation-delay: 2s;"></div>
                <div class="absolute top-20 -right-20 text-4xl">🍜</div>
                <div class="absolute bottom-20 -left-20 text-3xl">🍗</div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    All Features for a<br>
                    <span class="gradient-text">Modern School Canteen</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Everything you need to transform your school canteen experience into something extraordinary
                </p>
            </div>

            <!-- Feature Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-mobile-alt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Online Food Ordering</h3>
                    <p class="text-gray-600">Browse menus and place orders from your phone, no more waiting in long queues</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-sliders-h text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Menu Variants & Toppings</h3>
                    <p class="text-gray-600">Customize your meals with various options, spice levels, and extra toppings</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-credit-card text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Digital Payments</h3>
                    <p class="text-gray-600">Pay securely with multiple payment options including e-wallet and school cards</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clock text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Realtime Order Status</h3>
                    <p class="text-gray-600">Track your order from preparation to pickup with live updates</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-history text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Purchase History</h3>
                    <p class="text-gray-600">View your past orders and quickly reorder your favorite meals</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card glassmorphism rounded-2xl p-8 text-center">
                    <div class="w-20 h-20 hero-gradient rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-store text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Multiple Canteen Stalls</h3>
                    <p class="text-gray-600">Choose from various food stalls all in one convenient platform</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Food Menu Preview Section -->
    <section id="menu" class="py-20 px-6 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    Explore Our<br>
                    <span class="gradient-text">Delicious Menu</span>
                </h2>
                <p class="text-xl text-gray-600">From local favorites to modern fusion dishes</p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-8">
                <div class="relative">
                    <input type="text" placeholder="Search for your favorite food..." 
                           class="w-full px-6 py-4 pl-12 rounded-full border border-gray-200 focus:outline-none focus:border-orange-500 text-lg">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                </div>
            </div>

            <!-- Category Chips -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <button class="px-6 py-3 rounded-full bg-orange-500 text-white font-medium hover:bg-orange-600 transition">All</button>
                <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-100 transition border">🍚 Rice</button>
                <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-100 transition border">🥤 Drinks</button>
                <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-100 transition border">🍿 Snacks</button>
                <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-100 transition border">🌶️ Spicy</button>
                <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-100 transition border">❤️ Favorites</button>
            </div>

            <!-- Food Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Food Card 1 -->
                <div class="food-card bg-white rounded-2xl overflow-hidden shadow-lg cursor-pointer" @click="showFoodModal = true; selectedFood = {name: 'Nasi Goreng Spesial', price: 15000, image: 'nasigoreng', stall: 'Warung Bu Eni', rating: 4.8}">
                    <div class="relative">
                        <img src="https://picsum.photos/seed/nasigoreng/300/200" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Bestseller</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Nasi Goreng Spesial</h3>
                        <p class="text-gray-500 text-sm mb-2">Warung Bu Eni</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                                <span class="text-sm font-medium">4.8</span>
                            </div>
                            <span class="text-orange-600 font-bold">Rp 15.000</span>
                        </div>
                    </div>
                </div>

                <!-- Food Card 2 -->
                <div class="food-card bg-white rounded-2xl overflow-hidden shadow-lg cursor-pointer" @click="showFoodModal = true; selectedFood = {name: 'Mie Ayam Bakso', price: 18000, image: 'mieayam', stall: 'Warung Pak Budi', rating: 4.6}">
                    <div class="relative">
                        <img src="https://picsum.photos/seed/mieayam/300/200" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🌶️ Spicy</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Mie Ayam Bakso</h3>
                        <p class="text-gray-500 text-sm mb-2">Warung Pak Budi</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                                <span class="text-sm font-medium">4.6</span>
                            </div>
                            <span class="text-orange-600 font-bold">Rp 18.000</span>
                        </div>
                    </div>
                </div>

                <!-- Food Card 3 -->
                <div class="food-card bg-white rounded-2xl overflow-hidden shadow-lg cursor-pointer" @click="showFoodModal = true; selectedFood = {name: 'Ayam Bakar Madu', price: 22000, image: 'ayambakar', stall: 'Warung Ibu Siti', rating: 4.9}">
                    <div class="relative">
                        <img src="https://picsum.photos/seed/ayambakar/300/200" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">❤️ Favorite</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Ayam Bakar Madu</h3>
                        <p class="text-gray-500 text-sm mb-2">Warung Ibu Siti</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                                <span class="text-sm font-medium">4.9</span>
                            </div>
                            <span class="text-orange-600 font-bold">Rp 22.000</span>
                        </div>
                    </div>
                </div>

                <!-- Food Card 4 -->
                <div class="food-card bg-white rounded-2xl overflow-hidden shadow-lg cursor-pointer" @click="showFoodModal = true; selectedFood = {name: 'Es Teh Manis', price: 5000, image: 'esteh', stall: 'Warung Minuman', rating: 4.7}">
                    <div class="relative">
                        <img src="https://picsum.photos/seed/esteh/300/200" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">🥤 Drinks</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Es Teh Manis</h3>
                        <p class="text-gray-500 text-sm mb-2">Warung Minuman</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                                <span class="text-sm font-medium">4.7</span>
                            </div>
                            <span class="text-orange-600 font-bold">Rp 5.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Food Modal -->
    <div x-show="showFoodModal" x-transition class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" @click.self="showFoodModal = false">
        <div x-show="showFoodModal" x-transition class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="relative">
                <button @click="showFoodModal = false" class="absolute top-4 right-4 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center z-10">
                    <i class="fas fa-times text-gray-600"></i>
                </button>
                
                <template x-if="selectedFood">
                    <div>
                        <img :src="`https://picsum.photos/seed/${selectedFood.image}/600/300`" class="w-full h-64 object-cover rounded-t-3xl">
                        
                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-2" x-text="selectedFood.name"></h2>
                            <p class="text-gray-600 mb-4" x-text="selectedFood.stall"></p>
                            
                            <div class="flex items-center space-x-4 mb-6">
                                <div class="flex items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <span x-text="selectedFood.rating"></span>
                                </div>
                                <span class="text-orange-600 font-bold text-xl" x-text="`Rp ${selectedFood.price.toLocaleString('id-ID')}`"></span>
                            </div>

                            <!-- Customization Options -->
                            <div class="space-y-4 mb-6">
                                <div>
                                    <h3 class="font-semibold mb-2">Choose Variant</h3>
                                    <div class="space-y-2">
                                        <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="variant" class="text-orange-500">
                                            <span>Regular</span>
                                            <span class="text-gray-500 ml-auto">Rp 0</span>
                                        </label>
                                        <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="variant" class="text-orange-500">
                                            <span>Large</span>
                                            <span class="text-gray-500 ml-auto">+Rp 5.000</span>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="font-semibold mb-2">Spice Level</h3>
                                    <div class="flex space-x-2">
                                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-50">🌶️ None</button>
                                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-50">🌶️ Mild</button>
                                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-50">🌶️🌶️ Medium</button>
                                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-50">🌶️🌶️🌶️ Hot</button>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="font-semibold mb-2">Extra Toppings</h3>
                                    <div class="space-y-2">
                                        <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="checkbox" class="text-orange-500">
                                            <span>Extra Egg</span>
                                            <span class="text-gray-500 ml-auto">+Rp 3.000</span>
                                        </label>
                                        <label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="checkbox" class="text-orange-500">
                                            <span>Extra Cheese</span>
                                            <span class="text-gray-500 ml-auto">+Rp 4.000</span>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="font-semibold mb-2">Special Notes</h3>
                                    <textarea class="w-full p-3 border rounded-lg" rows="3" placeholder="Any special requests?"></textarea>
                                </div>
                            </div>

                            <!-- Quantity and Add to Cart -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <button class="w-10 h-10 rounded-full border hover:bg-gray-50">-</button>
                                    <span class="font-semibold text-lg">1</span>
                                    <button class="w-10 h-10 rounded-full border hover:bg-gray-50">+</button>
                                </div>
                                <button class="cta-button text-white px-8 py-3 rounded-full font-semibold">
                                    Add to Cart - Rp <span x-text="selectedFood.price.toLocaleString('id-ID')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    How It<br>
                    <span class="gradient-text">Works</span>
                </h2>
                <p class="text-xl text-gray-600">Get your favorite meals in 4 simple steps</p>
            </div>

            <!-- Timeline -->
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="timeline-dot w-20 h-20 hero-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-store text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Choose Stall</h3>
                    <p class="text-gray-600">Browse through various food stalls and menus</p>
                </div>

                <div class="text-center">
                    <div class="timeline-dot w-20 h-20 hero-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-sliders-h text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Customize Order</h3>
                    <p class="text-gray-600">Personalize your meal with variants and toppings</p>
                </div>

                <div class="text-center">
                    <div class="timeline-dot w-20 h-20 hero-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-credit-card text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Pay Easily</h3>
                    <p class="text-gray-600">Secure payment with multiple options</p>
                </div>

                <div class="text-center">
                    <div class="timeline-dot w-20 h-20 hero-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shopping-bag text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Pick Up Food</h3>
                    <p class="text-gray-600">Get notified when your order is ready</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 px-6 hero-gradient text-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Trusted by Students</h2>
                <p class="text-xl opacity-90">Join thousands of happy students</p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 counter-animation" data-target="1200">0</div>
                    <p class="text-lg opacity-90">Orders Completed</p>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 counter-animation" data-target="15">0</div>
                    <p class="text-lg opacity-90">Food Stalls</p>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 counter-animation" data-target="500">0</div>
                    <p class="text-lg opacity-90">Active Students</p>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 counter-animation" data-target="4.9">0</div>
                    <p class="text-lg opacity-90">Average Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    What People<br>
                    <span class="gradient-text">Are Saying</span>
                </h2>
                <p class="text-xl text-gray-600">Real experiences from our users</p>
            </div>

            <!-- Testimonial Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="testimonial-card bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center space-x-1 mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-6">"KantinKU has completely changed my lunch experience! No more waiting in long queues. I can order from my classroom and pick up my food when it's ready."</p>
                    <div class="flex items-center space-x-3">
                        <img src="https://picsum.photos/seed/student1/50/50" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-semibold">Rizki Ahmad</h4>
                            <p class="text-sm text-gray-500">Grade 11 Student</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center space-x-1 mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-6">"As a canteen owner, this platform has helped me manage orders better and serve more students efficiently. My sales have increased by 40%!"</p>
                    <div class="flex items-center space-x-3">
                        <img src="https://picsum.photos/seed/owner1/50/50" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-semibold">Ibu Siti</h4>
                            <p class="text-sm text-gray-500">Canteen Owner</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center space-x-1 mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-6">"Love the customization options! I can choose my spice level and add extra toppings. The app is so easy to use and the notifications are very helpful."</p>
                    <div class="flex items-center space-x-3">
                        <img src="https://picsum.photos/seed/student2/50/50" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-semibold">Sarah Putri</h4>
                            <p class="text-sm text-gray-500">Grade 10 Student</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-20 px-6 hero-gradient text-white relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 text-6xl">🍔</div>
            <div class="absolute top-20 right-20 text-5xl">🍕</div>
            <div class="absolute bottom-10 left-20 text-6xl">🥤</div>
            <div class="absolute bottom-20 right-10 text-5xl">🍟</div>
        </div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-4xl md:text-6xl font-bold mb-6">
                Transform Your School Canteen Into a<br>
                <span class="text-yellow-300">Modern Digital Experience</span>
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Join the revolution in school dining. Experience convenience, speed, and deliciousness all in one platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="cta-button bg-white text-orange-600 px-8 py-4 rounded-full font-semibold text-lg inline-flex items-center justify-center space-x-2">
                    <span>Get Started</span>
                    <i class="fas fa-rocket"></i>
                </a>
                <button class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-orange-600 transition inline-flex items-center justify-center space-x-2">
                    <i class="fas fa-play-circle"></i>
                    <span>Watch Demo</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <!-- Logo and Description -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 hero-gradient rounded-xl flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-lg"></i>
                        </div>
                        <span class="text-2xl font-bold">KantinKU</span>
                    </div>
                    <p class="text-gray-400">Modern digital school canteen platform for smarter, faster, and better dining experience.</p>
                </div>

                <!-- Navigation -->
                <div>
                    <h4 class="font-semibold mb-4">Navigation</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#home" class="hover:text-white transition">Home</a></li>
                        <li><a href="#menu" class="hover:text-white transition">Menu</a></li>
                        <li><a href="#features" class="hover:text-white transition">Features</a></li>
                        <li><a href="#testimonials" class="hover:text-white transition">Testimonials</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h4 class="font-semibold mb-4">Connect With Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 mb-4 md:mb-0">© 2024 KantinKU. All rights reserved.</p>
                <p class="text-gray-400">Made with ☕ by students for students</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Counter animation for statistics
        const counters = document.querySelectorAll('.counter-animation');
        const speed = 200;

        const animateCounters = () => {
            counters.forEach(counter => {
                const target = parseFloat(counter.getAttribute('data-target'));
                const increment = target / speed;
                
                const updateCounter = () => {
                    const current = parseFloat(counter.innerText);
                    
                    if (current < target) {
                        counter.innerText = Math.ceil(current + increment);
                        setTimeout(updateCounter, 10);
                    } else {
                        counter.innerText = target % 1 === 0 ? target : target.toFixed(1);
                    }
                };
                
                updateCounter();
            });
        };

        // Intersection Observer for counter animation
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('.hero-gradient');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Navbar background on scroll
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-white/95');
            } else {
                navbar.classList.remove('bg-white/95');
            }
        });
    </script>
</body>
</html>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pickup Sendiri</h3>
                    <p class="text-gray-600 text-sm">Ambil pesanan saat nomor antrian dipanggil</p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center">
                    <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Digital & Transparan</h3>
                    <p class="text-gray-600 text-sm">Semua transaksi tercatat dengan jelas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div id="cara-kerja" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    3 Langkah Mudah
                </h2>
                <p class="text-xl text-gray-600">
                    Pesan makanan tanpa antre dalam 3 langkah sederhana
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="bg-orange-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        1
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pilih Warung & Menu</h3>
                    <p class="text-gray-600">Browse warung terdekat dan pilih menu favorit kamu</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="bg-orange-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        2
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Checkout & Dapat Nomor</h3>
                    <p class="text-gray-600">Bayar dan dapatkan nomor antrian otomatis</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="bg-orange-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        3
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pickup ke Warung</h3>
                    <p class="text-gray-600">Ambil pesanan saat nomor kamu dipanggil</p>
                </div>
            </div>
        </div>
    </div>

    <!-- User Roles -->
    <div id="untuk-siapa" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Dibuat untuk Seluruh Warga Sekolah
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Siswa -->
                <div class="text-center">
                    <div class="bg-orange-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Siswa</h3>
                    <p class="text-gray-600 mb-4">Pesan makanan tanpa antre, pantau status real-time, dan nikmati pengalaman kantin yang lebih baik</p>
                    <div class="space-y-2 text-left">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Pesan tanpa antre</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Tracking real-time</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Riwayat pesanan</span>
                        </div>
                    </div>
                </div>

                <!-- Penjual -->
                <div class="text-center">
                    <div class="bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Penjual</h3>
                    <p class="text-gray-600 mb-4">Kelola warung dengan mudah, pantai pesanan, dan tingkatkan efisiensi pelayanan</p>
                    <div class="space-y-2 text-left">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Kelola menu mudah</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Dashboard pesanan</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">QR code pickup</span>
                        </div>
                    </div>
                </div>

                <!-- Admin -->
                <div class="text-center">
                    <div class="bg-green-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Admin Sekolah</h3>
                    <p class="text-gray-600 mb-4">Monitor seluruh aktivitas kantin, dapatkan laporan lengkap, dan kelola sistem dengan mudah</p>
                    <div class="space-y-2 text-left">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Monitoring transaksi</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Analytics lengkap</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Manajemen user</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-orange-400 to-orange-600 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Siap Meningkatkan Efisiensi Kantin Sekolah?
            </h2>
            <p class="text-xl text-orange-100 mb-8">
                Bergabunglah dengan KantinKU dan rasakan kemudahan bertransaksi di kantin
            </p>
            <a href="{{ route('register') }}" class="bg-white text-orange-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Daftar Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
