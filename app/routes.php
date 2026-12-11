<?php
/**
 * Application routes
 *
 * @var Router $router
 */

// Public pages: path => [view, title, meta description]. Also used to build sitemap.xml.
$pages = [
    '/'                        => ['home', 'Home', null],
    '/about'                   => ['about', 'About Us', 'Since 1949, Nasra School has grown from two rooms into five purpose-built campuses serving over 11,000 students in Karachi.'],
    '/about/history'           => ['history', 'History', 'From two rooms in 1949 to five campuses across Karachi the story of Nasra School, founder Nasra Wazir Ali (S.I.), and a legacy of affordable excellence.'],
    '/about/board-of-trustees' => ['board-of-trustees', 'Board of Trustees', 'Meet the Board of Trustees of Nasra School lifelong advocates of education guiding the school since 1949.'],
    '/about/leadership'        => ['leadership', 'Leadership', 'Meet the Nasra School core team finance and operations, education, sports, and people, alumni and communication.'],
    '/about/faculty'           => ['faculty', 'Faculty', 'Meet Nasra School&apos;s teaching faculty over 550 educators, continuous professional development, and campus academic leadership across Karachi.'],
    '/about/facilities'        => ['facilities', 'Facilities', 'Explore Nasra School facilities modern classrooms, computer labs, digital library, robotics & STEM, sports grounds and student wellbeing across campuses.'],
    '/about/guiding-principles'=> ['guiding-principles', 'Guiding Principles', 'Mission, vision, values and the motto of Tolerance that guide teaching and life at Nasra School since 1949.'],
    '/academics'                  => ['academics', 'Academics', 'Nasra School academics from Pre-Primary to AKU-EB Higher Secondary enriched learning across five Karachi campuses.'],
    '/academics/pre-primary'      => ['pre-primary', 'Pre-Primary', 'Nasra School Pre-Primary ECED for ages 2.5–5.5 play-based learning, sports, karate, Project Day and admissions guidance.'],
    '/academics/primary'          => ['primary', 'Primary', 'Nasra School Primary ages 5–9 literacy, numeracy and holistic foundations in English, Urdu, Math, Science and more.'],
    '/academics/secondary'        => ['secondary', 'Secondary', 'Nasra School Secondary ages 10.5–15.5 broad curriculum with science and general pathways toward higher education.'],
    '/academics/higher-secondary' => ['higher-secondary', 'Higher Secondary', 'Nasra School AKU-EB HSSC conceptual learning, elective streams and university-ready higher secondary education.'],
    '/campus-life'                     => ['campus-life', 'Campus Life', 'Sports, creative arts, community service and leadership programmes that shape confident Nasrarians beyond the classroom.'],
    '/campus-life/sports'              => ['sports', 'Sports', 'Sports at Nasra School cricket, table tennis and girls&apos; throwball tournaments, Play for Peace, and Hall of Fame alumni Wasim Bari and Arif Khan.'],
    '/campus-life/community-service'   => ['community-service', 'Community Service', 'Nasra School community service tree plantation, beach clean-ups, recycling and fundraising that build compassion and citizenship.'],
    '/campus-life/creative-arts'       => ['creative-arts', 'Creative Arts', 'Visual arts, literary arts, performance and music programmes across Pre-Primary to Secondary at Nasra School.'],
    '/campus-life/leadership-programs' => ['leadership-programs', 'Leadership Programs', 'NASRAMUN and the Nasra School Student Council diplomacy, elections and student empowerment across campuses.'],
    '/campus-life/activities-calendar' => ['activities-calendar', 'Activities Calendar', 'Nasra School academic year activities calendar sports, arts, assemblies, community days and holidays across campuses.'],
    '/admissions'                   => ['admissions', 'Admissions', 'Nasra School admissions openings for Nursery, Class 1 and Class 6, how to apply, documents, tests and campus visits.'],
    '/admissions/admission-process' => ['admission-process', 'Admission Process', 'Nasra School admission process documents, tests, interviews, fees to confirm a seat, and transfer guidance for parents.'],
    '/admissions/schedule'          => ['admission-schedule', 'Admission Schedule', 'Nasra School admission schedule January to April timeline for forms, entry tests, accepted candidates and fee deadlines.'],
    '/admissions/fee-structure'     => ['fee-structure', 'Fee Structure', 'Nasra School fee structure for Academic Year 2026–2027 monthly tuition, admission charges and annual fees.'],
    '/admissions/age-criteria'      => ['age-criteria', 'Age Criteria', 'Nasra School age criteria for Nursery, Class 1 and Class 6 admissions eligibility at the time of admission.'],
    '/admissions/scholarships'      => ['scholarships', 'Scholarships', 'Nasra School scholarships sibling discount at admission, merit awards for Classes 4–8, and need-based full-tuition support.'],
    '/careers'                 => ['careers', 'Careers', 'Join the Nasra School family apply online for teaching and staff roles across our Karachi campuses.'],
    '/community'               => ['community', 'Community', 'Partners, alumni and giving how Nasra School is held by collaborators, graduates and donors across Karachi.'],
    '/community/partners'      => ['partners', 'Partners', 'Nasra School partnerships collaborations, mentors and sponsors creating learning experiences for students and teachers across Karachi.'],
    '/community/alumni'        => ['alumni', 'Alumni', 'Notable Nasrarians, alumni voices, and how to register your interest in the Nasra School alumni network.'],
    '/community/giving'        => ['giving', 'Giving to Education', 'Support Nasra School through Zakat, general donations, the endowment fund, in-kind gifts and volunteering.'],
    '/contact'                 => ['contact', 'Contact Us', 'Contact Nasra School Head Office and five Karachi campuses addresses, phones, Google Maps directions and visit requests.'],
    '/contact-us'              => ['contact', 'Contact Us', 'Contact Nasra School Head Office and five Karachi campuses addresses, phones, Google Maps directions and visit requests.'],
];
foreach ($pages as $path => [$view, $title, $description]) {
    $router->get($path, fn() => view($view, ['title' => $title, 'description' => $description]));
}

