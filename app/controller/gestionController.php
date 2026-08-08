<?php

require_once dirname(__DIR__)."/model/gestionModel.php";

function affiche(){
// essai();

    $datas = essai1();
//     var_dump($datas);
//     die;
    $datass =essai2();
//    var_dump($datass);
//       die;
//     $datasss = essai3();
//    var_dump($datass);
//       die;
require_once dirname(__DIR__)."/view/gestionView.php";

}

