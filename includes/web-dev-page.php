<?php
/* =====================================================================
   WEBSITE DEVELOPMENT — custom service page (loaded from service.php)
   Uses the same colours / fonts as the homepage (Anton + Instrument Serif,
   cream · purple-black · violet · pink · lime).
   Text comes from includes/services-data.php ('website-development').
   Styles: assets/css/web-dev.css   ·   Animation: assets/js/web-dev.js
   ===================================================================== */

/* ---------------------------------------------------------------------
   TOOLS WE USE — the keyboard section. Add one by copying a block.
   key => [name, logo, type, one-line role, description, best-for chips, brand colour]
   Logos available: react, node, php, wordpress, wix, shopify, js, bootstrap
   (anything else shows its first letter in a rounded badge)
   --------------------------------------------------------------------- */
$wdvStack = [
    'react' => [
        'React',
        'react',
        'Front-end',
        'Interfaces that feel instant',
        'Interactive front-ends — dashboards, quote builders and booking flows that update instantly, without reloading the page.',
        ['Web apps', 'Dashboards', 'Booking tools'],
        '#61dafb'
    ],
    'node' => [
        'Node.js',
        'node',
        'Back-end',
        'APIs & real-time back-ends',
        'Back-ends, APIs and integrations — order systems, live notifications and connections to the tools you already use.',
        ['APIs', 'Integrations', 'Real-time features'],
        '#7cc35f'
    ],
    'php' => [
        'PHP',
        'php',
        'Back-end',
        'Custom builds, zero bloat',
        'Fast, lightweight business websites and custom admin panels — built from scratch, with nothing slowing them down. This very website runs on PHP.',
        ['Business websites', 'Admin panels', 'Enquiry forms'],
        '#8f94d6'
    ],
    'wordpress' => [
        'WordPress',
        'wordpress',
        'CMS',
        'Update it yourself',
        'Easy-to-manage websites where your team changes text, photos, blogs and offers on their own — no developer needed for every small change.',
        ['Company websites', 'Blogs', 'Self-editing'],
        '#3fa1d8'
    ],
    'wix' => [
        'Wix',
        'wix',
        'Website builder',
        'Quick, neat and easy',
        'Good-looking sites on a drag-and-drop builder — quick to launch and simple to edit when you want full control yourself.',
        ['Portfolios', 'Small businesses', 'Quick launches'],
        '#4d8dff'
    ],
    'graphy' => [
        'Graphy',
        'graphy',
        'Course platform',
        'Sell your courses online',
        'Course and community websites for coaches, creators and institutes — videos, live classes and payments in one place.',
        ['Online courses', 'Coaches & creators', 'Institutes'],
        '#ff8ccf'
    ],
    'shopify' => [
        'Shopify',
        'shopify',
        'E-commerce',
        'Stores that actually sell',
        'Ready-to-sell online stores with payments, shipping and inventory sorted — themes and sections customised to your brand.',
        ['D2C brands', 'Product stores', 'Catalogues'],
        '#95d16f'
    ],
    'js' => [
        'JavaScript',
        'js',
        'Front-end',
        'Every click, scroll & swipe',
        'The language behind every interactive part — sliders, filters, forms and the animations you see on this very page.',
        ['Interactions', 'Animations', 'Forms'],
        '#f7df1e'
    ],
    'bootstrap' => [
        'Bootstrap',
        'bootstrap',
        'CSS framework',
        'Neat on every screen',
        'A proven layout framework that keeps pages tidy and responsive on every phone, tablet and laptop.',
        ['Responsive layouts', 'Admin screens', 'Fast builds'],
        '#a77ee6'
    ],
];
/* code-line helper (hero editor): escape, then turn «k»…«/» markers into coloured spans */
$wdvCode = function (string $line): string {
    $h = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
    $h = preg_replace('/«([ksfc])»/u', '<span class="t-$1">', $h);
    return str_replace('«/»', '</span>', $h);
};
/* tool logos (simple-icons, CC0) */
$wdvLogos = [
    'react' => 'M14.23 12.004a2.236 2.236 0 0 1-2.235 2.236 2.236 2.236 0 0 1-2.236-2.236 2.236 2.236 0 0 1 2.235-2.236 2.236 2.236 0 0 1 2.236 2.236zm2.648-10.69c-1.346 0-3.107.96-4.888 2.622-1.78-1.653-3.542-2.602-4.887-2.602-.41 0-.783.093-1.106.278-1.375.793-1.683 3.264-.973 6.365C1.98 8.917 0 10.42 0 12.004c0 1.59 1.99 3.097 5.043 4.03-.704 3.113-.39 5.588.988 6.38.32.187.69.275 1.102.275 1.345 0 3.107-.96 4.888-2.624 1.78 1.654 3.542 2.603 4.887 2.603.41 0 .783-.09 1.106-.275 1.374-.792 1.683-3.263.973-6.365C22.02 15.096 24 13.59 24 12.004c0-1.59-1.99-3.097-5.043-4.032.704-3.11.39-5.587-.988-6.38-.318-.184-.688-.277-1.092-.278zm-.005 1.09v.006c.225 0 .406.044.558.127.666.382.955 1.835.73 3.704-.054.46-.142.945-.25 1.44-.96-.236-2.006-.417-3.107-.534-.66-.905-1.345-1.727-2.035-2.447 1.592-1.48 3.087-2.292 4.105-2.295zm-9.77.02c1.012 0 2.514.808 4.11 2.28-.686.72-1.37 1.537-2.02 2.442-1.107.117-2.154.298-3.113.538-.112-.49-.195-.964-.254-1.42-.23-1.868.054-3.32.714-3.707.19-.09.4-.127.563-.132zm4.882 3.05c.455.468.91.992 1.36 1.564-.44-.02-.89-.034-1.345-.034-.46 0-.915.01-1.36.034.44-.572.895-1.096 1.345-1.565zM12 8.1c.74 0 1.477.034 2.202.093.406.582.802 1.203 1.183 1.86.372.64.71 1.29 1.018 1.946-.308.655-.646 1.31-1.013 1.95-.38.66-.773 1.288-1.18 1.87-.728.063-1.466.098-2.21.098-.74 0-1.477-.035-2.202-.093-.406-.582-.802-1.204-1.183-1.86-.372-.64-.71-1.29-1.018-1.946.303-.657.646-1.313 1.013-1.954.38-.66.773-1.286 1.18-1.868.728-.064 1.466-.098 2.21-.098zm-3.635.254c-.24.377-.48.763-.704 1.16-.225.39-.435.782-.635 1.174-.265-.656-.49-1.31-.676-1.947.64-.15 1.315-.283 2.015-.386zm7.26 0c.695.103 1.365.23 2.006.387-.18.632-.405 1.282-.66 1.933-.2-.39-.41-.783-.64-1.174-.225-.392-.465-.774-.705-1.146zm3.063.675c.484.15.944.317 1.375.498 1.732.74 2.852 1.708 2.852 2.476-.005.768-1.125 1.74-2.857 2.475-.42.18-.88.342-1.355.493-.28-.958-.646-1.956-1.1-2.98.45-1.017.81-2.01 1.085-2.964zm-13.395.004c.278.96.645 1.957 1.1 2.98-.45 1.017-.812 2.01-1.086 2.964-.484-.15-.944-.318-1.37-.5-1.732-.737-2.852-1.706-2.852-2.474 0-.768 1.12-1.742 2.852-2.476.42-.18.88-.342 1.356-.494zm11.678 4.28c.265.657.49 1.312.676 1.948-.64.157-1.316.29-2.016.39.24-.375.48-.762.705-1.158.225-.39.435-.788.636-1.18zm-9.945.02c.2.392.41.783.64 1.175.23.39.465.772.705 1.143-.695-.102-1.365-.23-2.006-.386.18-.63.406-1.282.66-1.933zM17.92 16.32c.112.493.2.968.254 1.423.23 1.868-.054 3.32-.714 3.708-.147.09-.338.128-.563.128-1.012 0-2.514-.807-4.11-2.28.686-.72 1.37-1.536 2.02-2.44 1.107-.118 2.154-.3 3.113-.54zm-11.83.01c.96.234 2.006.415 3.107.532.66.905 1.345 1.727 2.035 2.446-1.595 1.483-3.092 2.295-4.11 2.295-.22-.005-.406-.05-.553-.132-.666-.38-.955-1.834-.73-3.703.054-.46.142-.944.25-1.438zm4.56.64c.44.02.89.034 1.345.034.46 0 .915-.01 1.36-.034-.44.572-.895 1.095-1.345 1.565-.455-.47-.91-.993-1.36-1.565z',
    'node' => 'M11.998,24c-0.321,0-0.641-0.084-0.922-0.247l-2.936-1.737c-0.438-0.245-0.224-0.332-0.08-0.383 c0.585-0.203,0.703-0.25,1.328-0.604c0.065-0.037,0.151-0.023,0.218,0.017l2.256,1.339c0.082,0.045,0.197,0.045,0.272,0l8.795-5.076 c0.082-0.047,0.134-0.141,0.134-0.238V6.921c0-0.099-0.053-0.192-0.137-0.242l-8.791-5.072c-0.081-0.047-0.189-0.047-0.271,0 L3.075,6.68C2.99,6.729,2.936,6.825,2.936,6.921v10.15c0,0.097,0.054,0.189,0.139,0.235l2.409,1.392 c1.307,0.654,2.108-0.116,2.108-0.89V7.787c0-0.142,0.114-0.253,0.256-0.253h1.115c0.139,0,0.255,0.112,0.255,0.253v10.021 c0,1.745-0.95,2.745-2.604,2.745c-0.508,0-0.909,0-2.026-0.551L2.28,18.675c-0.57-0.329-0.922-0.945-0.922-1.604V6.921 c0-0.659,0.353-1.275,0.922-1.603l8.795-5.082c0.557-0.315,1.296-0.315,1.848,0l8.794,5.082c0.57,0.329,0.924,0.944,0.924,1.603 v10.15c0,0.659-0.354,1.273-0.924,1.604l-8.794,5.078C12.643,23.916,12.324,24,11.998,24z M19.099,13.993 c0-1.9-1.284-2.406-3.987-2.763c-2.731-0.361-3.009-0.548-3.009-1.187c0-0.528,0.235-1.233,2.258-1.233 c1.807,0,2.473,0.389,2.747,1.607c0.024,0.115,0.129,0.199,0.247,0.199h1.141c0.071,0,0.138-0.031,0.186-0.081 c0.048-0.054,0.074-0.123,0.067-0.196c-0.177-2.098-1.571-3.076-4.388-3.076c-2.508,0-4.004,1.058-4.004,2.833 c0,1.925,1.488,2.457,3.895,2.695c2.88,0.282,3.103,0.703,3.103,1.269c0,0.983-0.789,1.402-2.642,1.402 c-2.327,0-2.839-0.584-3.011-1.742c-0.02-0.124-0.126-0.215-0.253-0.215h-1.137c-0.141,0-0.254,0.112-0.254,0.253 c0,1.482,0.806,3.248,4.655,3.248C17.501,17.007,19.099,15.91,19.099,13.993z',
    'php' => 'M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 0 1-.305.847c-.143.255-.33.49-.561.703zm4.024.715l.543-2.799c.063-.318.039-.536-.068-.651-.107-.116-.336-.174-.687-.174H11.46l-.704 3.625H9.388l1.23-6.327h1.367l-.327 1.682h1.218c.767 0 1.295.134 1.586.401s.378.7.263 1.299l-.572 2.944h-1.389zm7.597-2.265a2.782 2.782 0 0 1-.305.847c-.143.255-.33.49-.561.703a2.44 2.44 0 0 1-.917.551c-.336.108-.765.164-1.286.164h-1.18l-.327 1.682h-1.378l1.23-6.326h2.649c.797 0 1.378.209 1.744.628.366.417.477 1.001.331 1.751zM17.766 10.207h-.943l-.516 2.648h.838c.557 0 .971-.105 1.242-.314.272-.21.455-.559.551-1.049.092-.47.049-.802-.125-.995s-.524-.29-1.047-.29z',
    'wordpress' => 'M21.469 6.825c.84 1.537 1.318 3.3 1.318 5.175 0 3.979-2.156 7.456-5.363 9.325l3.295-9.527c.615-1.54.82-2.771.82-3.864 0-.405-.026-.78-.07-1.11m-7.981.105c.647-.03 1.232-.105 1.232-.105.582-.075.514-.93-.067-.899 0 0-1.755.135-2.88.135-1.064 0-2.85-.15-2.85-.15-.585-.03-.661.855-.075.885 0 0 .54.061 1.125.09l1.68 4.605-2.37 7.08L5.354 6.9c.649-.03 1.234-.1 1.234-.1.585-.075.516-.93-.065-.896 0 0-1.746.138-2.874.138-.2 0-.438-.008-.69-.015C4.911 3.15 8.235 1.215 12 1.215c2.809 0 5.365 1.072 7.286 2.833-.046-.003-.091-.009-.141-.009-1.06 0-1.812.923-1.812 1.914 0 .89.513 1.643 1.06 2.531.411.72.89 1.643.89 2.977 0 .915-.354 1.994-.821 3.479l-1.075 3.585-3.9-11.61.001.014zM12 22.784c-1.059 0-2.081-.153-3.048-.437l3.237-9.406 3.315 9.087c.024.053.05.101.078.149-1.12.393-2.325.609-3.582.609M1.211 12c0-1.564.336-3.05.935-4.39L7.29 21.709C3.694 19.96 1.212 16.271 1.211 12M12 0C5.385 0 0 5.385 0 12s5.385 12 12 12 12-5.385 12-12S18.615 0 12 0',
    'wix' => 'm0 7.354 2.113 9.292h.801a1.54 1.54 0 0 0 1.506-1.218l1.351-6.34a.171.171 0 0 1 .167-.137c.08 0 .15.058.167.137l1.352 6.34a1.54 1.54 0 0 0 1.506 1.218h.805l2.113-9.292h-.565c-.62 0-1.159.43-1.296 1.035l-1.26 5.545-1.106-5.176a1.76 1.76 0 0 0-2.19-1.324c-.639.176-1.113.716-1.251 1.365l-1.094 5.127-1.26-5.537A1.33 1.33 0 0 0 .563 7.354H0zm13.992 0a.951.951 0 0 0-.951.95v8.342h.635a.952.952 0 0 0 .951-.95V7.353h-.635zm1.778 0 3.158 4.66-3.14 4.632h1.325c.368 0 .712-.181.918-.486l1.756-2.59a.12.12 0 0 1 .197 0l1.754 2.59c.206.305.55.486.918.486h1.326l-3.14-4.632L24 7.354h-1.326c-.368 0-.712.181-.918.486l-1.772 2.617a.12.12 0 0 1-.197 0L18.014 7.84a1.108 1.108 0 0 0-.918-.486H15.77z',
    'shopify' => 'M15.337 23.979l7.216-1.561s-2.604-17.613-2.625-17.73c-.018-.116-.114-.192-.211-.192s-1.929-.136-1.929-.136-1.275-1.274-1.439-1.411c-.045-.037-.075-.057-.121-.074l-.914 21.104h.023zM11.71 11.305s-.81-.424-1.774-.424c-1.447 0-1.504.906-1.504 1.141 0 1.232 3.24 1.715 3.24 4.629 0 2.295-1.44 3.76-3.406 3.76-2.354 0-3.54-1.465-3.54-1.465l.646-2.086s1.245 1.066 2.28 1.066c.675 0 .975-.545.975-.932 0-1.619-2.654-1.694-2.654-4.359-.034-2.237 1.571-4.416 4.827-4.416 1.257 0 1.875.361 1.875.361l-.945 2.715-.02.01zM11.17.83c.136 0 .271.038.405.135-.984.465-2.064 1.639-2.508 3.992-.656.213-1.293.405-1.889.578C7.697 3.75 8.951.84 11.17.84V.83zm1.235 2.949v.135c-.754.232-1.583.484-2.394.736.466-1.777 1.333-2.645 2.085-2.971.193.501.309 1.176.309 2.1zm.539-2.234c.694.074 1.141.867 1.429 1.755-.349.114-.735.231-1.158.366v-.252c0-.752-.096-1.371-.271-1.871v.002zm2.992 1.289c-.02 0-.06.021-.078.021s-.289.075-.714.21c-.423-1.233-1.176-2.37-2.508-2.37h-.115C12.135.209 11.669 0 11.265 0 8.159 0 6.675 3.877 6.21 5.846c-1.194.365-2.063.636-2.16.674-.675.213-.694.232-.772.87-.075.462-1.83 14.063-1.83 14.063L15.009 24l.927-21.166z',
    'js' => 'M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z',
    'bootstrap' => 'M11.77 11.24H9.956V8.202h2.152c1.17 0 1.834.522 1.834 1.466 0 1.008-.773 1.572-2.174 1.572zm.324 1.206H9.957v3.348h2.231c1.459 0 2.232-.585 2.232-1.685s-.795-1.663-2.326-1.663zM24 11.39v1.218c-1.128.108-1.817.944-2.226 2.268-.407 1.319-.463 2.937-.42 4.186.045 1.3-.968 2.5-2.337 2.5H4.985c-1.37 0-2.383-1.2-2.337-2.5.043-1.249-.013-2.867-.42-4.186-.41-1.324-1.1-2.16-2.228-2.268V11.39c1.128-.108 1.819-.944 2.227-2.268.408-1.319.464-2.937.42-4.186-.045-1.3.968-2.5 2.338-2.5h14.032c1.37 0 2.382 1.2 2.337 2.5-.043 1.249.013 2.867.42 4.186.409 1.324 1.098 2.16 2.226 2.268zm-7.927 2.817c0-1.354-.953-2.333-2.368-2.488v-.057c1.04-.169 1.856-1.135 1.856-2.213 0-1.537-1.213-2.538-3.062-2.538h-4.16v10.172h4.181c2.218 0 3.553-1.086 3.553-2.876z',
];
$wdvLogo = function (string $k, string $name = '') use ($wdvLogos): string {
    if (isset($wdvLogos[$k]))
        return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $wdvLogos[$k] . '"/></svg>';
    $l = strtolower(mb_substr($name !== '' ? $name : $k, 0, 1));
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1.5" y="1.5" width="21" height="21" rx="6.5"/><text x="12" y="16.6" text-anchor="middle" class="lg-l">' . htmlspecialchars($l) . '</text></svg>';
};

