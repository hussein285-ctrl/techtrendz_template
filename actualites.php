<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/category.php";
require_once __DIR__ . "/templates/header.php";

// Page courante (1 par défaut)
$page = 1;
if (isset($_GET['page']) && (int)$_GET['page'] > 0) {
    $page = (int)$_GET['page'];
}

// Catégorie choisie (null = toutes les catégories)
$category_id = null;
if (isset($_GET['category']) && (int)$_GET['category'] > 0) {
    $category_id = (int)$_GET['category'];
}

$categories = getCategories($pdo);
$articles = getArticles($pdo, _FRONT_ITEM_PER_PAGE_, $page, $category_id);
$totalArticles = getTotalArticles($pdo, $category_id);
$totalPages = ceil($totalArticles / _FRONT_ITEM_PER_PAGE_);

// Pour garder la catégorie dans les liens de pagination
$categoryParam = $category_id !== null ? "&category=" . $category_id : "";

?>

<h1>TechTrendz Actualités</h1>

<form method="GET" class="my-3">
    <div class="input-group">
        <select name="category" class="form-select">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $category) { ?>
                <option value="<?= $category['id'] ?>" <?php if ($category_id == $category['id']) { echo 'selected="selected"'; } ?>><?= htmlentities($category['name']) ?></option>
            <?php } ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </div>
</form>

<div class="row text-center">
    <?php foreach ($articles as $article) {
        require __DIR__ . "/templates/article_part.php";
    } ?>
    <?php if (!$articles) { ?>
        <p>Aucun article dans cette catégorie.</p>
    <?php } ?>
</div>

<?php if ($totalPages > 1) { ?>
<nav aria-label="Pagination des articles">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
            <li class="page-item">
                <a class="page-link <?php if ($i == $page) { echo 'active'; } ?>" href="?page=<?= $i . $categoryParam ?>"><?= $i ?></a>
            </li>
        <?php } ?>
    </ul>
</nav>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>