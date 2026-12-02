<?php

/*
|--------------------------------------------------------------------------
| Home page content schema
|--------------------------------------------------------------------------
| Every editable section of the public home page is described here.
| - 'default' values are exactly the text/images of the original template,
|   so the page looks the same until an admin changes something.
| - The admin edit form is generated from these definitions.
|
| Field types: text, textarea, link, icon, number, image, repeater,
|              heading (display only), note (display only)
|
| Images: 'assets/...' = a file in /public, 'site/home/...' = uploaded from the admin panel.
*/

return [

    'sections' => [

        // =====================================================================
        'hero' => [
            'title'       => 'Hero Section',
            'description' => 'Top slider, headline, buttons, hotline, review card and the numbers bar.',
            'fields'      => [

                ['type' => 'heading', 'label' => 'Background slider'],
                [
                    'name' => 'slides',
                    'label' => 'Slider images',
                    'type' => 'repeater',
                    'item_label' => 'Slide',
                    'min' => 1,
                    'max' => 6,
                    'help' => 'Recommended: wide images, at least 1600 px. JPG, PNG or WEBP, up to 3 MB each.',
                    'fields' => [
                        ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'required' => true],
                    ],
                    'default' => [
                        ['image' => 'assets/site/img/health/showcase-1.webp'],
                        ['image' => 'assets/site/img/health/showcase-7.webp'],
                        ['image' => 'assets/site/img/health/showcase-11.webp'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Headline and buttons'],
                ['name' => 'badge', 'label' => 'Small badge text', 'type' => 'text', 'default' => 'Accredited Medical Network'],
                ['name' => 'headline', 'label' => 'Headline', 'type' => 'text', 'required' => true, 'default' => 'Quality Healthcare, Centered Around Every Patient'],
                ['name' => 'subtext', 'label' => 'Text under the headline', 'type' => 'textarea', 'default' => 'Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia. Donec rutrum congue leo eget malesuada. Vivamus magna justo, lacinia eget consectetur sed.'],
                ['name' => 'primary_button_text', 'label' => 'Main button text', 'type' => 'text', 'default' => 'Schedule a Visit'],
                ['name' => 'primary_button_url', 'label' => 'Main button link', 'type' => 'link', 'default' => 'appointment.html', 'help' => 'A page address such as /appointment or a full https:// link.'],
                ['name' => 'video_button_text', 'label' => 'Video button text', 'type' => 'text', 'default' => 'Watch Our Story'],
                ['name' => 'video_url', 'label' => 'Video link (YouTube)', 'type' => 'link', 'default' => 'https://www.youtube.com/watch?v=Y7f98aduVJ8'],

                ['type' => 'heading', 'label' => 'Quick links under the buttons'],
                [
                    'name' => 'quick_links',
                    'label' => 'Quick links',
                    'type' => 'repeater',
                    'item_label' => 'Link',
                    'min' => 0,
                    'max' => 4,
                    'fields' => [
                        ['name' => 'icon', 'label' => 'Icon (Bootstrap Icons name)', 'type' => 'icon', 'help' => 'e.g. bi-calendar-check'],
                        ['name' => 'text', 'label' => 'Text', 'type' => 'text', 'required' => true],
                        ['name' => 'url', 'label' => 'Link', 'type' => 'link'],
                    ],
                    'default' => [
                        ['icon' => 'bi-calendar-check', 'text' => 'Open Slots Today', 'url' => '#'],
                        ['icon' => 'bi-chat-dots', 'text' => 'Speak With Us', 'url' => '#'],
                        ['icon' => 'bi-file-medical', 'text' => 'Patient Login', 'url' => '#'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Emergency hotline card'],
                ['name' => 'emergency_label', 'label' => 'Label', 'type' => 'text', 'default' => '24/7 Emergency Hotline'],
                ['name' => 'emergency_phone', 'label' => 'Phone number', 'type' => 'text', 'default' => '+1 (555) 482-7390'],

                ['type' => 'heading', 'label' => 'Small statistics card'],
                [
                    'name' => 'stats',
                    'label' => 'Statistics',
                    'type' => 'repeater',
                    'item_label' => 'Statistic',
                    'min' => 1,
                    'max' => 2,
                    'fields' => [
                        ['name' => 'value', 'label' => 'Value', 'type' => 'text', 'required' => true, 'help' => 'e.g. 32K+'],
                        ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
                    ],
                    'default' => [
                        ['value' => '32K+', 'label' => 'Treated Patients'],
                        ['value' => '98%', 'label' => 'Satisfaction Rate'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Patient review card'],
                ['name' => 'review_stars', 'label' => 'Filled stars (1 to 5)', 'type' => 'number', 'min' => 1, 'max' => 5, 'default' => 5],
                ['name' => 'review_score', 'label' => 'Score text', 'type' => 'text', 'default' => '4.9 / 5.0'],
                ['name' => 'review_quote', 'label' => 'Quote', 'type' => 'textarea', 'default' => 'The team went above and beyond. Compassionate, attentive, and genuinely caring throughout every step.'],
                ['name' => 'review_author_name', 'label' => 'Author name', 'type' => 'text', 'default' => 'Marisol Avery'],
                ['name' => 'review_author_role', 'label' => 'Author role', 'type' => 'text', 'default' => 'Verified Patient'],
                ['name' => 'review_author_image', 'label' => 'Author photo', 'type' => 'image', 'default' => 'assets/site/img/person/person-f-3.webp'],

                ['type' => 'heading', 'label' => 'Numbers bar (bottom of the hero)'],
                [
                    'name' => 'metrics',
                    'label' => 'Numbers',
                    'type' => 'repeater',
                    'item_label' => 'Number',
                    'min' => 0,
                    'max' => 4,
                    'fields' => [
                        ['name' => 'icon', 'label' => 'Icon (Bootstrap Icons name)', 'type' => 'icon'],
                        ['name' => 'number', 'label' => 'Number', 'type' => 'text', 'required' => true, 'help' => 'e.g. 42+'],
                        ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
                    ],
                    'default' => [
                        ['icon' => 'bi-award', 'number' => '42+', 'label' => 'Years In Service'],
                        ['icon' => 'bi-people', 'number' => '210+', 'label' => 'Board-Certified Doctors'],
                        ['icon' => 'bi-geo-alt', 'number' => '18', 'label' => 'Locations Nationwide'],
                        ['icon' => 'bi-shield-check', 'number' => 'A+', 'label' => 'Joint Commission'],
                    ],
                ],
            ],
        ],

        // =====================================================================
        'about' => [
            'title'       => 'About Section',
            'description' => 'Heading, counters, photos, care philosophy and capability cards.',
            'fields'      => [

                ['type' => 'heading', 'label' => 'Heading'],
                ['name' => 'eyebrow', 'label' => 'Small badge text', 'type' => 'text', 'default' => 'Trusted Since 1985'],
                ['name' => 'heading', 'label' => 'Heading', 'type' => 'text', 'required' => true, 'default' => 'Redefining Modern Healthcare Standards'],
                ['name' => 'intro', 'label' => 'Intro text', 'type' => 'textarea', 'default' => 'Pellentesque habitant morbi tristique senectus et netus et malesuada fames. Curabitur tempus urna at turpis condimentum lobortis, delivering precision medicine through evidence-based protocols.'],

                ['type' => 'heading', 'label' => 'Counters'],
                [
                    'name' => 'stats',
                    'label' => 'Counters',
                    'type' => 'repeater',
                    'item_label' => 'Counter',
                    'min' => 0,
                    'max' => 4,
                    'fields' => [
                        ['name' => 'value', 'label' => 'Number', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 1000000],
                        ['name' => 'suffix', 'label' => 'After the number', 'type' => 'text', 'max' => 10, 'help' => 'e.g. %, K+, +, /7'],
                        ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
                    ],
                    'default' => [
                        ['value' => 98, 'suffix' => '%', 'label' => 'Patient Satisfaction'],
                        ['value' => 35, 'suffix' => 'K+', 'label' => 'Lives Improved'],
                        ['value' => 40, 'suffix' => '+', 'label' => 'Years of Practice'],
                        ['value' => 24, 'suffix' => '/7', 'label' => 'Critical Care Access'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Photos'],
                ['name' => 'image_main', 'label' => 'Large photo', 'type' => 'image', 'default' => 'assets/site/img/health/facilities-6.webp'],
                ['name' => 'image_main_tag', 'label' => 'Tag on the large photo', 'type' => 'text', 'default' => 'JCI Accredited'],
                ['name' => 'image_small_1', 'label' => 'Small photo 1', 'type' => 'image', 'default' => 'assets/site/img/health/consultation-3.webp'],
                ['name' => 'image_small_2', 'label' => 'Small photo 2', 'type' => 'image', 'default' => 'assets/site/img/health/surgery-2.webp'],

                ['type' => 'heading', 'label' => 'Care philosophy card'],
                ['name' => 'feature_label', 'label' => 'Small label', 'type' => 'text', 'default' => 'Care Philosophy'],
                ['name' => 'feature_title', 'label' => 'Title', 'type' => 'text', 'default' => 'Patient-Centered Approach'],
                ['name' => 'feature_text', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Each treatment protocol is calibrated against individual medical history, lifestyle factors, and recovery goals.'],

                ['type' => 'heading', 'label' => 'Capability cards'],
                [
                    'name' => 'capabilities',
                    'label' => 'Cards',
                    'type' => 'repeater',
                    'item_label' => 'Card',
                    'min' => 0,
                    'max' => 6,
                    'fields' => [
                        ['name' => 'icon', 'label' => 'Icon (Bootstrap Icons name)', 'type' => 'icon'],
                        ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                        ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 300],
                    ],
                    'default' => [
                        ['icon' => 'bi-activity', 'title' => 'Advanced Diagnostics', 'text' => 'Imaging and lab technology delivering rapid, accurate results.'],
                        ['icon' => 'bi-person-badge', 'title' => 'Certified Specialists', 'text' => 'Board-certified physicians across every clinical discipline.'],
                        ['icon' => 'bi-clipboard-pulse', 'title' => 'Integrated Recovery', 'text' => 'Comprehensive rehabilitation pathways for sustained outcomes.'],
                        ['icon' => 'bi-stopwatch', 'title' => 'Round-the-Clock Care', 'text' => 'Emergency response and critical care available continuously.'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Buttons'],
                ['name' => 'button_1_text', 'label' => 'Button 1 text', 'type' => 'text', 'default' => 'Discover Our Services'],
                ['name' => 'button_1_url', 'label' => 'Button 1 link', 'type' => 'link', 'default' => 'about.html'],
                ['name' => 'button_2_text', 'label' => 'Button 2 text', 'type' => 'text', 'default' => 'Book a Consultation'],
                ['name' => 'button_2_url', 'label' => 'Button 2 link', 'type' => 'link', 'default' => 'contact.html'],
            ],
        ],

        // =====================================================================
        'departments' => [
            'title'       => 'Featured Departments',
            'description' => 'Spotlight panel, section heading and banner. The department cards come from the Departments module.',
            'fields'      => [

                ['type' => 'note', 'label' => 'The department cards are built automatically from Departments in the admin panel. Open a department and tick "Show on website" (you can also set its icon). The doctor and service counts on each card are real.'],
                ['name' => 'card_limit', 'label' => 'How many department cards to show', 'type' => 'number', 'min' => 3, 'max' => 12, 'default' => 6],

                ['type' => 'heading', 'label' => 'Spotlight panel'],
                ['name' => 'spotlight_badge', 'label' => 'Badge text', 'type' => 'text', 'default' => 'Active 24/7'],
                ['name' => 'spotlight_label', 'label' => 'Small label', 'type' => 'text', 'default' => 'Critical Care Unit'],
                ['name' => 'spotlight_title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'default' => 'Round-the-Clock Emergency Response'],
                ['name' => 'spotlight_text', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae.'],
                [
                    'name' => 'spotlight_checks',
                    'label' => 'Checklist',
                    'type' => 'repeater',
                    'item_label' => 'Item',
                    'min' => 0,
                    'max' => 5,
                    'fields' => [
                        ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                        ['name' => 'sub', 'label' => 'Small text', 'type' => 'text'],
                    ],
                    'default' => [
                        ['title' => 'Rapid Triage Protocol', 'sub' => 'Average response under 5 minutes'],
                        ['title' => 'Advanced Life Support', 'sub' => 'Board-certified emergency physicians'],
                        ['title' => 'Trauma Care Specialists', 'sub' => 'Level I trauma center accreditation'],
                    ],
                ],
                ['name' => 'spotlight_button_1_text', 'label' => 'Button 1 text', 'type' => 'text', 'default' => 'View Department'],
                ['name' => 'spotlight_button_1_url', 'label' => 'Button 1 link', 'type' => 'link', 'default' => '#'],
                ['name' => 'spotlight_button_2_text', 'label' => 'Button 2 text', 'type' => 'text', 'default' => 'Read Documentation'],
                ['name' => 'spotlight_button_2_url', 'label' => 'Button 2 link', 'type' => 'link', 'default' => '#'],
                ['name' => 'spotlight_image', 'label' => 'Photo', 'type' => 'image', 'default' => 'assets/site/img/health/emergency-3.webp'],
                ['name' => 'spotlight_stat_1_value', 'label' => 'Photo stat 1 value', 'type' => 'text', 'default' => '98.7%'],
                ['name' => 'spotlight_stat_1_caption', 'label' => 'Photo stat 1 caption', 'type' => 'text', 'default' => 'Patient Satisfaction'],
                ['name' => 'spotlight_stat_2_value', 'label' => 'Photo stat 2 value', 'type' => 'text', 'default' => '12 min'],
                ['name' => 'spotlight_stat_2_caption', 'label' => 'Photo stat 2 caption', 'type' => 'text', 'default' => 'Avg. Wait Time'],

                ['type' => 'heading', 'label' => 'Heading above the cards'],
                ['name' => 'heading_label', 'label' => 'Small label', 'type' => 'text', 'default' => 'Medical Specialties'],
                ['name' => 'heading_title', 'label' => 'Title', 'type' => 'text', 'default' => 'Browse by Department'],
                ['name' => 'heading_button_text', 'label' => 'Button text', 'type' => 'text', 'default' => 'All Specialties'],
                ['name' => 'heading_button_url', 'label' => 'Button link', 'type' => 'link', 'default' => '#'],

                ['type' => 'heading', 'label' => 'Banner below the cards'],
                ['name' => 'banner_title', 'label' => 'Title', 'type' => 'text', 'default' => 'Discover the Full Range of Care Units'],
                ['name' => 'banner_text', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti.'],
                ['name' => 'banner_button_1_text', 'label' => 'Button 1 text', 'type' => 'text', 'default' => 'Browse Departments'],
                ['name' => 'banner_button_1_url', 'label' => 'Button 1 link', 'type' => 'link', 'default' => '#'],
                ['name' => 'banner_button_2_text', 'label' => 'Button 2 text', 'type' => 'text', 'default' => 'Schedule Tour'],
                ['name' => 'banner_button_2_url', 'label' => 'Button 2 link', 'type' => 'link', 'default' => '#'],
            ],
        ],

        // =====================================================================
        'services' => [
            'title'       => 'Featured Services',
            'description' => 'The photo cards with service highlights.',
            'fields'      => [
                ['name' => 'link_text', 'label' => 'Text of the link on every card', 'type' => 'text', 'default' => 'Explore Details'],
                [
                    'name' => 'cards',
                    'label' => 'Service cards',
                    'type' => 'repeater',
                    'item_label' => 'Card',
                    'min' => 0,
                    'max' => 12,
                    'fields' => [
                        ['name' => 'image', 'label' => 'Photo', 'type' => 'image'],
                        ['name' => 'icon', 'label' => 'Badge icon (Bootstrap Icons name)', 'type' => 'icon'],
                        ['name' => 'badge', 'label' => 'Badge text', 'type' => 'text', 'max' => 40],
                        ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                        ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 400],
                        ['name' => 'url', 'label' => 'Link', 'type' => 'link'],
                    ],
                    'default' => [
                        ['image' => 'assets/site/img/health/cardiology-2.webp', 'icon' => 'bi-heart-pulse', 'badge' => 'Specialty', 'title' => 'Advanced Cardiac Solutions', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis in faucibus orci luctus.', 'url' => '#'],
                        ['image' => 'assets/site/img/health/neurology-3.webp', 'icon' => 'bi-activity', 'badge' => 'Specialty', 'title' => 'Comprehensive Neurology', 'text' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis nostrud exercitation ullamco laboris.', 'url' => '#'],
                        ['image' => 'assets/site/img/health/orthopedics-1.webp', 'icon' => 'bi-bandaid', 'badge' => 'Specialty', 'title' => 'Orthopedic Procedures', 'text' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'url' => '#'],
                        ['image' => 'assets/site/img/health/pediatrics-4.webp', 'icon' => 'bi-emoji-smile', 'badge' => 'Specialty', 'title' => 'Pediatric Wellness Unit', 'text' => 'Sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus.', 'url' => '#'],
                        ['image' => 'assets/site/img/health/oncology-2.webp', 'icon' => 'bi-shield-plus', 'badge' => 'Specialty', 'title' => 'Oncology Treatment Plans', 'text' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti.', 'url' => '#'],
                        ['image' => 'assets/site/img/health/laboratory-3.webp', 'icon' => 'bi-eyedropper', 'badge' => 'Diagnostic', 'title' => 'Diagnostic Laboratory', 'text' => 'Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates.', 'url' => '#'],
                    ],
                ],
            ],
        ],

        // =====================================================================
        'doctors' => [
            'title'       => 'Find A Doctor',
            'description' => 'Texts of the doctor section. The doctors themselves come from the Doctors module.',
            'fields'      => [
                ['type' => 'note', 'label' => 'Doctors are listed automatically. Open a doctor in Doctor Management and tick "Show on website" (and "Featured" to pin them first). Availability dots use the real weekly schedule and leaves.'],
                ['name' => 'limit', 'label' => 'How many doctors to show on the home page', 'type' => 'number', 'min' => 2, 'max' => 12, 'default' => 6],

                ['name' => 'title', 'label' => 'Section title', 'type' => 'text', 'default' => 'Find A Doctor'],
                ['name' => 'subtitle', 'label' => 'Section subtitle', 'type' => 'text', 'default' => 'Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit'],
                ['name' => 'eyebrow', 'label' => 'Small label', 'type' => 'text', 'default' => 'Provider Directory'],
                ['name' => 'toolbar_heading', 'label' => 'Search box heading', 'type' => 'text', 'default' => 'Find a Practitioner That Matches Your Care Needs'],
                ['name' => 'toolbar_text', 'label' => 'Search box text', 'type' => 'text', 'default' => 'Browse vetted clinicians from our network and book a consultation in minutes.'],
                ['name' => 'book_button_text', 'label' => 'Book button text', 'type' => 'text', 'default' => 'Book Appointment'],
                ['name' => 'book_url', 'label' => 'Book button link', 'type' => 'link', 'default' => 'appointment.html'],
                ['name' => 'footer_link_text', 'label' => 'Bottom link text', 'type' => 'text', 'default' => 'Open Full Directory'],
            ],
        ],

        // =====================================================================
        'cta' => [
            'title'       => 'Call To Action',
            'description' => 'Main panel, numbers strip, specialty cards and the on-call strip.',
            'fields'      => [

                ['type' => 'heading', 'label' => 'Main panel'],
                ['name' => 'panel_badge', 'label' => 'Badge text', 'type' => 'text', 'default' => 'Trusted Healthcare Provider'],
                ['name' => 'panel_title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'default' => 'Modern Medicine, Compassionate Approach'],
                ['name' => 'panel_text', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Experience evidence-based care delivered through a streamlined patient journey. Our specialists combine clinical expertise with thoughtful service to support your wellbeing at every stage.'],
                ['name' => 'panel_button_1_text', 'label' => 'Button 1 text', 'type' => 'text', 'default' => 'Book an Appointment'],
                ['name' => 'panel_button_1_url', 'label' => 'Button 1 link', 'type' => 'link', 'default' => 'appointment.html'],
                ['name' => 'panel_button_2_text', 'label' => 'Button 2 text', 'type' => 'text', 'default' => 'Browse Specialties'],
                ['name' => 'panel_button_2_url', 'label' => 'Button 2 link', 'type' => 'link', 'default' => 'services.html'],
                [
                    'name' => 'trust',
                    'label' => 'Trust points',
                    'type' => 'repeater',
                    'item_label' => 'Point',
                    'min' => 0,
                    'max' => 4,
                    'fields' => [
                        ['name' => 'icon', 'label' => 'Icon (Bootstrap Icons name)', 'type' => 'icon'],
                        ['name' => 'text', 'label' => 'Text', 'type' => 'text', 'required' => true],
                    ],
                    'default' => [
                        ['icon' => 'bi-patch-check', 'text' => 'JCI Accredited'],
                        ['icon' => 'bi-clock-history', 'text' => '24/7 Support'],
                        ['icon' => 'bi-people', 'text' => 'Board-Certified Team'],
                    ],
                ],
                ['name' => 'panel_image', 'label' => 'Photo', 'type' => 'image', 'default' => 'assets/site/img/health/showcase-5.webp'],

                ['type' => 'heading', 'label' => 'Numbers strip'],
                [
                    'name' => 'metrics',
                    'label' => 'Numbers',
                    'type' => 'repeater',
                    'item_label' => 'Number',
                    'min' => 0,
                    'max' => 4,
                    'fields' => [
                        ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
                        ['name' => 'value', 'label' => 'Number', 'type' => 'text', 'required' => true, 'max' => 10],
                        ['name' => 'suffix', 'label' => 'After the number', 'type' => 'text', 'max' => 10, 'help' => 'e.g. +, K+, /7'],
                        ['name' => 'meta', 'label' => 'Small text', 'type' => 'text'],
                    ],
                    'default' => [
                        ['label' => 'Years of Practice', 'value' => '28', 'suffix' => '+', 'meta' => 'Established 1997'],
                        ['label' => 'Patients Served', 'value' => '18', 'suffix' => 'K+', 'meta' => 'Across 12 specialties'],
                        ['label' => 'Clinical Specialists', 'value' => '62', 'suffix' => '+', 'meta' => 'Certified professionals'],
                        ['label' => 'Emergency Coverage', 'value' => '24', 'suffix' => '/7', 'meta' => 'All days, year round'],
                    ],
                ],

                ['type' => 'heading', 'label' => 'Specialty cards'],
                ['name' => 'specialties_eyebrow', 'label' => 'Small label', 'type' => 'text', 'default' => 'Specialties'],
                ['name' => 'specialties_title', 'label' => 'Title', 'type' => 'text', 'default' => 'Care designed around your needs'],
                [
                    'name' => 'specialties',
                    'label' => 'Cards',
                    'type' => 'repeater',
                    'item_label' => 'Card',
                    'min' => 0,
                    'max' => 6,
                    'fields' => [
                        ['name' => 'icon', 'label' => 'Icon (Bootstrap Icons name)', 'type' => 'icon'],
                        ['name' => 'tag', 'label' => 'Tag', 'type' => 'text', 'max' => 30],
                        ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                        ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 400],
                        ['name' => 'url', 'label' => 'Link', 'type' => 'link'],
                    ],
                    'default' => [
                        ['icon' => 'bi-heart-pulse', 'tag' => 'Active', 'title' => 'Cardiac Wellness', 'text' => 'Diagnostic imaging, rhythm monitoring, and rehabilitation programs delivered by experienced cardiology consultants.', 'url' => '#'],
                        ['icon' => 'bi-activity', 'tag' => 'Active', 'title' => 'Neuro Sciences', 'text' => 'Comprehensive evaluation and treatment for conditions affecting the brain, spine, and peripheral nervous system.', 'url' => '#'],
                        ['icon' => 'bi-clipboard2-pulse', 'tag' => 'Active', 'title' => 'Preventive Health', 'text' => 'Annual screenings, lifestyle counselling, and risk assessments tailored to keep you ahead of preventable conditions.', 'url' => '#'],
                    ],
                ],
                ['name' => 'specialties_link_text', 'label' => 'Text of the link on every card', 'type' => 'text', 'default' => 'View department'],

                ['type' => 'heading', 'label' => 'On-call strip'],
                ['name' => 'alert_eyebrow', 'label' => 'Small label', 'type' => 'text', 'default' => 'On-call Support'],
                ['name' => 'alert_title', 'label' => 'Title', 'type' => 'text', 'default' => 'Need clinical guidance right now?'],
                ['name' => 'alert_text', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Speak directly with a triage nurse or schedule a same-day virtual consultation with one of our specialists.'],
                ['name' => 'alert_phone', 'label' => 'Phone number', 'type' => 'text', 'default' => '+1 (555) 789-0123'],
                ['name' => 'alert_button_text', 'label' => 'Button text', 'type' => 'text', 'default' => 'Plan a Visit'],
                ['name' => 'alert_button_url', 'label' => 'Button link', 'type' => 'link', 'default' => 'contact.html'],
            ],
        ],
    ],
];
