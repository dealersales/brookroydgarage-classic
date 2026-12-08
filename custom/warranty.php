<?php $bgimage = '/custom/classic-forecourt-3.jpg'; ?>
<section class="relative bg-cover bg-center text-white py-20 md:py-32" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?=$bgimage;?>')">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-6">Used Car Warranty</h1>
        <p class="text-xl text-gray-300 leading-relaxed max-w-3xl">
            Every car comes with our own minimum 3 month / 3,000 mile warranty.
        </p>
    </div>
</section>

<section class="py-16 md:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                Every vehicle we sell is fully serviced and valeted in our own workshop before it reaches the forecourt. As standard, each car comes with a minimum <strong>3 month / 3,000 mile warranty</strong> (whichever comes first), a fresh 12 month MOT, a verified service history and a full HPI check.
            </p>
            <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                If anything needs attention, call us on <?= $config['contact']['phone']; ?> and we will look after it.
            </p>

            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 text-center">
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">3 Month / 3,000 Mile</h3>
                    <p class="text-gray-600">Our own warranty, included with every car.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 text-center">
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">12 Month MOT</h3>
                    <p class="text-gray-600">A fresh MOT before you drive away.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 text-center">
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">Full HPI Check</h3>
                    <p class="text-gray-600">Checked for finance, theft and write-off.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Questions about cover?</h3>
                <p class="text-lg text-gray-700 mb-4">Call or email us and we will explain exactly what is included with the car you are interested in.</p>
                <ul class="space-y-2 text-lg text-gray-700">
                    <li><strong>Phone:</strong> <?= $config['contact']['phone']; ?></li>
                    <li><strong>Email:</strong> <?= $config['contact']['email']; ?></li>
                </ul>
                <p class="text-gray-600 mt-4"><strong>VIEWING IS BY APPOINTMENT ONLY</strong></p>
            </div>
        </div>
    </div>
</section>
