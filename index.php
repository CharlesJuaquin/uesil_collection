<?php
require_once 'db.php';

// Get category filter
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$params = [];
$where = [];

if ($category !== 'all') {
    $where[] = "category = :category";
    $params[':category'] = $category;
}

if (!empty($search)) {
    $where[] = "(name LIKE :search OR brand LIKE :search2)";
    $params[':search'] = "%$search%";
    $params[':search2'] = "%$search%";
}

$sql = "SELECT * FROM shoes";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$shoes = $stmt->fetchAll();

// Get all categories with counts
$cat_stmt = $pdo->query("SELECT category, COUNT(*) as cnt FROM shoes GROUP BY category");
$cat_counts = $cat_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$categories = ['Sneakers', 'Formal', 'Sports', 'Casual', 'Boots', 'Sandals'];

$cat_icons = [
    'Sneakers' => '👟',
    'Formal'   => '👞',
    'Sports'   => '⚽',
    'Casual'   => '🥿',
    'Boots'    => '🥾',
    'Sandals'  => '🩴',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOLE VAULT — Shoe Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #0d0d0d;
            --chalk: #f5f2ec;
            --accent: #e8390e;
            --accent2: #f5a623;
            --mid: #6b6560;
            --card-bg: #ffffff;
            --border: #e2ddd8;
            --shadow: 0 4px 24px rgba(13,13,13,0.10);
            --shadow-hover: 0 16px 48px rgba(13,13,13,0.18);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--chalk);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ─── HEADER ─── */
        .site-header {
            background: var(--ink);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            border-bottom: 3px solid var(--accent);
        }

        .site-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 0.12em;
            color: #fff;
            text-decoration: none;
        }

        .site-logo span { color: var(--accent); }

        .header-actions { display: flex; gap: .75rem; align-items: center; }

        .btn-add-shoe {
            background: var(--accent);
            color: #fff;
            font-weight: 700;
            font-size: .8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            border: none;
            padding: .5rem 1.25rem;
            border-radius: 2px;
            text-decoration: none;
            transition: background .2s, transform .15s;
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        .btn-add-shoe:hover {
            background: #c42d08;
            color: #fff;
            transform: translateY(-1px);
        }

        /* ─── SEARCH ─── */
        .search-wrap {
            position: relative;
            width: 260px;
        }
        .search-wrap input {
            background: rgba(255,255,255,.08);
            border: 1.5px solid rgba(255,255,255,.15);
            color: #fff;
            border-radius: 2px;
            padding: .42rem .9rem .42rem 2.4rem;
            font-size: .85rem;
            width: 100%;
            transition: border-color .2s;
        }
        .search-wrap input::placeholder { color: rgba(255,255,255,.4); }
        .search-wrap input:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255,255,255,.12);
        }
        .search-wrap .search-icon {
            position: absolute;
            left: .75rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,.4);
            font-size: .9rem;
            pointer-events: none;
        }

        /* ─── CATEGORY NAV ─── */
        .cat-nav {
            background: #fff;
            border-bottom: 1.5px solid var(--border);
            padding: .9rem 2rem;
            display: flex;
            gap: .5rem;
            align-items: center;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .cat-nav::-webkit-scrollbar { display: none; }

        .cat-label {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--mid);
            margin-right: .5rem;
            white-space: nowrap;
        }

        .cat-btn {
            display: flex;
            align-items: center;
            gap: .4rem;
            padding: .42rem 1.1rem;
            border-radius: 100px;
            border: 1.5px solid var(--border);
            background: #fff;
            color: var(--ink);
            font-size: .8rem;
            font-weight: 500;
            white-space: nowrap;
            text-decoration: none;
            transition: all .18s ease;
            cursor: pointer;
        }
        .cat-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: #fff5f3;
        }
        .cat-btn.active {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }
        .cat-btn .badge-count {
            background: rgba(255,255,255,.2);
            border-radius: 100px;
            padding: 0 .45rem;
            font-size: .65rem;
            font-weight: 700;
        }
        .cat-btn.active .badge-count { background: rgba(255,255,255,.25); }

        /* ─── MAIN LAYOUT ─── */
        .main-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            letter-spacing: .06em;
            color: var(--ink);
        }
        .result-count {
            font-size: .8rem;
            color: var(--mid);
            font-weight: 500;
        }

        /* ─── SHOE CARDS ─── */
        .shoes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .shoe-card {
            background: var(--card-bg);
            border-radius: 4px;
            overflow: hidden;
            border: 1.5px solid var(--border);
            box-shadow: var(--shadow);
            transition: transform .25s cubic-bezier(.25,.8,.25,1),
                        box-shadow .25s cubic-bezier(.25,.8,.25,1),
                        border-color .2s;
            cursor: pointer;
            position: relative;
        }
        .shoe-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: var(--accent);
        }

        .shoe-img-wrap {
            position: relative;
            overflow: hidden;
            background: #f8f6f2;
            aspect-ratio: 4/3;
        }
        .shoe-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s cubic-bezier(.25,.8,.25,1);
        }
        .shoe-card:hover .shoe-img-wrap img {
            transform: scale(1.08);
        }

        .shoe-quick-view {
            position: absolute;
            inset: 0;
            background: rgba(13,13,13,.55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .25s;
        }
        .shoe-card:hover .shoe-quick-view { opacity: 1; }
        .quick-view-btn {
            background: #fff;
            color: var(--ink);
            border: none;
            padding: .55rem 1.4rem;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 2px;
            transform: translateY(8px);
            transition: transform .25s;
        }
        .shoe-card:hover .quick-view-btn { transform: translateY(0); }

        .shoe-card-body {
            padding: 1rem 1.1rem 1.15rem;
        }

        .cat-badge {
            display: inline-block;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            padding: .22rem .6rem;
            border-radius: 2px;
            margin-bottom: .4rem;
        }

        /* Category badge colors */
        .badge-sneakers  { background: #e8f4ff; color: #1a6fc4; }
        .badge-formal    { background: #f0eeff; color: #5b3fc4; }
        .badge-sports    { background: #e8fff0; color: #1a9c4c; }
        .badge-casual    { background: #fff8e8; color: #a06c00; }
        .badge-boots     { background: #ffeee8; color: #c43a1a; }
        .badge-sandals   { background: #fef0f8; color: #b5337a; }

        .shoe-name {
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.3;
            color: var(--ink);
            margin: 0 0 .25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .shoe-brand {
            font-size: .78rem;
            color: var(--mid);
            margin: 0 0 .7rem;
        }

        .shoe-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .shoe-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.35rem;
            letter-spacing: .04em;
            color: var(--accent);
        }

        .card-actions {
            display: flex;
            gap: .35rem;
        }
        .card-action-btn {
            width: 30px;
            height: 30px;
            border-radius: 2px;
            border: 1.5px solid var(--border);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            color: var(--mid);
            text-decoration: none;
            transition: all .15s;
            cursor: pointer;
        }
        .card-action-btn:hover { border-color: var(--ink); color: var(--ink); background: var(--chalk); }
        .card-action-btn.delete:hover { border-color: #dc3545; color: #dc3545; background: #fff5f5; }

        /* ─── EMPTY STATE ─── */
        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 5rem 2rem;
        }
        .empty-icon { font-size: 4rem; margin-bottom: 1rem; opacity: .25; }
        .empty-state h3 { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing:.08em; color: var(--mid); }
        .empty-state p { color: var(--mid); font-size: .9rem; }

        /* ─── MODAL ─── */
        .modal-content {
            border-radius: 4px;
            border: none;
            overflow: hidden;
        }
        .modal-header {
            background: var(--ink);
            color: #fff;
            border: none;
            padding: 1.2rem 1.5rem;
        }
        .modal-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            letter-spacing: .08em;
        }
        .btn-close-modal {
            background: none;
            border: none;
            color: rgba(255,255,255,.6);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            transition: color .15s;
        }
        .btn-close-modal:hover { color: #fff; }

        .modal-body { padding: 0; }

        .modal-img-col {
            background: #f8f6f2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .modal-img-col img {
            width: 100%;
            max-height: 420px;
            object-fit: contain;
            border-radius: 2px;
        }

        .modal-details-col {
            padding: 2rem 2rem 2rem;
            overflow-y: auto;
        }
        .modal-cat-badge {
            display: inline-block;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: .3rem .75rem;
            border-radius: 2px;
            margin-bottom: 1rem;
        }
        .modal-shoe-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.2rem;
            letter-spacing: .06em;
            line-height: 1.1;
            margin-bottom: .5rem;
        }
        .modal-brand {
            font-size: .9rem;
            color: var(--mid);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        .modal-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.6rem;
            color: var(--accent);
            letter-spacing: .04em;
            margin-bottom: 1.5rem;
        }
        .modal-divider {
            border: none;
            border-top: 1.5px solid var(--border);
            margin: 1.5rem 0;
        }
        .modal-desc-label {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--mid);
            margin-bottom: .6rem;
        }
        .modal-desc-text {
            font-size: .92rem;
            line-height: 1.75;
            color: #3a3532;
        }
        .modal-actions {
            display: flex;
            gap: .6rem;
            margin-top: 2rem;
        }
        .btn-modal-edit {
            flex: 1;
            background: var(--ink);
            color: #fff;
            border: none;
            padding: .7rem;
            font-weight: 700;
            font-size: .8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 2px;
            text-decoration: none;
            text-align: center;
            transition: background .2s, transform .15s;
        }
        .btn-modal-edit:hover { background: #2a2a2a; color: #fff; transform: translateY(-1px); }
        .btn-modal-delete {
            padding: .7rem 1.2rem;
            background: #fff;
            border: 1.5px solid #dc3545;
            color: #dc3545;
            font-weight: 700;
            font-size: .8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 2px;
            text-decoration: none;
            text-align: center;
            transition: all .18s;
        }
        .btn-modal-delete:hover { background: #dc3545; color: #fff; transform: translateY(-1px); }

        /* ─── SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--chalk); }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .site-header { padding: 0 1rem; }
            .search-wrap { width: 180px; }
            .main-content { padding: 1rem; }
            .shoes-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
        }
        @media (max-width: 480px) {
            .search-wrap { display: none; }
            .shoes-grid { grid-template-columns: 1fr 1fr; }
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .shoe-card {
            animation: fadeInUp .35s ease both;
        }
        .shoe-card:nth-child(1)  { animation-delay: .04s; }
        .shoe-card:nth-child(2)  { animation-delay: .08s; }
        .shoe-card:nth-child(3)  { animation-delay: .12s; }
        .shoe-card:nth-child(4)  { animation-delay: .16s; }
        .shoe-card:nth-child(5)  { animation-delay: .20s; }
        .shoe-card:nth-child(6)  { animation-delay: .24s; }
        .shoe-card:nth-child(7)  { animation-delay: .28s; }
        .shoe-card:nth-child(8)  { animation-delay: .32s; }
    </style>
</head>
<body>

<!-- ─── HEADER ─── -->
<header class="site-header">
    <a href="index.php" class="site-logo">SOLE<span>VAULT</span></a>

    <div class="header-actions">
        <form method="GET" action="index.php" class="d-flex align-items-center">
            <?php if ($category !== 'all'): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
            <?php endif; ?>
            <div class="search-wrap">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="search" placeholder="Search shoes or brands…"
                       value="<?= htmlspecialchars($search) ?>">
            </div>
        </form>
        <a href="add.php" class="btn-add-shoe">
            <i class="bi bi-plus-lg"></i> Add Shoe
        </a>
    </div>
</header>

<!-- ─── CATEGORY NAV ─── -->
<nav class="cat-nav">
    <span class="cat-label"><i class="bi bi-funnel-fill me-1"></i>Filter</span>
    <a href="index.php<?= !empty($search) ? '?search='.urlencode($search) : '' ?>"
       class="cat-btn <?= $category === 'all' ? 'active' : '' ?>">
        All
        <span class="badge-count"><?php
            $total = $pdo->query("SELECT COUNT(*) FROM shoes")->fetchColumn();
            echo $total;
        ?></span>
    </a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?category=<?= urlencode($cat) ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?>"
           class="cat-btn <?= $category === $cat ? 'active' : '' ?>">
            <?= $cat_icons[$cat] ?> <?= $cat ?>
            <?php if (isset($cat_counts[$cat])): ?>
                <span class="badge-count"><?= $cat_counts[$cat] ?></span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</nav>

<!-- ─── MAIN CONTENT ─── -->
<main class="main-content">
    <div class="section-header">
        <h2 class="section-title">
            <?= $category === 'all' ? 'All Shoes' : $category ?>
            <?php if (!empty($search)): ?>
                <small style="font-size:1rem;font-family:'DM Sans',sans-serif;color:var(--mid);letter-spacing:0;">
                    — "<?= htmlspecialchars($search) ?>"
                </small>
            <?php endif; ?>
        </h2>
        <span class="result-count"><?= count($shoes) ?> item<?= count($shoes) !== 1 ? 's' : '' ?></span>
    </div>

    <div class="shoes-grid">
        <?php if (empty($shoes)): ?>
            <div class="empty-state">
                <div class="empty-icon">👟</div>
                <h3>No Shoes Found</h3>
                <p>Try a different category or search term, or <a href="add.php">add a new shoe</a>.</p>
            </div>
        <?php else: ?>
            <?php foreach ($shoes as $shoe): ?>
                <?php
                    $cat_key = strtolower($shoe['category']);
                    $img_src = !empty($shoe['image']) && file_exists('uploads/' . $shoe['image'])
                        ? 'uploads/' . $shoe['image']
                        : 'https://placehold.co/400x300/f0ede8/b0a89e?text=No+Image';
                ?>
                <div class="shoe-card" onclick="openModal(<?= $shoe['id'] ?>)">
                    <div class="shoe-img-wrap">
                        <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($shoe['name']) ?>">
                        <div class="shoe-quick-view">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="shoe-card-body">
                        <span class="cat-badge badge-<?= $cat_key ?>"><?= htmlspecialchars($shoe['category']) ?></span>
                        <p class="shoe-name"><?= htmlspecialchars($shoe['name']) ?></p>
                        <p class="shoe-brand"><i class="bi bi-tags"></i> <?= htmlspecialchars($shoe['brand']) ?></p>
                        <div class="shoe-footer">
                            <span class="shoe-price">₱<?= number_format($shoe['price'], 2) ?></span>
                            <div class="card-actions" onclick="event.stopPropagation()">
                                <a href="edit.php?id=<?= $shoe['id'] ?>" class="card-action-btn" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="delete.php?id=<?= $shoe['id'] ?>" class="card-action-btn delete"
                                   title="Delete" onclick="return confirm('Delete \'<?= addslashes($shoe['name']) ?>\'?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<!-- ─── DETAIL MODAL ─── -->
<div class="modal fade" id="shoeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Shoe Details</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="modalLoading" class="text-center py-5">
                    <div class="spinner-border" role="status" style="color:var(--accent)"></div>
                    <p class="mt-2 text-muted small">Loading shoe details…</p>
                </div>
                <div id="modalContent" style="display:none;">
                    <div class="row g-0" style="min-height:420px;">
                        <div class="col-md-5 modal-img-col">
                            <img id="modalImg" src="" alt="">
                        </div>
                        <div class="col-md-7 modal-details-col">
                            <span id="modalBadge" class="modal-cat-badge"></span>
                            <h2 id="modalName" class="modal-shoe-name"></h2>
                            <p id="modalBrand" class="modal-brand"></p>
                            <div id="modalPrice" class="modal-price"></div>
                            <hr class="modal-divider">
                            <div class="modal-desc-label">Description</div>
                            <p id="modalDesc" class="modal-desc-text"></p>
                            <div class="modal-actions">
                                <a id="modalEditBtn" href="#" class="btn-modal-edit">
                                    <i class="bi bi-pencil me-1"></i> Edit Shoe
                                </a>
                                <a id="modalDeleteBtn" href="#" class="btn-modal-delete"
                                   onclick="return confirm('Delete this shoe?')">
                                    <i class="bi bi-trash me-1"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const badgeClasses = {
    sneakers: 'badge-sneakers',
    formal:   'badge-formal',
    sports:   'badge-sports',
    casual:   'badge-casual',
    boots:    'badge-boots',
    sandals:  'badge-sandals',
};

function openModal(id) {
    const modal = new bootstrap.Modal(document.getElementById('shoeModal'));
    document.getElementById('modalLoading').style.display = 'block';
    document.getElementById('modalContent').style.display = 'none';
    modal.show();

    fetch('get_shoe.php?id=' + id)
        .then(r => r.json())
        .then(shoe => {
            const imgSrc = shoe.image
                ? 'uploads/' + shoe.image
                : 'https://placehold.co/600x450/f0ede8/b0a89e?text=No+Image';

            document.getElementById('modalImg').src = imgSrc;
            document.getElementById('modalImg').alt = shoe.name;
            document.getElementById('modalName').textContent = shoe.name;
            document.getElementById('modalBrand').innerHTML =
                '<i class="bi bi-tags me-1"></i>' + shoe.brand;

            const price = parseFloat(shoe.price).toLocaleString('en-PH', {
                minimumFractionDigits: 2
            });
            document.getElementById('modalPrice').textContent = '₱' + price;
            document.getElementById('modalDesc').textContent =
                shoe.description || 'No description provided.';

            const badge = document.getElementById('modalBadge');
            badge.textContent = shoe.category;
            badge.className = 'modal-cat-badge ' + (badgeClasses[shoe.category.toLowerCase()] || '');

            document.getElementById('modalEditBtn').href = 'edit.php?id=' + shoe.id;
            document.getElementById('modalDeleteBtn').href = 'delete.php?id=' + shoe.id;
            document.getElementById('modalDeleteBtn').onclick = function() {
                return confirm("Delete '" + shoe.name + "'?");
            };

            document.getElementById('modalLoading').style.display = 'none';
            document.getElementById('modalContent').style.display = 'block';
        })
        .catch(() => {
            document.getElementById('modalLoading').innerHTML =
                '<p class="text-danger">Failed to load shoe details.</p>';
        });
}
</script>
</body>
</html>
