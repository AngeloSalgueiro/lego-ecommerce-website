<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>" class="flex justify-center w-full">
    <ul class="inline-flex -space-x-px">
        <!-- First -->
        <?php if ($pager->hasPrevious()): ?>
            <li class="flex-none">
                <a href="<?= $pager->getFirst() ?>"
                    class="block px-4 py-2 border border-gray-300 bg-white text-gray-500 rounded-l-md hover:bg-gray-100 hover:text-gray-700"
                    aria-label="<?= lang('Pager.first') ?>">
                    <?= lang('Pager.first') ?>
                </a>
            </li>
        <?php endif; ?>

        <!-- Previous -->
        <?php if ($pager->hasPrevious()): ?>
            <li class="flex-none">
                <a href="<?= $pager->getPrevious() ?>"
                    class="block px-4 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                    aria-label="<?= lang('Pager.previous') ?>">
                    <?= lang('Pager.previous') ?>
                </a>
            </li>
        <?php endif; ?>

        <!-- Page numbers -->
        <?php foreach ($pager->links() as $link): ?>
            <?php
            $classes = "block px-4 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700";

            if (!empty($link['active'])) {
                $classes = "block px-4 py-2 border border-gray-300 bg-blue-600 text-white cursor-default";
            }

            if (!empty($link['disabled'])) {
                $classes = "block px-4 py-2 border border-gray-300 bg-gray-100 text-gray-400 cursor-not-allowed";
            }
            ?>
            <li class="flex-none">
                <?php if (!empty($link['disabled'])): ?>
                    <span class="<?= $classes ?>"><?= $link['title'] ?></span>
                <?php else: ?>
                    <a href="<?= $link['uri'] ?>" class="<?= $classes ?>"><?= $link['title'] ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>

        <!-- Next -->
        <?php if ($pager->hasNext()): ?>
            <li class="flex-none">
                <a href="<?= $pager->getNext() ?>"
                    class="block px-4 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                    aria-label="<?= lang('Pager.next') ?>">
                    <?= lang('Pager.next') ?>
                </a>
            </li>
        <?php endif; ?>

        <!-- Last -->
        <?php if ($pager->hasNext()): ?>
            <li class="flex-none">
                <a href="<?= $pager->getLast() ?>"
                    class="block px-4 py-2 border border-gray-300 bg-white text-gray-500 rounded-r-md hover:bg-gray-100 hover:text-gray-700"
                    aria-label="<?= lang('Pager.last') ?>">
                    <?= lang('Pager.last') ?>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>