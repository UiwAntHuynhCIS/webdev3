<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
Factory::getApplication()->getDocument()->getWebAssetManager()
    ->registerAndUseScript('fieldguide.builder', 'modules/mod_fieldbuilder/builder.js', [], ['defer' => true]);
$root = Uri::root(true);
$roster = json_decode(file_get_contents(JPATH_ROOT . '/images/champions/roster.json'), true, 512, JSON_THROW_ON_ERROR);
$origins = array_unique(array_merge(...array_column($roster, 'origins')));
sort($origins);
?>
<section data-builder>
  <div class="team-summary">
    <h2>Your team</h2>
    <p data-count aria-live="polite">0 champions selected</p>
    <ol data-team aria-label="Selected champions"></ol>
    <p data-traits aria-live="polite">Add champions to see trait counts.</p>
    <button type="button" data-clear>Clear team</button>
  </div>
  <div class="tools">
    <label>Find a champion <input type="search" data-search></label>
    <label>Exclude an origin <select data-origin><option value="">None</option>
      <?php foreach ($origins as $origin): ?><option><?= htmlspecialchars($origin) ?></option><?php endforeach; ?>
    </select></label>
  </div>
  <p data-empty hidden>No champions match these filters.</p>
  <ul class="field-grid">
    <?php foreach ($roster as $champion): ?>
      <li><button type="button" aria-pressed="false" data-champion="<?= htmlspecialchars(json_encode($champion, JSON_THROW_ON_ERROR), ENT_QUOTES) ?>"><img src="<?= $root ?>/images/champions/<?= rawurlencode($champion['id']) ?>.png" alt="" loading="lazy" width="160" height="100"><span><?= htmlspecialchars($champion['name']) ?></span></button></li>
    <?php endforeach; ?>
  </ul>
</section>
