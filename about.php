<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us - Blooms & Bouquets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .title-font {
            font-family: 'Playfair Display', serif;
        }
        
        .hero-pattern {
            background: linear-gradient(135deg, rgba(255, 154, 158, 0.1) 0%, rgba(250, 208, 196, 0.1) 100%);
        }
        
        .floral-bg {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M50 50L80 30L50 10L20 30L50 50Z' fill='%23ff9a9e10'/%3E%3C/svg%3E");
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .bloom-animation {
            animation: bloom 2s ease-in-out;
        }
        
        @keyframes bloom {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .team-card {
            transition: all 0.3s ease;
        }
        
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .stats-counter {
            transition: all 0.5s ease;
        }
    </style>
</head>
<body class="min-h-screen bg-white floral-bg">
    <!-- Header -->
   <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mr-3">
                    <!-- PNG Image -->
                    <img src="FLORIST.PNG.jpg" alt="Blooms & Bouquets Logo" class="w-10 h-10 rounded-full object-cover" />
                </div>
                <h1 class="title-font text-2xl font-bold text-gray-800">Blooms & Bouquets</h1>
            </div>
             <nav class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 hover:text-pink-500 transition duration-200">Home</a>
                    <a href="about.php" class="text-pink-500 font-semibold">About</a>
                    <a href="product.php" class="text-gray-600 hover:text-pink-500 transition duration-200">Shop</a>
                    <a href="contact.php" class="text-gray-600 hover:text-pink-500 transition duration-200">Contact</a>
                </nav>
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <button class="text-black hover:text-pink-200 transition duration-200">
                        <i class="fas fa-search text-xl"></i>
                    </button>
                    
                    <!-- Wishlist -->
                    <button class="text-black hover:text-pink-200 transition duration-200 relative">
                        <i class="fas fa-heart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-pink-500 text-black text-xs  flex items-center justify-center"></span>
                    </button>
                    
                    <!-- Cart -->
                    <button class="text-black hover:text-pink-200 transition duration-200 relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-pink-500 text-black text-xs  flex items-center justify-center"></span>
                    </button>
                
                <a href="profile.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-full transition duration-200 flex items-center">
    <i class="fas fa-user mr-2"></i>
    Profile
</a>
            </div>
        </div>
           
        </div>
     </div>
    
    </header>
    

    <!-- Hero Section -->
    <section class="hero-pattern py-20">
        <div class="container mx-auto px-6">
            <div class="w-24 h-24 mx-auto bg-yellow-400 rounded-full flex items-center justify-center relative shadow-lg">
                    <!-- Left Eye (static) -->
                    <div class="absolute top-7 left-7 w-5 h-5 bg-black rounded-full"></div>
                    
                    <!-- Right Eye (blinking) -->
                    <div class="absolute top-7 right-7 w-5 h-5 bg-black rounded-full blink-animation origin-center"></div>
                    
                    <!-- Smile -->
                    <div class="absolute bottom-8 w-16 h-8 border-b-4 border-black rounded-b-full"></div>
                    </div>

                    <style>
                    @keyframes blink {
                        0%, 96%, 100% {
                        transform: scaleY(1);
                        }
                        98% {
                        transform: scaleY(0.1);
                        }
                    }
                    .blink-animation {
                        animation: blink 4s infinite;
                        transform-origin: center;
                    }
                    </style>

                
                    <h1 class="title-font text-4xl md:text-6xl font-bold text-gray-800 mb-6 text-center">
                        Our <span class="gradient-text">Blooms & Bouquets</span> Journey
                    </h1>

                    <p class="text-xl text-gray-600 mb-8 text-center">
                        Crafting beautiful moments with nature's most exquisite creations since 2025
                    </p>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="bloom-animation">
                    <img 
                        src="FLORIST.PNG.jpg" 
                        alt="Florist carefully arranging a beautiful bouquet of mixed seasonal flowers" 
                        class="rounded-2xl shadow-xl w-full"
                    />
                </div>
                <div>
                    <h2 class="title-font text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                        Our Story
                    </h2>
                    <p class="text-gray-600 text-lg mb-6">
                        Blooms & Bouquets began as a small family-owned flower stand in 2025. What started as a passion for bringing joy through flowers has blossomed into a beloved floral destination serving thousands of happy customers.
                    </p>
                    <p class="text-gray-600 text-lg mb-8">
                        Our founder, Sarah Williams, started arranging bouquets in her garage with a simple mission: to make every occasion special with the perfect floral arrangement. Today, we continue that tradition with the same love and care.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="bg-pink-50 rounded-lg p-4 text-center stats-counter">
                            <div class="text-3xl font-bold text-pink-600">5,000+</div>
                            <div class="text-gray-600">Happy Customers</div>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-4 text-center stats-counter">
                            <div class="text-3xl font-bold text-pink-600">1</div>
                            <div class="text-gray-600">Years of Excellence</div>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-4 text-center stats-counter">
                            <div class="text-3xl font-bold text-pink-600">100+</div>
                            <div class="text-gray-600">Flower Varieties</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 bg-pink-50">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="title-font text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                    Our Mission & Values
                </h2>
                <p class="text-gray-600 text-lg">
                    We believe in the power of flowers to transform spaces and uplift spirits
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-6 card-hover text-center">
                    <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-leaf text-pink-600 text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-4">Sustainability</h3>
                    <p class="text-gray-600">We source our flowers from local, eco-friendly farms that prioritize sustainable practices.</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 card-hover text-center">
                    <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-heart text-pink-600 text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-4">Quality</h3>
                    <p class="text-gray-600">Every bouquet is handcrafted with fresh, premium flowers that are carefully selected for perfection.</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 card-hover text-center">
                    <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-hands-helping text-pink-600 text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-4">Community</h3>
                    <p class="text-gray-600">We support local artists and participate in community events to spread floral joy.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="title-font text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                    Meet Our Florists
                </h2>
                <p class="text-gray-600 text-lg">
                    Passionate artists who turn flowers into works of art
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="team-card bg-white rounded-2xl p-6 text-center">
                    <img 
                        src="sm/sm.jpg" alt="Flower" style="width: 200px; height: 200px;" 
                        alt="Sarah Williams - Head Florist and Founder" 
                        class="w-32 h-32 mx-auto rounded-full object-cover mb-4"
                    />
                    <h3 class="font-semibold text-xl mb-2">Somnath Maity</h3>
                    <p class="text-pink-600 mb-4">Founder & Head Blooms & Bouquets</p>
                    <p class="text-gray-600 text-sm">15+ years of Blooms & Bouquets design experience</p>
                </div>
                
                <div class="team-card bg-white rounded-2xl p-6 text-center">
                    <img 
                        src="sm/sn.jpg" alt="Flower" style="width: 200px; height: 200px;" 
                        alt="Sarah Williams - Head Florist and Founder" 
                        class="w-32 h-32 mx-auto rounded-full object-cover mb-4"
                    />
                    <h3 class="font-semibold text-xl mb-2">Sayak  Nayek</h3>
                    <p class="text-pink-600 mb-4">Wedding Specialist</p>
                    <p class="text-gray-600 text-sm">Creates magical wedding arrangements</p>
                </div>
                
                <div class="team-card bg-white rounded-2xl p-6 text-center">
                    <img 
                         src="sm/sk.jpg" alt="Flower" style="width: 200px; height: 200px;" 
                        alt="Sarah Williams - Head Florist and Founder" 
                        class="w-32 h-32 mx-auto rounded-full object-cover mb-4"
                    />
                    <h3 class="font-semibold text-xl mb-2">Suman Kundu</h3>
                    <p class="text-pink-600 mb-4">Event Designer</p>
                    <p class="text-gray-600 text-sm">Specializes in corporate and event florals</p>
                </div>
                
                <div class="team-card bg-white rounded-2xl p-6 text-center">
                    <img 
                         src="sm/tb.jpg" alt="Flower" style="width: 200px; height: 200px;" 
                        alt="Sarah Williams - Head Florist and Founder" 
                        class="w-32 h-32 mx-auto rounded-full object-cover mb-4"
                    />
                    <h3 class="font-semibold text-xl mb-2">Twisha Barik</h3>
                    <p class="text-pink-600 mb-4">Garden Specialist</p>
                    <p class="text-gray-600 text-sm">Expert in seasonal and garden flowers</p>
                </div>
                <div class="team-card bg-white rounded-2xl p-6 text-center mx-auto w-80">
                    <img 
                     src="sm/sd.jpg" alt="Flower" style="width: 200px; height: 200px;" 
                        alt="Sarah Williams - Head Florist and Founder" 
                        class="w-32 h-32 mx-auto rounded-full object-cover mb-4"/>
                    <h3 class="font-semibold text-xl mb-2">Surya Kanta Das</h3>
                    <p class="text-pink-600 mb-4">Car Designer  Specialist</p>
                    <p class="text-gray-600 text-sm">Expert in Car Designer  Specialist</p>

                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-20 bg-pink-50">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="title-font text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                    Our Journey
                </h2>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="relative">
                    <!-- Timeline line -->
                    <div class="absolute left-4 top-0 bottom-0 w-1 bg-pink-200"></div>
                    
                    <!-- Timeline items -->
                    <div class="space-y-12 relative">
                        <div class="timeline-item pl-12 relative">
                            <div class="bg-white rounded-2xl p-6 card-hover">
                                <div class="text-pink-600 font-semibold mb-2">January,2025</div>
                                <h3 class="font-semibold text-xl mb-2">Humble Beginnings</h3>
                                <p class="text-gray-600">Started as a small flower stand at local farmers markets</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item pl-12 relative">
                            <div class="bg-white rounded-2xl p-6 card-hover">
                                <div class="text-pink-600 font-semibold mb-2">March,2025</div>
                                <h3 class="font-semibold text-xl mb-2">First Store Opening</h3>
                                <p class="text-gray-600">Opened our first physical store in downtown</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item pl-12 relative">
                            <div class="bg-white rounded-2xl p-6 card-hover">
                                <div class="text-pink-600 font-semibold mb-2">June,2025</div>
                                <h3 class="font-semibold text-xl mb-2">Online Expansion</h3>
                                <p class="text-gray-600">Launched our e-commerce platform</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item pl-12 relative">
                            <div class="bg-white rounded-2xl p-6 card-hover">
                                <div class="text-pink-600 font-semibold mb-2">September,2025</div>
                                <h3 class="font-semibold text-xl mb-2">Growing Community</h3>
                                <p class="text-gray-600">Serving 5,000+ happy customers nationwide</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-pink-500 to-rose-500 text-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="title-font text-3xl md:text-4xl font-bold mb-6">
            Ready to Bloom With Us?
        </h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Join thousands of satisfied customers who have experienced the Blooms & Bouquets difference
        </p>
        <div class="border-t border-pink-700 mt-12 pt-8 text-center text-black-500 select-none">
                <p>&copy; 2025 Blooms & Bouquets. All rights reserved.</p>
            </div>
        </div>
    </div>
</section>