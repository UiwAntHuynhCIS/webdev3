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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Filter\InputFilter;
use Joomla\CMS\Factory;

/**
 * @var $module
 * @var $params
 */

require_once dirname(__FILE__).'/helper.php';

HTMLHelper::_('jquery.framework', true);
$doc = Factory::getDocument();
$doc->addStyleSheet(Uri::base(true).'/modules/mod_geekpuzzle/assets/style.css?v=1.1.0');
$doc->addScript(Uri::base(true).'/modules/mod_geekpuzzle/assets/script.js?v=1.1.0-fieldguide');


$puzzleId = 'geek-puzzle-'.$module->id;
$helper = new modGeekPuzzleHelper($params);
$cacheid = md5($module->id);

$cacheparams               = new stdClass;
$cacheparams->cachemode    = 'id';
$cacheparams->class        = $helper;
$cacheparams->method       = 'getImages';
$cacheparams->methodparams = $params;
$cacheparams->modeparams   = $cacheid;

$images = ModuleHelper::moduleCache($module, $params, $cacheparams);

$img = '';
if(count($images)) {
	$img = $images[rand(0, count($images)-1)];
}

if($img) {
	jimport('joomla.filter.input');
	$filter = new InputFilter();

	//video settings
	$settings = array(
		'imgSrc' 		=> $img,
		'tileCount' 	=> $filter->clean($params->get('level', 4), 'INT'),
		'width' 		=> $filter->clean($params->get('width', 480), 'INT'),
		'height' 		=> $filter->clean($params->get('height', 480), 'INT'),
		'border' 		=> $filter->clean($params->get('border', true), 'BOOLEAN'),
		'emptyTileColor' 		=> $filter->clean($params->get('empty_tile_color', '#FFFFFF'), 'STRING'),
		'message' 		=> $params->get('message'),
	);

	$puzzleSettings = json_encode($settings);

	$doc->addScriptDeclaration("
	(function($){
		$(document).ready(function(){
			new geekPuzzleGame('{$puzzleId}', {$puzzleSettings});
		});
	})(jQuery);
	");

	$moduleclass_sfx = htmlspecialchars($params->get('moduleclass_sfx', ''));
	require ModuleHelper::getLayoutPath($module->module, $params->get('layout', 'default'));
}
