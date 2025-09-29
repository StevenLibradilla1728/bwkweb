<?php include('./includes/header'); ?>

        <!------------------- Online Services ----------------------->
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

        <!-------------- Weather Forcast----------------->
        <section id="home" class="mt-32 sm:mt-28 md:mt-28 lg:mt-28">
           <div class="w-full">
               <img src="img/weather.png" 
                    alt="Home Background" class="w-full h-full object-cotain">
           </div>
       </section>
    </main>

<?php include('./includes/footer'); ?>