require_once APP_PATH . '/data/blog.php';

$router->get('/blog', function () {
    $category = trim($_GET['category'] ?? '');
    if ($category !== '' && !in_array($category, blog_category_ids(), true)) {
        $category = '';
    }
    $posts = blog_fetch_published($category !== '' ? $category : null);
    view('blog', [
        'title'          => 'Blog',
        'description'    => 'News, events, and stories from Nasra School campuses across Karachi.',
        'posts'          => $posts,
        'categories'     => blog_categories(),
        'activeCategory' => $category,
    ]);
});

$router->get('/blog/{slug}', function ($slug) {
    $post = blog_fetch_by_slug($slug, true);
    if (!$post) {
        http_response_code(404);
        view('404', ['title' => 'Page Not Found']);
        return;
    }
    $related = blog_fetch_related($post['category'], (int) $post['id'], 3);
    $desc = trim((string) ($post['meta_description'] ?? ''));
    if ($desc === '') {
        $desc = (string) $post['excerpt'];
    }
    view('blog-show', [
        'title'       => $post['title'],
        'description' => $desc,
        'ogImageUrl'  => base_url(ltrim($post['cover_path'], '/')),
        'post'        => $post,
        'related'     => $related,
    ]);
});

// SEO: sitemap.xml and robots.txt
$router->get('/sitemap.xml', function () use ($pages) {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $path => [$view]) {
        $lastmod = date('Y-m-d', filemtime(VIEW_PATH . "/pages/{$view}.php"));
        echo '  <url><loc>' . e(base_url(ltrim($path, '/'))) . "</loc><lastmod>{$lastmod}</lastmod><priority>" . ($path === '/' ? '1.0' : '0.8') . "</priority></url>\n";
    }
    require_once APP_PATH . '/data/blog.php';
    echo '  <url><loc>' . e(base_url('blog')) . '</loc><lastmod>' . date('Y-m-d') . '</lastmod><priority>0.8</priority></url>' . "\n";
    foreach (blog_fetch_published() as $post) {
        $loc = base_url('blog/' . $post['slug']);
        $lastmod = date('Y-m-d', strtotime($post['updated_at'] ?? $post['published_at']));
        echo '  <url><loc>' . e($loc) . "</loc><lastmod>{$lastmod}</lastmod><priority>0.7</priority></url>\n";
    }
    echo '</urlset>';
});