/* ---------------------------------------------------------------------
   WHAT WE DO — one website card each on the conveyor belt. [title, one line]
   --------------------------------------------------------------------- */
$wdvServices = [
    ['Mobile Responsiveness', 'Your site looks and works perfectly on every phone, tablet and laptop screen.'],
    ['Business Website Development', 'A professional website that builds trust and brings in enquiries.'],
    ['E-commerce Website Development', 'Online stores with catalogue, cart, checkout and order management built in.'],
    ['Shopify & WordPress Development', 'Themes, custom sections and plugins on the platforms you already know.'],
    ['Custom Website & Web Applications', 'Booking systems, portals, dashboards and tools built around your workflow.'],
    ['Landing Page Development', 'Focused, fast pages built for ads and campaigns — made to convert.'],
    ['Website Redesign & Support', 'A fresh look for an outdated site — plus updates, backups and fixes every month.'],
    ['Website Speed Optimization', 'Faster pages for better Google rankings and fewer visitors bouncing.'],
    ['CRM & Payment Gateway Integration', 'Connect Razorpay, Stripe, your CRM and WhatsApp — leads and payments flow in by themselves.'],
];

/* colours of the service cards on the conveyor (they repeat in this order) */
$wdvCardCol = ['#5233ee', '#ff5fb7', '#7fae1d', '#e0a800', '#2f8fd6'];

