<?php $bgimage = '/custom/classic-forecourt-1.jpg'; ?>
<section class="relative bg-cover bg-center text-white py-20 md:py-32" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?=$bgimage;?>')">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-6">
                Sell Your Car in Harrogate
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed">
                We buy cars and vans directly from the public. Call us for a fair, no-obligation valuation.
            </p>
        </div>
    </div>
</section>

<section class="py-16 md:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                Looking to sell your car in Harrogate or North Yorkshire? Brookroyd Garage buys cars and vans directly from the public, so you can skip the hassle of private sales and get a fair, no-obligation valuation from a trusted local dealer.
            </p>

            <hr class="border-gray-300 my-8">

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Sell My Car for Cash — No Middleman, No Hassle
            </h2>

            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Cut out the middleman and sell your car directly to Brookroyd Garage. With years of industry expertise, we work hard to offer the best possible car valuation in Harrogate and the surrounding North Yorkshire area. We accept almost all makes and models, regardless of age, condition or mileage.
            </p>

            <hr class="border-gray-300 my-8">

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Part Exchange Your Car
            </h2>

            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Trading in? We make part exchange simple. Whether you're upgrading to one of our quality used Skodas or another vehicle from our stock, we'll value your current car and put it straight towards your next purchase — saving you time and effort.
            </p>

            <hr class="border-gray-300 my-8">

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                How to Get a Valuation
            </h2>

            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Call us on <strong><?= $config['contact']['phone']; ?></strong> or email <strong><?= $config['contact']['email']; ?></strong> with:
            </p>

            <ul class="list-disc list-inside space-y-2 mb-6 text-lg text-gray-700">
                <li>Your registration number</li>
                <li>Current mileage</li>
                <li>Service history and any known faults</li>
                <li>A few photos of the car, if you have them</li>
            </ul>

            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                We will review the details and come back to you with a fair offer. If you are part-exchanging, we can also talk through the car you are interested in at the same time.
            </p>

            <hr class="border-gray-300 my-8">

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Why Sell Your Car to Brookroyd Garage?
            </h2>

            <ul class="list-disc list-inside space-y-2 mb-6 text-lg text-gray-700">
                <li>Fast, fair, no-obligation car valuations</li>
                <li>We buy almost any make, model, age or mileage</li>
                <li>Skip the risk and hassle of selling privately</li>
                <li>Skoda specialists with over 20 years' experience buying and selling used cars</li>
                <li>Trusted, friendly team based in Killinghall, near Harrogate</li>
            </ul>

            <hr class="border-gray-300 my-8">

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                Sell Your Car Today
            </h2>

            <p class="text-lg text-gray-700 mb-2">
                Call us today on <strong><?= $config['contact']['phone']; ?></strong>
            </p>
            <p class="text-lg text-gray-700 leading-relaxed">
                Or email <strong><?= $config['contact']['email']; ?></strong> — we'll get back to you as soon as possible.
            </p>
        </div>
    </div>
</section>

<section class="py-16 md:py-24 bg-gray-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-6">Ready to Sell Your Car?</h2>
        <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
            Call or email us for a fast, fair valuation and a stress-free way to sell or part-exchange your vehicle.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:<?= str_replace(' ', '', $config['contact']['phone']); ?>" class="inline-flex items-center justify-center rounded-lg border-2 border-white px-8 py-4 text-base font-semibold text-white hover:bg-white hover:text-gray-900 transition-all">
                Call <?= $config['contact']['phone']; ?>
            </a>
            <a href="/contact.php" class="inline-flex items-center justify-center rounded-lg border-2 border-white px-8 py-4 text-base font-semibold text-white hover:bg-white hover:text-gray-900 transition-all">
                Contact Us
            </a>
        </div>
    </div>
</section>
