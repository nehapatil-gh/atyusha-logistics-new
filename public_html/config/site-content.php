<?php

/*
|--------------------------------------------------------------------------
| Editable Website Content
|--------------------------------------------------------------------------
|
| Every piece of frontend text that the admin panel can change, grouped into
| the admin panel's sections. Views read a field with @content('section.field').
| The default is shown until an admin saves different text, and again whenever
| a saved value is cleared, so the website never shows an empty space.
|
| Field types: text (default), textarea, email, url and image.
| Services, clients, phone numbers, emails and offices are database records
| managed in their own admin pages.
|
*/

return [

    'general' => [
        'title' => 'Site & branding',
        'description' => 'Company name and logo.',
        'fields' => [
            'site_name' => ['label' => 'Company name', 'default' => 'ATYUSHA LOGISTICS LLP'],
            'logo_image' => ['label' => 'Logo mark', 'type' => 'image', 'default' => 'images/icons/atyusha-mark.png'],
            'logo_name' => ['label' => 'Logo name', 'default' => 'ATYUSHA'],
            'logo_tagline' => ['label' => 'Logo tagline', 'default' => 'Logistics LLP'],
        ],
    ],

    'seo' => [
        'title' => 'SEO & sharing',
        'description' => 'How the homepage appears in search results and when its link is shared. The other page addresses (/about, /services, /fleet, /clients, /contact) open the matching homepage section.',
        'fields' => [
            'meta_title' => ['label' => 'Browser tab and search result title', 'default' => 'Logistics & Transport Company in Pune | Atyusha Logistics'],
            'meta_description' => ['label' => 'Search result description', 'type' => 'textarea', 'default' => 'Pune logistics and transport company since 2015. FTL, PTL, industrial and commercial road freight services across Maharashtra and India. Request a quote.'],
            'meta_keywords' => ['label' => 'Search keywords, separated by commas', 'type' => 'textarea', 'default' => 'logistics company in Pune, transport company in Pune, FTL transport, PTL transport, road freight Maharashtra, Ranjangaon logistics'],
            'og_title' => ['label' => 'Title when the link is shared', 'default' => 'Atyusha Logistics | Road Freight & Transport from Pune'],
            'og_description' => ['label' => 'Description when the link is shared', 'type' => 'textarea', 'default' => 'FTL, PTL, primary and secondary transportation, last-mile delivery and reverse logistics from Ranjangaon Ganpati, Pune, since 2015.'],
            'og_image' => ['label' => 'Image when the link is shared (1200 × 630 works best)', 'type' => 'image', 'default' => 'images/atyusha-branded/hero-truck-poster.webp'],
        ],
    ],

    'navigation' => [
        'title' => 'Header & menu',
        'description' => 'Menu labels used in the header and footer, and the header button.',
        'fields' => [
            'home' => ['label' => 'Home link', 'default' => 'Home'],
            'about' => ['label' => 'About link', 'default' => 'About Us'],
            'services' => ['label' => 'Services link', 'default' => 'Services'],
            'fleet' => ['label' => 'Fleet link', 'default' => 'Fleet & Infrastructure'],
            'operations' => ['label' => 'Operations link', 'default' => 'Operations'],
            'clients' => ['label' => 'Clients link', 'default' => 'Our Clients'],
            'contact' => ['label' => 'Contact link', 'default' => 'Contact'],
            'cta' => ['label' => 'Header button', 'default' => 'Get a Quote'],
        ],
    ],

    'hero' => [
        'title' => 'Homepage hero',
        'description' => 'The introduction below the homepage video.',
        'fields' => [
            'video_prompt' => ['label' => 'Scroll prompt shown when the video ends', 'default' => 'Discover Atyusha'],
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Logistics company in Pune'],
            'title' => ['label' => 'Main heading', 'default' => 'Industrial road freight from Pune,'],
            'title_accent' => ['label' => 'Main heading (orange part)', 'default' => 'delivered with precision.'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune, moving full truck load (FTL) and part truck load (PTL) freight for manufacturing, FMCG, industrial and corporate businesses across Maharashtra and India.'],
            'primary_button' => ['label' => 'Primary button', 'default' => 'Request a Freight Quote'],
            'secondary_button' => ['label' => 'Secondary button', 'default' => 'Explore Transport Services'],
            'location' => ['label' => 'Location', 'default' => 'Ranjangaon Ganpati, Pune, Maharashtra'],
            'established_title' => ['label' => 'Badge heading', 'default' => 'Established 2015'],
            'established_text' => ['label' => 'Badge text', 'default' => 'Road freight coordination'],
        ],
    ],

    'scale' => [
        'title' => 'Operating scale',
        'description' => 'The three figures below the homepage introduction. Numbers in a figure count up on screen.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Verified operating scale'],
            'title' => ['label' => 'Heading', 'default' => 'Road freight capacity proven since 2015'],
            'stat_1_value' => ['label' => 'Figure 1', 'default' => '4000+'],
            'stat_1_label' => ['label' => 'Figure 1 label', 'default' => 'Vehicle placements completed'],
            'stat_2_value' => ['label' => 'Figure 2', 'default' => '30+'],
            'stat_2_label' => ['label' => 'Figure 2 label', 'default' => 'Business customers served'],
            'stat_3_value' => ['label' => 'Figure 3', 'default' => '₹3 Cr'],
            'stat_3_label' => ['label' => 'Figure 3 label', 'default' => 'Company turnover'],
        ],
    ],

    'about' => [
        'title' => 'About us',
        'description' => 'The About section and the company growth timeline.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'About Atyusha Logistics'],
            'title' => ['label' => 'Heading', 'default' => 'Built on dependable'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'freight coordination'],
            'lead' => ['label' => 'Opening paragraph', 'type' => 'textarea', 'default' => 'Since 2015, ATYUSHA LOGISTICS LLP has supported industrial and commercial businesses with reliable road freight coordination. From vehicle placement and dispatch planning to delivery coordination, we help businesses move cargo with confidence.'],
            'body' => ['label' => 'Second paragraph', 'type' => 'textarea', 'default' => 'Today we coordinate FTL and PTL movements, primary and secondary transportation, last-mile delivery and reverse logistics, with a fleet from the Tata Ace to container trucks.'],
            'fact_1_value' => ['label' => 'Figure 1', 'default' => '4000+'],
            'fact_1_label' => ['label' => 'Figure 1 label', 'default' => 'Vehicle placements since 2015'],
            'fact_2_value' => ['label' => 'Figure 2', 'default' => '30+'],
            'fact_2_label' => ['label' => 'Figure 2 label', 'default' => 'Business customers served'],
            'fact_3_value' => ['label' => 'Figure 3', 'default' => '5'],
            'fact_3_label' => ['label' => 'Figure 3 label', 'default' => 'Vehicle categories, Tata Ace to container trucks'],
            'link' => ['label' => 'Link to services', 'default' => 'Explore our transport services'],
            'growth_eyebrow' => ['label' => 'Timeline small heading', 'default' => 'Company growth'],
            'growth_title' => ['label' => 'Timeline heading', 'default' => 'Growth since 2015'],
            'milestone_1_label' => ['label' => 'Milestone 1 label', 'default' => '2015'],
            'milestone_1_text' => ['label' => 'Milestone 1 text', 'type' => 'textarea', 'default' => 'ATYUSHA LOGISTICS LLP founded to coordinate road freight for industrial cargo.'],
            'milestone_2_label' => ['label' => 'Milestone 2 label', 'default' => 'Expansion'],
            'milestone_2_text' => ['label' => 'Milestone 2 text', 'type' => 'textarea', 'default' => 'Expanded vehicle placements and customer base across primary and secondary transport routes.'],
            'milestone_3_label' => ['label' => 'Milestone 3 label', 'default' => 'Today'],
            'milestone_3_text' => ['label' => 'Milestone 3 text', 'type' => 'textarea', 'default' => '4000+ vehicle placements and 30+ customers supported by 24/7 operational support and MIS reporting.'],
        ],
    ],

    'services' => [
        'title' => 'Services',
        'description' => 'The heading of the services slider. Add, edit, hide and reorder the services themselves under Services.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Freight transportation services'],
            'title' => ['label' => 'Heading', 'default' => 'Road transport services for'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'every load size'],
            'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'default' => 'From full truck load and part truck load transport to primary, secondary and last-mile movement, we plan industrial and commercial goods transportation around your supply chain.'],
            'vehicles_label' => ['label' => 'Vehicles label on every service', 'default' => 'Typical vehicles'],
        ],
    ],

    'fleet' => [
        'title' => 'Fleet & infrastructure',
        'description' => 'The fleet section, vehicle list and photo captions.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Fleet & infrastructure'],
            'title' => ['label' => 'Heading', 'default' => 'Vehicles matched'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'to the cargo'],
            'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'default' => 'From the Tata Ace for local drops to 22 FT vehicles and container trucks for long-haul loads, we place trucks sized to your consignment, route and timeline.'],
            'count_text' => ['label' => 'Text after the number of vehicle categories', 'default' => 'vehicle categories, Tata Ace to container trucks'],
            'vehicle_1_name' => ['label' => 'Vehicle 1 name', 'default' => 'Tata Ace'],
            'vehicle_1_detail' => ['label' => 'Vehicle 1 description', 'default' => 'Mini truck for local runs, small consignments and last-mile drops.'],
            'vehicle_2_name' => ['label' => 'Vehicle 2 name', 'default' => 'Tata 407'],
            'vehicle_2_detail' => ['label' => 'Vehicle 2 description', 'default' => 'Light truck for city distribution and regional part loads.'],
            'vehicle_3_name' => ['label' => 'Vehicle 3 name', 'default' => 'Tata 709 / 909'],
            'vehicle_3_detail' => ['label' => 'Vehicle 3 description', 'default' => 'Medium-duty truck for regional industrial and commercial freight.'],
            'vehicle_4_name' => ['label' => 'Vehicle 4 name', 'default' => '22 FT Vehicles'],
            'vehicle_4_detail' => ['label' => 'Vehicle 4 description', 'default' => 'Long-body trucks for full truck load and bulk industrial cargo.'],
            'vehicle_5_name' => ['label' => 'Vehicle 5 name', 'default' => 'Container Trucks'],
            'vehicle_5_detail' => ['label' => 'Vehicle 5 description', 'default' => 'Container truck transportation for high-volume, long-distance freight.'],
            'capacity_title' => ['label' => 'Capacity note heading', 'default' => 'Full load or shared capacity.'],
            'capacity_text' => ['label' => 'Capacity note', 'type' => 'textarea', 'default' => 'We support Full Truck Load (FTL) and Part Truck Load (PTL) requirements. Available capacity depends on route, timing, load requirements and current operations.'],
            'capacity_cta' => ['label' => 'Capacity link', 'default' => 'Request capacity'],
            'photo_1_caption' => ['label' => 'Photo 1 caption', 'default' => 'Container truck'],
            'photo_2_caption' => ['label' => 'Photo 2 caption', 'default' => 'Closed-body truck'],
            'photo_3_caption' => ['label' => 'Photo 3 caption', 'default' => 'Tata Ace EV'],
            'photo_4_caption' => ['label' => 'Photo 4 caption', 'default' => 'Open-body truck'],
        ],
    ],

    'operations' => [
        'title' => 'Operations',
        'description' => 'Why Atyusha, the three principles and the operations workflow.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Why Atyusha'],
            'title' => ['label' => 'Heading', 'default' => 'A steady hand for'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'every movement.'],
            'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'default' => 'Since 2015 we have coordinated road freight from Pune by planning vehicle placement, dispatch and delivery together, so every shipment has one accountable team behind it.'],
            'link' => ['label' => 'Link to About', 'default' => 'About Atyusha Logistics'],
            'media_badge' => ['label' => 'Photo badge', 'default' => '24/7 operational support'],
            'principle_1_title' => ['label' => 'Principle 1 heading', 'default' => 'Dispatch coordination'],
            'principle_1_text' => ['label' => 'Principle 1 text', 'type' => 'textarea', 'default' => 'Account coordination covers each load, from vehicle placement and loading time to route planning and delivery updates.'],
            'principle_2_title' => ['label' => 'Principle 2 heading', 'default' => 'Road safety and vehicle readiness'],
            'principle_2_text' => ['label' => 'Principle 2 text', 'type' => 'textarea', 'default' => 'Driver placement and vehicle condition are checked before loading, following defined road safety standards.'],
            'principle_3_title' => ['label' => 'Principle 3 heading', 'default' => 'Documentation and compliance'],
            'principle_3_text' => ['label' => 'Principle 3 text', 'type' => 'textarea', 'default' => 'E-way bill support, consignment paperwork and proof of delivery (POD and E-POD) managed in line with logistics regulations.'],
            'workflow_eyebrow' => ['label' => 'Workflow small heading', 'default' => 'Operations workflow'],
            'workflow_title' => ['label' => 'Workflow heading', 'default' => 'One accountable team, from enquiry to proof of delivery.'],
            'workflow_intro' => ['label' => 'Workflow introduction', 'type' => 'textarea', 'default' => 'Every service follows the same coordinated flow, so you always know who is handling your load.'],
            'step_1_title' => ['label' => 'Step 1 heading', 'default' => 'Share the requirement'],
            'step_1_text' => ['label' => 'Step 1 text', 'type' => 'textarea', 'default' => 'Origin, destination, cargo type, weight and timeline, by phone, email or the quotation form.'],
            'step_2_title' => ['label' => 'Step 2 heading', 'default' => 'Vehicle matched and placed'],
            'step_2_text' => ['label' => 'Step 2 text', 'type' => 'textarea', 'default' => 'From the Tata Ace to container trucks, we confirm a vehicle sized to your load and place it for loading.'],
            'step_3_title' => ['label' => 'Step 3 heading', 'default' => 'Loading and documentation'],
            'step_3_text' => ['label' => 'Step 3 text', 'type' => 'textarea', 'default' => 'Vehicle readiness checked before loading, with e-way bill support and consignment paperwork prepared for dispatch.'],
            'step_4_title' => ['label' => 'Step 4 heading', 'default' => 'In-transit coordination'],
            'step_4_text' => ['label' => 'Step 4 text', 'type' => 'textarea', 'default' => 'Route and delivery updates from one accountable operations team, backed by 24/7 operational support.'],
            'step_5_title' => ['label' => 'Step 5 heading', 'default' => 'Delivery and POD'],
            'step_5_text' => ['label' => 'Step 5 text', 'type' => 'textarea', 'default' => 'Delivery confirmed with POD and E-POD, and MIS reporting so your team has a clear record of every movement.'],
        ],
    ],

    'clients' => [
        'title' => 'Clients & sectors',
        'description' => 'The clients section above the logo carousel and the sector panel.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Our trusted partners'],
            'title' => ['label' => 'Heading', 'default' => 'Trusted across'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'industries.'],
            'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'default' => 'Manufacturing, FMCG, industrial and corporate businesses rely on us for industrial transportation and commercial goods movement.'],
            'link' => ['label' => 'Link to contact', 'default' => 'Work with us'],
            'sector_eyebrow' => ['label' => 'Sector panel small heading', 'default' => 'Sector trust'],
            'sector_title' => ['label' => 'Sector panel heading', 'type' => 'textarea', 'default' => 'Serving manufacturing, FMCG, industrial and corporate operations across India with'],
            'sector_emphasis' => ['label' => 'Sector panel heading (highlighted part)', 'default' => 'dependable freight coordination.'],
            'sector_1' => ['label' => 'Sector 1', 'default' => 'Manufacturing'],
            'sector_2' => ['label' => 'Sector 2', 'default' => 'FMCG'],
            'sector_3' => ['label' => 'Sector 3', 'default' => 'Industrial'],
            'sector_4' => ['label' => 'Sector 4', 'default' => 'Corporate'],
        ],
    ],

    'contact' => [
        'title' => 'Contact details',
        'description' => 'Contact section headings and social media links. Add or edit phone numbers, emails and offices under Phones & emails and Offices.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'Contact'],
            'title' => ['label' => 'Heading', 'default' => 'Let’s get your cargo'],
            'title_accent' => ['label' => 'Heading (orange part)', 'default' => 'moving.'],
            'intro' => ['label' => 'Introduction', 'default' => 'Share your requirements and our team will get back to you.'],
            'info_eyebrow' => ['label' => 'Contact card small heading', 'default' => 'GET IN TOUCH'],
            'info_title' => ['label' => 'Contact card heading', 'default' => 'Talk logistics with our team.'],
            'phone_heading' => ['label' => 'Heading above a phone number without a label', 'default' => 'Phone'],
            'email_heading' => ['label' => 'Heading above an email address without a label', 'default' => 'Email'],
            'instagram_url' => ['label' => 'Instagram profile address', 'type' => 'url', 'default' => 'https://www.instagram.com/vakratundtransport2791/'],
            'facebook_url' => ['label' => 'Facebook page address (replace the placeholder with your page)', 'type' => 'url', 'default' => 'https://www.facebook.com/'],
            'whatsapp_label' => ['label' => 'Floating WhatsApp button', 'default' => 'Chat on WhatsApp'],
        ],
    ],

    'quote' => [
        'title' => 'Quotation form',
        'description' => 'Labels and messages of the quotation request form.',
        'fields' => [
            'eyebrow' => ['label' => 'Small heading', 'default' => 'REQUEST A QUOTATION'],
            'title' => ['label' => 'Heading', 'default' => 'Request a quotation'],
            'intro' => ['label' => 'Introduction', 'default' => 'Complete the details below to help us understand your requirements.'],
            'name_label' => ['label' => 'Name field', 'default' => 'Your name'],
            'phone_label' => ['label' => 'Phone field', 'default' => 'Phone'],
            'email_label' => ['label' => 'Email field', 'default' => 'Email'],
            'company_label' => ['label' => 'Company field', 'default' => 'Company'],
            'service_label' => ['label' => 'Service field', 'default' => 'Service required'],
            'service_placeholder' => ['label' => 'Service field placeholder', 'default' => 'Select a service'],
            'details_label' => ['label' => 'Details field', 'default' => 'Requirement details'],
            'details_placeholder' => ['label' => 'Details field placeholder', 'default' => 'Origin, destination, cargo, timeline, etc.'],
            'disclaimer' => ['label' => 'Note below the form', 'default' => 'Please do not submit sensitive or confidential information in this form.'],
            'submit' => ['label' => 'Submit button', 'default' => 'Submit Request'],
            'submitting' => ['label' => 'Submit button while sending', 'default' => 'Sending request...'],
            'errors_intro' => ['label' => 'Heading above form errors', 'default' => 'Please review the highlighted fields:'],
            'success_message' => ['label' => 'Message after a successful request', 'type' => 'textarea', 'default' => 'Thank you for contacting Atyusha Logistics. Your enquiry has been submitted successfully. Our team will get back to you soon.'],
        ],
    ],

    'footer' => [
        'title' => 'Footer',
        'description' => 'Footer headings, copyright and credit. Menu labels and contact details come from their own sections.',
        'fields' => [
            'menu_heading' => ['label' => 'Menu heading', 'default' => 'Menu'],
            'contacts_heading' => ['label' => 'Contacts heading', 'default' => 'Contacts'],
            'copyright_year' => ['label' => 'Copyright year', 'default' => '2026'],
            'copyright_text' => ['label' => 'Text after the company name', 'default' => 'All rights reserved.'],
            'credit_text' => ['label' => 'Credit text', 'default' => 'Designed and Developed by'],
            'credit_name' => ['label' => 'Credit name', 'default' => 'Ventar Solutions'],
        ],
    ],

];
