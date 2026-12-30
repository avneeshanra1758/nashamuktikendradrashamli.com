<?php
/**
 * Breadcrumb — set $breadcrumbs = [['label'=>'Home','url'=>'index.php'], ['label'=>'Current']]
 */
if (empty($breadcrumbs) || !is_array($breadcrumbs)) {
    return;
}
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
  <div class="container">
    <ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">
      <?php foreach ($breadcrumbs as $i => $crumb): ?>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <?php if (!empty($crumb['url']) && $i < count($breadcrumbs) - 1): ?>
            <a itemprop="item" href="<?= e($crumb['url']) ?>"><span itemprop="name"><?= e($crumb['label']) ?></span></a>
          <?php else: ?>
            <span itemprop="name" aria-current="page"><?= e($crumb['label']) ?></span>
          <?php endif; ?>
          <meta itemprop="position" content="<?= $i + 1 ?>">
          <?php if ($i < count($breadcrumbs) - 1): ?><span class="sep" aria-hidden="true">/</span><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</nav>