/* ---------------------------------------------------------------------
   OUR PROJECTS — shown inside the laptop. These six are SAMPLE SLOTS:
   replace them with your real projects (add or remove blocks freely).
   [title, one line on what it does, tool keys from $wdvStack above,
    live link ('' = no link), screenshot ('' = drawn preview), preview style]
   Screenshot: put the image in assets/img/work/ and write 'work/my-site.webp'
   Preview styles (used when there is no screenshot): food, realty, shop, clinic, edu, event
   --------------------------------------------------------------------- */
$wdvProjects = [
    ['Restaurant & café website', 'Menu, table booking and WhatsApp orders', ['php'], '', '', 'food'],
    ['Real-estate listings portal', 'Property search, filters and site-visit enquiries', ['php', 'react'], '', '', 'realty'],
    ['Fashion D2C store', 'Catalogue, cart, checkout and order tracking', ['shopify'], '', '', 'shop'],
    ['Clinic appointment website', 'Doctors, timings and online appointment booking', ['wordpress'], '', '', 'clinic'],
    ['Coaching institute website', 'Courses, results, admissions and lead forms', ['php', 'node'], '', '', 'edu'],
    ['Event & wedding company site', 'Galleries, packages and a quick enquiry flow', ['react', 'node'], '', '', 'event'],
];
/* drawn previews: [headline, button text] */
$wdvPrev = [
    'food' => ['Fresh. Local. Daily.', 'Book a table'],
    'realty' => ['Find your next home.', 'Search'],
    'shop' => ['The new drop is live.', 'Shop now'],
    'clinic' => ['Care, right on time.', 'Book visit'],
    'edu' => ['Crack it this year.', 'Enrol now'],
    'event' => ['Moments, made big.', 'Plan yours'],
];
$wdvSlug = fn(string $t): string => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr($t, ['é' => 'e', '&' => ' ']))), '-');

