<?php

require_once dirname(__DIR__)."/config/database.php";


function essai(){
$pdo = connexionDB();
$sql = "SELECT * FROM fournisseur";
// $query=$pdo->query($sql);
// $a= $query->fetch();
$b=query( $pdo, $sql,true);
//var_dump($b);
}



function essai1():array{
$pdo =connexionDB();
$sql = " SELECT 
    a.refBl,
    f.nom,

    COALESCE(SUM(la.qteRecue * la.prixAchatReel), 0) AS montant_recu,

    COALESCE(SUM(la.qteAppro * la.prixAchatReel), 0) AS montant_appro,

    CASE 
        WHEN COALESCE(SUM(la.qteRecue * la.prixAchatReel), 0)
           = COALESCE(SUM(la.qteAppro * la.prixAchatReel), 0)
        THEN 'CONCORDE'

        ELSE 'ECART : ' ||
             (
                 COALESCE(SUM(la.qteRecue * la.prixAchatReel), 0)
                 -
                 COALESCE(SUM(la.qteAppro * la.prixAchatReel), 0)
             )::TEXT
    END AS diagnostic,

    CASE 
        WHEN COALESCE(SUM(la.qteRecue * la.prixAchatReel), 0)
           = COALESCE(SUM(la.qteAppro * la.prixAchatReel), 0)
        THEN 'success'
        ELSE 'danger'
    END AS color

FROM fournisseur f

INNER JOIN approvisionnement a 
    ON f.id = a.fournisseur_id

INNER JOIN ligneAppro la 
    ON a.id = la.approvisionnement_id

GROUP BY 
    a.refBl,
    f.nom";

    $b=query( $pdo, $sql,false);
    $pdo = null;


   return $b;
    }



function essai3():array{
$pdo = connexionDB();
$sql ="SELECT
    a.id,
    a.nom,
    a.stock,
    a.stock_minimum,
    f.nom AS fournisseur
FROM article a
JOIN fournisseur f ON f.id = a.fournisseur_id
WHERE a.stock <= a.stock_minimum
ORDER BY a.stock ASC";



    $f=query( $pdo, $sql,false);
    $pdo = null;
    return $f;
    // var_dump($f);
    // die;
}



function essai2():array{
$pdo = connexionDB();
$sql ="SELECT
    a.id,
    a.refBL,
    a.date,
    f.nom AS fournisseur,
    s.nom AS statut,
    COALESCE(
        SUM(la.qteAppro * la.prixAchatReel),
        0
    ) AS montant
FROM approvisionnement a
INNER JOIN fournisseur f
    ON f.id = a.fournisseur_id
INNER JOIN statut s
    ON s.id = a.statut_id
LEFT JOIN ligneAppro la
    ON la.approvisionnement_id = a.id
GROUP BY
    a.id,
    a.refBL,
    a.date,
    f.nom,
    s.nom
ORDER BY a.date DESC";


 $e=query( $pdo, $sql,false);
    $pdo = null;
// var_dump($e);
// die;
    return $e;
}




























?>
