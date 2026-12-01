<?php
/**
 * Shared academics stage configs — Pre-Primary through Higher Secondary.
 *
 * @return array<string, array<string, mixed>>
 */

return [
    'pre-primary' => [
        'slug'        => 'pre-primary',
        'label'       => 'Pre-Primary',
        'kicker'      => 'Academics · Pre-Primary',
        'title'       => 'Where first steps become lifelong love of learning',
        'lede'        => 'Early Childhood Education Development (ECED) at Nasra — play, stories, art, music and outdoor wonder for ages 2.5 to 5.5.',
        'meta'        => ['ECED', 'Ages 2.5–5.5', 'Play-based'],
        'hero_image'  => 'home/pre-primary.jpg',
        'levels'      => [
            'eyebrow' => 'Pre-Primary levels',
            'title'   => 'Three years of growing readiness',
            'lead'    => 'Each band meets children where they are — never rushed, always invited to explore.',
            'items'   => [
                ['ages' => '2.5 – 3.5 years', 'label' => 'Junior Prep', 'copy' => 'Gentle beginnings — curiosity, language play, and settling into school with warmth and routine.'],
                ['ages' => '3.5 – 4.5 years', 'label' => 'Middle Prep', 'copy' => 'Growing independence through stories, songs, shared play, and early literacy & numeracy foundations.'],
                ['ages' => '4.5 – 5.5 years', 'label' => 'Senior Prep', 'copy' => 'Ready for Primary — confidence on stage and field, richer projects, and bi-weekly karate for grit and focus.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Learning model & facilities',
            'title'   => 'ECED that feels like joy',
            'script'  => 'Curious minds, caring hands',
            'paras'   => [
                'Early Childhood Education Development focuses on engaging young children through story-time readings, indoor and outdoor games, sing-alongs, colouring, and team sports. Vibrant classrooms feature educational toys, puzzles, and books in designated reading corners — an interactive, enjoyable start to school life.',
                'Free-hand art classes and music sessions with a skilled piano / keyboard teacher prepare pupils for the annual pre-primary concert, where they showcase talent live on stage and grow confidence from a tender age.',
            ],
            'items'   => [
                ['fa-book-open', 'Story corners', 'Dedicated reading spaces with books that invite wonder every day.'],
                ['fa-puzzle-piece', 'Toys & puzzles', 'Hands-on classrooms stocked for exploration, not just desk work.'],
                ['fa-palette', 'Art for free hand', 'Open-ended creativity that builds fine motor skill and voice.'],
                ['fa-music', 'Music & keyboard', 'Engaging sessions with a skilled piano / keyboard teacher.'],
                ['fa-tree', 'Outdoor play', 'Sandbox, swings, and climbing sets that grow strong bodies.'],
                ['fa-masks-theater', 'Annual concert', 'Young pupils take the stage early — building presence and pride.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Diverse experiences',
            'title'   => 'Body, mind, and stage',
            'lead'    => 'Holistic education for balanced excellence — physical activity, focus, and creative showcases.',
            'items'   => [
                ['eyebrow' => 'Holistic growth', 'title' => 'Sports & games', 'copy' => 'Individual and group play that builds a lithe body and a curious mind — team spirit, respect, and cooperation from the start. The annual Pre-Primary Sports Day brings team races, PT displays, and joyful performances families remember.', 'tag' => 'Sports Day · PT displays'],
                ['eyebrow' => 'Senior Prep', 'title' => 'Karate', 'copy' => 'A professional karate teacher hosts bi-weekly sessions for Senior Prep students — discipline, coordination, and confidence in equal measure.', 'tag' => 'Bi-weekly sessions'],
                ['eyebrow' => 'Year’s end', 'title' => 'Annual Project Day', 'copy' => 'Art, maths, and science projects on display — creativity and year-long progress from our ECED programme. Parents, management, and staff are welcome to celebrate with us.', 'tag' => 'Art · Maths · Science'],
            ],
        ],
        'admit'       => [
            'title' => 'Joining Pre-Primary',
            'copy'  => 'Before enrolment, each child sits a short assessment and parents attend an interview. Socialisation skills are considered carefully so every child lands in the right room.',
        ],
        'cta'         => [
            'title' => 'Questions about Pre-Primary?',
            'copy'  => 'Talk to our team or explore how Nasra has grown since 1949.',
        ],
    ],

    'primary' => [
        'slug'        => 'primary',
        'label'       => 'Primary',
        'kicker'      => 'Academics · Primary',
        'title'       => 'Strong foundations for lifelong success',
        'lede'        => 'Ages 5–9 — literacy, numeracy, and key skills in a holistic classroom that grows mind, body, character and heart.',
        'meta'        => ['Ages 5–9', 'Class 1+', 'Holistic'],
        'hero_image'  => 'home/primary.jpg',
        'levels'      => [
            'eyebrow' => 'Primary curriculum',
            'title'   => 'Subjects that build the base',
            'lead'    => 'A balanced timetable that opens language, number, world knowledge and faith with care.',
            'items'   => [
                ['ages' => 'Core languages', 'label' => 'English & Urdu', 'copy' => 'Reading, writing and speaking confidence in both English and Urdu from the first years.'],
                ['ages' => 'Thinking tools', 'label' => 'Math & Science', 'copy' => 'Number sense, inquiry and hands-on science that make ideas stick beyond the textbook.'],
                ['ages' => 'World & faith', 'label' => 'Studies & Islamiat', 'copy' => 'Social Studies, Sindhi, General Knowledge and Islamiat — identity, place and values together.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Primary objectives',
            'title'   => 'A foundation that holds',
            'script'  => 'Literacy · Numeracy · Character',
            'paras'   => [
                'Our primary curriculum focuses on establishing a strong foundation for students. Embracing a holistic approach, we nurture cognitive, social, physical and moral development.',
                'Emphasis on literacy, numeracy and key skills ensures a well-rounded education — setting the stage for lifelong success beyond these classrooms.',
            ],
            'items'   => [
                ['fa-brain', 'Cognitive growth', 'Concept-led lessons that stretch thinking, not just memory.'],
                ['fa-users', 'Social skills', 'Collaboration, respect and friendship practised every day.'],
                ['fa-person-running', 'Physical vitality', 'Play and movement woven into a healthy school rhythm.'],
                ['fa-heart', 'Moral compass', 'Values and care for others as part of academic life.'],
                ['fa-language', 'Languages', 'English, Urdu and Sindhi for voice across communities.'],
                ['fa-globe', 'General knowledge', 'Curiosity about the world beyond the school gate.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Subject map',
            'title'   => 'What Primary covers',
            'lead'    => 'English, Urdu, Math, Science, Social Studies, Sindhi, General Knowledge and Islamiat.',
            'items'   => [
                ['eyebrow' => 'Entry', 'title' => 'Class 1 admissions', 'copy' => 'Nasra School is open for admissions for students of Class 1. Pupils for more advanced primary classes may be considered based on need and seat availability.', 'tag' => 'Class 1 focus'],
                ['eyebrow' => 'Approach', 'title' => 'Holistic classrooms', 'copy' => 'Teachers balance academic stretch with social and emotional growth so children feel known, not processed.', 'tag' => 'Whole-child'],
                ['eyebrow' => 'Pathway', 'title' => 'Ready for Secondary', 'copy' => 'By the end of Primary, students carry literacy, numeracy and confidence into the next stage of Nasra learning.', 'tag' => 'Next step'],
            ],
        ],
        'admit'       => [
            'title' => 'Joining Primary',
            'copy'  => 'Admissions are open for Class 1. Advanced classes may be considered when seats allow. Contact a campus admissions office for the current process and schedule.',
        ],
        'cta'         => [
            'title' => 'Questions about Primary?',
            'copy'  => 'Reach the admissions team or learn more about life across our campuses.',
        ],
    ],

    'secondary' => [
        'slug'        => 'secondary',
        'label'       => 'Secondary',
        'kicker'      => 'Academics · Secondary',
        'title'       => 'Breadth today, specialisation tomorrow',
        'lede'        => 'Ages 10.5–15.5 — a comprehensive subject overview with room to lean into science or general pathways toward higher education.',
        'meta'        => ['Ages 10.5–15.5', 'Class 6+', 'AKU-EB pathway'],
        'hero_image'  => 'home/secondary.jpg',
        'levels'      => [
            'eyebrow' => 'Secondary curriculum',
            'title'   => 'Wide view, clear choices',
            'lead'    => 'Learners gain breadth across subjects while discovering where they want to go deeper.',
            'items'   => [
                ['ages' => 'Core', 'label' => 'Languages & maths', 'copy' => 'English, Urdu and mathematics stay central — communication and quantitative confidence for every path.'],
                ['ages' => 'Inquiry', 'label' => 'Sciences & computing', 'copy' => 'Science and Computer Science build experimental habit and digital fluency for a changing world.'],
                ['ages' => 'Expression', 'label' => 'Humanities & arts', 'copy' => 'Social Studies (History & Geography), Art, Music and Community Service grow perspective and empathy.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'Secondary objectives',
            'title'   => 'Overview with room to specialise',
            'script'  => 'Broad understanding · Focused options',
            'paras'   => [
                'Our curriculum provides learners with a comprehensive overview of subjects, fostering a broad understanding. Simultaneously, it offers opportunities for specialisation — catering to both scientific and general subject preferences.',
                'That balance paves the way for diverse higher education options, whether students lean toward STEM, commerce pathways or the humanities.',
            ],
            'items'   => [
                ['fa-flask', 'Scientific preference', 'Lab-minded learners deepen science and computing with conceptual stretch.'],
                ['fa-landmark', 'General preference', 'Humanities, social studies and expression for civic and creative futures.'],
                ['fa-laptop-code', 'Computer Science', 'Practical digital skills alongside academic computing foundations.'],
                ['fa-map', 'History & Geography', 'Context for citizenship — place, past and people.'],
                ['fa-palette', 'Art & Music', 'Creative practice that sharpens observation and collaboration.'],
                ['fa-handshake', 'Community Service', 'Learning that looks outward — responsibility beyond the self.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Secondary life',
            'title'   => 'Preparation that feels purposeful',
            'lead'    => 'From Class 6 entry through board-ready years, Secondary is where interests sharpen.',
            'items'   => [
                ['eyebrow' => 'Entry', 'title' => 'Class 6 admissions', 'copy' => 'At Secondary level, Nasra is open for admissions for Class 6. More advanced classes may be considered based on need and available seats.', 'tag' => 'Class 6 focus'],
                ['eyebrow' => 'Board path', 'title' => 'Toward SSC', 'copy' => 'Secondary years align with the concept-based, application-focused approach of the AKU-EB tradition Nasra helped pioneer.', 'tag' => 'Concept-based'],
                ['eyebrow' => 'Beyond', 'title' => 'Higher education ready', 'copy' => 'Specialisation choices here open doors to HSSC streams and the universities students aim for next.', 'tag' => 'Next stage'],
            ],
        ],
        'admit'       => [
            'title' => 'Joining Secondary',
            'copy'  => 'Admissions focus on Class 6; advanced classes depend on need and seats. Visit Contact for campus admissions office details and the current schedule.',
        ],
        'cta'         => [
            'title' => 'Questions about Secondary?',
            'copy'  => 'Speak with admissions or explore campus life and sports that run alongside academic stretch.',
        ],
    ],

    'higher-secondary' => [
        'slug'        => 'higher-secondary',
        'label'       => 'Higher Secondary',
        'kicker'      => 'Academics · Higher Secondary',
        'title'       => 'HSSC that opens university doors',
        'lede'        => 'AKU-EB Higher Secondary School Certificate — conceptual learning and higher-order skills for university and professional life.',
        'meta'        => ['AKU-EB HSSC', '2 years', 'HEC & IBCC'],
        'hero_image'  => 'home/higher-secondary.jpg',
        'levels'      => [
            'eyebrow' => 'Programme structure',
            'title'   => 'Four compulsory · three electives',
            'lead'    => 'Over two years, every subject is examined twice. Electives are chosen once for the qualification.',
            'items'   => [
                ['ages' => 'Year 1–2', 'label' => 'Compulsory suite', 'copy' => 'Core requirements that every HSSC student completes — the shared platform for university readiness.'],
                ['ages' => 'Electives', 'label' => 'Your specialisation', 'copy' => 'Three electives chosen once — science, commerce-leaning or humanities combinations that match ambition.'],
                ['ages' => 'Assessment', 'label' => 'Twice examined', 'copy' => 'All subjects are examined twice across the two years — steady progress, not a single high-stakes spike.'],
            ],
        ],
        'learning'    => [
            'eyebrow' => 'AKU-EB HSSC',
            'title'   => 'Application over rote',
            'script'  => 'Concept · Cognition · Career',
            'paras'   => [
                'The Aga Khan University Examination Board’s HSSC programme offers a strong platform for university education and professional life. It emphasises application of conceptual learning and further development of higher-order cognitive skills.',
                'Nasra Wazir Ali (S.I.) was a pioneer member of AKU-EB; Nasra School was among the first to affiliate — a legacy of transparent, concept-based assessment that continues today.',
            ],
            'items'   => [
                ['fa-atom', 'Science streams', 'Physics, Maths, Statistics, Computer Science combinations for engineering and related paths.'],
                ['fa-chart-line', 'Commerce-leaning', 'Economics, Maths, Statistics and Computing for business and analytical futures.'],
                ['fa-book', 'Humanities electives', 'Literature, Psychology, Sociology, Education, Geography, Islamic Studies and more.'],
                ['fa-landmark', 'Civics & history', 'Civic literacy and historical depth for informed citizenship.'],
                ['fa-paintbrush', 'Fine Arts', 'Creative elective pathways alongside rigorous academics.'],
                ['fa-trophy', 'Results culture', 'Year after year, ETNS students earn strong board positions — a credit to faculty and focus.'],
            ],
        ],
        'experiences' => [
            'eyebrow' => 'Elective landscape',
            'title'   => 'Choose with intention',
            'lead'    => 'Elective options include Computer Science, Economics, Education, Geography, Mathematics, Islamic Studies, English Literature, Psychology, Sociology, Statistics, Urdu Literature, Fine Arts and related combinations.',
            'items'   => [
                ['eyebrow' => 'STEM examples', 'title' => 'Physics · Math · Comp Sci', 'copy' => 'Popular science-leaning sets — Physics / Math / Statistics, Physics / Math / Comp Sci, Math / Stats / Comp Sci and more.', 'tag' => 'Science track'],
                ['eyebrow' => 'Analytical', 'title' => 'Economics · Math · Stats', 'copy' => 'Economics with Maths, Statistics or Computer Science for commerce and data-minded pathways.', 'tag' => 'Commerce track'],
                ['eyebrow' => 'Accreditation', 'title' => 'HEC & IBCC recognised', 'copy' => 'AKU-EB SSC and HSSC qualifications are accredited by HEC and IBCC — national standing with concept-based assessment.', 'tag' => 'Trusted board'],
            ],
        ],
        'admit'       => [
            'title' => 'Joining Higher Secondary',
            'copy'  => 'HSSC entry depends on campus capacity and prior results. Contact the relevant campus for stream availability, elective combinations and the admissions timeline.',
        ],
        'cta'         => [
            'title' => 'Questions about HSSC?',
            'copy'  => 'Ask about streams and electives, or explore how Nasra’s AKU-EB story began.',
        ],
    ],
];
