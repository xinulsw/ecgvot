<?php if(!defined('IN_GS')){ die('you cannot load this page directly.'); }
/****************************************************
*
* @File: 			functions.php
* @Package:		GetSimple
* @Action:		Innovation theme for the GetSimple 3.0
*
*****************************************************/

/**
 * Innovation Parent Link
 *
 * This creates a link for a parent for the breadcrumb feature of this theme
 *
 * @param string $name - This is the slug of the link you want to create
 * @return string
 */

function Innovation_Parent_Link($name) {
	$file = GSDATAPAGESPATH . $name .'.xml';
	if (file_exists($file)) {
		$p = getXML($file);
		$title = $p->title;
		$parent = $p->parent;
		$slug = $p->slug;
		echo '<a href="'. find_url($name,'') .'">'. $title .'</a> &nbsp;&nbsp;&#149;&nbsp;&nbsp; ';
	}
}

/**
 * Innovation Settings
 *
 * This defines variables based on the theme plugin's settings
 *
 * @return bool
 */
/*
function Innovation_Settings() {
	$file = GSDATAOTHERPATH . 'InnovationSettings.xml';
	if (file_exists($file)) {
		$p = getXML($file);
		if ($p->facebook != '' ) define('FACEBOOK', $p->facebook);
		if ($p->twitter != '' ) define('TWITTER', $p->twitter);
		if ($p->linkedin != '' ) define('LINKEDIN', $p->linkedin);
		if ($p->webfont != '' ) define('WEBFONT', $p->webfont);
		return true;
	} else {
		return false;
	}
}
*/

function echo_menu_item($v) {
  echo '<li><a href="'.get_site_url(false).$v['url'].'">'.$v['menu'].'</a></li>';
}

function get_menu_level($pdata, $level) {
	if (!empty($pdata['parent_slug'])) {
		return get_menu_level(menu_data($pdata['parent_slug']), $level + 1);
	}
	return $level;
}

function show_lastUpdate($ile) {
	//define('LUPDATE_FILE', GSDATAOTHERPATH.'lastupdate.xml');
	if (!file_exists(LUPDATE_FILE)) {
		echo '<p>Brak listy zmian!</p>';
		return;
	}
	$xmldata = getXML(LUPDATE_FILE);
	//$ile = count($xmldata->children());
	//echo 'Wpisów: '.count($xmldata->children());
	echo '<ul>';
	foreach ($xmldata as $page) {
		$tb[]=array((string)$page->lastUpdate,(string)$page->url,(string)$page->title);
	}
	//print_r($tb);echo '<hr />';
	arsort($tb);//posortuj rosnąco
	//print_r($tb);
	foreach ($tb as $l => $t) {
		echo '<li><a href="';
		get_site_url();
		echo '?id='.$t[1].'">'.$t[2].'</a>&nbsp;('.substr($t[0], 0, 10).')</li>';
		if (--$ile == 0) break;
	}
	echo '</ul>';
}

$miesiace = array(
	'01' => array('sty', 'styczeń', 'stycznia'),
	'02' => array('lut', 'luty', 'lutego'),
	'03' => array('mar', 'marzec', 'marca'),
	'04' => array('kwi', 'kwiecień', 'kwietnia'),
	'05' => array('maj', 'maj', 'maja'),
	'06' => array('cze', 'czerwiec', 'czerwca'),
	'07' => array('lip', 'lipiec', 'lipca'),
	'08' => array('sie', 'sierpień', 'sierpnia'),
	'09' => array('wrz', 'wrzesień', 'września'),
	'10' => array('paź', 'październik', 'października'),
	'11' => array('lis', 'listopad', 'listopada'),
	'12' => array('gru', 'grudzień', 'grudnia')
);
