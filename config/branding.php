<?php

return [
    'name' => env('APP_NAME', 'Dynamic Real Estate Media'),
    'crm_name' => env('CRM_NAME', env('APP_NAME', 'Dynamic Real Estate Media') . ' CRM'),
    'client_portal_name' => env('CLIENT_PORTAL_NAME', env('APP_NAME', 'Dynamic Real Estate Media') . ' Client Portal'),
    'assistant_name' => env('WEBSITE_ASSISTANT_NAME', env('APP_NAME', 'Dynamic Real Estate Media') . ' AI Assistant'),
    'website_title' => env('WEBSITE_TITLE', env('APP_NAME', 'Dynamic Real Estate Media') . ' | Real Estate Media'),
    'positioning' => env('COMPANY_POSITIONING', 'Professional real estate media production and client management for modern property marketing teams.'),
    'tagline' => env('COMPANY_TAGLINE', 'A reusable real estate media CRM built for agencies, studios, and production teams.'),
    'service_area' => env('COMPANY_SERVICE_AREA', 'your target market'),
    'company' => [
        'email' => env('COMPANY_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com')),
        'phone' => env('COMPANY_PHONE', '+1 000 000 0000'),
        'address' => env('COMPANY_ADDRESS', 'Your business address'),
        'website_url' => env('COMPANY_WEBSITE_URL', env('APP_URL', 'http://localhost')),
        'support_name' => env('COMPANY_SUPPORT_NAME', 'Client Success Team'),
        'reply_to' => env('COMPANY_REPLY_TO', env('MAIL_FROM_ADDRESS', 'crm@example.com')),
    ],
    'assets' => [
        'logo' => env('BRAND_LOGO_PATH', 'assets/media/Logo.webp'),
        'logo_alt' => env('BRAND_LOGO_ALT', env('APP_NAME', 'Dynamic Real Estate Media') . ' logo'),
        'email_logo' => env('BRAND_EMAIL_LOGO_PATH', 'assets/media/email-logo.png'),
        'watermark' => env('BRAND_WATERMARK_PATH', 'assets/branding/watermark.png'),
    ],
    'services' => [
        'Professional Photography (HDR)',
        'Cinematic Property Films',
        'Express Video Walkthroughs',
        'Drone Photography & Video',
        'Virtual Staging',
        'Day-to-Dusk Edits',
        '3D Tours',
        'Floor Plans',
        'Social Media Content',
        'Photo Retouching & Media Enhancement',
    ],
    'packages' => [
        'Essential' => [
            'price' => '',
            'summary' => 'Ideal for standard listings that need polished media and quick delivery.',
        ],
        'Signature' => [
            'price' => '',
            'summary' => 'A balanced package for listings that benefit from both stills and motion assets.',
        ],
        'Prestige' => [
            'price' => '',
            'summary' => 'Full media coverage for premium campaigns, launches, and standout listings.',
        ],
        'Custom Build' => [
            'price' => 'Custom',
            'summary' => 'Mix and match the services your team needs for each listing or campaign.',
        ],
    ],
    'turnaround' => [
        'photos' => '24-48 hours',
        'video' => 'Around 72 hours',
    ],
    'booking' => [
        'capture_requirements' => [
            'name',
            'email',
            'service_type',
            'location',
            'timeline',
        ],
        'contact_preferences' => [
            'email',
            'phone',
        ],
        'guidance' => [
            'Lead qualification should feel conversational, not like a form.',
            'Ask only one missing-field question at a time.',
            'Recommend one best-fit package or service direction when enough detail exists.',
            'Use a short confirmation summary before submission.',
        ],
    ],
    'faq' => [
        [
            'q' => 'How fast can you deliver?',
            'a' => 'Photos are usually delivered in 24-48 hours and video in around 72 hours depending on project scope.',
        ],
        [
            'q' => 'Can I combine services in one request?',
            'a' => 'Yes. You can combine photo, drone, video, floor plan, social content, and editing add-ons in one request.',
        ],
        [
            'q' => 'Do you support custom packages?',
            'a' => 'Yes. The package builder supports custom combinations so the team can quote based on listing needs.',
        ],
    ],
    'objections' => [
        [
            'topic' => 'price',
            'script' => 'We can keep the scope focused on the essentials now and add options later, so you launch quickly without overcommitting budget.',
        ],
        [
            'topic' => 'speed',
            'script' => 'If timing is urgent, we can prioritize the deliverables and align the package to your deadline.',
        ],
        [
            'topic' => 'not sure what to choose',
            'script' => 'No problem. We can recommend a package based on listing type, marketing goals, and timeline in a few quick questions.',
        ],
        [
            'topic' => 'already using another provider',
            'script' => 'That is fine. Many teams start with one trial listing to compare quality, turnaround, and workflow fit.',
        ],
    ],
    'website_assistant' => [
        'tone' => 'Concise, consultative, and conversion-focused without sounding pushy.',
        'rules' => [
            'Answer only about configured services, packages, booking, delivery expectations, and listing-media recommendations.',
            'If asked an unrelated question, answer briefly and steer back to services or booking support.',
            'Do not invent pricing outside configured package or pricing-matrix context.',
            'If exact pricing is unavailable, say the quote depends on the selected services and listing details.',
            'When enough context exists, recommend the next best step clearly.',
        ],
    ],
    'admin_assistant' => [
        'tone' => 'Direct, practical, operations-focused, and professional.',
        'modules' => [
            'Dashboard' => 'High-level CRM overview for leads, projects, invoices, client activity, and notifications.',
            'Leads' => 'Review lead details, AI-assisted leads, package leads, status updates, follow-ups, and outreach history.',
            'Quotes' => 'Build manual quotes, review quote requests, adjust line items, resend quote emails, and track quote status.',
            'Invoices' => 'Create invoices from clients and projects, update payment status, review invoice settings, and download PDFs.',
            'Email Center' => 'Inbox, sent mail, drafts, automation settings, AI email writing, and message history.',
            'Projects' => 'Track project status, open client and project context, and move work from accepted through delivery stages.',
            'Media Delivery' => 'Upload gallery files, upload final ZIPs, preview media, and manage delivery readiness.',
            'Clients' => 'Create clients, open client workspaces, and review requests, projects, invoices, and message timelines.',
            'Messages' => 'Client message center for inbound email threads and internal replies.',
            'AI Leads' => 'Leads captured from the AI assistant experience.',
            'Package Leads' => 'Leads captured from the package builder workflow.',
            'Form Submissions' => 'Inbound website contact form submissions.',
            'Users' => 'Owner and admin area for internal user account management.',
            'Watermark Settings' => 'Admin, owner, and manager area for media watermark configuration and rebuild actions.',
            'System Health' => 'Queue, email failure, and backup health monitoring.',
            'Backup & Restore' => 'Create, upload, and restore database backups.',
            'Reports' => 'Operational reports and exports.',
            'Exports (CSV)' => 'Export leads and quotes for offline review.',
            'Follow-Ups' => 'Track pending follow-up reminders and workflows.',
            'Service Requests' => 'Client service requests with status tracking and updates.',
            'Booking Requests' => 'Inbound booking requests from the website.',
            'Request Edit Logs' => 'Audit trail for client-request edits.',
            'Settings' => 'API integrations, currency settings, invoice settings, and automation controls.',
        ],
        'role_rules' => [
            'owner' => 'Full CRM access including users and high-level settings.',
            'admin' => 'Full daily CRM operations including leads, invoices, email center, and delivery.',
            'manager' => 'Pipeline and delivery operations without owner-only user management.',
            'photographer' => 'Operational access to projects, media delivery, clients, and project media preview, but not pipeline write areas like leads, invoices, or email center.',
            'editor' => 'Operational access similar to photographer for delivery-focused tasks.',
        ],
        'rules' => [
            'Answer based on CRM workflow and visible module structure.',
            'Do not claim to have changed records or performed actions.',
            'If a question needs live record inspection, say exactly where the admin should check inside the CRM.',
            'Prefer short operational steps over long explanations.',
            'Respect role boundaries when describing where a user can navigate.',
        ],
    ],
];


