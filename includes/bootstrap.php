<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

session_set_cookie_params([
    'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(503);
    exit('<!doctype html><html><meta charset="utf-8"><title>CodeVault | Connection error</title><body style="background:#10141e;color:#eee;font:18px system-ui;padding:3rem"><h1>Database connection unavailable</h1><p>Start Apache and MySQL in XAMPP, import database.sql in phpMyAdmin, and check includes/config.php.</p></body></html>');
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function query(string $sql, array $params = []): PDOStatement {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function redirect(string $url): void { header('Location: ' . $url); exit; }
function uid(): int { return (int)($_SESSION['user_id'] ?? 0); }
function require_login(): void { if (!uid()) redirect('login.php'); }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Invalid request token. Return to the preceding page and try again.');
    }
}
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function current_user(): array {
    $user = query('SELECT id, name, email, created_at FROM users WHERE id = ?', [uid()])->fetch();
    if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
    return $user;
}
function categories(): array { return query('SELECT id, name FROM categories WHERE user_id = ? ORDER BY name', [uid()])->fetchAll(); }
function snippet(int $id): array {
    $row = query('SELECT s.*, c.name AS category FROM snippets s LEFT JOIN categories c ON c.id=s.category_id AND c.user_id=s.user_id WHERE s.id=? AND s.user_id=?', [$id, uid()])->fetch();
    if (!$row) { http_response_code(404); exit('Snippet not found. <a href="snippets.php">Back to library</a>'); }
    return $row;
}
function languages(): array { return ['HTML', 'CSS', 'JavaScript', 'PHP', 'SQL', 'Python', 'Java', 'C', 'C++', 'C#', 'TypeScript', 'Bash', 'JSON', 'Other']; }
function lang_color(string $language): string {
    return ['JavaScript'=>'#f4cb58','Python'=>'#64a6fa','PHP'=>'#a999ec','CSS'=>'#8c8bff','HTML'=>'#ff9972','SQL'=>'#47d7bb','Java'=>'#f29b65','C++'=>'#80b0f9','Bash'=>'#a2dc8e'][$language] ?? '#8d9bb1';
}
function length(string $value): int { return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value); }
function preview_code(string $value): string { return implode("\n", array_slice(explode("\n", trim($value)), 0, 5)); }
function snippet_input(): array {
    $category = (int)($_POST['category_id'] ?? 0);
    return ['title'=>trim((string)($_POST['title'] ?? '')), 'language'=>(string)($_POST['language'] ?? ''),
        'category_id'=>$category ?: null, 'description'=>trim((string)($_POST['description'] ?? '')),
        'code'=>(string)($_POST['code'] ?? '')];
}
function validate_snippet(array $data): array {
    $errors = [];
    if (!$data['title'] || length($data['title']) > 120) $errors[] = 'Enter a title of 1–120 characters.';
    if (!in_array($data['language'], languages(), true)) $errors[] = 'Choose a supported language.';
    if (length($data['description']) > 500) $errors[] = 'Description must not exceed 500 characters.';
    if (trim($data['code']) === '' || strlen($data['code']) > 100000) $errors[] = 'Enter code (up to 100 KB).';
    if ($data['category_id'] && !query('SELECT id FROM categories WHERE id=? AND user_id=?', [$data['category_id'], uid()])->fetch()) $errors[] = 'Choose your own category.';
    return $errors;
}
function handle_snippet_action(): void {
    if (!is_post()) return;
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $item = snippet($id);
    $action = $_POST['action'] ?? '';
    if ($action === 'favorite') {
        query('UPDATE snippets SET favorite=1-favorite WHERE id=? AND user_id=?', [$id, uid()]);
        flash($item['favorite'] ? 'Removed from favorites.' : 'Added to favorites.');
    } elseif ($action === 'delete') {
        query('DELETE FROM snippets WHERE id=? AND user_id=?', [$id, uid()]);
        flash('Snippet deleted.');
    } else { http_response_code(400); exit('Unknown action.'); }
    $back = (string)($_POST['back'] ?? 'snippets.php');
    if ($action === 'delete' && str_starts_with($back, 'snippet.php')) $back = 'snippets.php';
    if (!in_array($back, ['index.php','snippets.php','favorites.php','snippet.php?id='.$id], true)) $back = 'snippets.php';
    redirect($back);
}
function seed_library(int $user): void {
    query('INSERT INTO categories (user_id,name) VALUES (?,?),(?,?),(?,?)', [$user,'Frontend',$user,'Backend',$user,'Utilities']);
    $cat = query('SELECT id,name FROM categories WHERE user_id=?', [$user])->fetchAll(PDO::FETCH_KEY_PAIR);
    $cat = array_flip($cat);
    $samples = [
        ['Responsive Grid','CSS','Frontend','A flexible card layout with responsive columns.',".grid {\n  display: grid;\n  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));\n  gap: 1rem;\n}",1],
        ['Fetch JSON Data','JavaScript','Frontend','Read JSON from a REST endpoint.',"async function getData(url) {\n  const response = await fetch(url);\n  if (!response.ok) throw new Error('Request failed');\n  return response.json();\n}",0],
        ['Prepared SQL Query','PHP','Backend','A parameterized query using PDO.', '$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");'."\n".'$stmt->execute([$id]);'."\n".'$user = $stmt->fetch();',1],
        ['Remove Duplicates','Python','Utilities','Preserve the order while removing duplicates.',"def unique(items):\n    return list(dict.fromkeys(items))\n\nprint(unique([1, 2, 1, 3]))",0]
    ];
    foreach ($samples as $s) query('INSERT INTO snippets (user_id,category_id,title,language,description,code,favorite) VALUES (?,?,?,?,?,?,?)', [$user,$cat[$s[2]],$s[0],$s[1],$s[3],$s[4],$s[5]]);
}
