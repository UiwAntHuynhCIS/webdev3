<?php 
/**
* @title		JT Playlist  module
* @website		http://www.joomlatema.net
* @copyright	Copyright (C) 2008 -2023 JoomlaTema.net. All rights reserved.
* @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
**/

defined('_JEXEC') or die;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
// Add CSS and JS files
$doc = Factory::getDocument();
$doc->addStyleSheet(URI::base() . 'modules/mod_jt_playlist/css/style.css');
//$doc->addScript(JURI::base() . 'modules/mod_jt_playlist/js/mod_jt_playlist.js');
require ModuleHelper::getLayoutPath('mod_jt_playlist', $params->get('layout', 'default'));
?>