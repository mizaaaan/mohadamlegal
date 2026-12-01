<?php
declare(strict_types=1);

function public_dispatch(string $path): void
{
    switch (true) {
        case $path === '/':
            page_home();
            return;
        case $path === '/about':
            view('about', ['pageTitle' => 'About', 'bodyClass' => 'page-about']);
            return;
        case $path === '/practice-areas':
            view('practice', ['pageTitle' => 'Areas of Practice', 'bodyClass' => 'page-practice', 'areas' => practice_areas()]);
            return;
        case $path === '/articles':
            page_articles();
            return;
        case (bool) preg_match('~^/articles/([a-z0-9-]+)$~', $path, $m):
            page_article($m[1]);
            return;
        case $path === '/gallery':
            page_gallery();
            return;
        case $path === '/contact':
            page_contact();
            return;
        case $path === '/sitemap.xml':
            page_sitemap();
            return;
        case $path === '/robots.txt':
            header('Content-Type: text/plain');
            if (config('noindex')) {
                echo "User-agent: *\nDisallow: /\n"; // preview mode
                return;
            }
            echo "User-agent: *\nDisallow: /admin\nSitemap: " . full_url('sitemap.xml') . "\n";
            return;
    }
    abort(404);
}

function published_articles_sql(): string
{
    return "status = 'published' AND published_at <= '" . now() . "'";
}

function page_home(): void
{
    $articles = q_all('SELECT * FROM articles WHERE ' . published_articles_sql() . ' ORDER BY featured DESC, published_at DESC LIMIT 3');
    $gallery  = q_all('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC LIMIT 6');
    view('home', [
        'pageTitle' => null,
        'bodyClass' => 'page-home',
        'articles'  => $articles,
        'gallery'   => $gallery,
        'areas'     => array_slice(practice_areas(), 0, 6),
    ]);
}

function page_articles(): void
{
    $category = trim((string) ($_GET['category'] ?? ''));
    $search   = trim((string) ($_GET['q'] ?? ''));
    $page     = max(1, (int) ($_GET['page'] ?? 1));
    $perPage  = 9;

    $where  = [published_articles_sql()];
    $params = [];
    if ($category !== '') {
        $where[] = 'category = ?';
        $params[] = $category;
    }
    if ($search !== '') {
        $where[] = '(title LIKE ? OR excerpt LIKE ? OR body LIKE ?)';
        $like = '%' . $search . '%';
        array_push($params, $like, $like, $like);
    }
    $whereSql = implode(' AND ', $where);

    $total = (int) q_value("SELECT COUNT(*) FROM articles WHERE $whereSql", $params);
    $pages = max(1, (int) ceil($total / $perPage));
    $page  = min($page, $pages);
    $offset = ($page - 1) * $perPage;

    $articles = q_all("SELECT * FROM articles WHERE $whereSql ORDER BY published_at DESC LIMIT $perPage OFFSET $offset", $params);
    $categories = array_column(
        q_all("SELECT DISTINCT category FROM articles WHERE " . published_articles_sql() . " AND category IS NOT NULL AND category <> '' ORDER BY category"),
        'category'
    );

    view('articles', [
        'pageTitle'  => 'Articles',
        'bodyClass'  => 'page-articles',
        'articles'   => $articles,
        'categories' => $categories,
        'category'   => $category,
        'search'     => $search,
        'page'       => $page,
        'pages'      => $pages,
        'total'      => $total,
    ]);
}

function page_article(string $slug): void
{
    $article = q_one('SELECT * FROM articles WHERE slug = ? AND ' . published_articles_sql(), [$slug]);

    // Logged-in admin can preview drafts
    if (!$article && current_user()) {
        $article = q_one('SELECT * FROM articles WHERE slug = ?', [$slug]);
    }
    if (!$article) {
        abort(404);
    }

    $related = q_all(
        'SELECT * FROM articles WHERE ' . published_articles_sql() . ' AND id <> ? ORDER BY (category = ?) DESC, published_at DESC LIMIT 3',
        [$article['id'], (string) $article['category']]
    );

    view('article', [
        'pageTitle'       => $article['meta_title'] ?: $article['title'],
        'metaDescription' => $article['meta_description'] ?: ($article['excerpt'] ?: excerpt($article['body'], 160)),
        'ogImage'         => $article['cover'],
        'ogType'          => 'article',
        'bodyClass'       => 'page-article',
        'article'         => $article,
        'related'         => $related,
    ]);
}

function page_gallery(): void
{
    $items  = q_all('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC');
    $albums = array_values(array_unique(array_filter(array_map(fn ($i) => (string) $i['album'], $items))));
    view('gallery', [
        'pageTitle' => 'Gallery',
        'bodyClass' => 'page-gallery',
        'items'     => $items,
        'albums'    => $albums,
    ]);
}

