<?php
/**
 * Database: SQLite (default, zero setup) or MySQL. Tables are created automatically
 * on first use, and sample job openings are added once (edit them in /admin).
 */
const SCHEMA_VERSION = 1;

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = config('db');
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
    if (($c['driver'] ?? 'sqlite') === 'mysql') {
        $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], $opts);
    } else {
        $path = $c['sqlite_path'] ?? APP_ROOT . '/storage/database.sqlite';
        if (!is_dir(dirname($path))) @mkdir(dirname($path), 0775, true);
        $pdo = new PDO('sqlite:' . $path, null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
    db_migrate($pdo);
    return $pdo;
}

function db_is_mysql(): bool { return (config('db.driver') ?? 'sqlite') === 'mysql'; }

function db_migrate(PDO $pdo): void {
    $lock = APP_ROOT . '/storage/schema-' . (db_is_mysql() ? 'mysql' : 'sqlite') . '.lock';
    if (is_file($lock) && (int) file_get_contents($lock) >= SCHEMA_VERSION) return;

    $id = db_is_mysql() ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $txt = db_is_mysql() ? 'TEXT' : 'TEXT';
    $str = fn($n = 190) => db_is_mysql() ? "VARCHAR($n)" : 'TEXT';
    $tail = db_is_mysql() ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';

    $pdo->exec("CREATE TABLE IF NOT EXISTS enquiries (
        id $id, name {$str()} NOT NULL, phone {$str(40)}, email {$str()}, company {$str()},
        service {$str()}, message $txt, page {$str(255)}, is_read INT NOT NULL DEFAULT 0,
        created_at {$str(25)} NOT NULL)$tail");
    $pdo->exec("CREATE TABLE IF NOT EXISTS jobs (
        id $id, title {$str()} NOT NULL, department {$str(120)}, location {$str()}, job_type {$str(60)},
        work_mode {$str(60)}, experience {$str(60)}, summary $txt, responsibilities $txt, requirements $txt,
        is_active INT NOT NULL DEFAULT 1, sort_order INT NOT NULL DEFAULT 0, created_at {$str(25)} NOT NULL)$tail");
    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
        id $id, job_id INT, job_title {$str()}, name {$str()} NOT NULL, email {$str()}, phone {$str(40)},
        city {$str(120)}, experience {$str(60)}, portfolio {$str(255)}, note $txt, resume {$str(255)},
        resume_name {$str(255)}, status {$str(30)} NOT NULL DEFAULT 'new', created_at {$str(25)} NOT NULL)$tail");
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id $id, name {$str()} NOT NULL, rating INT NOT NULL DEFAULT 5, text $txt, source {$str(60)},
        is_active INT NOT NULL DEFAULT 1, created_at {$str(25)} NOT NULL)$tail");

    if ((int) $pdo->query('SELECT COUNT(*) FROM jobs')->fetchColumn() === 0) {
        $ins = $pdo->prepare('INSERT INTO jobs (title, department, location, job_type, work_mode, experience, summary, responsibilities, requirements, is_active, sort_order, created_at) VALUES (?,?,?,?,?,?,?,?,?,1,?,?)');
        foreach (default_jobs() as $i => $j) {
            $ins->execute([$j[0], $j[1], $j[2], $j[3], $j[4], $j[5], $j[6], $j[7], $j[8], $i, now()]);
        }
    }
    @file_put_contents($lock, (string) SCHEMA_VERSION);
}

function now(): string { return date('Y-m-d H:i:s'); }

