<?php if(!defined('IN_GS')){ die('you cannot load this page directly.'); }
/****************************************************
*
* @File:    template.php
* @Package:   wDesign
* @Action:    Ecg theme for the GetSimple 3.x by wDesign
*
*****************************************************/
?><!doctype html>
<?php require_once('header.php'); ?>

<div class="container">
  <div class="row">
    <div class="col-md-8">

      <div class="my-2 blog-header">
          <h1 class="text-center"><?php get_page_title(); ?></h1>
      </div>
      
      <div class="mt-4 row">
<?php
$addTags='';
if (isset($_GET['addTags'])) {
  $addTags = trim($_GET['addTags']);
  get_i18n_search_results(array('tags'=>'news202425','addTags'=>$addTags,'words'=>'','max'=>10,'numWords'=>15,'HEADER'=>null, 'live'=>0, 'ajax'=>0, 'showPaging'=>1));
} else {
  get_page_content();
}
?>
      </div>
    
    </div>

  <div class="col-md-3 offset-md-1">
    <?php require_once('sidebar.php'); ?>
  </div>
</div>
</div>

<?php require_once('footer.php'); ?>