/* filter buttons in "Our work": only the tools that appear in at least one project */
$wdvUsed = array_values(array_filter(array_keys($wdvStack), function ($k) use ($wdvProjects) {
    foreach ($wdvProjects as $p)
        if (in_array($k, $p[2], true))
            return true;
    return false;
}));
$wdvWhyIcon = ['search', 'zap', 'refresh', 'users'];

require APP_ROOT . '/includes/header.php';
?>
<div class="wv-cols" aria-hidden="true"><i></i><i></i><i></i><i></i></div>

<!-- =====================================================================
     HERO — headline left, a website that builds itself right.
     On scroll the whole hero peels off like a sheet of paper (web-dev.js)
     and the next section is underneath.
     ===================================================================== -->
<div class="wv-peelwrap" data-peel>
    <section class="wv-hero" data-tone="night">
        <div class="container wv-hero-grid">
            <div class="wv-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <div class="wv-chips">
                    <span class="wv-chip lime"><?= icon('code', 'ic ic-xs') ?> Website development</span>
                    <span class="wv-chip ghost"><?= e($s['tag']) ?></span>
                </div>
                <h1 class="wv-h1">
                    <span class="wv-h1-k"><span class="wv-prompt" aria-hidden="true">~/panchkula $</span> Website
                        Development Company in Panchkula<span class="wv-caret" aria-hidden="true"></span></span>
                    <span class="wv-h1-b"><span class="wv-line">Building sites</span> <span class="wv-line">that
                            <em>actually</em></span> <span class="wv-line"><em>convert</em> visitors</span></span>
                </h1>
                <p class="wv-lede"><?= e($s['intro']) ?></p>
                <div class="wv-ctas">
                    <a class="wv-btn lime magnetic" href="#enquire"><?= e($s['cta']) ?>
                        <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
                    <a class="wv-btn ghost" href="#stack">See our tech stack</a>
                </div>
                <a class="wv-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
                    <span class="wv-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span>
                    <span><b><?= e(config('rating')) ?>/5</b> from <?= (int) config('reviews_count') ?>+ Google
                        reviews</span>
                </a>
            </div>

            <!-- the "live build": code types itself on the left, the site appears in the browser -->
            <div class="wv-build" aria-hidden="true" data-build>
                <div class="wv-editor">
                    <div class="wv-win-bar"><i></i><i></i><i></i><span class="wv-tab on">home.php</span><span
                            class="wv-tab">style.css</span></div>
                    <pre
                        class="wv-code"><?php
                        $buildCode = [
                            '«c»// your new website«/»',
                            '<«k»nav«/»> logo · menu · «s»"Call now"«/» </«k»nav«/»>',
                            '<«k»h1«/»>«s»Your brand, online«/»</«k»h1«/»>',
                            '<«k»button«/»>«s»Get a quote«/»</«k»button«/»>',
                            '<«k»section«/» class=«s»"services"«/»> ×3 </«k»section«/»>',
                            '«f»mobile_first«/»(); «f»seo_ready«/»(); «f»fast«/»();',
                            '«f»deploy«/»(«s»"yourbrand.in"«/»); «c»// 🚀«/»',
                        ];
                        foreach ($buildCode as $n => $ln): ?><span class="wv-ln" data-ln="<?= $n ?>"><b><?= $n + 1 ?></b><span class="wv-txt"><?= $wdvCode($ln) ?></span></span><?php endforeach; ?></pre>
                </div>

                <div class="wv-browser">
                    <div class="wv-win-bar"><i></i><i></i><i></i><span class="wv-url"><?= icon('globe', 'ic ic-xs') ?>
                            yourbrand.in</span></div>
                    <div class="wv-site">
                        <div class="pv pv-nav" data-pv="1"><span class="pv-logo"></span><span
                                class="pv-menu"><i></i><i></i><i></i></span><span class="pv-call">Call now</span></div>
                        <div class="pv pv-hero" data-pv="2"><b>Your brand, online</b><span></span><span
                                class="short"></span></div>
                        <div class="pv pv-btn" data-pv="3">Get a quote <?= icon('arrow-right', 'ic ic-xs') ?></div>
                        <div class="pv pv-cards" data-pv="4"><span></span><span></span><span></span></div>
                        <div class="pv pv-badges" data-pv="5"><span><?= icon('smartphone', 'ic ic-xs') ?>
                                Mobile</span><span><?= icon('search', 'ic ic-xs') ?>
                                SEO</span><span><?= icon('zap', 'ic ic-xs') ?> Fast</span></div>
                    </div>
                    <span class="wv-live" data-pv="6"><i></i> Live</span>
                </div>

                <div class="wv-ping" data-ping><span
                        class="wv-ping-ic"><?= icon('inbox', 'ic ic-sm') ?></span><span><b>New enquiry</b><small>from
                            your website · just now</small></span></div>
            </div>
        </div>

        <!-- editor-style status bar: the stack, rolling -->
        <div class="wv-status" aria-hidden="true">
            <span class="wv-st-peel">↙ scroll to peel</span>
            <div class="wv-st-track">
                <div class="wv-st-in">
                    <?php for ($r = 0; $r < 2; $r++): ?>
                        <div class="wv-st-set">
                            <span><b>⎇</b> main</span><span><b>✓</b> build passing</span>
                            <?php foreach ($wdvStack as $t): ?><span><?= e($t[0]) ?></span><?php endforeach; ?>
                            <span>Mobile-first</span><span>SEO-ready</span><span>SSL secured</span><span>30.69°N
                                76.86°E</span><span>UTF-8</span>
                        </div><?php endfor; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
     THE PROBLEM — a site audit console lists what's wrong
     ===================================================================== -->
    <section class="wv-prob" data-tone="paper">
        <div class="container wv-prob-grid">
            <div class="wv-prob-copy">
                <p class="wv-kick"><b>01</b><span>the problem</span></p>
                <h2 class="wv-h2">Why most small business websites <em>don’t work.</em></h2>
                <?php if (!empty($s['problem_note'])): ?>
                    <blockquote class="wv-quote" data-up><?= icon('quote', 'ic') ?>
                        <p><?= e($s['problem_note']) ?></p>
                    </blockquote>
                <?php endif; ?>
            </div>
            <div class="wv-audit" data-audit>
                <div class="wv-win-bar dark"><i></i><i></i><i></i><span class="wv-url">site-audit —
                        your-current-website.com</span></div>
                <div class="wv-audit-body">
                    <p class="wv-audit-run"><span class="t-c">$</span> run audit <span
                            class="wv-dots"><i></i><i></i><i></i></span></p>
                    <ul>
                        <?php foreach ($s['problems'] as $i => $p): ?>
                            <li data-audit-row><span class="wv-fail">✕ Fail</span><span><?= e($p) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="wv-audit-sum" data-audit-row><b><?= count($s['problems']) ?> issues found.</b> All fixable
                        — with the right plan and the right team. <a href="#enquire">Let’s fix them →</a></p>
                </div>
            </div>
        </div>
    </section>
    <canvas class="wv-peel-cv" data-peel-cv aria-hidden="true"></canvas>
