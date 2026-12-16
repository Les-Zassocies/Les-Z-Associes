<?php
/**
 * Pagination des listes publiques. Les liens ramènent à l'élément d'identifiant « liste ».
 *
 * @var \CodeIgniter\Pager\PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>
<nav class="pagination" aria-label="Pages">
    <ul>
        <?php if ($pager->hasPreviousPage()) : ?>
            <li><a href="<?= $pager->getPreviousPage() ?>#liste" rel="prev">Précédent</a></li>
        <?php endif ?>
        <?php foreach ($pager->links() as $lien) : ?>
            <li><a href="<?= $lien['uri'] ?>#liste"<?= $lien['active'] ? ' aria-current="page"' : '' ?>><span class="sr-only">Page </span><?= $lien['title'] ?></a></li>
        <?php endforeach ?>
        <?php if ($pager->hasNextPage()) : ?>
            <li><a href="<?= $pager->getNextPage() ?>#liste" rel="next">Suivant</a></li>
        <?php endif ?>
    </ul>
</nav>
