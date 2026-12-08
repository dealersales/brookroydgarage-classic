<?php $bgimage = '/custom/classic-showroom.jpg'; ?>
<section class="relative bg-cover bg-center text-white py-20 md:py-32" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?=$bgimage;?>')">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-6">About Us</h1>
        <p class="text-xl text-gray-300 leading-relaxed max-w-3xl">
            Brookroyd Garage — Quality Used Cars &amp; Expert Servicing in Harrogate
        </p>
    </div>
</section>

<section class="py-16 md:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                Have a question about a vehicle? Want to book a viewing or test drive? Need advice on finance or part-exchange? The team at Brookroyd Garage is ready to assist.
            </p>
            
            <hr class="border-gray-300 my-8">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                About Brookroyd Garage
            </h2>
            
            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Brookroyd Garage is North Yorkshire's only independent Skoda specialist, based in Killinghall near Harrogate. We have been specialising in Skoda cars for over 20 years and usually stock around 20 carefully selected and prepared used Skodas, along with a small selection of other marques.
            </p>
            
            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                We pride ourselves on our selection of quality used vehicles, hand-picked and sourced from all over the UK and fully prepared for sale in-house by our fully trained staff. We welcome all makes in part exchange and offer competitive finance terms.
            </p>
            
            <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                All our cars are fully guaranteed, serviced with MOT and have a verified history. But don't just take our word for it — please look at our reviews before you decide to use us.
            </p>
            
            <hr class="border-gray-300 my-8">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Services, Repairs &amp; MOT
            </h2>

            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Our service department not only caters for VW group servicing, we also service, repair and MOT all makes of car. We have a fully heated and tiled three-bay workshop with tyre fitting bay, MOT testing lane and air conditioning machines — a clean, clutter-free environment in which to leave your car in safe hands.
            </p>

            <ul class="text-lg text-gray-700 mb-8 leading-relaxed list-disc list-inside space-y-2">
                <li>North Yorkshire's only independent Skoda specialist</li>
                <li>Expert Skoda &amp; Land Rover servicing and repairs</li>
                <li>Fully VOSA approved MOT test centre</li>
                <li>Air conditioning and diagnostic repairs on site</li>
                <li>Call ahead to arrange a convenient time</li>
                <li>Genuine parts and manufacturer-approved repairs</li>
                <li>Competitive finance, part exchange welcome</li>
                <li>Rated 4.8 out of 5 on Google and 4.7 on Facebook</li>
            </ul>
            
            <hr class="border-gray-300 my-8">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Contact Details
            </h2>
            
            <div class="bg-gray-50 rounded-2xl p-8 mb-8">
                <p class="text-lg text-gray-700 mb-2"><strong>Brookroyd Garage</strong></p>
                <p class="text-lg text-gray-700 mb-1"><strong><?= $config['contact']['address']['line1']; ?></strong></p>
                <p class="text-lg text-gray-700 mb-1"><?= $config['contact']['address']['line2']; ?></p>
                <p class="text-lg text-gray-700 mb-1"><?= $config['contact']['address']['city']; ?></p>
                <p class="text-lg text-gray-700 mb-4"><strong><?= $config['contact']['address']['postcode']; ?></strong></p>
                
                <p class="text-lg text-gray-700 mb-2"><strong>Telephone:</strong> <?= $config['contact']['phone']; ?></p>
                <p class="text-lg text-gray-700 mb-2"><strong>Mobile:</strong> <?= $config['contact']['mobile']; ?></p>
                <p class="text-lg text-gray-700 mb-2"><strong>Email:</strong> <?= $config['contact']['email']; ?></p>
                <p class="text-lg text-gray-700"><strong>VIEWING IS BY APPOINTMENT ONLY</strong></p>
            </div>
            
            <hr class="border-gray-300 my-8">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Opening Hours
            </h2>
            
            <div class="bg-gray-50 rounded-2xl p-8 mb-8">
                <p class="text-lg font-semibold text-gray-800 mb-4">Opening Hours</p>
                <div class="space-y-3 text-lg text-gray-700">
                    <div class="flex justify-between">
                        <span>Monday</span>
                        <span class="font-medium">8:30am - 6:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Tuesday</span>
                        <span class="font-medium">8:30am - 6:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Wednesday</span>
                        <span class="font-medium">8:30am - 6:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Thursday</span>
                        <span class="font-medium">8:30am - 6:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Friday</span>
                        <span class="font-medium">8:30am - 6:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Saturday</span>
                        <span class="font-medium">9:00am - 4:00pm</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Sunday</span>
                        <span class="font-medium">By Appointment</span>
                    </div>
                </div>
            </div>
            
            <hr class="border-gray-300 my-8">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Send Us a Message
            </h2>
            
            <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                Use our online enquiry form to contact us anytime — we'll get back to you as soon as possible.
            </p>
            
            <div class="text-center">
                <button
                    onclick="window.location.href='tel:01423561782'"
                    class="inline-flex items-center justify-center rounded-lg bg-black px-8 py-4 text-base font-semibold text-white hover:bg-gray-800 transition-colors"
                >
                    Contact Us
                </button>
            </div>
        </div>
    </div>
</section>

<section class="py-16 md:py-24 bg-gray-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-6">Find Us</h2>
        <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
            Visit us at <?= $config['contact']['address']['line1']; ?>, <?= $config['contact']['address']['line2']; ?>, <?= $config['contact']['address']['city']; ?> <?= $config['contact']['address']['postcode']; ?>
        </p>
        <div class="rounded-xl overflow-hidden border border-gray-700 max-w-4xl mx-auto">
            <iframe
                src="https://www.google.com/maps?q=Brookroyd+Garage+17A+Otley+Road+Killinghall+Harrogate+HG3+2DN&output=embed"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
            ></iframe>
        </div>
        <p class="text-center text-gray-400 mt-4">
            <a href="https://maps.google.com/?q=Brookroyd+Garage+17A+Otley+Road+Killinghall+Harrogate+HG3+2DN" target="_blank" rel="noopener noreferrer" class="text-blue-400 hover:text-blue-300 underline">
                Open in Google Maps
            </a>
        </p>
    </div>
</section>