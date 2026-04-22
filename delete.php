<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Get image filename before deleting
    $stmt = $pdo->prepare("SELECT image FROM shoes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $shoe = $stmt->fetch();

    if ($shoe) {
        // Delete image file if it exists
        if (!empty($shoe['image']) && file_exists('uploads/' . $shoe['image'])) {
            unlink('uploads/' . $shoe['image']);
        }

        // Delete the record
        $del = $pdo->prepare("DELETE FROM shoes WHERE id = :id");
        $del->execute([':id' => $id]);
    }
}

header('Location: index.php');
exit;
?>
