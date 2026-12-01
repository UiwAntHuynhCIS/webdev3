<?php
/**
 * @package    mod_geekpuzzle
 * @version    1.1.0
 *
 * @copyright  Copyright (C) 2015 - 2025 JoomlaGeek. All Rights Reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @author     JoomlaGeek <admin@joomlageek.com>
 * @link       https://www.joomlageek.com
 */
defined('_JEXEC') or die;

/**
 * @var $module
 * @var $params
 * @var $moduleclass_sfx
 * @var $puzzleId
 * @var $settings
 */
?>
<div class="geek-puzzle<?php echo $moduleclass_sfx; ?>">
	<canvas id="<?php echo $puzzleId; ?>" width="<?php echo $settings['width'] . 'px'; ?>" height="<?php echo $settings['height'] . 'px'; ?>"></canvas>
	<div class="img-preview">
		<img src="<?php echo $settings['imgSrc']; ?>" alt="" />
	</div>
</div>
