<?php


function requireAdmin(): void {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: /cinemiza/app/cnx/admin/login.php');
        exit;
    }
}

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function verifyCsrf(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function showFlash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash flash-' . e($f['type']) . '">' . e($f['msg']) . '</div>';
    }
}


function renderPagination(string $page, int $current, int $total, string $q = ''): void {
    if ($total <= 1) return;
    $url = fn(int $i) => '/cinemiza/index.php?page=' . urlencode($page) . '&p=' . $i
         . ($q !== '' ? '&q=' . urlencode($q) : '');

    $nums = array_unique(array_filter(
        [1, $total, $current - 2, $current - 1, $current, $current + 1, $current + 2],
        fn($n) => $n >= 1 && $n <= $total
    ));
    sort($nums);

    echo '<div class="pagination">';
    if ($current > 1) echo '<a href="' . e($url($current - 1)) . '">‹</a>';
    $prev = 0;
    foreach ($nums as $n) {
        if ($prev && $n - $prev > 1) echo '<span class="dots">…</span>';
        echo '<a class="' . ($n === $current ? 'active' : '') . '" href="' . e($url($n)) . '">' . $n . '</a>';
        $prev = $n;
    }
    if ($current < $total) echo '<a href="' . e($url($current + 1)) . '">›</a>';
    echo '</div>';
}
function movieGenres(): array {
    return ['Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire',
            'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique',
            'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller',
            'Guerre', 'Western'];
}