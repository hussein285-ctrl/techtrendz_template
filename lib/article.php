<?php

function getArticleById(PDO $pdo, int $id):array|bool
{
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getArticles(PDO $pdo, ?int $limit = null, ?int $page = null, ?int $category_id = null):array|bool
{
    // Les articles les plus récents en premier
    $sql = "SELECT * FROM articles";

    // Filtre optionnel par catégorie
    if ($category_id !== null) {
        $sql .= " WHERE category_id = :category_id";
    }

    $sql .= " ORDER BY id DESC";

    // Si on a une limite, on l'ajoute (et l'offset si on a une page)
    if ($limit !== null) {
        $sql .= " LIMIT :limit";
        if ($page !== null) {
            $sql .= " OFFSET :offset";
        }
    }

    $query = $pdo->prepare($sql);

    if ($category_id !== null) {
        $query->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    }

    if ($limit !== null) {
        $query->bindValue(":limit", $limit, PDO::PARAM_INT);
        if ($page !== null) {
            // Page 1 => offset 0, page 2 => offset = limit, etc.
            $offset = ($page - 1) * $limit;
            $query->bindValue(":offset", $offset, PDO::PARAM_INT);
        }
    }

    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getTotalArticles(PDO $pdo, ?int $category_id = null):int|bool
{
    $sql = "SELECT COUNT(*) AS total FROM articles";
    if ($category_id !== null) {
        $sql .= " WHERE category_id = :category_id";
    }

    $query = $pdo->prepare($sql);
    if ($category_id !== null) {
        $query->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    }
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return (int)$result['total'];
}

function saveArticle(PDO $pdo, string $title, string $content, ?string $image, int $category_id, ?int $id = null):bool 
{
    if ($id === null) {
        // Pas d'id : on ajoute un nouvel article
        $query = $pdo->prepare("INSERT INTO articles (title, content, image, category_id) "
                             . "VALUES (:title, :content, :image, :category_id)");
    } else {
        // Un id : on modifie l'article existant
        $query = $pdo->prepare("UPDATE articles SET title = :title, content = :content, "
                             . "image = :image, category_id = :category_id WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
    }

    // Les valeurs communes aux deux requêtes
    $query->bindValue(':title', $title, PDO::PARAM_STR);
    $query->bindValue(':content', $content, PDO::PARAM_STR);
    $query->bindValue(':image', $image, PDO::PARAM_STR);
    $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);

    return $query->execute();
}

function deleteArticle(PDO $pdo, int $id):bool
{
    $query = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();

    if ($query->rowCount() > 0) {
        return true;
    } else {
        return false;
    }
}
