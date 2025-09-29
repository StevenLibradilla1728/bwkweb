<?php include('./includes/header'); ?>

    <!--------------Home Background ----------------->
     <section id="home" class="mt-32 sm:mt-28 md:mt-28 lg:mt-28">
        <div class="w-full">
            <img src="img/homebg.png" 
                 alt="Home Background" class="w-full h-full object-cotain">
        </div>
    </section>

    <main class="px-0 sm:px-0">
        <!------------------- Latest Updates ----------------------->
        <section id="news" class="py-8 sm:py-12 lg:py-16">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-center text-[#009000] mb-8 sm:mb-12">
                    Latest Updates
                </h2>
                <div class="flex flex-col sm:flex-row gap-6 lg:gap-8">
                    <div class="flex-1 bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="https://via.placeholder.com/400x200/E5F7E5/009000?text=NEWS+1" 
                             alt="News 1" class="w-full h-32 sm:h-48 object-cover">
                        <div class="p-4 sm:p-6">
                            <h3 class="text-lg sm:text-xl font-bold text-[#009000] mb-2">Community Event 2024</h3>
                            <p class="text-sm sm:text-base text-gray-600">Join us for our annual community celebration...</p>
                        </div>
                    </div>
                    <div class="flex-1 bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="https://via.placeholder.com/400x200/E5F7E5/009000?text=NEWS+2" 
                             alt="News 2" class="w-full h-32 sm:h-48 object-cover">
                        <div class="p-4 sm:p-6">
                            <h3 class="text-lg sm:text-xl font-bold text-[#009000] mb-2">New Digital Services</h3>
                            <p class="text-sm sm:text-base text-gray-600">Experience our new online platform for better service...</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!----------------- Mission Vision ------------------>
        <section id="home" class="mt-32 sm:mt-28 md:mt-28 lg:mt-28">
             <div class="w-full">
                 <img src="img/missionvision.png" 
                      alt="Home Background" class="w-full h-full object-cotain">
             </div>
         </section>

        <!------------------- Online Services ----------------------->
        <section id="services" class="py-8 sm:py-10 lg:py-10">
            <div class="container mx-auto px-4 mt-2 sm:mt-6">
                <h3 class="text-lg sm:text-lg lg:text-2xl font-bold text-center text-black mb-0 sm:mb-0 ">
                    Barangay West Kamias
                </h3>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-center text-[#009000] mb-0 sm:mb-0">
                    Services Offers
                </h1>
                <h4 class="text-m sm:text-md lg:text-lg font-bold text-center text-[#009000] mb-6 sm:mb-8">
                    Request as easy as three-steps
                </h4>
                <!-- Flex grid for services -->
                <div class="flex flex-wrap justify-center gap-4 sm:gap-6 lg:gap-8">
                    <div class="flex flex-col items-center bg-[#009000] p-4 sm:p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-14 sm:w-20 sm:h-24 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-file-text-line text-white text-3xl sm:text-5xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-white mb-2 text-center">Document Request</h3>
                        <p class="text-sm sm:text-base text-white text-center">Document request online</p>
                    </div>
                    <div class="flex flex-col items-center bg-[#009000] p-4 sm:p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-14 sm:w-20 sm:h-24 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-file-check-line text-white text-3xl sm:text-5xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-white mb-2 text-center">Appointment Request</h3>
                        <p class="text-sm sm:text-base text-white text-center">Apply for appointment request online</p>
                    </div>
                    <div class="flex flex-col items-center bg-[#009000] p-4 sm:p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow w-full sm:w-64 lg:w-72">
                        <div class="w-16 h-12 sm:w-20 sm:h-24 bg-[#009000] rounded-full flex items-center justify-center mb-4">
                            <i class="ri-group-line text-white text-3xl sm:text-5xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-white mb-2 text-center">Community Dispute Resolution</h3>
                        <p class="text-sm sm:text-base text-white text-center"></p>
                    </div>
                </div>
                <div class="flex items-center justify-center mt-8 mb-2">
                    <button class="flex flex-col text-center font-bold text-white bg-[#009000] rounded-[25px] p-[10px] items-center uppercase mt-2 justify-center">Register Now</button>
                </div>
                    <p class="text-md sm:text-md font-normal text-center text-black mb-2 sm:mb-0">
                        Are you already have an Account? <span><a href="" class="font-normal">Login</a></span>
                    </p>
            </div>
        </section>

        <!-------------- Weather Forcast----------------->
        <section id="home" class="mt-32 sm:mt-28 md:mt-26 lg:mt-16">
           <div class="w-full">
               <img src="img/weather.png" 
                    alt="Home Background" class="w-full h-full object-cotain">
           </div>
       </section>
    </main>
    
<?php include('./includes/footer'); ?>