function page_contact(): void
{
    $errors = [];
    $sent = !empty($_SESSION['contact_sent']);
    unset($_SESSION['contact_sent']);

    if (is_post()) {
        verify_csrf();
        $input = [
            'name'    => trim((string) ($_POST['name'] ?? '')),
            'email'   => trim((string) ($_POST['email'] ?? '')),
            'phone'   => trim((string) ($_POST['phone'] ?? '')),
            'subject' => trim((string) ($_POST['subject'] ?? '')),
            'message' => trim((string) ($_POST['message'] ?? '')),
        ];

        // Spam protection: hidden honeypot field + minimum time on page
        $isBot = !empty($_POST['website']) || (time() - (int) ($_POST['_ts'] ?? 0)) < 3;

        if (mb_strlen($input['name']) < 2) {
            $errors['name'] = 'Please enter your name.';
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (mb_strlen($input['message']) < 10) {
            $errors['message'] = 'Please write a short message (at least 10 characters).';
        }
        foreach (['name' => 120, 'email' => 190, 'phone' => 60, 'subject' => 190, 'message' => 5000] as $field => $max) {
            if (mb_strlen($input[$field]) > $max) {
                $errors[$field] = 'This field is too long.';
            }
        }

        // Max 5 messages per hour per visitor
        $recent = (int) q_value('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 3600)]);
        if ($recent >= 5) {
            $errors['form'] = 'You have sent several messages recently. Please try again later.';
        }

        if (!$errors) {
            if (!$isBot) {
                q('INSERT INTO messages (name, email, phone, subject, message, ip, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)', [
                    $input['name'], $input['email'], $input['phone'], $input['subject'], $input['message'], client_ip(), now(),
                ]);
                send_contact_notification($input);
            }
            clear_old();
            $_SESSION['contact_sent'] = true;
            redirect(url('contact') . '#contact-form');
        }
        remember_input($input);
    }

    view('contact', [
        'pageTitle' => 'Contact',
        'bodyClass' => 'page-contact',
        'errors'    => $errors,
        'sent'      => $sent,
    ]);
    clear_old();
}

function send_contact_notification(array $m): void
{
    $to = setting('notify_email', setting('email'));
    if (!$to || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }
    $from = (string) config('mail_from', 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $subject = 'New enquiry from ' . preg_replace('/[\r\n]+/', ' ', $m['name']);
    $body = "You have a new message from your website.\n\n"
          . "Name: {$m['name']}\nEmail: {$m['email']}\nPhone: {$m['phone']}\nSubject: {$m['subject']}\n\n"
          . "Message:\n{$m['message']}\n\n— Sent from " . full_url('contact');
    $replyTo = filter_var($m['email'], FILTER_VALIDATE_EMAIL) ? $m['email'] : $from;
    $headers = "From: Website <{$from}>\r\nReply-To: {$replyTo}\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

function page_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $urls = ['', 'about', 'practice-areas', 'articles', 'gallery', 'contact'];
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        echo '  <url><loc>' . e(full_url($u)) . "</loc></url>\n";
    }
    foreach (q_all('SELECT slug, updated_at FROM articles WHERE ' . published_articles_sql()) as $a) {
        echo '  <url><loc>' . e(full_url('articles/' . $a['slug'])) . '</loc><lastmod>' . date('Y-m-d', strtotime($a['updated_at'])) . "</lastmod></url>\n";
    }
    echo '</urlset>';
}

function practice_areas(): array
{
    return [
        [
            'slug'  => 'contracts',
            'title' => 'Player Contracts & Transfers',
            'short' => 'Drafting, negotiating and reviewing employment contracts, loans and international transfers.',
            'body'  => 'From first professional contracts to high-value international transfers, every clause shapes a career. Advice covers contract drafting and negotiation, loan agreements, sell-on and buy-back clauses, release clauses, training compensation and solidarity mechanisms under FIFA regulations.',
            'points'=> ['Employment contracts', 'International transfers & loans', 'Training compensation', 'Agent & intermediary agreements'],
        ],
        [
            'slug'  => 'arbitration',
            'title' => 'Sports Arbitration & Litigation',
            'short' => 'Representation before CAS, FIFA tribunals and national sports dispute bodies.',
            'body'  => 'When disputes arise, clients need clear strategy and strong representation. Experience includes proceedings before the Court of Arbitration for Sport (CAS), the FIFA Football Tribunal, and national arbitration and disciplinary bodies.',
            'points'=> ['CAS appeals', 'FIFA Football Tribunal', 'Contractual disputes', 'Enforcement of awards'],
        ],
        [
            'slug'  => 'governance',
            'title' => 'Club Governance & Compliance',
            'short' => 'Statutes, regulations and compliance frameworks for clubs and federations.',
            'body'  => 'Well-governed clubs perform better on and off the pitch. Advice covers club statutes and internal regulations, licensing requirements, financial regulations, safeguarding policies and board-level decision making.',
            'points'=> ['Club licensing', 'Statutes & regulations', 'Financial compliance', 'Safeguarding policies'],
        ],
        [
            'slug'  => 'commercial',
            'title' => 'Sponsorship & Image Rights',
            'short' => 'Commercial agreements that protect and grow athletes’ and clubs’ brands.',
            'body'  => 'Commercial value is built on well-structured agreements. Work includes sponsorship and endorsement contracts, image rights structures, media and broadcasting rights, and brand protection for athletes and clubs.',
            'points'=> ['Sponsorship agreements', 'Image rights', 'Media & broadcasting', 'Brand protection'],
        ],
        [
            'slug'  => 'disciplinary',
            'title' => 'Disciplinary & Anti-Doping',
            'short' => 'Defence and advice in disciplinary, integrity and anti-doping matters.',
            'body'  => 'Disciplinary and anti-doping proceedings can define a career. Support includes advice on WADA Code obligations, representation in disciplinary hearings, match-integrity matters and appeals.',
            'points'=> ['Anti-doping proceedings', 'Disciplinary hearings', 'Match integrity', 'Appeals'],
        ],
        [
            'slug'  => 'advisory',
            'title' => 'Strategic Legal Advisory',
            'short' => 'Day-to-day counsel for clubs, executives, athletes and sports organisations.',
            'body'  => 'As legal advisor to a professional sports club in Qatar, Mohammad provides ongoing strategic counsel — anticipating risk, structuring decisions and keeping the organisation aligned with national and international sporting law.',
            'points'=> ['Board advisory', 'Risk management', 'Regulatory updates', 'Event & tournament law'],
        ],
    ];
}
