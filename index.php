<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoCampus - Campus Rides</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
       
    /* Fullscreen Background Slider */
    .bg-slider {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh; /* full height */
        opacity: 70%;         
        background-size: cover; /* auto adjust width & height */
        background-position: center;
        background-repeat: no-repeat;
        animation: slide 12s infinite;
        z-index: -1;            /* content ke peeche */
        transition: background-image 1s ease-in-out;
    }

    @keyframes slide { 
        30%   { background-image: url('bg.jpg'); }
        60%  { background-image: url('bg2.jpg'); }
        80%  { background-image: url('bg3.jpg'); }
        100%  { background-image: url('bg4.jpg'); }
        
    }
</style>

    </style>
</head>

   <header class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-100">
    <div class="w-full mx-0 px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center pl-[10px]">

        <!-- LEFT PART: LOGO + TEXT -->
        <div class="flex items-center space-x-4">

            <!-- University Logo (Now truly left-top 10px) -->
            <img src="logo.jpg" alt="Logo" class="h-14 w-auto">

            <!-- GoCampus Branding -->
            <a href="index.php" class="flex items-center space-x-2 text-xl font-bold text-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#007BFF"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <span class="text-primary-blue">GoCampus</span>
            </a>

        </div>

        <!-- RIGHT PART: Menu unchanged -->
        <nav class="hidden md:flex space-x-6 items-center font-medium">
            <a href="index.php" class="text-primary-blue">Home</a>
            <a href="book-ride.php" class="text-gray-600 hover:text-primary-blue">Book Ride</a>
            <a href="dashboard.php" class="text-gray-600 hover:text-primary-blue">Dashboard</a>
<a href="contact.html" class="text-gray-600 hover:text-primary-blue">Contact Us</a>
<a href="biker_signup.php" class="text-gray-600 hover:text-primary-blue">
    Become a Biker
</a>

<a href="biker_login.php" class="text-gray-600 hover:text-primary-blue">
    Biker Login
</a>

            <?php if(isset($_SESSION['user'])): ?>
                <a href="logout.php" class="bg-primary-blue text-white font-semibold py-2 px-6 rounded-lg hover:bg-primary-blue-dark transition duration-300">Sign Out</a>
            <?php else: ?>
                <a href="login.php" id="auth-button" class="bg-gray-800 text-white font-semibold py-2 px-6 rounded-lg hover:bg-gray-900 transition duration-300">Sign In</a>
            <?php endif; ?>
        </nav>

    </div>