$router->get('/robots.txt', function () {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\n\nSitemap: " . base_url('sitemap.xml') . "\n";
});

// Example AJAX endpoint (used by assets/js/app.js)
$router->post('/contact', function () {
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session, please reload the page.'], 419);
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $campus  = trim($_POST['campus'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        json_response(['ok' => false, 'message' => 'Please fill in all fields with a valid email.'], 422);
    }

    $campus = $campus !== '' ? $campus : 'General / Head Office';
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    try {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO contact_submissions (name, email, phone, campus, message, ip_address)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $name,
            $email,
            $phone !== '' ? $phone : null,
            $campus,
            $message,
            $ip,
        ]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        json_response(['ok' => false, 'message' => 'Unable to save your message. Please try again.'], 500);
    }

    json_response(['ok' => true, 'message' => 'Thank you! We will get back to you soon.']);
});

$router->post('/careers', function () {
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session, please reload the page.'], 419);
    }

    $fullName    = trim($_POST['full_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $city        = trim($_POST['city'] ?? '');
    $position    = trim($_POST['position'] ?? '');
    $campus      = trim($_POST['campus'] ?? '');
    $proficiency = trim($_POST['proficiency'] ?? '');
    $experience  = trim($_POST['experience'] ?? '');
    $message     = trim($_POST['message'] ?? '');

    if (
        $fullName === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === '' ||
        $city === '' ||
        $position === '' ||
        $campus === '' ||
        $proficiency === '' ||
        $experience === '' ||
        $message === ''
    ) {
        json_response(['ok' => false, 'message' => 'Please complete all required fields with a valid email.'], 422);
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    try {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO career_applications
             (full_name, email, phone, city, position, campus, proficiency, experience, message, ip_address)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $fullName, $email, $phone, $city, $position, $campus,
            $proficiency, $experience, $message, $ip,
        ]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        json_response(['ok' => false, 'message' => 'Unable to save your application. Please try again.'], 500);
    }

    json_response([
        'ok'      => true,
        'message' => 'Application received. Please email your completed employment form and CV to careers@nasraschool.edu.pk to finish Step 2.',
    ]);
});

$router->get('/admin', function () {
    Auth::requireAdmin();
    $pdo = Database::pdo();

    $stats = [
        'contacts_new'   => (int) $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'")->fetchColumn(),
        'contacts_total' => (int) $pdo->query('SELECT COUNT(*) FROM contact_submissions')->fetchColumn(),
        'careers_new'    => (int) $pdo->query("SELECT COUNT(*) FROM career_applications WHERE status = 'new'")->fetchColumn(),
        'careers_total'  => (int) $pdo->query('SELECT COUNT(*) FROM career_applications')->fetchColumn(),
    ];

    $recentContacts = $pdo->query(
        'SELECT id, name, email, campus, status, created_at FROM contact_submissions ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    $recentCareers = $pdo->query(
        'SELECT id, full_name, email, position, status, created_at FROM career_applications ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    view('admin/dashboard', [
        'title'          => 'Dashboard',
        'stats'          => $stats,
        'recentContacts' => $recentContacts,
        'recentCareers'  => $recentCareers,
        'admin'          => Auth::user(),
    ], 'admin');
});

$router->get('/admin/login', function () {
    if (Auth::check()) {
        redirect('admin');
    }
    view('admin/login', ['title' => 'Admin Login'], 'admin-auth');
});

$router->post('/admin/login', function () {
    if (Auth::check()) {
        redirect('admin');
    }

    if (!csrf_verify()) {
        view('admin/login', [
            'title' => 'Admin Login',
            'error' => 'Invalid session, please reload the page.',
        ], 'admin-auth');
        return;
    }

    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '' || !Auth::attempt($email, $password)) {
        view('admin/login', [
            'title' => 'Admin Login',
            'error' => 'Invalid email or password.',
            'email' => $email,
        ], 'admin-auth');
        return;
    }

    redirect('admin');
});

