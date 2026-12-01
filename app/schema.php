<?php
declare(strict_types=1);

function schema_installed(): bool
{
    try {
        db()->query('SELECT 1 FROM users LIMIT 1');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

function install_schema(): void
{
    $sqlite = db_driver() === 'sqlite';
    $id     = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY';
    $text   = $sqlite ? 'TEXT' : 'MEDIUMTEXT';
    $engine = $sqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    $statements = [
        "CREATE TABLE IF NOT EXISTS users (
            id $id,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS articles (
            id $id,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(190) NOT NULL UNIQUE,
            excerpt VARCHAR(500) NULL,
            body $text NOT NULL,
            cover VARCHAR(255) NULL,
            category VARCHAR(80) NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'draft',
            featured TINYINT NOT NULL DEFAULT 0,
            meta_title VARCHAR(255) NULL,
            meta_description VARCHAR(320) NULL,
            published_at DATETIME NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS gallery (
            id $id,
            file VARCHAR(255) NOT NULL,
            thumb VARCHAR(255) NULL,
            width INT NOT NULL DEFAULT 0,
            height INT NOT NULL DEFAULT 0,
            caption VARCHAR(255) NULL,
            album VARCHAR(80) NULL,
            sort_order INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS messages (
            id $id,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(190) NOT NULL,
            phone VARCHAR(60) NULL,
            subject VARCHAR(190) NULL,
            message TEXT NOT NULL,
            is_read TINYINT NOT NULL DEFAULT 0,
            ip VARCHAR(45) NULL,
            created_at DATETIME NOT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS settings (
            setting_key VARCHAR(80) NOT NULL PRIMARY KEY,
            setting_value TEXT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS login_attempts (
            id $id,
            ip VARCHAR(45) NOT NULL,
            attempted_at DATETIME NOT NULL
        )$engine",
    ];

    foreach ($statements as $sql) {
        db()->exec($sql);
    }

    $indexes = [
        'CREATE INDEX idx_articles_status ON articles (status, published_at)',
        'CREATE INDEX idx_gallery_sort ON gallery (sort_order)',
        'CREATE INDEX idx_login_ip ON login_attempts (ip, attempted_at)',
    ];
    foreach ($indexes as $sql) {
        try {
            db()->exec($sql);
        } catch (Throwable $e) {
            // index already exists
        }
    }
}

function save_setting(string $key, string $value): void
{
    if (db_driver() === 'sqlite') {
        q('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
           ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value', [$key, $value]);
    } else {
        q('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
           ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
    }
}

/** Sample content so the site looks complete before real content is added */
function seed_demo_content(bool $withArticles = true, bool $withGallery = true): void
{
    $articles = [
        [
            'title'    => 'Understanding FIFA’s Regulations on the Status and Transfer of Players',
            'category' => 'Transfers',
            'excerpt'  => 'A practical guide to the rules that govern international transfers, contract stability and training compensation — and what clubs and players must get right.',
            'featured' => 1,
        ],
        [
            'title'    => 'How the Court of Arbitration for Sport Resolves Disputes',
            'category' => 'Arbitration',
            'excerpt'  => 'From filing an appeal to the final award: what to expect when a sporting dispute reaches CAS in Lausanne.',
            'featured' => 0,
        ],
        [
            'title'    => 'Image Rights and Sponsorship: Protecting an Athlete’s Brand',
            'category' => 'Commercial',
            'excerpt'  => 'Why image rights clauses matter more than ever, and how to structure sponsorship agreements that protect both talent and partners.',
            'featured' => 0,
        ],
    ];

    $body = '<p>This is a sample article included to show how articles appear on the website. Replace it from the dashboard with your own writing — or delete it.</p>'
          . '<h2>Why it matters</h2><p>Sport is a global industry where contracts, governance and reputation meet. Clear legal frameworks protect athletes, clubs and the integrity of competition alike.</p>'
          . '<blockquote>Good legal advice in sport is not about winning disputes — it is about preventing them.</blockquote>'
          . '<h2>Key considerations</h2><ul><li>Contract stability and termination with just cause</li><li>Registration windows and international transfer certificates</li><li>Training compensation and solidarity contributions</li><li>Dispute resolution clauses and the competent forum</li></ul>'
          . '<p>Every case is different. For advice on a specific situation, please get in touch through the contact page.</p>';

    $i = 0;
    foreach ($withArticles ? $articles : [] as $a) {
        $date = date('Y-m-d H:i:s', strtotime('-' . ($i * 12 + 2) . ' days'));
        q('INSERT INTO articles (title, slug, excerpt, body, cover, category, status, featured, published_at, created_at, updated_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $a['title'], slugify($a['title']), $a['excerpt'], $body,
            '/assets/img/demo/article-' . ($i + 1) . '.svg', $a['category'], 'published', $a['featured'], $date, $date, $date,
        ]);
        $i++;
    }

    $gallery = [
        ['Annual Sports Law Conference, Doha', 'Conferences', 1600, 1100],
        ['Legal Excellence Award', 'Awards', 1100, 1500],
        ['Panel on Football Governance', 'Conferences', 1600, 1000],
        ['Club Signing Ceremony', 'Events', 1200, 1500],
        ['Guest Lecture — Sports Arbitration', 'Lectures', 1600, 1100],
        ['Recognition for Contribution to Sport', 'Awards', 1200, 1200],
        ['International Federation Meeting', 'Events', 1600, 1050],
        ['Moderating the Athlete Rights Forum', 'Conferences', 1100, 1450],
    ];
    foreach ($withGallery ? $gallery : [] as $n => $g) {
        $path = '/assets/img/demo/gallery-' . ($n + 1) . '.svg';
        q('INSERT INTO gallery (file, thumb, width, height, caption, album, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$path, $path, $g[2], $g[3], $g[0], $g[1], $n, now()]);
    }
}
