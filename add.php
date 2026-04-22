<?php
require_once 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $brand       = trim($_POST['brand'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate
    if (empty($name))        $errors[] = 'Shoe name is required.';
    if (empty($brand))       $errors[] = 'Brand is required.';
    if (empty($category))    $errors[] = 'Category is required.';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Valid price is required.';

    // Image upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed)) {
            $errors[] = 'Only JPG, JPEG, PNG images are allowed.';
        } else {
            $image_name = uniqid('shoe_', true) . '.' . $file_ext;
            $upload_path = 'uploads/' . $image_name;
            if (!is_dir('uploads')) mkdir('uploads', 0755, true);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $errors[] = 'Failed to upload image.';
                $image_name = '';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO shoes (name, brand, category, price, description, image)
                               VALUES (:name, :brand, :category, :price, :description, :image)");
        $stmt->execute([
            ':name'        => $name,
            ':brand'       => $brand,
            ':category'    => $category,
            ':price'       => $price,
            ':description' => $description,
            ':image'       => $image_name,
        ]);
        header('Location: index.php');
        exit;
    }
}

$categories = ['Sneakers', 'Formal', 'Sports', 'Casual', 'Boots', 'Sandals'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Shoe — SOLE VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #0d0d0d;
            --chalk: #f5f2ec;
            --accent: #e8390e;
            --mid: #6b6560;
            --border: #e2ddd8;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--chalk); color: var(--ink); }

        .site-header {
            background: var(--ink);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            border-bottom: 3px solid var(--accent);
        }
        .site-logo { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing:.12em; color:#fff; text-decoration:none; }
        .site-logo span { color: var(--accent); }

        .page-wrap { max-width: 780px; margin: 3rem auto; padding: 0 1rem; }

        .page-head { margin-bottom: 2rem; }
        .page-head h1 { font-family: 'Bebas Neue', sans-serif; font-size: 2.6rem; letter-spacing:.08em; }
        .page-head p  { color: var(--mid); font-size: .9rem; margin: 0; }

        .form-card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 4px;
            padding: 2.5rem;
            box-shadow: 0 4px 24px rgba(13,13,13,.08);
        }

        .form-section-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--mid);
            margin-bottom: 1rem;
            padding-bottom: .5rem;
            border-bottom: 1.5px solid var(--border);
        }

        .form-label { font-size: .82rem; font-weight: 600; margin-bottom: .35rem; }
        .form-control, .form-select {
            border: 1.5px solid var(--border);
            border-radius: 2px;
            font-size: .88rem;
            padding: .6rem .85rem;
            transition: border-color .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--ink);
            box-shadow: none;
        }
        .form-control.is-invalid { border-color: #dc3545; }

        /* Image upload zone */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 4px;
            padding: 2.5rem;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            position: relative;
        }
        .upload-zone:hover { border-color: var(--accent); background: #fff9f7; }
        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .upload-icon { font-size: 2.5rem; opacity: .3; margin-bottom: .75rem; }
        .upload-zone p { margin: 0; font-size: .82rem; color: var(--mid); }
        .upload-zone strong { color: var(--accent); }
        #img-preview {
            max-height: 200px;
            max-width: 100%;
            object-fit: contain;
            border-radius: 2px;
            margin-top: .75rem;
            display: none;
        }

        .btn-submit {
            background: var(--ink);
            color: #fff;
            border: none;
            padding: .75rem 2.5rem;
            font-weight: 700;
            font-size: .82rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            border-radius: 2px;
            transition: background .2s, transform .15s;
        }
        .btn-submit:hover { background: #2a2a2a; transform: translateY(-1px); }

        .btn-cancel {
            background: transparent;
            color: var(--mid);
            border: 1.5px solid var(--border);
            padding: .75rem 1.5rem;
            font-weight: 600;
            font-size: .82rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 2px;
            text-decoration: none;
            transition: all .18s;
            display: inline-block;
        }
        .btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

        .alert-custom {
            border-radius: 2px;
            border: none;
            border-left: 4px solid #dc3545;
            background: #fff5f5;
            padding: 1rem 1.25rem;
            font-size: .88rem;
        }
    </style>
</head>
<body>
<header class="site-header">
    <a href="index.php" class="site-logo">SOLE<span>VAULT</span></a>
    <a href="index.php" style="color:rgba(255,255,255,.6);font-size:.82rem;text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> Back to Collection
    </a>
</header>

<div class="page-wrap">
    <div class="page-head">
        <h1>Add New Shoe</h1>
        <p>Fill in the details below to add a shoe to your collection.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert-custom mb-3">
            <strong><i class="bi bi-exclamation-triangle me-1"></i> Please fix the following:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-section-label">Basic Information</div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Shoe Name <span style="color:var(--accent)">*</span></label>
                    <input type="text" name="name" class="form-control <?= in_array('Shoe name is required.', $errors) ? 'is-invalid' : '' ?>"
                           placeholder="e.g. Air Max 90" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Brand <span style="color:var(--accent)">*</span></label>
                    <input type="text" name="brand" class="form-control <?= in_array('Brand is required.', $errors) ? 'is-invalid' : '' ?>"
                           placeholder="e.g. Nike" value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category <span style="color:var(--accent)">*</span></label>
                    <select name="category" class="form-select <?= in_array('Category is required.', $errors) ? 'is-invalid' : '' ?>">
                        <option value="">— Select category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price (₱) <span style="color:var(--accent)">*</span></label>
                    <input type="number" name="price" step="0.01" min="0" class="form-control"
                           placeholder="0.00" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Write a brief description about this shoe…"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-section-label">Shoe Image</div>

            <div class="upload-zone mb-4">
                <input type="file" name="image" id="imgInput" accept=".jpg,.jpeg,.png">
                <div class="upload-icon"><i class="bi bi-image"></i></div>
                <p><strong>Click or drag</strong> to upload an image</p>
                <p style="font-size:.75rem; margin-top:.3rem">JPG, JPEG, PNG — optional</p>
                <img id="img-preview" src="" alt="Preview">
            </div>

            <div class="d-flex gap-2 align-items-center">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-plus-circle me-1"></i> Add Shoe
                </button>
                <a href="index.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('imgInput').addEventListener('change', function() {
    const preview = document.getElementById('img-preview');
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>
