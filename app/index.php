<?php

require_once 'inc/page.inc.php';

// À vous de jouer : le jeu se construit ici.



function affichageAlumettes(int $nbAlumettes): string {
    $text = "";
    for ($i = 0; $i < $nbAlumettes; $i++) {
        $text .= "<p>  -------o alumette</p>\n";
    }
    $text .= "il reste : $nbAlumettes  alumettes";
    return $text;
}


$nbAlumettesRetire = (int) htmlspecialchars($_POST["nbalumette"] ?? 0);
$nbAlumettesRestantes = (int) htmlspecialchars($_POST["restant"] ?? 21);
if ($nbAlumettesRetire !== 0) {
    $nbAlumettesRestantes -= $nbAlumettesRetire;
}
$defaite ="";
if ($nbAlumettesRestantes <= 0) {
    $defaite = "<p> vous avez perdu, vous avez retirer trop d alumettes</p>";
    $nbAlumettesRestantes = 21;
}
$page = new HTMLPage('Le jeu des allumettes');

$alumettes = affichageAlumettes($nbAlumettesRestantes);

$queries = 

$html = <<<HTML
    $alumettes;
    <form method="POST" action="index.php">
        <select name="nbalumette" id="1">
            <option selected value="0"> choisessez le nombre d alumettes a retirer</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select>
        <select name="restant" >
            <option value="$nbAlumettesRestantes"></option>
        </select>
        <button type="sumbit" name="sub">send</button>
    </form>
    $defaite;
HTML;

echo $page->addContent($html)->render();

