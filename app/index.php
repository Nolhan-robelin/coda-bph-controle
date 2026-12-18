<?php

require_once 'inc/page.inc.php';

const MAXIMUM_ALUMETTES = 21;
$
function afficherAlumettes (int $nbAlumettes = MAXIMUM_ALUMETTES): string{
    $alumettes = "<p>";

    foreach(range(0,$nbAlumettes) as $newalumette){
        $alumettes .= " | ";
    }
    $alumettes .= "</p>";

    return $alumettes;
}

$nombreAlumettesPrises = htmlspecialchars($_POST["take"]);
$errorMessageTake = "";

if ($nombreAlumettesPrises <= 0 || $nombreAlumettesPrises > 3){
    $errorMessageTake = "<p color='red'> Choix hors champs </p>";
}

if ($errorMessageTake === ""){
    $nombreAlumettesRestantes = htmlspecialchars($_POST["remaining"])? htmlspecialchars($_POST["remaining"]) - $nombreAlumettesPrises: MAXIMUM_ALUMETTES;
}
else{
    $nombreAlumettesRestantes = htmlspecialchars($_POST["remaining"])? htmlspecialchars($_POST["remaining"]): MAXIMUM_ALUMETTES;

}

$choixMaxPhp = $nombreAlumettesRestantes <= 3? $nombreAlumettesRestantes: 3;

$phpChoice = random_int(1, $choixMaxPhp);
$phpChoiceText = "";

if ($errorMessageTake === "" && $nombreAlumettesRestantes !== MAXIMUM_ALUMETTES){
    $nombreAlumettesRestantes -= $phpChoice;
    $phpChoiceText = "<p>PHP retire $phpChoice allumettes</p>";
}

$html = "<h1>Le jeu des allumettes</h1>";

$alumettesAffiche = afficherAlumettes($nombreAlumettesRestantes);

$form = <<<HTML
    <form method="POST" action="/" name="alumettes"> 
        <input type="hidden" name="remaining" value="$nombreAlumettesRestantes">Il y a $nombreAlumettesRestantes allumettes restantes !</input>
        <input name="take" placeholder="Nombre entre 1 et 3">Combien d'alumettes allez vous choisir ?</input>
    </form>
HTML;



$page = new HTMLPage('Le jeu des allumettes');
$page->setupBootstrap();
$page->addContent($html);  
$page->addContent($alumettesAffiche);
$page->addContent($phpChoiceText);
$page->addContent($errorMessageTake); 
$page->addContent($form); 
echo $page->render();
