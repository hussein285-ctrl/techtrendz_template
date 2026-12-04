<?php

function addComment(PDO $pdo, int $article_id, int $user_id, string $content):bool
{
    $query = $pdo->prepare("INSERT INTO comments (article_id, user_id, content) "
                         . "VALUES (:article_id, :user_id, :content)");
    $query->bindValue(':article_id', $article_id, PDO::PARAM_INT);
    $query->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $query->bindValue(':content', $content, PDO::PARAM_STR);

    return $query->execute();
}

function getCommentsByArticle(PDO $pdo, int $article_id):array
{
    // On joint la table users pour afficher le nom de l'auteur
    $query = $pdo->prepare("SELECT c.*, u.first_name, u.last_name FROM comments c "
                         . "INNER JOIN users u ON u.id = c.user_id "
                         . "WHERE c.article_id = :article_id ORDER BY c.id DESC");
    $query->bindValue(':article_id', $article_id, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
