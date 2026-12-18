<?php

require_once 'inc/page.inc.php';

// À vous de jouer : le jeu se construit ici.


/**
 * Summary of affichageAlumettes permet d afficher les allumettes
 * @param int $nbAlumettes nombre d allumettes a afficher
 * @return string alumettes en html
 */
function affichageAlumettes(int $nbAlumettes): string {
    $text = "";
    for ($i = 0; $i < $nbAlumettes; $i++) {
        $text .= "<p>  -------o alumette</p>\n";
    }
    $text .= "il reste : $nbAlumettes  alumettes";
    return $text;
}


/**
 *  cette fonction permet a php de determiner le nombre d alumettes a tirer le plus interessant
 * @param int $allumettesRestantes allumettes restantes a tirer
 * @return int nombre d allumettes retirer par php
 */
function tiragePhp(int $allumettesRestantes) : int{
    if ($allumettesRestantes % 4 === 1)
        return 1;
    if ($allumettesRestantes % 4 === 2)
        return 2;
    if ($allumettesRestantes % 4 === 3)
        return 3;
    return rand(1,3);

}
$tirPhp = "";
$defaite = "";

$nbAlumettesRetire = (int) htmlspecialchars($_POST["nbalumette"] ?? 0);
$nbAlumettesRestantes = (int) htmlspecialchars($_POST["restant"] ?? 21);
if ($nbAlumettesRetire === 0)
        $defaite = "vous devez jouer quelquechoses  vous pouvez aussi appuyez sur reset pour recommencez";
if( (int) htmlspecialchars($_POST["reset"] ?? 0) !== 0){
    $nbAlumettesRestantes =21;
    $nbAlumettesRetire = 0;
}
if ($nbAlumettesRetire > 0 && $nbAlumettesRetire < 4) {
    $nbAlumettesRestantes -= $nbAlumettesRetire;

    $defaite = "";
    if ($nbAlumettesRestantes < 1) {
        $defaite = "<p> vous avez perdu, vous avez retirer trop d alumettes</p>";
        $nbAlumettesRestantes = 21;
    }
    if ($nbAlumettesRestantes != 21){
        $tirPhp = tiragePhp($nbAlumettesRestantes);
        $nbAlumettesRestantes -= $tirPhp;
        $tirPhp = "php a tirer : $tirPhp";
        if ($nbAlumettesRestantes < 1) {
            $defaite = "<p> PHP a retirer trop d alumettes vous avez gagnez</p>";
            $nbAlumettesRestantes = 21;
        }
    }
    else{
        $tirPhp = "";
    }
}



$alumettes = affichageAlumettes($nbAlumettesRestantes);


$html = <<<HTML
    $alumettes;
    <form method="POST" action="index.php">
        <select name="nbalumette" id="1">
            <option selected value="0"> choisessez le nombre d alumettes a retirer</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select>
        <select hidden name="restant" >
            <option value="$nbAlumettesRestantes"></option>
        </select>
        <button type="sumbit" name="sub">send</button>
        <button name="reset" value="1">reset</button>
    </form>
    $tirPhp
    $defaite
HTML;


$page = new HTMLPage('Le jeu des allumettes');
echo $page->addContent($html)->render();

