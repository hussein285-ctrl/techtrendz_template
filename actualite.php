<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/comment.php";
require_once __DIR__ . "/templates/header.php";


// On récupère l'id dans l'url, puis l'article correspondant
$article = false;
if (isset($_GET['id'])) {
    $article = getArticleById($pdo, (int)$_GET['id']);
}

$commentErrors = [];
$commentMessages = [];

// Ajout d'un commentaire (réservé aux utilisateurs connectés)
if ($article && isset($_POST['addComment'])) {
    if (!isset($_SESSION['user'])) {
        $commentErrors[] = "Vous devez être connecté pour commenter";
    } elseif (trim($_POST['comment']) === '') {
        $commentErrors[] = "Le commentaire ne peut pas être vide";
    } else {
        if (addComment($pdo, $article['id'], $_SESSION['user']['id'], trim($_POST['comment']))) {
            $commentMessages[] = "Votre commentaire a bien été ajouté";
        } else {
            $commentErrors[] = "Une erreur s'est produite lors de l'ajout du commentaire";
        }
    }
}

if ($article) {
    $comments = getCommentsByArticle($pdo, $article['id']);

    if ($article['image'] === null) {
        $imagePath = _ASSETS_IMAGES_FOLDER_ . "default-article.jpg";
    } else {
        $imagePath = _ARTICLES_IMAGES_FOLDER_ . $article['image'];
    }
}

?>


<?php if ($article) { ?>
<div class="row flex-lg-row-reverse align-items-center g-5 py-5">
    <div class="col-10 col-sm-8 col-lg-6">
        <img src="<?= $imagePath ?>" class="d-block mx-lg-auto img-fluid" alt="<?= htmlentities($article['title']) ?>" width="700" height="500" loading="lazy">
    </div>
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlentities($article['title']) ?></h1>
        <p class="lead"><?= nl2br(htmlentities($article['content'])) ?></p>
    </div>
</div>

<section class="my-5">
    <h2>Commentaires (<?= count($comments) ?>)</h2>

    <?php foreach ($commentMessages as $message) { ?>
        <div class="alert alert-success" role="alert"><?= $message; ?></div>
    <?php } ?>
    <?php foreach ($commentErrors as $error) { ?>
        <div class="alert alert-danger" role="alert"><?= $error; ?></div>
    <?php } ?>

    <?php if (isset($_SESSION['user'])) { ?>
        <form method="POST" class="mb-4">
            <div class="mb-3">
                <label for="comment" class="form-label">Votre commentaire</label>
                <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
            </div>
            <input type="submit" name="addComment" class="btn btn-primary" value="Commenter">
        </form>
    <?php } else { ?>
        <p><a href="login.php">Connectez-vous</a> pour ajouter un commentaire.</p>
    <?php } ?>

    <?php foreach ($comments as $comment) { ?>
        <div class="card mb-2">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">
                    <?= htmlentities($comment['first_name'] . ' ' . $comment['last_name']) ?>
                    - <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?>
                </h6>
                <p class="card-text"><?= nl2br(htmlentities($comment['content'])) ?></p>
            </div>
        </div>
    <?php } ?>
</section>
<?php } else { ?>
    <div class="alert alert-danger my-5" role="alert">
        Cet article n'existe pas.
    </div>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>