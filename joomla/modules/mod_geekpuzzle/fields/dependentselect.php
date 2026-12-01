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
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\Form\FormHelper;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;

FormHelper::loadFieldClass('list');

if(!class_exists('JFormFieldList')) {
	class_alias('Joomla\CMS\Form\Field\ListField', 'JFormFieldList');
}
class JFormFieldDependentSelect extends JFormFieldList
{
	/**
	 * The form field type.
	 *
	 * @var    string
	 * @since  11.1
	 */
	protected $type = 'DependentSelect';


	protected function getInput()
	{
		$this->hidden = true;

		$group = $this->formControl.'['.$this->group.']';
		$script = array();
		foreach ($this->element->children() as $option) {
			// Only add <option /> elements.
			if ($option->getName() != 'option') {
				continue;
			}
			$depends = preg_replace('/\s+/', '', (string) $option);
			$depends = explode(',', $depends);
			$depends = count($depends) ? "['".implode("','", $depends)."']" : '[]';

			if (isset($option['type']) && $option['type'] == 'group') {
				$suffix = '_'.$option['suffix'];
				$showfirst = (int) @$option['showfirst'];
				$showfirst = $showfirst ? "$('a[id^=\"dependentgroup{$suffix}0\"]').trigger('click');" : '';
				$script[] = <<<SCRIPT
(function($){
	$(document).ready(function(){
		var fields = {$depends};

		for(var i=0; i<fields.length; i++) {
			$('[id^="jform_params_'+fields[i]+'{$suffix}"]').closest('div.control-group').hide();
			$('label[id^="jform_params_'+fields[i]+'{$suffix}"]').closest('div.control-group').hide();
		}

		$('a[id^="dependentgroup{$suffix}"]').click(function(e){
			e.preventDefault();
			var currPage 	= $(this).attr('id');
			var group 		= $(this).closest('div.control-group');
			currPage 		= currPage.replace(/dependentgroup{$suffix}([0-9]+).*/, '$1');

			if(!$(this).hasClass('btn-primary')) {
				//hide current active tab
				$('a.btn-primary[id^=\"dependentgroup{$suffix}\"]').each(function(){
					var activePage 	= $(this).attr('id');
					activePage 		= activePage.replace(/dependentgroup{$suffix}([0-9]+).*/, '$1');

					$(this).removeClass('btn-primary');
					for(var i=0; i<fields.length; i++) {
						if($('[id^="jform_params_'+fields[i]+'{$suffix}'+activePage+'"]').length) {
							$('[id^="jform_params_'+fields[i]+'{$suffix}'+activePage+'"]').closest('div.control-group').hide();
						} else {
							$('label[id^="jform_params_'+fields[i]+'{$suffix}'+activePage+'-lbl"]').closest('div.control-group').hide();
						}
					}
				});

				$(this).addClass('btn-primary');
				for(var i=0; i<fields.length; i++) {
					if($('[id^="jform_params_'+fields[i]+'{$suffix}'+currPage+'$"]').length) {
						$('[id^="jform_params_'+fields[i]+'{$suffix}'+currPage+'$"]').closest('div.control-group').show();
					} else {
						$('label[id^="jform_params_'+fields[i]+'{$suffix}'+currPage+'-lbl"]').closest('div.control-group').show();
					}
				}
			}
		});
		{$showfirst}
	})
})(jQuery);
SCRIPT;
			} else {
				$script[] = <<<SCRIPT
geekDependentSelect.register({
	group: '{$group}',
	element: '{$option['element']}',
	value: '{$option['value']}',
	depends: {$depends}
});
SCRIPT;
			}
		}
		if(count($script)) {
			$path = substr(dirname(__FILE__), strlen(JPATH_ROOT));
			$path = preg_replace('#[/\\\\]+#', '/', $path.'/');
			$path = preg_replace('#^[/\\\\]+#', '', $path);

			$doc = Factory::getDocument();
			$doc->addStyleSheet(Uri::root(true).'/'.$path.'dependentselect/style.css');
			$doc->addScript(Uri::root(true).'/'.$path.'dependentselect/script.js');
			$doc->addScriptDeclaration(implode('', $script));
		}
	}
}
