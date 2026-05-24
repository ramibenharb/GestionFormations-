<?php 
echo('hello world <br>');
$nom="rami";
$prenom="benharb";
echo('hello '.$nom);
echo("les variables".$GLOBALS['nom']);



?>

<?php
function message($msg,$ms) {
echo " $msg!","$ms";

}
message("bonjour","tous mondes"); 
$g="A";
$f=ord($g);

echo($f);
echo(strtoupper("rami"));
echo date("d/m/Y");

?>