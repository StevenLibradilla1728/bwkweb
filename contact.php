<?php include('./includes/header'); ?>

    <main class="px-0 sm:px-0">
        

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
        
        <!------------------- Contact Section ----------------------->
        <section id="contact" class="py-8 sm:py-12 lg:py-16 bg-[#E5F7E5]">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-center text-[#009000] mb-8 sm:mb-12">
                    Contact Us
                </h2>
                <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 max-w-4xl mx-auto">
                    <div class="flex-1">
                        <h3 class="text-xl sm:text-2xl font-bold text-[#009000] mb-4">Get in Touch</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <i class="ri-map-pin-line text-[#009000] text-xl mr-3"></i>
                                <span class="text-sm sm:text-base text-gray-700">West Kamias, Quezon City</span>
                            </div>
                            <div class="flex items-center">
                                <i class="ri-phone-line text-[#009000] text-xl mr-3"></i>
                                <span class="text-sm sm:text-base text-gray-700">+63 123 456 7890</span>
                            </div>
                            <div class="flex items-center">
                                <i class="ri-mail-line text-[#009000] text-xl mr-3"></i>
                                <span class="text-sm sm:text-base text-gray-700">info@westkamias.gov.ph</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl sm:text-2xl font-bold text-[#009000] mb-4">Office Hours</h3>
                        <div class="space-y-2">
                            <p class="text-sm sm:text-base text-gray-700"><strong>Monday - Friday:</strong> 8:00 AM - 5:00 PM</p>
                            <p class="text-sm sm:text-base text-gray-700"><strong>Saturday:</strong> 8:00 AM - 12:00 PM</p>
                            <p class="text-sm sm:text-base text-gray-700"><strong>Sunday:</strong> Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php include('./includes/footer'); ?>