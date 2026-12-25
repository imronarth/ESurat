<section class="content">
    <div class="box box-danger">
        <form method="post">
            <?= csrf_field() ?>
            <div class="box-body">
                <p><?= esc($title) ?> <strong><?= esc($item) ?></strong>?</p>
            </div>
            <div class="box-footer">
                <a class="btn btn-default" href="<?= site_url($url) ?>">Kembali</a>
                <button type="submit" class="btn btn-danger"><?= esc($title) ?></button>
            </div>
        </form>
    </div>
</section>