</div><!-- /.wv-peelwrap -->



<!-- =====================================================================
     TOOLS WE USE — a little keypad, one key per tool. The keys press
     themselves one after another; tap one to read what we use it for.
     Edit the tools in $wdvStack at the top of this file.
     ===================================================================== -->
<section class="wv-tools" id="stack" data-tone="ink" data-tools>
    <div class="container">
        <div class="wv-tools-head">
            <p class="wv-kick lime"><b>03</b><span>tools we use</span></p>
            <h2 class="wv-h2">The tools behind <em>your site.</em></h2>
            <p>We pick the stack that fits your business — not the other way round. Press a key to see where each one
                shines.</p>
        </div>
        <div class="wv-tools-grid">
            <div class="wv-kpad">
                <div class="wv-kpad-top" aria-hidden="true"><span>HM · tool kit</span><i class="wv-kpad-led"></i></div>
                <div class="wv-kgrid" role="tablist" aria-label="Tools we use">
                    <?php $ti = 0;
                    foreach ($wdvStack as $k => [$name, $logo, $type, $role, $desc, $best, $col]): ?>
                        <button type="button" class="wv-key<?= $ti === 0 ? ' on' : '' ?>" role="tab" id="tk-<?= e($k) ?>"
                            aria-controls="tp-<?= e($k) ?>" aria-selected="<?= $ti === 0 ? 'true' : 'false' ?>"
                            style="--brand:<?= e($col) ?>" data-key="<?= $ti ?>">
                            <span class="wv-key-cap"><span class="wv-key-logo"><?= $wdvLogo($logo, $name) ?></span><span
                                    class="wv-key-name"><?= e($name) ?></span></span>
                        </button>
                        <?php $ti++; endforeach; ?>
                </div>
                <span class="wv-kpad-screw s1" aria-hidden="true"></span><span class="wv-kpad-screw s2"
                    aria-hidden="true"></span><span class="wv-kpad-screw s3" aria-hidden="true"></span><span
                    class="wv-kpad-screw s4" aria-hidden="true"></span>
            </div>
            <div class="wv-tpanels">
                <?php $ti = 0;
                foreach ($wdvStack as $k => [$name, $logo, $type, $role, $desc, $best, $col]): ?>
                    <article class="wv-tp<?= $ti === 0 ? ' on' : '' ?>" role="tabpanel" id="tp-<?= e($k) ?>"
                        aria-labelledby="tk-<?= e($k) ?>" style="--brand:<?= e($col) ?>" data-tp<?= $ti === 0 ? '' : ' hidden' ?>>
                        <p class="wv-tp-cmd" aria-hidden="true"><span>~/stack $</span> open <?= e($k) ?><i
                                class="wv-caret"></i></p>
                        <div class="wv-tp-main">
                            <span class="wv-tp-logo"><?= $wdvLogo($logo, $name) ?></span>
                            <div><small class="wv-tp-type"><?= e($type) ?></small>
                                <h3><?= e($name) ?></h3>
                                <p class="wv-tp-role"><?= e($role) ?></p>
                            </div>
                        </div>
                        <p class="wv-tp-desc"><?= e($desc) ?></p>
                        <p class="wv-best"><small>Best
                                for</small><?php foreach ($best as $b): ?><span><?= e($b) ?></span><?php endforeach; ?></p>
                        <span class="wv-tp-bar" aria-hidden="true"><i></i></span>
                    </article>
                    <?php $ti++; endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     WHAT WE DO — the site factory. One website card per service rolls out
     of the machine on a conveyor belt: it stops on each card, then moves
     on. The arrows, a swipe or the names underneath jump straight to a
     service, so nobody has to wait (web-dev.js).
     Edit the list in $wdvServices at the top of this file.
     ===================================================================== -->
