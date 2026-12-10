<?php
declare(strict_types=1);

/** @var Config $config */
$stats = (array) $config->get('stats', []);
if (count($stats) === 0) {
    return;
}
?>
<section id="stats" class="stats-strip" aria-label="Ringkasan Institusi">
  <div class="container">
    <div class="stats-strip__grid">
      <?php foreach ($stats as $stat): ?>
        <?php
        $value = (string) ($stat['value'] ?? '');
        $label = (string) ($stat['label'] ?? '');
        $sublabel = (string) ($stat['sublabel'] ?? '');
        ?>
        <div class="stats-strip__item">
          <div class="stats-strip__value"><?= e($value) ?></div>
          <div class="stats-strip__meta">
            <span class="stats-strip__label"><?= e($label) ?></span>
            <?php if ($sublabel !== ''): ?>
              <span class="stats-strip__sub"><?= e($sublabel) ?></span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