function default_jobs(): array {
    return [
        ['Senior Video Editor', 'Creative & Video', 'Sector 16, Panchkula', 'Full-time', 'On-site', '3+ years',
         'Edit reels, shorts, ads, corporate films and event videos for our clients across India. Full-time, on-site role — not open to freelancers.',
         "Edit short-form reels and YouTube Shorts with strong hooks and pacing\nCut corporate videos, testimonials and event after-movies\nColour correction, audio clean-up and music selection\nAdd titles, captions, lower thirds and simple motion graphics\nDeliver platform-ready exports for Instagram, YouTube and ads",
         "Strong portfolio of social and long-form edits\nHands-on with Premiere Pro / After Effects (DaVinci Resolve a plus)\nGood sense of storytelling, rhythm and trends\nAble to handle multiple projects and deadlines"],
        ['Influencer Marketing & Content Creator', 'Digital Marketing', 'Sector 16, Panchkula', 'Full-time', 'On-site / Hybrid', '1–2 years',
         'Find the right creators for our brands, run influencer campaigns end to end, and create engaging content for social media.',
         "Identify influencers whose audience fits each brand\nHandle outreach, briefing and negotiation\nCoordinate content, timelines and posting\nCreate reels and on-camera content when needed\nTrack reach, engagement and campaign results",
         "1–2 years in influencer marketing or content creation\nComfortable on camera and with short-form video\nGood communication in English and Hindi\nUnderstanding of Instagram and YouTube trends"],
        ['Social Media Executive', 'Digital Marketing', 'Sector 16, Panchkula', 'Full-time', 'On-site', '1–3 years',
         'Plan, post and manage social media for multiple brands across Instagram, Facebook and LinkedIn.',
         "Build monthly content calendars\nWrite captions and coordinate designs and reels\nSchedule and publish posts on time\nReply to comments and messages\nPrepare monthly performance reports",
         "1–3 years managing brand social media\nStrong written English\nFamiliar with Meta Business Suite and scheduling tools\nCreative, organised and deadline-driven"],
        ['Performance Marketing Executive', 'Digital Marketing', 'Sector 16, Panchkula', 'Full-time', 'On-site', '1–3 years',
         'Run and optimise Google Ads and Meta Ads campaigns that bring real leads, not just clicks.',
         "Set up Google Search/Display and Meta campaigns\nBuild audiences, retargeting and conversion tracking\nOptimise budgets, bids and creatives every week\nWork with designers on ad creatives and landing pages\nReport results in clear, simple language",
         "1–3 years hands-on with Google Ads and Meta Ads\nGood with numbers, Excel/Sheets and analytics\nKnowledge of pixels, GA4 and conversion setup\nCertification is a plus"],
        ['Graphic Designer', 'Creative & Video', 'Sector 16, Panchkula', 'Full-time', 'On-site', '1–3 years',
         'Design social posts, ad creatives, event branding, standees, hoardings and print material.',
         "Create social media posts, carousels and ad creatives\nDesign event branding: backdrops, standees, signage\nPrepare print-ready files for hoardings and merchandise\nKeep every brand consistent with its guidelines",
         "Strong portfolio (social + print)\nPhotoshop, Illustrator; Figma/Canva a plus\nGood typography and layout sense\nAble to take feedback and turn work around fast"],
        ['Event Coordinator', 'Events & Activations', 'Panchkula / On-ground', 'Full-time', 'On-site & travel', '1–3 years',
         'Plan and run corporate events, product launches, store launches, activations and weddings on the ground.',
         "Coordinate venues, vendors, fabrication and logistics\nManage run-of-show and on-site teams\nHandle guest, artist and media coordination\nKeep events on time and on budget",
         "1–3 years in event management or activations\nCalm under pressure and good with people\nWilling to travel and work on event days\nOwn two-wheeler is a plus"],
    ];
}

/** Small helpers */
function db_all(string $sql, array $args = []): array { $s = db()->prepare($sql); $s->execute($args); return $s->fetchAll(); }
function db_one(string $sql, array $args = []): ?array { $s = db()->prepare($sql); $s->execute($args); $r = $s->fetch(); return $r ?: null; }
function db_run(string $sql, array $args = []): int { $s = db()->prepare($sql); $s->execute($args); return $s->rowCount(); }

function active_jobs(): array {
    try { return db_all('SELECT * FROM jobs WHERE is_active = 1 ORDER BY sort_order, id'); } catch (Throwable $e) { return []; }
}
function active_reviews(): array {
    try { return db_all('SELECT * FROM reviews WHERE is_active = 1 ORDER BY id DESC'); } catch (Throwable $e) { return []; }
}