<section class="wv-svc" id="included" data-tone="paper" data-wwd>
    <div class="container">
        <div class="wv-svc-head">
            <p class="wv-kick"><b>02</b><span>what we do</span></p>
            <h2 class="wv-h2">Everything your website needs, <em>made to order.</em></h2>
            <p><?= count($wdvServices) ?> services, one in-house team — watch them roll off the line, or tap through
                them below.</p>
        </div>
        <div class="wv-conv" data-conv aria-hidden="true">
            <svg class="wv-mach" viewBox="0 0 1600 900" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="wvDoor" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#120d20" />
                        <stop offset=".55" stop-color="#1d3a1c" />
                        <stop offset="1" stop-color="#d4f36b" />
                    </linearGradient>
                    <linearGradient id="wvFront" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#4a4268" />
                        <stop offset="1" stop-color="#2c2545" />
                    </linearGradient>
                </defs>
                <rect x="330" y="360" width="210" height="310" fill="url(#wvDoor)" />
                <path d="M190 170 120 120V610L190 670Z" fill="#221c37" />
                <path d="M120 120H570L640 170H190Z" fill="#5d5582" />
                <path d="M190 170H640V670H540V360H330V670H190Z" fill="url(#wvFront)" />
                <path d="M330 360H540" stroke="#d4f36b" stroke-width="3" opacity=".7" />
            </svg>
            <div class="wv-mach-ui">
                <span class="wv-mach-scr"><b>building…</b><i><em></em></i></span>
                <span class="wv-mach-leds"><i></i><i></i><i></i></span>
                <span class="wv-mach-plate">HM · site factory</span>
            </div>
            <svg class="wv-belt" viewBox="0 0 1600 900" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="wvBeltLit" gradientUnits="userSpaceOnUse" x1="430" y1="640" x2="1100" y2="800">
                        <stop offset="0" stop-color="#d4f36b" stop-opacity=".55" />
                        <stop offset="1" stop-color="#d4f36b" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <path class="wv-belt-side" data-belt-side />
                <path class="wv-belt-top" data-belt-top />
                <path class="wv-belt-lit" data-belt-lit fill="url(#wvBeltLit)" />
                <g data-belt-slats></g>
                <g data-belt-rollers></g>
            </svg>
            <?php foreach ($wdvServices as $i => [$t, $d]): ?>
                <div class="wv-cc" data-cc style="--cc:<?= e($wdvCardCol[$i % count($wdvCardCol)]) ?>">
                    <div class="wv-cc-bar"><i></i><i></i><i></i><span></span></div>
                    <div class="wv-cc-body">
                        <b class="wv-cc-n"><?= sprintf('%02d', $i + 1) ?></b>
                        <div class="wv-cc-txt"><strong><?= e($t) ?></strong>
                            <p><?= e($d) ?></p>
                        </div>
                    </div>
                    <span class="wv-cc-foot"></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="wv-wwd-bar" data-wwd-bar hidden>
            <div class="wv-wwd-now">
                <span class="wv-wwd-count"><b data-now-n>01</b> / <?= sprintf('%02d', count($wdvServices)) ?></span>
                <h3 data-now-t><?= e($wdvServices[0][0]) ?></h3>
                <p data-now-d><?= e($wdvServices[0][1]) ?></p>
            </div>
            <div class="wv-wwd-arws">
                <button type="button" class="wv-wwd-arw" data-prev
                    aria-label="Previous service"><?= icon('arrow-left', 'ic') ?></button>
                <button type="button" class="wv-wwd-arw" data-next
                    aria-label="Next service"><?= icon('arrow-right', 'ic') ?></button>
            </div>
        </div>
        <ol class="wv-wwd-list" data-wwd-list>
            <?php foreach ($wdvServices as $i => [$t, $d]): ?>
                <li><button type="button" data-go="<?= $i ?>"
                        aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><span><?= sprintf('%02d', $i + 1) ?></span><b><?= e($t) ?></b></button>
                    <p><?= e($d) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>