$router->post('/admin/logout', function () {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        redirect('admin/login');
    }
    Auth::logout();
    redirect('admin/login');
});

$router->get('/admin/contacts', function () {
    Auth::requireAdmin();
    $status = trim($_GET['status'] ?? '');
    $campus = trim($_GET['campus'] ?? '');

    $sql = 'SELECT id, name, email, phone, campus, message, status, created_at FROM contact_submissions WHERE 1=1';
    $params = [];
    if (in_array($status, ['new', 'read', 'replied'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($campus !== '') {
        $sql .= ' AND campus = ?';
        $params[] = $campus;
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $campuses = Database::pdo()->query(
        'SELECT DISTINCT campus FROM contact_submissions ORDER BY campus'
    )->fetchAll(PDO::FETCH_COLUMN);

    view('admin/contacts/index', [
        'title'    => 'Contacts',
        'rows'     => $rows,
        'campuses' => $campuses,
        'filters'  => ['status' => $status, 'campus' => $campus],
        'admin'    => Auth::user(),
    ], 'admin');
});

$router->get('/admin/contacts/export', function () {
    Auth::requireAdmin();
    $status = trim($_GET['status'] ?? '');
    $campus = trim($_GET['campus'] ?? '');

    $sql = 'SELECT id, name, email, phone, campus, message, status, ip_address, created_at FROM contact_submissions WHERE 1=1';
    $params = [];
    if (in_array($status, ['new', 'read', 'replied'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($campus !== '') {
        $sql .= ' AND campus = ?';
        $params[] = $campus;
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="contact-submissions.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['id', 'name', 'email', 'phone', 'campus', 'message', 'status', 'ip_address', 'created_at']);
    foreach ($rows as $row) {
        fputcsv($out, [
            csv_sanitize_cell($row['id']),
            csv_sanitize_cell($row['name']),
            csv_sanitize_cell($row['email']),
            csv_sanitize_cell($row['phone']),
            csv_sanitize_cell($row['campus']),
            csv_sanitize_cell($row['message']),
            csv_sanitize_cell($row['status']),
            csv_sanitize_cell($row['ip_address']),
            csv_sanitize_cell($row['created_at']),
        ]);
    }
    fclose($out);
    exit;
});

$router->get('/admin/contacts/{id}', function ($id) {
    Auth::requireAdmin();
    $stmt = Database::pdo()->prepare('SELECT * FROM contact_submissions WHERE id = ?');
    $stmt->execute([(int) $id]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(['ok' => false, 'message' => 'Not found'], 404);
    }
    json_response(['ok' => true, 'data' => $row]);
});

$router->post('/admin/contacts/{id}/status', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $status = trim($_POST['status'] ?? '');
    if (!in_array($status, ['new', 'read', 'replied'], true)) {
        json_response(['ok' => false, 'message' => 'Invalid status'], 422);
    }
    $stmt = Database::pdo()->prepare('UPDATE contact_submissions SET status = ? WHERE id = ?');
    $stmt->execute([$status, (int) $id]);
    json_response(['ok' => true, 'message' => 'Status updated']);
});

$router->post('/admin/contacts/{id}/delete', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $stmt = Database::pdo()->prepare('DELETE FROM contact_submissions WHERE id = ?');
    $stmt->execute([(int) $id]);
    json_response(['ok' => true, 'message' => 'Deleted']);
});

$router->get('/admin/careers', function () {
    Auth::requireAdmin();
    $status   = trim($_GET['status'] ?? '');
    $campus   = trim($_GET['campus'] ?? '');
    $position = trim($_GET['position'] ?? '');

    $sql = 'SELECT id, full_name, email, position, campus, status, created_at FROM career_applications WHERE 1=1';
    $params = [];
    if (in_array($status, ['new', 'read', 'replied'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($campus !== '') {
        $sql .= ' AND campus = ?';
        $params[] = $campus;
    }
    if ($position !== '') {
        $sql .= ' AND position = ?';
        $params[] = $position;
    }
    $sql .= ' ORDER BY created_at DESC';

    $pdo = Database::pdo();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $campuses = $pdo->query(
        'SELECT DISTINCT campus FROM career_applications ORDER BY campus'
    )->fetchAll(PDO::FETCH_COLUMN);

    $positions = $pdo->query(
        'SELECT DISTINCT position FROM career_applications ORDER BY position'
    )->fetchAll(PDO::FETCH_COLUMN);

    view('admin/careers/index', [
        'title'     => 'Careers',
        'rows'      => $rows,
        'campuses'  => $campuses,
        'positions' => $positions,
        'filters'   => ['status' => $status, 'campus' => $campus, 'position' => $position],
        'admin'     => Auth::user(),
    ], 'admin');
});

$router->get('/admin/careers/export', function () {
    Auth::requireAdmin();
    $status   = trim($_GET['status'] ?? '');
    $campus   = trim($_GET['campus'] ?? '');
    $position = trim($_GET['position'] ?? '');

    $sql = 'SELECT id, full_name, email, phone, city, position, campus, proficiency, experience, message, status, ip_address, created_at FROM career_applications WHERE 1=1';
    $params = [];
    if (in_array($status, ['new', 'read', 'replied'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($campus !== '') {
        $sql .= ' AND campus = ?';
        $params[] = $campus;
    }
    if ($position !== '') {
        $sql .= ' AND position = ?';
        $params[] = $position;
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="career-applications.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['id', 'full_name', 'email', 'phone', 'city', 'position', 'campus', 'proficiency', 'experience', 'message', 'status', 'ip_address', 'created_at']);
    foreach ($rows as $row) {
        fputcsv($out, [
            csv_sanitize_cell($row['id']),
            csv_sanitize_cell($row['full_name']),
            csv_sanitize_cell($row['email']),
            csv_sanitize_cell($row['phone']),
            csv_sanitize_cell($row['city']),
            csv_sanitize_cell($row['position']),
            csv_sanitize_cell($row['campus']),
            csv_sanitize_cell($row['proficiency']),
            csv_sanitize_cell($row['experience']),
            csv_sanitize_cell($row['message']),
            csv_sanitize_cell($row['status']),
            csv_sanitize_cell($row['ip_address']),
            csv_sanitize_cell($row['created_at']),
        ]);
    }
    fclose($out);
    exit;
});

$router->get('/admin/careers/{id}', function ($id) {
    Auth::requireAdmin();
    $stmt = Database::pdo()->prepare('SELECT * FROM career_applications WHERE id = ?');
    $stmt->execute([(int) $id]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(['ok' => false, 'message' => 'Not found'], 404);
    }
    json_response(['ok' => true, 'data' => $row]);
});

$router->post('/admin/careers/{id}/status', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $status = trim($_POST['status'] ?? '');
    if (!in_array($status, ['new', 'read', 'replied'], true)) {
        json_response(['ok' => false, 'message' => 'Invalid status'], 422);
    }
    $stmt = Database::pdo()->prepare('UPDATE career_applications SET status = ? WHERE id = ?');
    $stmt->execute([$status, (int) $id]);
    json_response(['ok' => true, 'message' => 'Status updated']);
});

$router->post('/admin/careers/{id}/delete', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $stmt = Database::pdo()->prepare('DELETE FROM career_applications WHERE id = ?');
    $stmt->execute([(int) $id]);
    json_response(['ok' => true, 'message' => 'Deleted']);
});

require_once APP_PATH . '/data/calendar.php';

$router->get('/admin/calendar', function () {
    Auth::requireAdmin();
    $category = trim($_GET['category'] ?? '');
    $year = trim($_GET['academic_year'] ?? '');

    $sql = 'SELECT id, title, start_date, end_date, category, campus, blurb, academic_year, sort_order, created_at
            FROM calendar_events WHERE 1=1';
    $params = [];
    $validCats = calendar_category_ids();
    if ($category !== '' && in_array($category, $validCats, true)) {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    if ($year !== '') {
        $sql .= ' AND academic_year = ?';
        $params[] = $year;
    }
    $sql .= ' ORDER BY start_date ASC, sort_order ASC, id ASC';

    $pdo = Database::pdo();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $years = $pdo->query(
        'SELECT DISTINCT academic_year FROM calendar_events ORDER BY academic_year DESC'
    )->fetchAll(PDO::FETCH_COLUMN);
    if (!$years) {
        $years = [calendar_default_year()];
    }

    view('admin/calendar/index', [
        'title'          => 'Activities Calendar',
        'rows'           => $rows,
        'categories'     => calendar_categories(),
        'campusOptions'  => calendar_campus_options(),
        'academicYears'  => $years,
        'filters'        => ['category' => $category, 'academic_year' => $year],
        'admin'          => Auth::user(),
    ], 'admin');
});

$router->get('/admin/calendar/{id}', function ($id) {
    Auth::requireAdmin();
    $stmt = Database::pdo()->prepare('SELECT * FROM calendar_events WHERE id = ?');
    $stmt->execute([(int) $id]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(['ok' => false, 'message' => 'Not found'], 404);
    }
    json_response(['ok' => true, 'data' => $row]);
});

$router->post('/admin/calendar/save', function () {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }

    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $start = trim($_POST['start_date'] ?? '');
    $end = trim($_POST['end_date'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $campus = trim($_POST['campus'] ?? '');
    $blurb = trim($_POST['blurb'] ?? '');
    $year = calendar_normalize_year(trim($_POST['academic_year'] ?? '') ?: calendar_default_year());

    if ($title === '' || $start === '' || $category === '' || $campus === '') {
        json_response(['ok' => false, 'message' => 'Title, start date, category and campus are required.'], 422);
    }
    if (!in_array($category, calendar_category_ids(), true)) {
        json_response(['ok' => false, 'message' => 'Invalid category'], 422);
    }
    $startTs = strtotime($start);
    if ($startTs === false) {
        json_response(['ok' => false, 'message' => 'Invalid start date'], 422);
    }
    $start = date('Y-m-d', $startTs);

    $endDate = null;
    if ($end !== '') {
        $endTs = strtotime($end);
        if ($endTs === false) {
            json_response(['ok' => false, 'message' => 'Invalid end date'], 422);
        }
        $endDate = date('Y-m-d', $endTs);
        if ($endDate < $start) {
            json_response(['ok' => false, 'message' => 'End date must be on or after start date.'], 422);
        }
    }

    $pdo = Database::pdo();
    if ($id > 0) {
        $stmt = $pdo->prepare(
            'UPDATE calendar_events
             SET title = ?, start_date = ?, end_date = ?, category = ?, campus = ?, blurb = ?, academic_year = ?
             WHERE id = ?'
        );
        $stmt->execute([$title, $start, $endDate, $category, $campus, $blurb, $year, $id]);
        json_response(['ok' => true, 'message' => 'Activity updated', 'id' => $id]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO calendar_events (title, start_date, end_date, category, campus, blurb, academic_year, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, ?, 0)'
    );
    $stmt->execute([$title, $start, $endDate, $category, $campus, $blurb, $year]);
    json_response(['ok' => true, 'message' => 'Activity created', 'id' => (int) $pdo->lastInsertId()]);
});

$router->post('/admin/calendar/{id}/delete', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $stmt = Database::pdo()->prepare('DELETE FROM calendar_events WHERE id = ?');
    $stmt->execute([(int) $id]);
    json_response(['ok' => true, 'message' => 'Deleted']);
});

require_once APP_PATH . '/data/blog.php';

$router->get('/admin/blog', function () {
    Auth::requireAdmin();
    $status = trim($_GET['status'] ?? '');
    $category = trim($_GET['category'] ?? '');
    $statusFilter = in_array($status, ['draft', 'published'], true) ? $status : null;
    $categoryFilter = in_array($category, blog_category_ids(), true) ? $category : null;

    view('admin/blog/index', [
        'title'      => 'Blog',
        'rows'       => blog_fetch_admin_list($statusFilter, $categoryFilter),
        'categories' => blog_categories(),
        'filters'    => ['status' => $statusFilter ?? '', 'category' => $categoryFilter ?? ''],
        'admin'      => Auth::user(),
    ], 'admin');
});

$router->get('/admin/blog/create', function () {
    Auth::requireAdmin();
    view('admin/blog/form', [
        'title'       => 'New blog post',
        'post'        => null,
        'categories'  => blog_categories(),
        'admin'       => Auth::user(),
        'loadTinyMce' => true,
        'error'       => null,
    ], 'admin');
});

$router->get('/admin/blog/{id}/edit', function ($id) {
    Auth::requireAdmin();
    $post = blog_fetch_by_id((int) $id);
    if (!$post) {
        http_response_code(404);
        view('admin/coming-soon', [
            'title'   => 'Not found',
            'heading' => 'Post not found',
            'message' => 'That blog post does not exist.',
            'admin'   => Auth::user(),
        ], 'admin');
        return;
    }
    view('admin/blog/form', [
        'title'       => 'Edit blog post',
        'post'        => $post,
        'categories'  => blog_categories(),
        'admin'       => Auth::user(),
        'loadTinyMce' => true,
        'error'       => null,
    ], 'admin');
});

$router->post('/admin/blog/save', function () {
    Auth::requireAdmin();
    require_once APP_PATH . '/data/blog.php';

    $id = (int) ($_POST['id'] ?? 0);
    $existing = $id > 0 ? blog_fetch_by_id($id) : null;
    if ($id > 0 && !$existing) {
        http_response_code(404);
        view('admin/coming-soon', [
            'title'   => 'Not found',
            'heading' => 'Post not found',
            'message' => 'That blog post does not exist.',
            'admin'   => Auth::user(),
        ], 'admin');
        return;
    }

    $renderForm = static function (?string $error, array $postData) {
        view('admin/blog/form', [
            'title'       => !empty($postData['id']) ? 'Edit blog post' : 'New blog post',
            'post'        => $postData,
            'categories'  => blog_categories(),
            'admin'       => Auth::user(),
            'loadTinyMce' => true,
            'error'       => $error,
        ], 'admin');
    };

    if (!csrf_verify()) {
        $renderForm('Invalid session, please reload the page.', array_merge($existing ?? [], [
            'id' => $id ?: null,
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'author_name' => trim($_POST['author_name'] ?? ''),
            'meta_description' => trim($_POST['meta_description'] ?? ''),
            'body_html' => (string) ($_POST['body_html'] ?? ''),
            'status' => $existing['status'] ?? 'draft',
            'cover_path' => $existing['cover_path'] ?? '',
        ]));
        return;
    }

    $title = trim($_POST['title'] ?? '');
    $slugInput = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $authorName = trim($_POST['author_name'] ?? '');
    $metaDescription = trim($_POST['meta_description'] ?? '');
    $bodyRaw = (string) ($_POST['body_html'] ?? '');
    $action = trim($_POST['action'] ?? 'draft');
    if (!in_array($action, ['draft', 'publish'], true)) {
        $action = 'draft';
    }

    $postData = [
        'id' => $id ?: null,
        'title' => $title,
        'slug' => $slugInput,
        'excerpt' => $excerpt,
        'category' => $category,
        'author_name' => $authorName !== '' ? $authorName : 'Nasra School',
        'meta_description' => $metaDescription,
        'body_html' => $bodyRaw,
        'status' => $existing['status'] ?? 'draft',
        'cover_path' => $existing['cover_path'] ?? '',
        'published_at' => $existing['published_at'] ?? null,
    ];

    if ($title === '' || $excerpt === '' || $category === '') {
        $renderForm('Title, excerpt, and category are required.', $postData);
        return;
    }
    if (!in_array($category, blog_category_ids(), true)) {
        $renderForm('Invalid category.', $postData);
        return;
    }
    if (mb_strlen($title) > 200) {
        $renderForm('Title must be 200 characters or fewer.', $postData);
        return;
    }
    if (mb_strlen($excerpt) > 500) {
        $renderForm('Excerpt must be 500 characters or fewer.', $postData);
        return;
    }
    if ($metaDescription !== '' && mb_strlen($metaDescription) > 300) {
        $renderForm('Meta description must be 300 characters or fewer.', $postData);
        return;
    }

    $bodyHtml = blog_sanitize_html($bodyRaw);
    if (trim(strip_tags($bodyHtml)) === '') {
        $renderForm('Post body is required.', $postData);
        return;
    }

    $coverPath = $existing['cover_path'] ?? '';
    $newCover = null;
    $hasUpload = isset($_FILES['cover']) && (int) ($_FILES['cover']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

    try {
        if ($hasUpload) {
            $newCover = blog_store_cover_upload($_FILES['cover']);
            $coverPath = $newCover;
        } elseif ($id === 0) {
            $renderForm('A cover image is required.', $postData);
            return;
        }
    } catch (InvalidArgumentException $e) {
        $renderForm($e->getMessage(), $postData);
        return;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $renderForm('Unable to save cover image. Please try again.', $postData);
        return;
    }

    if ($coverPath === '') {
        $renderForm('A cover image is required.', $postData);
        return;
    }

    $pdo = Database::pdo();
    $slug = blog_unique_slug($pdo, $slugInput !== '' ? $slugInput : $title, $id > 0 ? $id : null);
    $authorName = $authorName !== '' ? $authorName : 'Nasra School';
    $metaValue = $metaDescription !== '' ? $metaDescription : null;

    $status = $action === 'publish' ? 'published' : 'draft';
    $publishedAt = $existing['published_at'] ?? null;
    if ($status === 'published' && ($publishedAt === null || $publishedAt === '')) {
        $publishedAt = date('Y-m-d H:i:s');
    }

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE blog_posts
                 SET title = ?, slug = ?, excerpt = ?, body_html = ?, cover_path = ?, category = ?,
                     status = ?, published_at = ?, author_name = ?, meta_description = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $title, $slug, $excerpt, $bodyHtml, $coverPath, $category,
                $status, $publishedAt, $authorName, $metaValue, $id,
            ]);
            if ($newCover !== null && !empty($existing['cover_path']) && $existing['cover_path'] !== $newCover) {
                blog_delete_cover_file($existing['cover_path']);
            }
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO blog_posts
                 (title, slug, excerpt, body_html, cover_path, category, status, published_at, author_name, meta_description)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $title, $slug, $excerpt, $bodyHtml, $coverPath, $category,
                $status, $publishedAt, $authorName, $metaValue,
            ]);
            $id = (int) $pdo->lastInsertId();
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        if ($newCover !== null) {
            blog_delete_cover_file($newCover);
        }
        $renderForm('Unable to save the post. Please try again.', $postData);
        return;
    }

    redirect('admin/blog/' . $id . '/edit');
});

$router->post('/admin/blog/{id}/unpublish', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        redirect('admin/blog');
    }
    $stmt = Database::pdo()->prepare("UPDATE blog_posts SET status = 'draft' WHERE id = ?");
    $stmt->execute([(int) $id]);
    redirect('admin/blog/' . (int) $id . '/edit');
});

$router->post('/admin/blog/{id}/delete', function ($id) {
    Auth::requireAdmin();
    if (!csrf_verify()) {
        json_response(['ok' => false, 'message' => 'Invalid session'], 419);
    }
    $row = blog_fetch_by_id((int) $id);
    if (!$row) {
        json_response(['ok' => false, 'message' => 'Not found'], 404);
    }
    $stmt = Database::pdo()->prepare('DELETE FROM blog_posts WHERE id = ?');
    $stmt->execute([(int) $id]);
    blog_delete_cover_file($row['cover_path'] ?? null);
    json_response(['ok' => true, 'message' => 'Deleted']);
});

$router->get('/admin/alumni', function () {
    Auth::requireAdmin();
    view('admin/coming-soon', [
        'title'   => 'Alumni Interests',
        'heading' => 'Alumni interests',
        'message' => 'This section is ready in the database and will collect alumni interest forms in a future update.',
        'admin'   => Auth::user(),
    ], 'admin');
});

$router->get('/admin/giving', function () {
    Auth::requireAdmin();
    view('admin/coming-soon', [
        'title'   => 'Giving Inquiries',
        'heading' => 'Giving inquiries',
        'message' => 'This section is ready in the database and will collect giving inquiries in a future update.',
        'admin'   => Auth::user(),
    ], 'admin');
});
