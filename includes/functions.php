<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function currentUser()
{
    return $_SESSION['user'] ?? null;
}

function isAdmin()
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function baseUrl()
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');

    if (str_ends_with($dir, '/admin')) {
        $dir = substr($dir, 0, -6);
    }

    if ($dir === '' || $dir === '/' || $dir === '.') {
        return '';
    }

    $segments = array_filter(explode('/', $dir), 'strlen');
    return '/' . implode('/', array_map('rawurlencode', $segments));
}

function url($path = '')
{
    $path = (string)$path;
    if ($path === '') {
        return baseUrl() . '/';
    }

    if (preg_match('#^https?://#', $path)) {
        return $path;
    }

    $base = baseUrl();
    return ($base === '' ? '' : $base) . '/' . ltrim($path, '/');
}

function cartCount()
{
    return array_sum($_SESSION['cart'] ?? []);
}

function money($amount)
{
    return 'Rs. ' . number_format((float)$amount, 2);
}

function severityClass($severity)
{
    $map = [
        'Severe' => 'danger',
        'Moderate' => 'warning',
        'Mild' => 'secondary',
        'Safe' => 'success',
    ];

    return $map[$severity] ?? 'info';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        redirect('/index.php');
    }
}

function getCartSafetyReport(PDO $pdo, array $medicineIds)
{
    $medicineIds = array_values(array_unique(array_map('intval', $medicineIds)));
    $report = [
        'medicine_side_effects' => [],
        'interactions' => [],
        'highest_severity' => null,
    ];

    if (!$medicineIds) {
        return $report;
    }

    $placeholders = implode(',', array_fill(0, count($medicineIds), '?'));
    $medicineStmt = $pdo->prepare("SELECT id, name, side_effects, prescription_required FROM medicines WHERE id IN ($placeholders)");
    $medicineStmt->execute($medicineIds);
    $report['medicine_side_effects'] = $medicineStmt->fetchAll();

    if (count($medicineIds) < 2) {
        return $report;
    }

    $interactionStmt = $pdo->prepare(
        "SELECT di.*, ma.name AS medicine_a, mb.name AS medicine_b
         FROM drug_interactions di
         JOIN medicines ma ON ma.id = di.medicine_a_id
         JOIN medicines mb ON mb.id = di.medicine_b_id
         WHERE di.medicine_a_id IN ($placeholders) AND di.medicine_b_id IN ($placeholders)
         ORDER BY FIELD(di.severity, 'Severe', 'Moderate', 'Mild', 'Safe'), ma.name"
    );
    $interactionStmt->execute(array_merge($medicineIds, $medicineIds));
    $report['interactions'] = $interactionStmt->fetchAll();

    $rank = ['Severe' => 4, 'Moderate' => 3, 'Mild' => 2, 'Safe' => 1];
    foreach ($report['interactions'] as $interaction) {
        if (
            $report['highest_severity'] === null ||
            ($rank[$interaction['severity']] ?? 0) > ($rank[$report['highest_severity']] ?? 0)
        ) {
            $report['highest_severity'] = $interaction['severity'];
        }
    }

    return $report;
}

function hasRiskyInteraction(array $safetyReport)
{
    foreach ($safetyReport['interactions'] ?? [] as $interaction) {
        if (in_array($interaction['severity'], ['Severe', 'Moderate', 'Mild'], true)) {
            return true;
        }
    }

    return false;
}

function stockStatus($stock)
{
    $stock = (int)$stock;
    if ($stock <= 0) {
        return ['label' => 'Out of stock', 'class' => 'danger', 'can_buy' => false];
    }
    if ($stock < 10) {
        return ['label' => 'Only ' . $stock . ' left', 'class' => 'warning', 'can_buy' => true];
    }
    return ['label' => 'Available', 'class' => 'success', 'can_buy' => true];
}

function cartQuantityLimit($stock)
{
    return max(0, min(5, (int)$stock));
}
