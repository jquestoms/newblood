<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * All configured discovery instances, keyed by URL slug.
 * A new client = a new entry here. OHDBalt is instance #1.
 */
function nb_discovery_instances(): array {
    return array(
        'overhead-door' => array(
            'slug'        => 'overhead-door',
            'client_name' => 'Overhead Door Company of Baltimore',
            'logo'        => '', // root-relative path once a logo asset is placed; '' hides it
            'recipient'   => 'joms@newblood.com',
            'welcome'     => array(
                'title' => 'Let’s build your plan around you',
                'intro' => 'Thank you for the chance to put together the full picture. The questions below take about 10 minutes — your answers shape a plan built around Overhead Door, not a template.',
            ),
            'services' => array(
                array( 'key' => 'website',          'group' => 'get_found', 'label' => 'Website design & user experience',        'hint' => 'How the site looks, feels, and guides visitors.' ),
                array( 'key' => 'seo_aeo',          'group' => 'get_found', 'label' => 'Search & AI-answer visibility (SEO/AEO)', 'hint' => 'Being found in Google search and in AI answers like ChatGPT.' ),
                array( 'key' => 'brand_creative',   'group' => 'get_found', 'label' => 'Brand & creative',                        'hint' => 'Logo, photography, and video that present the brand well.' ),
                array( 'key' => 'lead_capture',     'group' => 'convert',   'label' => 'Lead capture & conversion',               'hint' => 'Turning visitors into inquiries — forms, funnels, calls-to-action.' ),
                array( 'key' => 'reviews',          'group' => 'convert',   'label' => 'Reviews & online reputation',             'hint' => 'Earning, showcasing, and responding to reviews.' ),
                array( 'key' => 'content',          'group' => 'convert',   'label' => 'Content',                                 'hint' => 'Service pages, FAQs, and fresh content over time.' ),
                array( 'key' => 'hosting_security', 'group' => 'operate',   'label' => 'Hosting, security & maintenance',         'hint' => 'Keeping the site fast, online, secure, and up to date.' ),
                array( 'key' => 'crm',              'group' => 'operate',   'label' => 'CRM / customer & job pipeline',           'hint' => 'One place to track customers and jobs from inquiry to close.' ),
                array( 'key' => 'customer_comms',   'group' => 'operate',   'label' => 'Customer communication',                  'hint' => 'Following up with leads and customers by email and text.' ),
                array( 'key' => 'automation_ai',    'group' => 'operate',   'label' => 'Automation & AI assistants',              'hint' => 'Automated routing and on-site AI chat that answers and books.' ),
                array( 'key' => 'lead_gen',         'group' => 'grow',      'label' => 'Lead generation',                         'hint' => 'Driving new prospects through paid search and social ads.' ),
                array( 'key' => 'reporting',        'group' => 'grow',      'label' => 'Reporting & analytics',                   'hint' => 'Clear reporting on what’s working and what it’s producing.' ),
            ),
            'goal_vectors' => array(
                array( 'key' => 'residential_commercial', 'left' => 'More residential',     'right' => 'More commercial' ),
                array( 'key' => 'leads_volume_quality',   'left' => 'More leads (volume)',  'right' => 'Better leads (quality)' ),
                array( 'key' => 'topline_lean',           'left' => 'Grow the top line',    'right' => 'Run leaner' ),
                array( 'key' => 'defend_expand',          'left' => 'Defend our territory', 'right' => 'Expand into new areas' ),
                array( 'key' => 'handson_managed',        'left' => 'We stay hands-on',     'right' => 'Fully managed for us' ),
            ),
            'timeline_options' => array( 'As soon as possible', 'Within 1–3 months', '3–6 months', 'Just exploring' ),
            'systems_questions' => array(
                array( 'key' => 'crm',             'label' => 'Do you use a CRM today? If so, which one?',            'short' => 'CRM today',            'type' => 'text' ),
                array( 'key' => 'lead_handling',   'label' => 'When a web lead comes in today, what happens?',        'short' => 'Lead handling today',  'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'leads_per_month', 'label' => 'Roughly how many web leads a month right now?',        'short' => 'Web leads / month',    'type' => 'text',
                       'hint' => "Ballpark is fine — and if you\u{2019}re not tracking this yet, just say so." ),
                array( 'key' => 'reviews_system',  'label' => 'Your reviews live in which system?',                   'short' => 'Reviews system',       'type' => 'text' ),
                array( 'key' => 'call_tracking',   'label' => 'Any call-tracking / attribution in place? (e.g., Enspire)', 'short' => 'Call tracking',   'type' => 'text' ),
                array( 'key' => 'gbp_access',      'label' => 'Can you grant manager access to your Google Business Profile?', 'short' => 'Google Business Profile access', 'type' => 'radio',
                       'options' => array( 'yes' => 'Yes', 'no' => 'No', 'unsure' => 'Not sure' ), 'default' => 'unsure' ),
                array( 'key' => 'territories',     'label' => 'Which locations / territories should the plan cover?', 'short' => 'Territories',          'type' => 'textarea', 'rows' => 2 ),
            ),
            'section_copy' => array(
                'priorities' => array( 'What matters most', 'Rate how important each capability is to you. Where it’s critical, we’ll ask how well it’s handled today.' ),
                'goals'      => array( 'Where you’re headed', 'A few questions about the direction of the business.' ),
                'systems'    => array( 'What’s in place today', 'Light context on your current systems — a sentence each is plenty.' ),
                'direction'  => array( 'Direction & timing', 'How you’re thinking about this work.' ),
                'open'       => array( 'Anything else', 'The floor is yours.' ),
            ),
        ),
        'calindman' => array(
            'slug'        => 'calindman',
            'client_name' => 'C.A. Lindman, Inc.',
            'logo'        => '/wp-content/themes/newblood/assets/img/discovery-calindman.png',
            'recipient'   => 'joms@newblood.com',
            'welcome'     => array(
                'title' => 'Let’s build this around C.A. Lindman',
                'intro' => 'Thank you for the chance to help shape what’s next for C.A. Lindman online. The questions below take about 10 minutes — your answers shape a plan built around CAL and CRW, not a template.',
            ),
            'services' => array(
                array( 'key' => 'website',          'group' => 'get_found', 'label' => 'Website design & user experience',        'hint' => 'How the site looks, feels, and guides visitors.' ),
                array( 'key' => 'seo_aeo',          'group' => 'get_found', 'label' => 'Search & AI-answer visibility (SEO/AEO)', 'hint' => 'Being found in Google search and in AI answers like ChatGPT.' ),
                array( 'key' => 'brand_creative',   'group' => 'get_found', 'label' => 'Brand & creative',                        'hint' => 'Project photography and video that present the company well.' ),
                array( 'key' => 'portfolio',        'group' => 'convert',   'label' => 'Project portfolio & case studies',        'hint' => 'Showcasing completed work — galleries, before/after, project stories.' ),
                array( 'key' => 'lead_capture',     'group' => 'convert',   'label' => 'Lead capture & conversion',               'hint' => 'Turning visitors into project inquiries and RFPs.' ),
                array( 'key' => 'reviews',          'group' => 'convert',   'label' => 'Reviews, reputation & references',        'hint' => 'Earning and showcasing reviews and client references.' ),
                array( 'key' => 'hosting_security', 'group' => 'operate',   'label' => 'Hosting, security & maintenance',         'hint' => 'Keeping the site fast, online, secure, and up to date.' ),
                array( 'key' => 'crm',              'group' => 'operate',   'label' => 'CRM / bid & project pipeline',            'hint' => 'One place to track opportunities from inquiry to close.' ),
                array( 'key' => 'customer_comms',   'group' => 'operate',   'label' => 'Client communication',                    'hint' => 'Following up with prospects and clients by email and text.' ),
                array( 'key' => 'recruiting',       'group' => 'grow',      'label' => 'Recruiting & careers',                    'hint' => 'Attracting field talent and making hiring easier.' ),
                array( 'key' => 'lead_gen',         'group' => 'grow',      'label' => 'Lead generation',                         'hint' => 'Driving new prospects through paid search and social ads.' ),
                array( 'key' => 'reporting',        'group' => 'grow',      'label' => 'Reporting & analytics',                   'hint' => 'Clear reporting on what’s working and what it’s producing.' ),
            ),
            'goal_vectors' => array(
                array( 'key' => 'volume_fit',      'left' => 'More project volume',     'right' => 'Better-fit projects' ),
                array( 'key' => 'deepen_expand',   'left' => 'Deepen current markets',  'right' => 'Expand into new regions' ),
                array( 'key' => 'cal_crw',         'left' => 'Focus on CAL',            'right' => 'One plan across CAL + CRW' ),
                array( 'key' => 'topline_lean',    'left' => 'Grow the top line',       'right' => 'Run leaner' ),
                array( 'key' => 'handson_managed', 'left' => 'We stay hands-on',        'right' => 'Fully managed for us' ),
            ),
            'timeline_options' => array( 'As soon as possible', 'Within 1–3 months', '3–6 months', 'Just exploring' ),
            'systems_questions' => array(
                array( 'key' => 'pipeline_tracking', 'label' => 'How do you track leads, bids, and projects today? (CRM, spreadsheets, something else)', 'short' => 'Pipeline tracking today', 'type' => 'text' ),
                array( 'key' => 'lead_handling',     'label' => 'When a project inquiry comes in through the website today, what happens?',              'short' => 'Inquiry handling today',  'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'lead_sources',      'label' => 'Where do most new project opportunities come from today? (referrals, repeat clients, search, bid lists…)', 'short' => 'Where opportunities come from', 'type' => 'text' ),
                array( 'key' => 'photo_library',     'label' => 'Where do project photos and job documentation live today?',                             'short' => 'Project photo library',   'type' => 'text' ),
                array( 'key' => 'gbp_access',        'label' => 'Can you grant manager access to your Google Business Profile(s)?',                      'short' => 'Google Business Profile access', 'type' => 'radio',
                       'options' => array( 'yes' => 'Yes', 'no' => 'No', 'unsure' => 'Not sure' ), 'default' => 'unsure' ),
                array( 'key' => 'coverage',          'label' => 'Which companies and locations should this plan cover? (C.A. Lindman, CRW, both)',       'short' => 'Coverage (CAL / CRW)',    'type' => 'textarea', 'rows' => 2 ),
            ),
            'section_copy' => array(
                'priorities' => array( 'What matters most', 'Rate how important each capability is to you. Where it’s critical, we’ll ask how well it’s handled today.' ),
                'goals'      => array( 'Where you’re headed', 'A few questions about the direction of the business.' ),
                'systems'    => array( 'What’s in place today', 'Light context on your current systems — a sentence each is plenty.' ),
                'direction'  => array( 'Direction & timing', 'How you’re thinking about this work.' ),
                'open'       => array( 'Anything else', 'The floor is yours.' ),
            ),
        ),
        'mdproperties' => array(
            'slug'        => 'mdproperties',
            'client_name' => 'Maryland Properties',
            'logo'        => '/wp-content/themes/newblood/assets/img/discovery-mdproperties.png',
            'recipient'   => 'joms@newblood.com',
            'welcome'     => array(
                'title' => 'Let’s build this around Maryland Properties',
                'intro' => 'Thank you for the chance to help shape the new mdpropertiesllc.com. The questions below take about ten minutes, and most are one tap. Your answers shape a site built around how you actually buy houses, not a template.',
            ),
            // Optional per-instance copy (house rule: no em dashes in client-facing text). Other instances keep the module defaults.
            'skip'     => 'Answer what you can. Skip anything that doesn’t apply, and we’ll fill the gaps when we talk.',
            'thankyou' => 'We’ll read every answer and build the plan around them. Jeremy will be in touch to walk you through it.',
            'services' => array(
                array( 'key' => 'situations',       'group' => 'get_found', 'label' => 'Speaking to each seller’s situation',           'hint' => 'A page for each reason someone calls you: an inherited house, behind on payments, tenants, a divorce, a move, more repairs than the house is worth.' ),
                array( 'key' => 'local_expert',     'group' => 'get_found', 'label' => 'Showing you know Maryland, county by county',    'hint' => 'Pages for the counties and towns you buy in, with the kinds of houses you see there.' ),
                array( 'key' => 'seo_aeo',          'group' => 'get_found', 'label' => 'Being found in Google and in AI answers',         'hint' => 'Showing up when someone in Howard County searches “sell my house as-is” or asks ChatGPT who buys houses for cash.' ),
                array( 'key' => 'show_work',        'group' => 'convert',   'label' => 'Showing your work',                              'hint' => 'Houses you bought as-is and brought back, room by room, with the photos to prove it.' ),
                array( 'key' => 'offer_math',       'group' => 'convert',   'label' => 'Explaining how the offer is figured',            'hint' => 'The math behind a cash offer, with numbers a seller can move around and see for themselves.' ),
                array( 'key' => 'easy_contact',     'group' => 'convert',   'label' => 'Easy ways to reach you',                         'hint' => 'A two-minute offer form, a call button on phones, a contact page, and a way for someone to send you a house.' ),
                array( 'key' => 'lead_inbox',       'group' => 'operate',   'label' => 'Seeing your leads in one place',                 'hint' => 'Every request on one screen: where it came from, where it stands, what you offered, what it closed at. No CRM to buy.' ),
                array( 'key' => 'self_updates',     'group' => 'operate',   'label' => 'Adding a house from your phone',                 'hint' => 'Posting a new project and its photos yourself, with no web person in the loop.' ),
                array( 'key' => 'followup',         'group' => 'operate',   'label' => 'Fast follow-up with sellers',                    'hint' => 'The seller hears back right away, knows when to expect the offer, and nothing slips through the cracks.' ),
                array( 'key' => 'hosting_security', 'group' => 'operate',   'label' => 'Hosting, security & maintenance',                'hint' => 'The site stays fast, online, secure and up to date, and you never have to think about it.' ),
                array( 'key' => 'trust_brand',      'group' => 'grow',      'label' => 'Your story, and one consistent look',            'hint' => 'Who you are, what sellers say about you, and one look that carries across the website, Google, Facebook, signs and cards.' ),
                array( 'key' => 'referrals',        'group' => 'grow',      'label' => 'Referrals and introductions',                    'hint' => 'Making it easy for a neighbor, an attorney or a past seller to send you a house, and knowing who sent it.' ),
            ),
            'goal_vectors' => array(
                array( 'key' => 'volume_fit',         'left' => 'More houses a year',                 'right' => 'Better-fit houses' ),
                array( 'key' => 'deepen_expand',      'left' => 'Deepen the counties I know',         'right' => 'Reach new counties' ),
                array( 'key' => 'handson_managed',    'left' => 'I update the site myself',           'right' => 'New Blood runs it for me' ),
                array( 'key' => 'polished_plain',     'left' => 'Polished',                           'right' => 'Plain-spoken' ),
                array( 'key' => 'real_stock',         'left' => 'Photos of houses we bought',         'right' => 'Stock photos' ),
                array( 'key' => 'numbers_story',      'left' => 'Numbers up front',                   'right' => 'Story first' ),
                array( 'key' => 'formal_neighborly',  'left' => 'Formal',                             'right' => 'Neighborly' ),
                array( 'key' => 'modern_traditional', 'left' => 'Modern',                             'right' => 'Traditional' ),
                array( 'key' => 'quiet_bold',         'left' => 'Quiet colors (navy, gold, cream)',   'right' => 'Bold colors (bright, high contrast)' ),
            ),
            'timeline_options' => array( 'As soon as possible', 'Within 1 to 3 months', '3 to 6 months', 'Just exploring' ),
            'systems_questions' => array(
                array( 'key' => 'lead_sources',    'label' => 'Where do most of your houses come from today? (signs, referrals, the website, mailers, word of mouth)', 'short' => 'Where houses come from',  'type' => 'text' ),
                array( 'key' => 'lead_handling',   'label' => 'When someone fills out the form on your website today, what happens next?',                            'short' => 'Lead handling today',     'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'leads_per_month', 'label' => 'Roughly how many sellers a month reach you through the website right now?',                            'short' => 'Web leads / month',       'type' => 'text',
                       'hint' => 'Ballpark is fine. If you’re not tracking it, just say so.' ),
                array( 'key' => 'callback_speed',  'label' => 'How fast do you usually get back to a seller?',                                                          'short' => 'Callback speed',          'type' => 'radio',
                       'options' => array( 'hour' => 'Within the hour', 'same_day' => 'Same day', 'day' => 'Within 24 hours', 'varies' => 'It varies' ), 'default' => 'varies' ),
                array( 'key' => 'crm',             'label' => 'Where do your leads live today? (a CRM, a spreadsheet, your phone, your inbox)',                        'short' => 'Where leads live',        'type' => 'text' ),
                array( 'key' => 'gbp_access',      'label' => 'Do you have the login for your Google Business Profile? (the listing that shows on Google Maps)',       'short' => 'Google Business Profile access', 'type' => 'radio',
                       'options' => array( 'yes' => 'Yes', 'no' => 'No', 'unsure' => 'Not sure' ), 'default' => 'unsure' ),
                array( 'key' => 'counties',        'label' => 'Which counties do you actually buy in today? And is Washington, DC still a yes?',                        'short' => 'Counties bought in',      'type' => 'textarea', 'rows' => 2 ),
                array( 'key' => 'phones',          'label' => 'Which phone number should sellers call? (the old site shows 443-257-0017 and 410-744-0287)',             'short' => 'Phone to publish',        'type' => 'text' ),
                array( 'key' => 'feedback_mode',   'label' => 'When you look at a draft of the new site, how would you rather leave notes?',                           'short' => 'How to leave feedback',   'type' => 'radio',
                       'options' => array( 'onpage' => 'Tap the page and type right there', 'email' => 'Email', 'call' => 'A phone call', 'any' => 'Whatever is easiest' ), 'default' => 'any' ),
            ),
            'section_copy' => array(
                'priorities' => array( 'What matters most', 'Tap how important each one is to you. Where it’s important, we’ll ask how well the current site handles it today.' ),
                'goals'      => array( 'Where you’re headed', 'A few quick picks about the business, then how the new site should feel. No preference is a fine answer.' ),
                'systems'    => array( 'What’s in place today', 'Light context on how sellers reach you now. A few words each is plenty.' ),
                'direction'  => array( 'Direction & timing', 'How you’re thinking about this work.' ),
                'open'       => array( 'Anything else', 'The floor is yours.' ),
            ),
        ),
        // Instance #4. A signed client, so this is a design check, not a sales intake:
        // hide_direction drops the "fix vs invest / timeline to begin" step, and the
        // labels are rewritten for restaurant owners who are not technical. No em dashes.
        'blue-dolphin' => array(
            'slug'        => 'blue-dolphin',
            'client_name' => 'The Blue Dolphin Seafood Bar and Grill',
            'logo'        => '/wp-content/themes/newblood/assets/img/discovery-bluedolphin.png',
            'recipient'   => 'joms@newblood.com',
            'welcome'     => array(
                'title' => 'Let’s make the new website yours',
                'intro' => 'Thank you for trusting us with the new bluedolphingrill.com. We have a plan from our talks, and these questions make sure we have it right before we design anything. It takes about ten minutes, and most answers are one tap.',
            ),
            'skip'           => 'Answer what you can. Skip anything you are not sure about, and we will sort it out by phone.',
            'thankyou'       => 'We will read every answer and use them in the design. Jeremy will call or email about anything that needs a second look.',
            'hide_direction' => true,
            'vision_label'   => 'A year from now, what would make you say the new website was worth it?',
            'group_labels'   => array(
                'get_found' => 'Finding you',
                'convert'   => 'Menus and ordering',
                'operate'   => 'Parties, gifts and shipping',
                'grow'      => 'Your story',
            ),
            'services' => array(
                array( 'key' => 'hours_directions', 'group' => 'get_found', 'label' => 'Hours, phone and directions',            'hint' => 'Whether you are open today, a tap to call, and a tap for directions.' ),
                array( 'key' => 'google',           'group' => 'get_found', 'label' => 'Showing up on Google',                   'hint' => 'Being found when someone nearby searches for crab cakes, seafood or a place for dinner.' ),
                array( 'key' => 'reviews',          'group' => 'get_found', 'label' => 'Guest reviews',                          'hint' => 'Your Google rating, a few kind words from guests, and an easy way to leave a review.' ),
                array( 'key' => 'menus',            'group' => 'convert',   'label' => 'Menus that are easy to read on a phone', 'hint' => 'Every menu as a real page with dishes and prices, with nothing to pinch and zoom.' ),
                array( 'key' => 'specials',         'group' => 'convert',   'label' => 'Daily and weekly specials',              'hint' => 'Specials that are always current, so a guest never sees last month’s.' ),
                array( 'key' => 'happy_hour',       'group' => 'convert',   'label' => 'Happy hour and the bar',                 'hint' => 'Happy hour times and prices, drinks and the wine list.' ),
                array( 'key' => 'carryout',         'group' => 'convert',   'label' => 'Carry-out orders',                       'hint' => 'An Order Online button on every page that opens your Toast ordering.' ),
                array( 'key' => 'parties',          'group' => 'operate',   'label' => 'Private parties and the banquet room',   'hint' => 'What the room holds, what a party includes, and a short form to ask about a date.' ),
                array( 'key' => 'gift_cards',       'group' => 'operate',   'label' => 'Gift cards',                             'hint' => 'A clear link to buy a gift card through Toast.' ),
                array( 'key' => 'shipping_signup',  'group' => 'operate',   'label' => 'Crab cake shipping, coming soon',        'hint' => 'A sign-up where people ask to be told when shipping starts.' ),
                array( 'key' => 'story',            'group' => 'grow',      'label' => 'Your story',                             'hint' => 'Who you are, how long you have been here, and what makes the crab cakes yours.' ),
                array( 'key' => 'photos',           'group' => 'grow',      'label' => 'Photos of the food and the room',        'hint' => 'Real photos of your dishes, the dining room and the bar.' ),
            ),
            'goal_vectors' => array(
                array( 'key' => 'traditional_modern', 'left' => 'Traditional',               'right' => 'Modern' ),
                array( 'key' => 'family_nightout',    'left' => 'Family restaurant',         'right' => 'A night out' ),
                array( 'key' => 'casual_polished',    'left' => 'Friendly and casual',       'right' => 'Polished and formal' ),
                array( 'key' => 'seafood_bargrill',   'left' => 'Seafood house',             'right' => 'Bar and grill' ),
                array( 'key' => 'quiet_bold',         'left' => 'Quiet, warm colors',        'right' => 'Bold, bright colors' ),
                array( 'key' => 'words_photos',       'left' => 'Mostly words',              'right' => 'Mostly photos' ),
                array( 'key' => 'crabcakes_menu',     'left' => 'Crab cakes up front',       'right' => 'The whole menu up front' ),
            ),
            'timeline_options' => array(), // not shown: hide_direction
            'systems_questions' => array(
                array( 'key' => 'approver',       'label' => 'Who should we send designs to for a yes or a no? One person is easiest.',                                   'short' => 'Who approves',               'type' => 'text' ),
                array( 'key' => 'feedback_mode',  'label' => 'When you look at a design, how would you rather tell us what you think?',                                  'short' => 'How to leave feedback',      'type' => 'radio',
                       'options' => array( 'onpage' => 'Tap the page and type right there', 'email' => 'Email', 'call' => 'A phone call', 'any' => 'Whatever is easiest' ), 'default' => 'any' ),
                array( 'key' => 'sites_liked',    'label' => 'Is there a website you like, restaurant or not? What do you like about it?',                              'short' => 'Websites they like',         'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'keep_drop',      'label' => 'Is there anything on your current website you want to keep, or want gone?',                               'short' => 'Keep or drop from old site', 'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'hours',          'label' => 'What are your hours today? Do any days or holidays differ?',                                              'short' => 'Hours',                      'type' => 'textarea', 'rows' => 3 ),
                array( 'key' => 'reservations',   'label' => 'Do you take reservations? If so, how?',                                                                   'short' => 'Reservations',               'type' => 'text' ),
                array( 'key' => 'party_phone',    'label' => 'When someone asks about a private party, which phone number should get the text message?',                'short' => 'Party request phone',        'type' => 'text' ),
                array( 'key' => 'party_details',  'label' => 'What do you need to know from someone asking about a party? And how many guests does the banquet room hold?', 'short' => 'Party details and room size', 'type' => 'textarea', 'rows' => 3,
                       ),
                array( 'key' => 'photos_on_hand', 'label' => 'What photos do you have that we can use? (food, the dining room, the bar, the building)',                 'short' => 'Photos on hand',             'type' => 'textarea', 'rows' => 2 ),
                array( 'key' => 'social',         'label' => 'Do you have a Facebook or Instagram page we should link to?',                                             'short' => 'Facebook / Instagram',       'type' => 'text' ),
                array( 'key' => 'toast_login',    'label' => 'Who looks after your Toast account? Later on we may ask them for a 15 minute call to check a few settings.', 'short' => 'Toast contact',               'type' => 'text' ),
                array( 'key' => 'gbp_access',     'label' => 'Do you have the login for your Google listing? (the one that shows on Google Maps)',                      'short' => 'Google listing login',       'type' => 'radio',
                       'options' => array( 'yes' => 'Yes', 'no' => 'No', 'unsure' => 'Not sure' ), 'default' => 'unsure' ),
                array( 'key' => 'our_story',      'label' => 'In a few sentences, how did The Blue Dolphin start, and what do you want guests to know about you?',      'short' => 'Their story',                'type' => 'textarea', 'rows' => 4 ),
                array( 'key' => 'extras',         'label' => 'Is there anything the website should do that we have not talked about? (catering, events, job applications, a newsletter)', 'short' => 'Other wishes', 'type' => 'textarea', 'rows' => 3 ),
            ),
            'section_copy' => array(
                'priorities' => array( 'What matters most', 'Tap how important each one is to you. Where it is important, we will ask how well your current website does it today.' ),
                'goals'      => array( 'How it should feel', 'One question in your own words, then a few quick picks about the look. No preference is a fine answer.' ),
                'systems'    => array( 'A few facts we need', 'Short answers are fine. If you do not know, say so and we will find out together.' ),
                'direction'  => array( 'Direction & timing', '' ),
                'open'       => array( 'Anything else', 'The floor is yours.' ),
            ),
        ),
    );
}

/**
 * Look up one instance by slug. Returns null if unknown.
 */
function nb_discovery_get_instance( $slug ): ?array {
    $all = nb_discovery_instances();
    return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
}

/**
 * Ordered capability clusters for the priorities section. Key => display label.
 */
function nb_discovery_service_groups(): array {
    return array(
        'get_found' => 'Get found',
        'convert'   => 'Convert',
        'operate'   => 'Operate',
        'grow'      => 'Grow',
    );
}