<!-- =====================================================================
     OUR WORK — a closed laptop on a desk. Scroll: the lid opens, the view
     turns to face the screen and zooms into it. The projects shown on the
     screen ARE the section below, so once you're "inside" the page simply
     carries on. Scrolling back up plays it in reverse (web-dev.js).
     Without JS / with reduced motion only the projects section shows.
     ===================================================================== -->
<div class="wv-lapwrap" data-lapwrap>
    <section class="wv-lap" data-lap>
        <div class="wv-lap-cap">
            <p class="wv-kick lime"><b>04</b><span>our work</span></p>
            <p class="wv-lap-h">Your brand, <em>built to sell.</em></p>
            <p class="wv-lap-sub">Open it up — and see the websites we’ve shipped.</p>
        </div>
        <div class="wv-lap-zoom" data-lap-zoom aria-hidden="true">
            <div class="wv-lap-persp" data-lap-persp>
                <div class="wv-lap-world" data-lap-world>
                    <div class="wv-mat"><i class="wv-mat-ruler t"></i><i class="wv-mat-ruler l"></i><span
                            class="wv-mat-tag">A2 · 1 cm grid</span></div>
                    <div class="wv-prop wv-note"><b>TODO</b><span>✓ design</span><span>✓ build</span><span>☐ launch
                            🚀</span></div>
                    <div class="wv-prop wv-mug"><i></i></div>
                    <div class="wv-prop wv-phone"><span><i></i>New enquiry</span></div>
                    <div class="wv-base" data-lap-base>
                        <div class="wv-keys"><?php for ($k = 0; $k < 61; $k++): ?>
                                <i<?= $k === 56 ? ' class="sp"' : '' ?>></i><?php endfor; ?>
                        </div>
                        <span class="wv-pad"></span>
                        <span class="wv-base-lip"></span>
                    </div>
                    <div class="wv-lid" data-lap-lid>
                        <div class="wv-lid-back"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="64"
                                height="64"></div>
                        <div class="wv-lid-front"><span class="wv-cam"></span>
                            <div class="wv-screen" data-lap-screen>
                                <div class="wv-vp" data-lap-vp inert></div><i class="wv-screen-off" data-lap-off></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- flat copy of the screen used while zooming (stays sharp) -->
            <div class="wv-lap-flat" data-lap-flat></div>
        </div>
        <p class="wv-lap-hint" aria-hidden="true">scroll to open <span>↓</span></p>
    </section>

    <section class="wv-work" id="work" data-tone="ink" data-work>
        <div class="container">
            <div class="wv-work-head">
                <div>
                    <p class="wv-kick lime"><b>04</b><span>our work</span></p>
                    <h2 class="wv-h2">Websites we’ve <em>shipped.</em></h2>
                </div>
                <p class="wv-work-ls"><span>$</span> ls ~/projects <i>→ <?= count($wdvProjects) ?> items</i></p>
            </div>
            <div class="wv-work-filter" role="group" aria-label="Filter projects by technology" data-work-filter>
                <button type="button" class="on" aria-pressed="true" data-filter="all">All</button>
                <?php foreach ($wdvUsed as $k): ?><button type="button" aria-pressed="false"
                        data-filter="<?= e($k) ?>"><?= e($wdvStack[$k][0]) ?></button><?php endforeach; ?>
            </div>
            <div class="wv-work-grid">
                <?php foreach ($wdvProjects as $i => [$pt, $pd, $ptech, $purl, $pshot, $pstyle]):
                    $pv = $wdvPrev[$pstyle] ?? $wdvPrev['food'];
                    $host = $purl ? preg_replace('~^https?://(www\.)?~', '', rtrim($purl, '/')) : $wdvSlug($pt) . '.in'; ?>
                    <article class="wv-proj<?= $i % 2 ? ' alt' : '' ?>" data-proj="<?= e(implode(' ', $ptech)) ?>">
                        <?= $purl ? '<a class="wv-proj-win" href="' . e($purl) . '" target="_blank" rel="noopener">' : '<div class="wv-proj-win">' ?>
                        <div class="wv-win-bar"><i></i><i></i><i></i><span class="wv-url"><?= icon('globe', 'ic ic-xs') ?>
                                <?= e($host) ?></span></div>
                        <div class="wv-proj-shot">
                            <?php if ($pshot): ?>
                                <img src="<?= e(img($pshot)) ?>" alt="<?= e($pt) ?> — website screenshot" loading="lazy">
                            <?php else: ?>
                                <div class="pj pj-<?= e($pstyle) ?>" aria-hidden="true">
                                    <div class="pj-page">
                                        <span class="pj-nav"><i
                                                class="pj-logo"></i><i></i><i></i><i></i><b><?= e($pv[1]) ?></b></span>
                                        <span class="pj-hero"><strong><?= e($pv[0]) ?></strong><i></i><i
                                                class="s"></i><b><?= e($pv[1]) ?> →</b><em></em></span>
                                        <span class="pj-grid"><i></i><i></i><i></i><i></i></span>
                                        <span class="pj-row"><i></i><i></i></span>
                                        <span class="pj-grid two"><i></i><i></i><i></i><i></i></span>
                                        <span class="pj-foot"><i></i><i></i><i></i></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?= $purl ? '</a>' : '</div>' ?>
                        <div class="wv-proj-meta">
                            <span class="wv-proj-n"><?= sprintf('%02d', $i + 1) ?></span>
                            <div>
                                <h3><?= e($pt) ?></h3>
                                <p><?= e($pd) ?></p>
                                <ul class="wv-proj-tech"><?php foreach ($ptech as $tk):
                                    if (isset($wdvStack[$tk])): ?>
                                            <li><?= e($wdvStack[$tk][0]) ?></li><?php endif; endforeach; ?>
                                </ul>
                            </div>
                            <?php if ($purl): ?><a class="wv-proj-go" href="<?= e($purl) ?>" target="_blank" rel="noopener"
                                    aria-label="Visit <?= e($pt) ?>"><?= icon('arrow-up-right', 'ic ic-sm') ?></a><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="wv-work-empty" data-work-empty hidden>New projects on this stack are on the way — <a
                    href="#enquire">yours could be next →</a></p>
        </div>
    </section>
