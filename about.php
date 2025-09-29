<?php include('./includes/header'); ?>

    <main class="px-0 sm:px-0">
        <!---------------E-services ----------------------->
        <section id="e-services" class="relative mt-[6rem] sm:mt-[2rem] py-0 sm:py-0 md:py-0 lg:py-0">
            <!-- Changed to flex layout -->
            <div class="flex flex-col justify-center items-center bg-[#E5F7E5] w-full min-h-[34rem] sm:min-h-[34rem] lg:min-h-[37rem] p-2 sm:p-0 lg:p-8 rounded-sm mx-0 sm:mx-0">
                <!-- Background Logo -->
                <div class="absolute inset-0 flex justify-center items-center opacity-50 sm:opacity-50">
                    <img src="img/logo2.png" 
                         alt="BWK Logo" class="h-80 w-80 sm:h-90 sm:w-90 lg:h-100 lg:w-70 lg:mt-[9rem] object-contain">
                </div>
                
                <!-- Content in front -->
                <div class="relative z-5 container mx-auto px-4 max-w-5xl">
                    <div class="text-center space-y-2 sm:space-y-2 lg:space-y-0">
                        <div class="space-y-0 lg:pb-[3.5rem]">
                            <!--<h2 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-[#009000]">
                                Barangay West Kamias
                            </h2>-->
                            <h1 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-[#009000]">
                                E-services
                            </h1>
                        </div>
                        
                        <div class="space-y-4 text-left">
                            <p class="text-sm sm:text-base lg:text-lg text-gray-700 leading-relaxed">
                                Welcome to the official e-services portal of Barangay West Kamias. In our commitment to modern governance and providing our constituents with convenient and efficient services, we are proud to introduce a new digital platform. This initiative is designed to streamline transactions and make essential barangay services more accessible to everyone, right from the comfort of their homes.
                            </p>
                            <p class="text-sm sm:text-base lg:text-lg text-gray-700 leading-relaxed">
                                Through this portal, residents can now process requests for key documents like barangay clearances, certifications, and permits with ease. No more long queues or traveling to the barangay hall during business hours. Our goal is to save you time and effort by bringing these vital services directly to you. We've ensured the platform is secure and user-friendly, making it simple for anyone to navigate and complete their transactions anytime, anywhere. This marks a new chapter in our dedication to serving our community with transparency, efficiency, and innovation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!------------------- Services Grid ----------------------->
        <section id="services" class="py-8 sm:py-12 lg:py-16">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-center text-[#009000] mb-8 sm:mb-12">
                    Our Services
                </h2>
                <!-- Flex grid for services -->
                <div class="flex flex-wrap justify-center gap-4 sm:gap-6 lg:gap-8">
                    <div class="flex flex-col items-center bg-white p-4 sm:p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-file-text-line text-white text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-[#009000] mb-2 text-center">Barangay Clearance</h3>
                        <p class="text-sm sm:text-base text-gray-600 text-center">Get your barangay clearance online</p>
                    </div>
                    <div class="flex flex-col items-center bg-white p-4 sm:p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-award-line text-white text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-[#009000] mb-2 text-center">Certificate of Residency</h3>
                        <p class="text-sm sm:text-base text-gray-600 text-center">Apply for residency certificates</p>
                    </div>
                    <div class="flex flex-col items-center bg-white p-4 sm:p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-shield-check-line text-white text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-[#009000] mb-2 text-center">Business Permits</h3>
                        <p class="text-sm sm:text-base text-gray-600 text-center">Process business permit applications</p>
                    </div>
                </div>
            </div>
        </section>

        <!------------------- About Section ----------------------->
        <section id="about" class="py-8 sm:py-12 lg:py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
                    <div class="flex-1">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#009000] mb-4 sm:mb-6">
                            About Barangay West Kamias
                        </h2>
                        <p class="text-sm sm:text-base lg:text-lg text-gray-700 leading-relaxed mb-4">
                            Barangay West Kamias is committed to serving our community with transparency, efficiency, and innovation. We strive to provide the best services to our residents through modern technology and dedicated public service.
                        </p>
                        <p class="text-sm sm:text-base lg:text-lg text-gray-700 leading-relaxed">
                            Our mission is to create a safe, progressive, and united community where every resident can thrive and contribute to the overall development of our barangay.
                        </p>
                    </div>
                    <div class="flex-1 max-w-md lg:max-w-none">
                        <img src="https://via.placeholder.com/500x300/009000/FFFFFF?text=ABOUT+US" 
                             alt="About Us" class="w-full h-48 sm:h-64 lg:h-80 object-cover rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php include('./includes/footer'); ?>