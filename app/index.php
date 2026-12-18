<?php

require_once 'inc/page.inc.php';

function affichageAlumettes(int $nbAlumettes): string {
    $text = "";
    for ($i = 0; $i < $nbAlumettes; $i++) {
        $text .= "<p>  -------o alumette</p>\n";
    }
    $text .= "il reste : $nbAlumettes  alumettes";
    return $text;
}

$page = new HTMLPage('Le jeu des allumettes');

// À vous de jouer : le jeu se construit ici.

$alumettes = affichageAlumettes(21);

$html = <<<HTML
    $alumettes;
HTML;

echo $page->addContent($html)->render();
