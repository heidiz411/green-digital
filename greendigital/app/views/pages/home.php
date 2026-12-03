<?php
$now = date('Y-m-d H:i:s');
$contents = Store::all(
    'SELECT * FROM contents WHERE active=1 AND (publish_at IS NULL OR publish_at<=?) AND (expire_at IS NULL OR expire_at>?) ORDER BY id DESC',
    [$now, $now]
);
?>

<h2 class="h4 mb-3">โพสต์ล่าสุด</h2>

<?php if ($contents): ?>
    <div class="row row-cols-1 g-4 mb-4">
        <?php foreach ($contents as $content): ?>
            <div class="col">
                <article class="card h-100">
                    <?php if (!empty($content['image'])): ?>
                        <img
                            class="card-img-top content-card-image"
                            src="?r=/api/image&amp;kind=contents&amp;id=<?= (int) $content['id'] ?>"
                            alt="<?= esc($content['title']) ?>"
                            loading="lazy"
                        >
                    <?php endif; ?>
                    <div class="card-body">
                        <h2 class="card-title h5"><?= esc($content['title']) ?></h2>
                        <p class="card-text content-body mb-0"><?= esc($content['body']) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-light">ยังไม่มีเนื้อหาที่เผยแพร่</div>
<?php endif; ?>
