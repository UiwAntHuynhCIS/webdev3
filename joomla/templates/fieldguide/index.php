<?php
defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
$this->getWebAssetManager()
    ->useStyle('fontawesome')
    ->registerAndUseStyle('template.fieldguide', 'templates/fieldguide/fieldguide.css');
?>
<!doctype html>
<html lang="<?= $this->language ?>" dir="<?= $this->direction ?>">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<jdoc:include type="metas" />
<jdoc:include type="styles" />
<jdoc:include type="scripts" />
</head>
<body>
<a class="skip" href="#content">Skip to content</a>
<header class="mast"><div class="shell header-inner">
<a class="brand" href="<?= Uri::root() ?>"><span class="mark" aria-hidden="true">◆</span> TFT Field Guide</a>
<nav aria-label="Main navigation"><jdoc:include type="modules" name="menu" style="none" /></nav>
</div></header>
<main id="content" class="shell">
<jdoc:include type="modules" name="banner" style="none" />
<jdoc:include type="message" />
<jdoc:include type="component" />
<jdoc:include type="modules" name="field-tools" style="none" />
</main>
<footer class="shell footer">TFT Field Guide · Unofficial fan project. Champion artwork belongs to Riot Games.</footer>
</body>
</html>
