<?php
/**
 * Shared academics stage configs — Pre-Primary through Higher Secondary.
 *
 * Imagery rules:
 * - hero: stage identity only
 * - portrait: one learning-section photo (never reuse hero)
 * - scene: one full-bleed moment with a real caption
 * - experience images: only for lived programme moments (not admissions FAQs)
 *
 * @return array<string, array<string, mixed>>
 */

return [
    'pre-primary' => [
        'slug'        => 'pre-primary',
        'label'       => 'Pre-Primary',
        'kicker'      => 'Academics · Pre-Primary',
        'title'       => 'Pre-Primary',
        'lede'        => 'Early Childhood Education Development (ECED) focuses on engaging young children through diverse activities like story time readings, indoor/outdoor games, sing-alongs, coloring, and team sports.',
        'meta'        => ['ECED', '2.5 – 5.5 years'],
        'hero_image'  => 'home/pre-primary.jpg',
        'portrait'    => [
            'image'   => 'home/creativity.jpg',
            'alt'     => 'Pre-Primary pupils during art class at Nasra School',
            'caption' => 'Nasra School provides art classes for free-hand creativity and engaging music sessions led by a skilled piano/keyboard teacher.',
        ],
        'scene'       => [
            'image'   => 'home/sportsmanship.jpg',
            'alt'     => 'Sports and team spirit at Nasra School',
            'eyebrow' => 'Pre-Primary Sports',
            'title'   => 'Holistic education for balanced excellence',
            'copy'    => 'Our annual Pre-Primary Sports Day is a much anticipated event with its team races, awe-inspiring PT displays and all around ebullient performances.',
        ],
        'levels'      => [
            'eyebrow' => 'Pre-Primary levels',
            'title'   => 'Pre-Primary levels',
            'lead'    => 'Age bands that guide placement across the Pre-Primary programme.',
            'items'   => [
                ['ages' => '2.5 years – 3.5 years', 'label' => '2.5 years – 3.5 years', 'copy' => ''],
                ['ages' => '3.5 years – 4.5 years', 'label' => '3.5 years – 4.5 years', 'copy' => ''],
                ['ages' => '4.5 years – 5.5 years', 'label' => '4.5 years – 5.5 years', 'copy' => ''],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Our learning model & facilities',
            'title'   => 'Our learning model & facilities',
            'script'  => 'Early Childhood Education Development',
            'paras'   => [
                'Early Childhood Education Development (ECED) focuses on engaging young children through diverse activities like story time readings, indoor/outdoor games, sing-alongs, coloring, and team sports. Our vibrant classrooms feature educational toys, puzzles, and books in designated reading corners, creating an interactive and enjoyable learning environment.',
                'Nasra School provides art classes for free-hand creativity and engaging music sessions led by a skilled piano/keyboard teacher. Our annual pre-primary concert offers young pupils the opportunity to showcase their talents live on stage, fostering confidence from a tender age. Nasra School offers captivating outdoor amenities to stimulate imagination and promote healthy physical growth, including a sandbox, swings, and a climbing set.',
            ],
            'items'   => [
                ['fa-book-open', 'Story time & reading corners', 'Story time readings with books in designated reading corners.'],
                ['fa-puzzle-piece', 'Toys & puzzles', 'Vibrant classrooms feature educational toys and puzzles.'],
                ['fa-palette', 'Art for free-hand creativity', 'Art classes for free-hand creativity.'],
                ['fa-music', 'Music & keyboard', 'Engaging music sessions led by a skilled piano/keyboard teacher.'],
                ['fa-tree', 'Outdoor amenities', 'Sandbox, swings, and a climbing set for healthy physical growth.'],
                ['fa-masks-theater', 'Annual pre-primary concert', 'Young pupils showcase their talents live on stage.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Diverse Pre-Primary experiences',
            'title'   => 'Diverse Pre-Primary experiences',
            'lead'    => 'Nasra School emphasizes holistic education for balanced excellence, promoting physical activities to cultivate both a healthy body and a curious mind.',
            'items'   => [
                [
                    'eyebrow' => 'Pre-Primary Sports',
                    'title'   => 'Sports & games',
                    'copy'    => 'Remaining true to its approach of holistic education for attaining balanced excellence, the Nasra School curriculum encourages participation in a variety of physical activities, to develop a lithe body as well as an agile and curious mind. For our pre-primary section, we offer a multitude of fun and exciting sports and games, in the form of both individual and group activities to foster team spirit, respect and cooperation amongst peers. A professional karate teacher hosts bi-weekly sessions for students of Nasra School Senior Prep. Our annual Pre-Primary Sports Day is a much anticipated event with its team races, awe-inspiring PT displays and all around ebullient performances.',
                    'tag'     => 'Sports Day · PT displays · Karate',
                    'image'   => 'home/sports-girl.jpg',
                    'alt'     => 'Sports at Nasra School',
                ],
                [
                    'eyebrow' => 'Year’s end',
                    'title'   => 'Pre-Primary Annual Project Day',
                    'copy'    => 'Our Annual Project Day at the end of each academic year offers a wondrous opportunity for our Pre-Primary pupils to display various projects created pertaining to art, math and science. Their creativity, imagination and strenuous efforts reflect the year-long learning and rapid progress encouraged by our ECED program. Visitors including parents, management and staff are welcome to join us in our appreciation of the students, as well as to observe the nurturing learning environment provided by Nasra School and its exceptional faculty.',
                    'tag'     => 'Art · Math · Science',
                    'image'   => 'facilities/library.webp',
                    'alt'     => 'Project work celebrated at Nasra School',
                ],
            ],
        ],
        'admit'       => [
            'title' => 'Pre-Primary admissions',
            'copy'  => 'Before enrolling in Nasra School\'s Pre-Primary Program, each child must undergo a test along with an interview of the parents. Socialization skills of the child are considered. Please see the Admissions page for more details.',
        ],
        'cta'         => [
            'title' => 'Questions about Pre-Primary?',
            'copy'  => 'Please see the Admissions page for more details, or contact Nasra School.',
        ],
    ],

    'primary' => [
        'slug'        => 'primary',
        'label'       => 'Primary',
        'kicker'      => 'Academics · Primary',
        'title'       => 'The years that make everything after possible',
        'lede'        => 'Ages 5–9 — literacy, numeracy and key skills, with cognitive, social, physical and moral growth kept in the same conversation.',
        'meta'        => ['Ages 5–9', 'Class 1+', 'Holistic'],
        'hero_image'  => 'home/primary.jpg',
        'portrait'    => [
            'image'   => 'facilities/digital-learning.jpg',
            'alt'     => 'Primary-age Nasra students working at computers',
            'caption' => 'Literacy, numeracy and key skills share the same foundation — including confidence with tools of modern learning.',
        ],
        'scene'       => [
            'image'   => 'home/leadership.jpg',
            'alt'     => 'Nasra students presenting with confidence at the podium',
            'eyebrow' => 'Whole-child Primary',
            'title'   => 'Cognitive, social, physical, moral',
            'copy'    => 'We treat character and classroom skill as one programme — so children leave Primary ready for Secondary, not only tested for it.',
        ],
        'subjects'    => [
            'eyebrow' => 'Primary curriculum',
            'title'   => 'Subjects we teach',
            'items'   => ['English', 'Urdu', 'Math', 'Science', 'Social Studies', 'Sindhi', 'General Knowledge', 'Islamiat'],
        ],
        'levels'      => [
            'eyebrow' => 'Age band',
            'title'   => '5 years – 9 years',
            'lead'    => 'Primary years that establish the habits and skills every later stage builds on.',
            'items'   => [
                ['ages' => 'Languages', 'label' => 'English, Urdu & Sindhi', 'copy' => 'Communication and literacy across the languages that shape classroom and community life.'],
                ['ages' => 'Core skills', 'label' => 'Math & Science', 'copy' => 'Numeracy and scientific curiosity as everyday tools, not one-off tests.'],
                ['ages' => 'World & values', 'label' => 'Studies & Islamiat', 'copy' => 'Social Studies, General Knowledge and Islamiat — place, belonging and moral grounding.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Primary education objectives',
            'title'   => 'A foundation for lifelong success',
            'script'  => 'Cognitive · Social · Physical · Moral',
            'paras'   => [
                'Our primary curriculum focuses on establishing a strong foundation for students. Embracing a holistic approach, we nurture cognitive, social, physical, and moral development.',
                'Our emphasis on literacy, numeracy, and key skills ensures a well-rounded education, setting the stage for lifelong success.',
            ],
            'items'   => [
                ['fa-brain', 'Cognitive', 'Thinking skills that grow with every lesson.'],
                ['fa-users', 'Social', 'Learning to work with others with respect and care.'],
                ['fa-person-running', 'Physical', 'Healthy bodies supporting ready minds.'],
                ['fa-heart', 'Moral', 'Character and values alongside academics.'],
                ['fa-book-open', 'Literacy', 'Reading and writing confidence in English and Urdu.'],
                ['fa-calculator', 'Numeracy', 'Number sense that carries into Secondary and beyond.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Primary admissions',
            'title'   => 'How entry works',
            'lead'    => 'Open for Class 1; advanced classes considered by need and seat availability.',
            'items'   => [
                ['eyebrow' => 'Entry point', 'title' => 'Class 1', 'copy' => 'Nasra School is open for admissions for students of Class 1.', 'tag' => 'Primary'],
                ['eyebrow' => 'Advanced classes', 'title' => 'Need & seats', 'copy' => 'Students belonging to more advanced classes may be considered based on need and availability of open seats.', 'tag' => 'Case by case'],
                ['eyebrow' => 'Next step', 'title' => 'Talk to admissions', 'copy' => 'Contact us for relevant details and Admissions Office information for your preferred campus.', 'tag' => 'Enquire'],
            ],
        ],
        'admit'       => [
            'title' => 'Primary admissions',
            'copy'  => 'Nasra School is open for admissions for students of Class 1. Students belonging to more advanced classes may be considered based on need and availability of open seats.',
        ],
        'cta'         => [
            'title' => 'Questions about Primary?',
            'copy'  => 'Reach the Admissions Office or explore campus life across Nasra.',
        ],
    ],

    'secondary' => [
        'slug'        => 'secondary',
        'label'       => 'Secondary',
        'kicker'      => 'Academics · Secondary',
        'title'       => 'Breadth first — then a path that fits',
        'lede'        => 'Ages 10.5–15.5 — a wide subject map, then room to lean scientific or general, keeping higher-education options open.',
        'meta'        => ['Ages 10.5–15.5', 'Class 6+', 'Specialisation'],
        'hero_image'  => 'home/secondary.jpg',
        'portrait'    => [
            'image'   => 'facilities/computer-lab.webp',
            'alt'     => 'Secondary students in a Nasra computing and robotics session',
            'caption' => 'Computer Science sits beside art, music and community service — breadth first, then a path that fits.',
        ],
        'scene'       => [
            'image'   => 'facilities/stem.webp',
            'alt'     => 'STEM and robotics learning across Nasra Secondary',
            'eyebrow' => 'Specialisation begins',
            'title'   => 'Scientific preference or general path',
            'copy'    => 'Secondary keeps the map wide, then helps each learner choose depth — without closing doors to university routes they have not yet imagined.',
        ],
        'subjects'    => [
            'eyebrow' => 'Secondary curriculum',
            'title'   => 'Subjects we teach',
            'items'   => ['Computer Science', 'Social Studies (History & Geography)', 'Art', 'Music', 'Community Service'],
        ],
        'levels'      => [
            'eyebrow' => 'Age band',
            'title'   => '10.5 years – 15.5 years',
            'lead'    => 'Secondary years that broaden understanding and open paths to specialisation.',
            'items'   => [
                ['ages' => 'Overview', 'label' => 'Broad curriculum', 'copy' => 'A comprehensive overview of subjects so learners see the map before they choose a deeper track.'],
                ['ages' => 'Science path', 'label' => 'Scientific preference', 'copy' => 'Opportunities for specialisation that favour scientific subject preferences.'],
                ['ages' => 'General path', 'label' => 'General preference', 'copy' => 'Pathways that favour general subject preferences — paving the way for diverse higher education options.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Secondary education objectives',
            'title'   => 'Breadth, then focus',
            'script'  => 'Overview · Specialisation · Higher education',
            'paras'   => [
                'Our curriculum provides learners with a comprehensive overview of subjects, fostering a broad understanding.',
                'Simultaneously, it offers opportunities for specialization, catering to both scientific and general subject preferences, paving the way for diverse higher education options.',
            ],
            'items'   => [
                ['fa-laptop-code', 'Computer Science', 'Digital fluency as part of Secondary learning.'],
                ['fa-map', 'History & Geography', 'Social Studies that situate students in place and time.'],
                ['fa-palette', 'Art', 'Creative practice alongside academic stretch.'],
                ['fa-music', 'Music', 'Expression and discipline through sound and performance.'],
                ['fa-handshake', 'Community Service', 'Learning that looks beyond the self.'],
                ['fa-graduation-cap', 'Higher education options', 'Subject choices that keep university pathways open.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Secondary admissions',
            'title'   => 'How entry works',
            'lead'    => 'Open for Class 6; advanced classes considered by need and seat availability.',
            'items'   => [
                ['eyebrow' => 'Entry point', 'title' => 'Class 6', 'copy' => 'At the Secondary level, Nasra School is open for admissions for students of Class 6.', 'tag' => 'Secondary'],
                ['eyebrow' => 'Advanced classes', 'title' => 'Need & seats', 'copy' => 'Students belonging to more advanced classes may be considered based on need and availability of open seats.', 'tag' => 'Case by case'],
                ['eyebrow' => 'Next step', 'title' => 'Talk to admissions', 'copy' => 'Contact us for relevant details and Admissions Office information for your preferred campus.', 'tag' => 'Enquire'],
            ],
        ],
        'admit'       => [
            'title' => 'Secondary admissions',
            'copy'  => 'At the Secondary level of education, Nasra School is open for admissions for students of Class 6. Students belonging to more advanced classes may be considered based on need and availability of open seats.',
        ],
        'cta'         => [
            'title' => 'Questions about Secondary?',
            'copy'  => 'Reach the Admissions Office or continue to Higher Secondary when you are ready.',
        ],
    ],

    'higher-secondary' => [
        'slug'        => 'higher-secondary',
        'label'       => 'Higher Secondary',
        'kicker'      => 'Academics · Higher Secondary',
        'title'       => 'AKU-EB HSSC — built for university life',
        'lede'        => 'The Aga Khan University Examination Board’s Higher Secondary School Certificate — conceptual learning and higher-order skills for the next decade, not only the next paper.',
        'meta'        => ['AKU-EB HSSC', '2 years', '4 + 3 subjects'],
        'hero_image'  => 'home/higher-secondary.jpg',
        'portrait'    => [
            'image'   => 'facilities/robotics-lab.jpg',
            'alt'     => 'Higher Secondary students in a focused digital learning lab',
            'caption' => 'Elective combinations are chosen once — then practised with the seriousness of a university pathway.',
        ],
        'scene'       => [
            'image'   => 'facilities/digital-learning.jpg',
            'alt'     => 'Students engaged in computer studies at Nasra School',
            'eyebrow' => '21st-century readiness',
            'title'   => 'Conceptual learning, higher-order skill',
            'copy'    => 'AKU-EB HSSC emphasises application over rote recall — the same muscle students need in university seminars, labs, and professional life.',
        ],
        'subjects'    => [
            'eyebrow' => 'Choice of subjects',
            'title'   => 'Elective options',
            'items'   => ['Civics', 'Computer Science', 'Economics', 'Education', 'Geography', 'Math', 'Islamic Studies', 'Islamic History', 'English Literature', 'Psychology', 'Sociology', 'Statistics', 'Urdu Literature', 'Fine Arts'],
        ],
        'levels'      => [
            'eyebrow' => 'Programme structure',
            'title'   => 'Four compulsory · three electives',
            'lead'    => 'HSSC students undertake examinations for four compulsory and three elective subjects over two years. All subjects are examined twice; electives are chosen once for the qualification.',
            'items'   => [
                ['ages' => 'Compulsory', 'label' => 'Four core subjects', 'copy' => 'Shared requirements every HSSC student completes across the two-year programme.'],
                ['ages' => 'Electives', 'label' => 'Three choices', 'copy' => 'Elective subjects are chosen once during the qualification — shaping science, commerce-leaning or humanities pathways.'],
                ['ages' => 'Assessment', 'label' => 'Examined twice', 'copy' => 'NOTE: all subjects are examined twice during the two years of study.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'HSSC objectives',
            'title'   => 'Ready for university and professional life',
            'script'  => 'Conceptual learning · Higher-order skills',
            'paras'   => [
                'The Aga Khan University Examination Board’s Higher Secondary School Certificate (AKU-EB HSSC) Program offers a strong platform to students for success in university education and professional life.',
                'It emphasizes application of conceptual learning and further development of higher order cognitive skills, hence preparing students for success in the 21st century.',
            ],
            'items'   => [
                ['fa-atom', 'Physics / Math / Stats', 'Science-leaning combinations for engineering and related futures.'],
                ['fa-chart-line', 'Economics / Math / Stats', 'Analytical sets for commerce and quantitative paths.'],
                ['fa-laptop-code', 'Economics / Math / Comp Sci', 'Business-minded computing alongside maths and economics.'],
                ['fa-flask', 'Physics / Math / Comp Sci', 'STEM combinations with computing depth.'],
                ['fa-square-root-variable', 'Math / Stats / Comp Sci', 'Data and computing-forward elective sets.'],
                ['fa-trophy', 'Academic excellence', 'Each year Nasra School students attain strong results — a testament to exceptional teaching faculty.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Results & recognition',
            'title'   => 'Excellence, year after year',
            'lead'    => 'Nasra School students continue to attain academic excellence; many have achieved high positions under dedicated faculty guidance.',
            'items'   => [
                [
                    'eyebrow' => 'Board',
                    'title'   => 'AKU-EB HSSC',
                    'copy'    => 'Concept-based assessment aligned with national curriculum standards and transparent marking.',
                    'tag'     => 'AKU-EB',
                    'image'   => 'home/legacy-award.png',
                    'alt'     => 'Nasra School plaque marking 75+ years of excellence',
                ],
                [
                    'eyebrow' => 'Electives',
                    'title'   => 'Wide choice',
                    'copy'    => 'Civics, Comp Sci, Economics, Education, Geography, Math, Islamic Studies, Islamic History, English Literature, Psychology, Sociology, Statistics, Urdu Literature, Fine Arts.',
                    'tag'     => 'Options',
                    'image'   => 'facilities/stem.webp',
                    'alt'     => 'STEM elective pathways for Higher Secondary students',
                ],
                [
                    'eyebrow' => 'Outcome',
                    'title'   => 'University ready',
                    'copy'    => 'A platform built for success in university education and professional life in the 21st century.',
                    'tag'     => 'Next step',
                    'image'   => 'home/leadership.jpg',
                    'alt'     => 'Higher Secondary students presenting with confidence',
                ],
            ],
        ],
        'admit'       => [
            'title' => 'Higher Secondary enquiry',
            'copy'  => 'For HSSC stream availability, elective combinations and campus capacity, contact the Admissions Office at your preferred campus.',
        ],
        'cta'         => [
            'title' => 'Questions about Higher Secondary?',
            'copy'  => 'Ask about compulsory and elective combinations, or explore how Nasra connects to university pathways.',
        ],
    ],
];
