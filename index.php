<?php
include 'classes.php';
session_start();

if(isset($_GET['reset'])){
    session_destroy();
    header("location:index.php");
    exit;
}

if(!isset($_SESSION['Game'])){
    $_SESSION['Game'] = new Spelleider(4); // hier kan je de aantal spelers veranderen
}

$Game = $_SESSION['Game'];
if(!isset($Game->winnaar)){$Game->winnaar = null;}

if(isset($_GET['Kaart'])){
    $Game->Klik($_GET['Kaart']);
}

$_SESSION['Game'] = $Game;

$D = count($Game->Deck->Kaarten); if($D>21){$D=21;}
$A = count($Game->Aflegstapel->Kaarten); if($A>21){$A=21;}
$aantalSpelers = count($Game->Spelers);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Pesten OOP</title>
    <style type="text/css">
body{background-color:green;color:white;font-family:sans-serif;margin:0;padding:0;}
.info-panel{position:relative;z-index:1000;text-align:center;background:rgba(0,0,0,0.5);padding:10px;}
.info-panel h1{font-size:24px;margin:0;}
kaart img{height:154px;}
hand{width:300px;height:200px;display:block;position:absolute;}
hand kaart{display:block;position:inherit;bottom:0px;cursor:pointer;}
hand kaart:hover{top:0px;}
deck,aflegstapel{width:125px;left:550px;height:175px;float:left;display:block;}
deck{cursor:cell;pointer-events:all;z-index:5;}
deck kaart{left:<?php echo $D;?>px;bottom:<?php echo $D;?>px;position:absolute;pointer-events:none;}
aflegstapel kaart{left:<?php echo $A+125;?>px;bottom:<?php echo $A;?>px;position:absolute;}
<?php for($d=$D;$d>0;$d--){?>deck kaart:nth-child(<?php echo $d;?>){left:<?php echo $d;?>px;bottom:<?php echo $d;?>px;}<?php }?>
<?php for($a=$A;$a>0;$a--){?>aflegstapel kaart:nth-child(<?php echo $a;?>){left:<?php echo $a+125;?>px;bottom:<?php echo $a;?>px;}<?php }?>
.P0{left:250px;bottom:20px;}
.P1{transform:rotate(90deg);left:0px;top:250px;}
.P2{transform:rotate(180deg);left:250px;top:20px;}
.P3{transform:rotate(-90deg);right:0px;top:250px;}
tafel{width:250px;left:250px;top:250px;position:absolute;}
.reset-link{position:fixed;top:10px;right:10px;background:red;color:white;padding:10px;text-decoration:none;z-index:2000;}
<?php for($s=0;$s<$aantalSpelers;$s++){
$kaartaantal = count($Game->Spelers[$s]->Kaarten);
if($kaartaantal>15){$graden=150;}else{$graden=80;}
for($k=1;$k<=$kaartaantal;$k++){
echo ".P".$s." kaart:nth-child(".$k."){transform:rotate(".((($graden/$kaartaantal)*$k)-($graden/2))."deg);left:".(50+(($graden/$kaartaantal)*$k))."px;}";
}}?>
    </style>
</head>
<body>

    <div class="info-panel">
        <?php if($Game->winnaar !== null){ ?>
            <h1>Speler <?php echo $Game->winnaar + 1; ?> heeft gewonnen!</h1>
        <?php }else{ ?>
            <h1>Speler <?php echo $Game->beurt + 1; ?> aan de beurt</h1>
        <?php } ?>
    </div>

    <?php $Game->Show(); ?>

    <a href="index.php?reset=1" class="reset-link">Reset Game</a>

</body>
</html>
