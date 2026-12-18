<?php

/*
|--------------------------------------------------------------------------
| Propshouse Indonesia — Company Profile Content
|--------------------------------------------------------------------------
|
| Verified information available for this build:
| - Company name: Propshouse Indonesia
| - Focus: vintage-themed film production properties and studio spaces
| - Business areas: company profile, Studio Rental, Property Rental
| - Original logo supplied in /public/images
|
| Unverified company details are listed under "pending" and are not
| presented as facts in the interface. General descriptions below are
| editorial baselines drawn only from the verified focus above; replace
| them when approved company copy is supplied.
|
| Photography slots accept a path below /public in "src" (for example
| "images/projects/project-01.jpg"). While "src" is null, the media
| component renders a clean monochrome brand plate using "label" and
| "note". Nothing in this file should be treated as approved company
| history, statistics, names, contact details, or project documentation.
|
*/

return [

    'company' => [
        'name' => 'Propshouse Indonesia',
        'focus' => 'Vintage-themed film production properties and studio spaces',
        'base' => 'Indonesia',
        'description' => 'Propshouse Indonesia provides vintage-themed film production properties and studio spaces for film and photography productions.',
    ],

    /*
    | Verified details still to be supplied by the company. Kept here as a
    | source-of-truth checklist so nothing is invented in the interface.
    */
    'pending' => [
        'legal_name',
        'registered_address',
        'phone',
        'email',
        'operating_hours',
        'social_profiles',
        'company_history_and_milestones',
        'vision_and_mission',
        'management_and_team_profiles',
        'department_structure',
        'project_titles_and_documentation',
        'company_statistics',
    ],

    'navigation' => [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Services', 'route' => 'services', 'active' => 'services'],
        ['label' => 'Projects', 'route' => 'projects.index', 'active' => 'projects.*'],
        ['label' => 'Organization', 'route' => 'organization', 'active' => 'organization'],
        ['label' => 'Contact', 'route' => 'contact', 'active' => 'contact'],
    ],

    'business_areas' => [
        [
            'label' => 'Company Profile',
            'description' => 'Who Propshouse Indonesia is and what the company offers.',
            'route' => 'about',
            'fragment' => null,
        ],
        [
            'label' => 'Studio Rental',
            'description' => 'Vintage-themed studio spaces for film and photography productions.',
            'route' => 'services',
            'fragment' => 'studio-rental',
        ],
        [
            'label' => 'Property Rental',
            'description' => 'Vintage-themed properties and set environments for production use.',
            'route' => 'services',
            'fragment' => 'property-rental',
        ],
    ],

    'inquiry_types' => [
        'general' => 'General inquiry',
        'studio-rental' => 'Studio Rental',
        'property-rental' => 'Property Rental',
        'company-profile' => 'Company profile / other',
    ],

    'capabilities' => [
        [
            'key' => 'studio-rental',
            'title' => 'Studio Rental',
            'summary' => 'Vintage-themed studio spaces for film and photography productions. Propshouse Indonesia offers studio environments with period character for shoots, sets, and editorial work.',
            'media' => 'studio_rental',
            'route' => 'services',
            'fragment' => 'studio-rental',
            'details' => [
                ['label' => 'Setting', 'value' => 'Vintage-themed studio spaces'],
                ['label' => 'Suited to', 'value' => 'Film, photography, and editorial productions'],
                ['label' => 'Inquiry', 'value' => 'Studio Rental inquiries through the contact page'],
            ],
        ],
        [
            'key' => 'property-rental',
            'title' => 'Property Rental',
            'summary' => 'Vintage-themed properties available as production environments. Period interiors and set-ready spaces give productions the texture and character of a real location.',
            'media' => 'property_rental',
            'route' => 'services',
            'fragment' => 'property-rental',
            'details' => [
                ['label' => 'Setting', 'value' => 'Vintage-themed properties and interiors'],
                ['label' => 'Suited to', 'value' => 'Productions seeking settings with period character'],
                ['label' => 'Inquiry', 'value' => 'Property Rental inquiries through the contact page'],
            ],
        ],
    ],

    'service_comparison' => [
        [
            'label' => 'Primary focus',
            'studio' => 'Vintage-themed studio spaces for productions',
            'property' => 'Vintage-themed properties and interiors as production settings',
        ],
        [
            'label' => 'Typical production use',
            'studio' => 'Film, photography, and editorial shoots',
            'property' => 'Productions that need period-character locations',
        ],
        [
            'label' => 'Next step',
            'studio' => 'Start a Studio Rental inquiry',
            'property' => 'Start a Property Rental inquiry',
        ],
    ],

    /*
    | Company highlights use only verified facts. No client counts, years,
    | project totals, awards, or testimonials are included here.
    */
    'highlights' => [
        [
            'title' => 'Vintage-themed',
            'detail' => 'Film production properties and studio spaces with period character.',
        ],
        [
            'title' => 'Two rental capabilities',
            'detail' => 'Studio Rental and Property Rental, each suited to a different production need.',
        ],
        [
            'title' => 'Film & photography',
            'detail' => 'Spaces for film, photography, and editorial productions.',
        ],
        [
            'title' => 'Indonesia',
            'detail' => 'Propshouse Indonesia is based in Indonesia, serving production teams.',
        ],
    ],

    'about' => [
        'hero_summary' => 'Propshouse Indonesia provides vintage-themed film production properties and studio spaces for film and photography productions.',
        'overview' => 'Propshouse Indonesia is a company focused on vintage-themed film production properties and studio spaces. Through its two rental capabilities, Studio Rental and Property Rental, the company offers productions access to settings with period character — from studio environments arranged for a shoot to vintage properties used as production locations.',
        'focus_statement' => 'The company works where film production meets spaces with a sense of period. Propshouse Indonesia makes those spaces available to film and photography teams, whether a production needs a studio environment or a vintage property with authentic character.',
        'background_intro' => 'Studio Rental brings productions into vintage-themed studio environments, while Property Rental opens up period-character properties and interiors as production settings. Both sit under one company, with one consistent focus on spaces that already carry a sense of period.',
        'background_note' => 'A detailed company history and milestone timeline is being prepared for publication.',
        'direction_note' => 'The company’s vision and mission statements are being finalised and will be published here.',
    ],

    'organization' => [
        'hero_summary' => 'Propshouse Indonesia serves film and photography productions through its studio and property rental capabilities.',
        'areas' => [
            [
                'title' => 'Company leadership',
                'description' => 'Company direction, partnerships, and general inquiries for Propshouse Indonesia.',
                'link_label' => 'General inquiry',
                'route' => 'contact',
                'fragment' => 'contact-form',
                'query' => ['service' => 'general'],
            ],
            [
                'title' => 'Studio Rental',
                'description' => 'Studio spaces with vintage character for film, photography, and editorial productions.',
                'link_label' => 'Studio Rental inquiry',
                'route' => 'contact',
                'fragment' => 'contact-form',
                'query' => ['service' => 'studio-rental'],
            ],
            [
                'title' => 'Property Rental',
                'description' => 'Vintage-themed properties and set environments for productions seeking period-character locations.',
                'link_label' => 'Property Rental inquiry',
                'route' => 'contact',
                'fragment' => 'contact-form',
                'query' => ['service' => 'property-rental'],
            ],
        ],
        'profiles_title' => 'Profiles and departmental structure',
        'profiles_note' => 'Named management profiles, team roles, and departmental contacts are being prepared for publication. General and rental inquiries can already be directed through the contact page.',
    ],

    'contact' => [
        'hero_summary' => 'Use this page for Studio Rental, Property Rental, and general company inquiries. Share a few details about the production and the kind of space you need.',
        'details_note' => 'Official phone, email, and address details are being finalised and will be listed here once confirmed.',
        'form_note' => 'Fields marked with an asterisk are required. Inquiry delivery is not connected yet, so this form validates your details without sending a message.',
        'status_message' => 'Your details passed validation, but no message was sent because inquiry delivery is not connected yet.',
        'guide_note' => 'A useful inquiry tells us what kind of space you need, what the production is, and when you hope to shoot.',
    ],

    /*
    | Project entries are placeholders identified here in source. Neutral
    | titles stand in until approved project names and documentation exist.
    */
    'projects' => [
        [
            'slug' => 'project-01',
            'title' => 'Project 01',
            'index' => '01',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_01',
        ],
        [
            'slug' => 'project-02',
            'title' => 'Project 02',
            'index' => '02',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_02',
        ],
        [
            'slug' => 'project-03',
            'title' => 'Project 03',
            'index' => '03',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_03',
        ],
        [
            'slug' => 'project-04',
            'title' => 'Project 04',
            'index' => '04',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_04',
        ],
        [
            'slug' => 'project-05',
            'title' => 'Project 05',
            'index' => '05',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_05',
        ],
        [
            'slug' => 'project-06',
            'title' => 'Project 06',
            'index' => '06',
            'summary' => 'Documentation for this project is being prepared.',
            'overview' => 'This page will document a Propshouse Indonesia production. Stills, credits, and production notes will be published here once documentation is complete.',
            'props' => 'Props, sets, and spaces used in this production will be listed here once documentation is complete.',
            'notes' => 'Additional production notes and credits will be added here when available.',
            'placeholder' => true,
            'media' => 'project_06',
        ],
    ],

    /*
    | Photography slots. Real project stills, interiors, and portraits are
    | still pending. While "src" is null the fallback renders a monochrome
    | brand plate in the same aspect ratio; "label" and "note" are the
    | visitor-facing plate words, not notices about missing content.
    */
    'media' => [
        'hero' => [
            'src' => null,
            'alt' => 'Propshouse Indonesia — production properties and studio spaces',
            'label' => 'Vintage production spaces',
            'note' => 'Propshouse Indonesia',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/3] sm:aspect-[16/10] lg:aspect-[4/5]',
        ],
        'intro' => [
            'src' => null,
            'alt' => 'Vintage interior or production setting',
            'label' => 'Properties with period character',
            'note' => 'Studio and location settings',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/5]',
        ],
        'studio_rental' => [
            'src' => null,
            'alt' => 'Studio Rental — vintage-themed studio space',
            'label' => 'Studio spaces',
            'note' => 'Studio Rental',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/3] lg:aspect-[16/10]',
        ],
        'property_rental' => [
            'src' => null,
            'alt' => 'Property Rental — vintage property interior',
            'label' => 'Vintage properties',
            'note' => 'Property Rental',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/3] lg:aspect-[16/10]',
        ],
        'project_01' => [
            'src' => null,
            'alt' => 'Project 01 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/3]',
        ],
        'project_02' => [
            'src' => null,
            'alt' => 'Project 02 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'light',
            'ratio_class' => 'aspect-[3/4]',
        ],
        'project_03' => [
            'src' => null,
            'alt' => 'Project 03 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/5]',
        ],
        'project_04' => [
            'src' => null,
            'alt' => 'Project 04 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[16/10]',
        ],
        'project_05' => [
            'src' => null,
            'alt' => 'Project 05 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'light',
            'ratio_class' => 'aspect-[3/4]',
        ],
        'project_06' => [
            'src' => null,
            'alt' => 'Project 06 production still',
            'label' => 'Production still',
            'note' => 'Project archive',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/3]',
        ],
        'about_hero' => [
            'src' => null,
            'alt' => 'Propshouse Indonesia — studio and property spaces',
            'label' => 'Spaces made for the screen',
            'note' => 'Propshouse Indonesia',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9]',
        ],
        'about_side' => [
            'src' => null,
            'alt' => 'Vintage property interior',
            'label' => 'Period interiors',
            'note' => 'Production locations',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/5]',
        ],
        'organization_hero' => [
            'src' => null,
            'alt' => 'Propshouse Indonesia team and workspace',
            'label' => 'One company, two rental paths',
            'note' => 'Propshouse Indonesia',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/3] sm:aspect-[16/10] lg:aspect-[4/5]',
        ],
        'detail_a' => [
            'src' => null,
            'alt' => 'Project production still',
            'label' => 'On location',
            'note' => 'Project documentation',
            'tone' => 'light',
            'ratio_class' => 'aspect-[4/3]',
        ],
        'detail_b' => [
            'src' => null,
            'alt' => 'Production set or property detail',
            'label' => 'Set and property detail',
            'note' => 'Project documentation',
            'tone' => 'dark',
            'ratio_class' => 'aspect-[4/5]',
        ],
    ],

];
