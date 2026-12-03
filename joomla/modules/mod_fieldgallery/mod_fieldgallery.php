<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
Factory::getApplication()->getDocument()->getWebAssetManager()
    ->registerScript('fieldguide.puzzle', 'modules/mod_geekpuzzle/assets/script.js', [], ['defer' => true], ['jquery'])
    ->registerAndUseScript('fieldguide.gallery', 'modules/mod_fieldgallery/gallery.js', [], ['defer' => true], ['fieldguide.puzzle']);
?>
<section data-gallery>
  <div class="tools"><label>Search portraits <input type="search" class="form-control" data-search></label></div>
  <p data-empty hidden>No champions match your search.</p>
  <dialog aria-label="Champion portrait">
    <form method="dialog"><button class="btn btn-outline-secondary">Close</button></form>
    <h2></h2>
    <img alt="">
    <div class="gallery-puzzle" data-puzzle hidden></div>
    <fieldset class="gallery-difficulty">
      <legend>Puzzle difficulty</legend>
      <button type="button" class="btn btn-outline-primary" data-level="3" aria-pressed="false">Easy (3×3)</button>
      <button type="button" class="btn btn-outline-primary" data-level="4" aria-pressed="false">Normal (4×4)</button>
      <button type="button" class="btn btn-outline-primary" data-level="5" aria-pressed="false">Hard (5×5)</button>
      <button type="button" class="btn btn-outline-secondary" data-preview hidden>Back to portrait</button>
    </fieldset>
  </dialog>
</section>