</div><!-- /.wv-lapwrap -->

<!-- =====================================================================
     WHY CHOOSE US — rating + four reasons
     ===================================================================== -->
<section class="wv-why" data-tone="violet">
    <div class="container wv-why-grid">
        <div class="wv-why-side">
            <p class="wv-kick cream"><b>05</b><span>why hashtag media</span></p>
            <h2 class="wv-h2">
                <?= e($s['why_title'] === 'Why Choose Us' ? 'Why choose' : $s['why_title']) ?><?php if ($s['why_title'] === 'Why Choose Us'): ?>
                    <em>us.</em><?php endif; ?></h2>
            <div class="wv-score">
                <b><?= e(config('rating')) ?></b><span><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?><small>Rated by
                        <?= (int) config('reviews_count') ?>+ clients on Google · Panchkula since
                        <?= (int) config('since') ?></small></span></div>
        </div>
        <ul class="wv-why-list">
            <?php foreach ($s['why'] as $i => $w): ?>
                <li data-up><span class="wv-why-ic"><?= icon($wdvWhyIcon[$i] ?? 'check-circle', 'ic') ?></span><span
                        class="wv-why-n"><?= sprintf('%02d', $i + 1) ?></span>
                    <p><?= e($w) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<div class="wv-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     ENQUIRY
     ===================================================================== -->
<section class="wv-enq" id="enquire" data-tone="night">
    <div class="container wv-enq-grid">
        <div class="wv-enq-copy">
            <p class="wv-kick lime"><b>06</b><span>custom quote</span></p>
            <h2 class="wv-h2">Let’s build your <em>new website.</em></h2>
            <p>Share a few details and our <?= e(strtolower($team['name'])) ?> team will get back with a plan and a
                custom quote for <?= e($s['name']) ?>.</p>
            <ul>
                <li><?= icon('check-circle', 'ic ic-sm') ?> No fixed packages — priced to your goals</li>
                <li><?= icon('check-circle', 'ic ic-sm') ?> A dedicated team from day one</li>
                <li><?= icon('check-circle', 'ic ic-sm') ?> Clients across Panchkula, Tricity &amp; pan India</li>
            </ul>
        </div>
        <?= enquiry_form(['id' => 'enquire-form', 'service' => $s['name'], 'page' => $s['name'], 'button' => $s['cta']]) ?>
    </div>
</section>

<?php if ($related): ?>
    <section class="wv-rel" data-tone="night">
        <div class="container">
            <p class="wv-kick lime"><b>07</b><span>related</span></p>
            <h2 class="wv-h2">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
            <div class="svc-grid"><?php foreach ($related as $k => $r)
                echo svc_card($k, $r); ?></div>
        </div>
    </section>
   
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>