<?php $pager->setSurroundCount(2); ?>

<nav aria-label="Navigasi Halaman">
    <ul class="pagination pagination-sm justify-content-center mb-0 gap-1">
        <?php if ($pager->hasPrevious()): ?>
            <li class="page-item">
                <a class="page-link rounded-3 text-dark fw-semibold" href="<?= $pager->getFirst() ?>" aria-label="Pertama">
                    &laquo;
                </a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-3 text-dark fw-semibold" href="<?= $pager->getPrevious() ?>" aria-label="Sebelumnya">
                    &lsaquo;
                </a>
            </li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link rounded-3 fw-semibold <?= $link['active'] ? 'border-0 text-white' : 'text-dark' ?>"
                   style="<?= $link['active'] ? 'background: linear-gradient(45deg, #ff3b5c, #7b2cbf);' : '' ?>"
                   href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNext()): ?>
            <li class="page-item">
                <a class="page-link rounded-3 text-dark fw-semibold" href="<?= $pager->getNext() ?>" aria-label="Berikutnya">
                    &rsaquo;
                </a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-3 text-dark fw-semibold" href="<?= $pager->getLast() ?>" aria-label="Terakhir">
                    &raquo;
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>