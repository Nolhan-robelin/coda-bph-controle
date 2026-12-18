<?php

require_once 'inc/page.inc.php';

const MAXIMUM_ALUMETTES = 21;

function afficherAlumettes (int $nbAlumettes = MAXIMUM_ALUMETTES): string{
    $alumettes = "<p>";

    foreach(range(0,$nbAlumettes) as $newalumette){
        $alumettes .= " | ";
    }
    $alumettes .= "</p>";

    return $alumettes;
}


$nombreAlumettesPrises = htmlspecialchars($_POST["name"]);
$errorMessageTake = "";
if ($nombreAlumettesPrises <= 0 || $nombreAlumettesPrises > 4){
    $errorMessageTake = "<p color='red'> Choix hors champs </p>";
}

$nombreAlumettesRestantes = htmlspecialchars($_POST["value"])? $_POST["value"] : MAXIMUM_ALUMETTES;

$html = "<h1>Le jeu des allumettes</h1>";

$alumettesAffiche = afficherAlumettes($nombreAlumettesRestantes);

$nombreAlumettesText = "<p> Il y a $nombreAlumettesRestantes allumettes restantes !</p>";

$form = <<<HTML
    <form method="POST" action="/" name="alumettes"> 
        <input name="take" value="$nombreAlumettesRestantes">Combien d'alumettes allez vous choisir ?</input>
    </form>
HTML;



$page = new HTMLPage('Le jeu des allumettes');
$page->setupBootstrap();
$page->addContent($html);  
$page->addContent($alumettes); 
$page->addContent($nombreAlumettesText); 
$page->addContent($errorMessageTake); 
$page->addContent($form); 
echo $page->render();