</header>




    <main class="min-h-[600px]">

        <section id="marketing-page" class="page-content">
            <div class="bg-slider"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-4">
                            Your Campus Ride, <br>
                            <span class="text-primary-blue">Just a Click Away</span>
                        </h1>
                        <p class="text-lg text-gray-600 mb-8" style="color: black;">
                          <strong>  Safe, convenient, and cashless rides across campus. From hostel to class, GoCampus has you covered.</strong>
                        </p>

                        <div class="flex space-x-4 mb-10">
                            <a href="book-ride.php" class="flex items-center bg-primary-blue text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:bg-primary-blue-dark transition duration-300">
                                Book Your Ride
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </a>
                            <a href="login.php" class="text-gray-700 font-semibold py-3 px-8 rounded-xl border border-gray-200  hover:bg-gray-50 transition duration-300">
                                Get Started
                            </a>
                        </div>

                        <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-gray-500">
                            <span class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#007BFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="20 6 9 17 4 12"/></svg>
                                Campus Only
                            </span>
                            <span class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#007BFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="20 6 9 17 4 12"/></svg>
                                Student Verified
                            </span>
                            <span class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#007BFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="20 6 9 17 4 12"/></svg>
                                24/7 Support
                            </span>
                        </div>
                    </div>

                    <div class="relative w-full h-96 rounded-3xl overflow-hidden shadow-2xl">
                        <img src="map2.jpg"
                             alt="Campus Shuttles outside modern university building"
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null;this.src='https://placehold.co/800x600/EAF5FF/007BFF?text=GoCampus';"
                        />
                        <div class="absolute inset-0 rounded-3xl" style="box-shadow: inset 0 0 0 8px rgba(255, 255, 255, 0.4);"></div>
                    </div>
                </div>
            </div>

            <hr class="max-w-7xl mx-auto border-t border-gray-100 mb-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-extrabold text-gray-900 mb-3">Why Choose GoCampus?</h2>
                    <p class="text-lg text-gray-500">Built specifically for campus life, designed for student needs.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

                    <div class="feature-card text-center">
                        <div class="bg-primary-blue p-3 rounded-xl inline-block mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Campus-Wide Coverage</h3>
                        <p class="text-gray-500 text-sm">Book rides between hostels, departments, and all campus locations with ease.</p>
                    </div>

                    <div class="feature-card text-center">
                        <div class="bg-primary-blue p-3 rounded-xl inline-block mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Quick & Convenient</h3>
                        <p class="text-gray-500 text-sm">Schedule rides instantly or book in advance. Your time, your choice.</p>
                    </div>

                    <div class="feature-card text-center">
                        <div class="bg-primary-blue p-3 rounded-xl inline-block mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Safe & Secure</h3>
                        <p class="text-gray-500 text-sm">Student-verified drivers and 24/7 support for your safety and peace of mind.</p>
                    </div>

                    <div class="feature-card text-center">
                        <div class="bg-primary-blue p-3 rounded-xl inline-block mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <rect width="20" height="14" x="2" y="5" rx="2"/>
                                <line x1="2" x2="22" y1="10" y2="10"/>
                                <path d="M10 19v-4.5H4"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Cashless Payments</h3>
                        <p class="text-gray-500 text-sm">Pay securely online via UPI, cards, or university wallet. No cash hassle.</p>
                    </div>

                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-extrabold text-gray-900 mb-3">How It Works</h2>
                    <p class="text-lg text-gray-500">Book your campus ride in four simple steps.</p>
                </div>

                <div class="relative flex justify-between items-start text-center">

                    <div class="absolute top-10 left-0 right-0 hidden md:block">
                        <div class="how-it-works-line"></div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 w-full relative z-10">

                        <div class="flex flex-col items-center p-4">
                            <div class="w-20 h-20 bg-primary-blue text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 shadow-xl">1</div>
                            <h4 class="text-xl font-semibold text-gray-800 mb-2">Select Location</h4>
                            <p class="text-sm text-gray-500">Choose your pickup and drop-off points on the interactive campus map.</p>
                        </div>

                        <div class="flex flex-col items-center p-4">
                            <div class="w-20 h-20 bg-primary-blue text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 shadow-xl">2</div>
                            <h4 class="text-xl font-semibold text-gray-800 mb-2">Book Your Ride</h4>
                            <p class="text-sm text-gray-500">Confirm your ride details and see the fare estimate instantly.</p>
                        </div>

                        <div class="flex flex-col items-center p-4">
                            <div class="w-20 h-20 bg-primary-blue text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 shadow-xl">3</div>
                            <h4 class="text-xl font-semibold text-gray-800 mb-2">confirm your ride</h4>
                            <p class="text-sm text-gray-500">Pay securely using your preferred payment method.</p>
                        </div>

                        <div class="flex flex-col items-center p-4">
                            <div class="w-20 h-20 bg-primary-blue text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 shadow-xl">4</div>
                            <h4 class="text-xl font-semibold text-gray-800 mb-2">Enjoy Your Ride</h4>
                            <p class="text-sm text-gray-500">Track your ride in real-time and reach your destination safely.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-primary-blue py-20 mt-16">
                <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6">Ready to Ride Smart?</h2>
                    <p class="text-lg text-white mb-10 opacity-90">
                        Join thousands of students who are already enjoying safe and convenient rides across campus.
                    </p>
                    <a href="login.php" class="cta-button flex items-center mx-auto text-gray-800 font-semibold py-3 px-8 rounded-xl shadow-lg">
                        Get Started Now
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <footer class="bg-white border-t border-gray-100 pt-16 pb-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-12">
                        <div>
                            <a href="index.php" class="flex items-center space-x-2 text-xl font-bold mb-3 text-gray-800">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span class="text-gray-800">GoCampus</span>
                            </a>
                            <p class="text-sm text-gray-500">Your Campus Ride, Just a Click Away.</p>
                        </div>

                        <div>
                            <h5 class="text-lg font-semibold text-gray-800 mb-4">Quick Links</h5>
                            <ul class="space-y-3 text-sm">
                                <li><a href="index.php" class="text-gray-600 hover:text-primary-blue transition duration-150">Home</a></li>
                                <li><a href="book-ride.php" class="text-gray-600 hover:text-primary-blue transition duration-150">Book Ride</a></li>
                                <li><a href="dashboard.php" class="text-gray-600 hover:text-primary-blue transition duration-150">Dashboard</a></li>
                                <li><a href="login.php" class="text-gray-600 hover:text-primary-blue transition duration-150">Sign In / Register</a></li>
                            </ul>
                        </div>

                        <div>
                            <h5 class="text-lg font-semibold text-gray-800 mb-4">Support</h5>
                            <ul class="space-y-3 text-sm">
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">FAQ</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Contact Us</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Safety Guidelines</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Support Center</a></li>
                            </ul>
                        </div>

                        <div>
                            <h5 class="text-lg font-semibold text-gray-800 mb-4">Legal</h5>
                            <ul class="space-y-3 text-sm">
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Privacy Policy</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Terms of Service</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-primary-blue transition duration-150">Cookie Policy</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 text-center">
                        <p class="text-sm text-gray-400">&copy; 2024 GoCampus. All rights reserved. | "Ride Smart. Stay on Campus."</p>
                    </div>
                </div>
            </footer>
        </section>

    </main>

</body>
</html>
