<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"]) . '/libs/init.php');
$client_ip = Anti_xss($_SERVER['REMOTE_ADDR']);

$query = $db->get_row("SELECT ip,reason FROM blacklist_ips WHERE ip = '{$client_ip}'");
if ($query) {
    http_response_code(403);
    die($query['reason']);
}

$landing_dir = realpath($_SERVER['DOCUMENT_ROOT'] . '/views/landing/');
$landing_themes = $db->get_row("SELECT value FROM configs WHERE name = 'landing_themes'")['value'] ?? '{}';
$themes = json_decode($landing_themes, true);
$active_themes = array_filter($themes, fn($status) => $status === 1);
$errors = [];
?>

<?php if (empty($active_themes)): ?>
    <div class="alert alert-warning">Không có landing page nào được bật.</div>
<?php else: ?>
    <?php foreach ($active_themes as $theme => $status): ?>
        <?php
        $file_path = $landing_dir . '/' . $theme . '.php';
        if (file_exists($file_path)): ?>
            <?php
            try {
                require_once $file_path;
            } catch (Exception $e) {
                $errors[] = "Lỗi khi nạp $theme.php: " . $e->getMessage();
            }
            ?>

        <?php else:
            $errors[] = "File $theme.php không tồn tại trong thư mục $landing_dir";
        endif; ?>
    <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <h6>Lỗi:</h6>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>