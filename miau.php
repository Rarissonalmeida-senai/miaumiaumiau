<?php 
echo "Miau, Mundo!";
$nome = "Gato do Cabral";
echo "<br>";
echo "O nome do gato é: $nome";
$sache_frango = 5;
$sache_peixe = 3;
$total_sache = $sache_frango + $sache_peixe;
echo "<br>";
echo "$nome tem $sache_frango sachês de frango e $sache_peixe sachês de peixe e o total de sachês que o gatinho tem é $total_sache";
$primeiro_nome = " Gato do Cabral";
$sobrenome = "de Carvalho";
echo "<br>";
echo $primeiro_nome . "  " . $sobrenome;
echo "<br>";
$estacomfome = true;
if ($estacomfome) { echo "hora de miar por comida!";
} 
else { echo "hora de tirar uma soneca!";}
echo "<br>";
$idadedogato = 8;
if ($idadedogato >7){echo "sênior";} else{echo "jovem";}
echo "<br>";
$favoritos = array("ratinho de borracha", "caixa de papelão", "catnip");
echo $favoritos[2];
echo "<br>";
function fazercarinho($nome) {
    return $nome . "esta ronronando ... purr!";
}
echo fazercarinho("Gato do Cabral");
?>