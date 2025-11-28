@extends('layouts.public')

@section('title', 'Contact Us - IcalCafe')

@section('content')
    <div class="bg-brand-dark text-brand-light py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-serif font-bold">Contact Us</h1>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-serif font-bold text-brand-dark mb-6">Get in Touch</h2>
                <p class="text-gray-700 mb-8">
                    Have questions or want to make a reservation? We'd love to hear from you.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="text-brand-dark text-2xl mr-4"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h3 class="font-bold text-lg">Location</h3>
                            <p class="text-gray-600">123 Coffee Street, Flavor Town, Jakarta</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-brand-dark text-2xl mr-4"><i class="fas fa-phone"></i></div>
                        <div>
                            <h3 class="font-bold text-lg">Phone</h3>
                            <p class="text-gray-600">+62 812 3456 7890</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-brand-dark text-2xl mr-4"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h3 class="font-bold text-lg">Email</h3>
                            <p class="text-gray-600">hello@icalcafe.com</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <h3 class="font-bold text-lg mb-4">Follow Us</h3>
                    <div class="flex space-x-4 text-2xl text-brand-dark">
                        <a href="#" class="hover:text-opacity-80"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="hover:text-opacity-80"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="hover:text-opacity-80"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Message sent (Demo)!');">
                    <div class="mb-6">
                        <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
                        <input type="text" id="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark" placeholder="Your Name" required>
                    </div>
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                        <input type="email" id="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark" placeholder="Your Email" required>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-bold mb-2">Message</label>
                        <textarea id="message" rows="5" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark" placeholder="How can we help?" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-brand-dark text-brand-light font-bold py-3 rounded-lg hover:bg-opacity-90 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
