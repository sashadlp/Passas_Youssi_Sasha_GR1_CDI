<?php
$note1=2;
$note2=10;
$note3=15;
$nom="sasha";
function calculerMoyenne($note1,$note2,$note3){
    $moyenne=($note1+$note2+$note3)/3;
    return $moyenne;
}
function afficherResultat($nom,$moy){
    
    if ($moy>= 10){
        return"Bonjour $nom, votre moyenne de $moy est suffisante.";}
        else {
            return "Bonjour $nom, votre moyenne de $moy est insuffisante.";
        }
        }
        
 $resultatMoyenne = calculerMoyenne($note1, $note2, $note3);

$messageFinal = afficherResultat($nom, $resultatMoyenne);


echo $messageFinal;
?>