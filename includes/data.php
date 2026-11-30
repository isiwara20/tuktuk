<?php
require_once __DIR__ . '/db.php';

// Load dynamic data from JSON database
$stored_banners = get_banners();
$stored_activities = get_activities();
$stored_testimonials = get_testimonials('approved');

$hero_slides = !empty($stored_banners) ? $stored_banners : [
    [
        'id' => 1,
        'image' => 'assets/images/hero-bg.jpg',
        'fallback_image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80',
        'title_script' => 'Explore Kalpitiya',
        'title_sub' => '& Beyond by',
        'title_highlight' => 'Tuk Tuk',
        'tagline' => ['Safari', 'Ocean Adventure', 'Lagoon Tours', 'Island Camping', 'Round Tours'],
        'button_text' => 'Book an Activity',
        'button_link' => '#activities',
        'tuktuk_badge' => 'assets/images/hero-tuktuk.jpg'
    ]
];

$activities = !empty($stored_activities) ? $stored_activities : [];
$testimonials = !empty($stored_testimonials) ? $stored_testimonials : [];

// Main navigation items
$nav_items = [
    ['title' => 'Home', 'url' => '#home', 'active' => true],
    ['title' => 'Activities', 'url' => '#activities', 'active' => false],
    ['title' => 'About Us', 'url' => '#about', 'active' => false],
    ['title' => 'Gallery', 'url' => '#gallery', 'active' => false],
    ['title' => 'Reviews', 'url' => '#testimonials', 'active' => false],
    ['title' => 'Contact', 'url' => '#contact', 'active' => false],
];

// Key trust badges below hero
$trust_badges = [
    [
        'icon' => 'fa-solid fa-shield-halved',
        'color' => 'text-red-500',
        'bg' => 'bg-red-50 text-red-600',
        'title' => 'Local & Trusted',
        'subtitle' => 'Tour Service'
    ],
    [
        'icon' => 'fa-solid fa-binoculars',
        'color' => 'text-red-500',
        'bg' => 'bg-red-50 text-red-600',
        'title' => 'Unique',
        'subtitle' => 'Experiences'
    ],
    [
        'icon' => 'fa-solid fa-leaf',
        'color' => 'text-emerald-500',
        'bg' => 'bg-emerald-50 text-emerald-600',
        'title' => 'Nature &',
        'subtitle' => 'Wildlife Tours'
    ],
    [
        'icon' => 'fa-solid fa-users',
        'color' => 'text-red-500',
        'bg' => 'bg-red-50 text-red-600',
        'title' => 'Friendly',
        'subtitle' => 'Local Guides'
    ]
];

// Why choose us items
$why_choose = [
    [
        'icon' => 'fa-solid fa-star',
        'title' => 'Experienced Local Guides'
    ],
    [
        'icon' => 'fa-solid fa-shield-halved',
        'title' => 'Safe & Reliable Service'
    ],
    [
        'icon' => 'fa-solid fa-tag',
        'title' => 'Affordable Packages'
    ],
    [
        'icon' => 'fa-solid fa-leaf',
        'title' => 'Eco-Friendly & Sustainable'
    ]
];

// Gallery images
$gallery_items = [
    [
        'title' => 'Wilpattu Wildlife Leopard',
        'image' => 'assets/images/gal-leopard-hd.jpg',
        'local_image' => 'assets/images/gal-leopard-hd.jpg',
        'category' => 'Wildlife'
    ],
    [
        'title' => 'Spinner Dolphins Leaping',
        'image' => 'assets/images/gal-dolphins-hd.jpg',
        'local_image' => 'assets/images/gal-dolphins-hd.jpg',
        'category' => 'Ocean'
    ],
    [
        'title' => 'Kalpitiya Lagoon Cruise',
        'image' => 'assets/images/gal-lagoon-hd.jpg',
        'local_image' => 'assets/images/gal-lagoon-hd.jpg',
        'category' => 'Lagoon'
    ],
    [
        'title' => 'Sunset Beach Kayaking',
        'image' => 'assets/images/gal-kayak-hd.jpg',
        'local_image' => 'assets/images/gal-kayak-hd.jpg',
        'category' => 'Watersports'
    ],
    [
        'title' => 'Beachside Campfire Night',
        'image' => 'assets/images/gal-camping-hd.jpg',
        'local_image' => 'assets/images/gal-camping-hd.jpg',
        'category' => 'Camping'
    ],
    [
        'title' => 'Tuk Tuk Coastal Road Ride',
        'image' => 'assets/images/gal-tuktuk-hd.jpg',
        'local_image' => 'assets/images/gal-tuktuk-hd.jpg',
        'category' => 'Tours'
    ]
];
