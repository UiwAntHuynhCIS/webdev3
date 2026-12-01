<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
Factory::getApplication()->getDocument()->getWebAssetManager()
    ->registerScript('fieldguide.puzzle', 'modules/mod_geekpuzzle/assets/script.js', [], ['defer' => true], ['jquery'])
    ->registerAndUseScript('fieldguide.gallery', 'modules/mod_fieldgallery/gallery.js', [], ['defer' => true], ['fieldguide.puzzle']);
$root = Uri::root(true);
$roster = json_decode(file_get_contents(JPATH_ROOT . '/images/champions/roster.json'), true, 512, JSON_THROW_ON_ERROR);
?>
<section data-gallery>
  <div class="tools"><label>Search portraits <input type="search" data-search></label></div>
  <p data-empty hidden>No champions match your search.</p>
  <ul class="field-grid">
    <?php foreach ($roster as $champion): ?>
      <li><button type="button" data-name="<?= htmlspecialchars($champion['name'], ENT_QUOTES) ?>"><img src="<?= $root ?>/images/champions/gallery/<?= rawurlencode($champion['id']) ?>.png" alt="" loading="lazy" width="512" height="512"><span><?= htmlspecialchars($champion['name']) ?></span></button></li>
    <?php endforeach; ?>
  </ul>
  <dialog aria-label="Champion portrait">
    <form method="dialog"><button>Close</button></form>
    <h2></h2>
    <img alt="">
    <div class="gallery-puzzle" data-puzzle hidden></div>
    <fieldset class="gallery-difficulty">
      <legend>Puzzle difficulty</legend>
      <button type="button" data-level="3" aria-pressed="false">Easy (3×3)</button>
      <button type="button" data-level="4" aria-pressed="false">Normal (4×4)</button>
      <button type="button" data-level="5" aria-pressed="false">Hard (5×5)</button>
      <button type="button" data-preview hidden>Back to portrait</button>
    </fieldset>
  </dialog>
</section>
