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
use Joomla\Filesystem\Folder;
use Joomla\CMS\Uri\Uri;

class modGeekPuzzleHelper
{
	protected $params = null;

	public function __construct($params) {
		$this->params = $params;
	}

	public function getImages() {
		$images = array();
		$baseURL = Uri::base(true);

		if($this->params->get('source_mode', 'select') == 'select') {
			for($i=1; $i<=5; $i++) {
				$img = $this->params->get('image'.$i);
				if($img) {
					$images[] = $baseURL . '/' . $img;
				}
			}
		} else {
			$folder = $this->params->get('folder');
			if($folder && $folder != '-1') {
				jimport('joomla.filesystem.folder');
				$files = Folder::files(JPATH_ROOT . '/images/'.$folder, '\.(jpg|jpeg|JPG|JPEG)', false, false);
				if(count($files)) {
					foreach($files as $img) {
						$images[] = $baseURL . '/images/' . $folder . '/' . $img;
					}
				}
			}
		}
		return $images;
	}
}
