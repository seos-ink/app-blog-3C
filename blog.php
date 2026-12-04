<?php
require_once 'conn/conect.php';

if (!isset($_SESSION['user_site'])) {
    header('Location: index.php');
    exit();
}
// Captura e sanitiza o parâmetro 'blog' vindo da URL
$slug = filter_input(INPUT_GET, 'blog', FILTER_DEFAULT);

if (!$slug) {
    header("Location: index.php");
    exit;
}

// Busca o post ativo pelo slug
try {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = :slug AND status = 1");
    $stmt->execute([':slug' => $slug]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$blog) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_comment']) && isset($_SESSION['user_site'])) {
    $commentText = trim($_POST['comment']);
    $blogId = (int) $_POST['blog_id'];
    $userSiteId = $_SESSION['user_site']['id'];

    if (!empty($commentText)) {
        $sth = $pdo->prepare('INSERT INTO comments (blog_id, user_site_id, comment) VALUES (:blog_id, :user_id, :comment)');
        $sth->bindParam(':blog_id', $blogId);
        $sth->bindParam(':user_id', $userSiteId);
        $sth->bindParam(':comment', $commentText);
        $sth->execute();

        header("Location: blog.php?blog=" . urlencode($slug));
        exit();
    }
}

$sthComments = $pdo->prepare('
SELECT c.*, u.name AS user_name 
FROM comments c 
INNER JOIN users u ON c.user_site_id = u.id 
WHERE c.blog_id = :blog_id 
ORDER BY c.created_at DESC
');
$sthComments->bindParam(':blog_id', $blog['id']);
$sthComments->execute();
$postComments = $sthComments->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($blog['title']) ?> - App Blog</title>
    <link rel="stylesheet" href="public/bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <?php include '_inc/_header.php'; ?>

    <main class="container my-4">
        <div class="row g-5">

            <div class="col-md-12">
                <article class="bg-white p-4 p-md-5 rounded border shadow-sm mb-4">

                    <header class="mb-4">
                        <h1 class="fw-bold display-5 mb-3"><?= htmlspecialchars($blog['title']) ?></h1>

                        <?php if (!empty($blog['subtitle'])): ?>
                            <p class="lead text-muted mb-3"><?= htmlspecialchars($blog['subtitle']) ?></p>
                        <?php endif; ?>
                    </header>

                    <?php if (!empty($blog['image'])): ?>
                        <div class="mb-4 text-center">
                            <img src="<?= $blog['image'] ?>" class="img-fluid rounded border shadow-sm"
                                style="max-height: 450px; width: 100%; object-fit: cover;"
                                alt="<?= htmlspecialchars($blog['title']) ?>">
                        </div>
                    <?php endif; ?>

                    <section class="lh-lg">
                        <div class="text-secondary">
                            <?= nl2br(htmlspecialchars($blog['description'])) ?>
                        </div>
                    </section>

                    <div class="mt-5 border-top pt-3">
                        <a href="index.php" class="btn btn-outline-secondary btn-sm">
                            &larr; Voltar para a página inicial
                        </a>
                    </div>
                </article>

                <hr class="my-5">
                <section class="comments-section mb-5">
                    <h4 class="mb-4">Comentários (<?= count($postComments) ?>)</h4>

                    <?php if (isset($_SESSION['user_site'])): ?>
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-body">
                                <p class="small text-muted mb-2">
                                    Comentando como <strong><?= htmlspecialchars($_SESSION['user_site']['name']) ?></strong>
                                    (<a href="users/my_comments.php">Minha Conta</a> | <a href="users/logout.php"
                                        class="text-danger">Sair</a>)
                                </p>
                                <form method="POST">
                                    <input type="hidden" name="blog_id" value="<?= $blog['id'] ?>">
                                    <div class="mb-3">
                                        <textarea name="comment" class="form-control" rows="3"
                                            placeholder="Escreva seu comentário..." required></textarea>
                                    </div>
                                    <button type="submit" name="new_comment" class="btn btn-primary">Publicar
                                        Comentário</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-4">
                            <span>Você precisa estar logado para comentar nesta postagem.</span>
                            <div>
                                <a href="./users/index.php" class="btn btn-sm btn-primary me-1">Fazer Login</a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($postComments)): ?>
                        <p class="text-muted">Nenhum comentário ainda. Seja o primeiro a comentar!</p>
                    <?php else: ?>
                        <?php foreach ($postComments as $c): ?>
                            <div class="card mb-3 border-0 bg-white shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <strong><?= htmlspecialchars($c['user_name']) ?></strong>
                                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></small>
                                    </div>
                                    <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </main>

    <?php include '_inc/_footer.php'; ?>

    <script src="public/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>