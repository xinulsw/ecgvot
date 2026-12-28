<?php if(!defined('IN_GS')){ die('you cannot load this page directly.'); }
/****************************************************
*
* @File:    sidebar.php
* @Package:   wDesign
* @Action:    Ecg theme for the GetSimple 3.x by wDesign
*
*****************************************************/
?>
<?php
	$ile_lastUpdate = 3;
	$slug = return_page_slug();

	if ($slug == '404') {
		echo '<a href=".">Strona główna</a>';
		return false;
	}

	$stronaGlowna = false;
	$pdata=menu_data($slug);
	$parent = $pdata['parent_slug'];
	$level = get_menu_level($pdata, 0);
	// echo "Poziom: ".$level;
	$ppdata = '';

	if (strcmp($slug, 'index') == 0) { // strona główna
		echo '<div class="alert bg_secondary br_color"><p class="fw-bold">Materiały</p>
		<ul>
			<li><a href="https://lo1.sandomierz.pl/ecg/edytor-tekstu">Edytor tekstu »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/arkusz-kalkulacyjny">Arkusz kalkulacyjny »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/bazy-danych">Baza danych »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/grafika-rastrowa">Grafika rastrowa »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/grafika-wektorowa">Grafika wektorowa »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/grafika-3D">Grafika 3D »»»</a></li>
			<li><a href="https://lo1.sandomierz.pl/ecg/algorytmy">Algorytmy »»»</a></li>
                  <li><a href="https://lo1.sandomierz.pl/ecg/materialy">Wszystkie »»»</a></li>
		</ul></div>';
		echo '<div class="alert fw-bold bg_secondary br_color"><a href="https://lo1.sandomierz.pl/ecg/pso-informatyka">Zasady pracy i oceniania »»»</a></div>';
		echo '<div class="alert fw-bold bg_secondary br_color">Zaktualizowane</div>';
		echo '<div>'.show_lastUpdate($ile_lastUpdate).'</div>';
	} else if (!empty($parent)) { // podstrona strony poziomu głównego
		// echo 'Parent: '.$parent;
		$ppdata=menu_data($parent); // dane rodzica
		// print_r($ppdata);
		echo '<div class="alert alert-primary fw-bold">'.$ppdata['menu_text'].'</div>';
		$podmenu = return_i18n_menu_data($slug, 1, 1, $show=I18N_FILTER_MENU | I18N_FILTER_CURRENT | I18N_OUTPUT_MENU);
        //print_r(menu_data(return_page_slug()));
        if (!empty($podmenu)) {
        	echo '<div><ul>';
        	foreach ($podmenu as $k => $v) {
        		echo_menu_item($v);
        	}
        	echo '</ul></div>';
		}
	}
?>
      <div class="alert fw-bold bg_secondary br_color">Na skróty</div>
      <div><?php get_component('sidebar');  ?></div>
      </div>