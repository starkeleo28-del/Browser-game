<?php

session_start();

$namn ="";

$inmatat_lösenord = $_GET["password"]; // Användarens inmatning.
$rätt_lösenord = "ABC123_"; // Definierar rätt lösenord.
$namn = $_GET["name"];
if(isset($_SESSION["logged_in"])) {
    $namn = $_SESSION["name"];
    echo "Välkommen $namn.";
} else {
    if(isset($_GET["password"])) { // Ser om "password"-nyckeln är definieringen.
        if($inmatat_lösenord == $rätt_lösenord) {
            $_SESSION["logged_in"] = true;// Jämför variablerna
           $_SESSION["name"] = $namn;
            // Loggar in användaren
            
        }else{
            echo"Fel lösenord."; // Berättar att lösenordet är fel.
        }
    }else{
        echo "Vänligen skriv ditt lösenord.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src ="logic.js" defer></script> 

</head>
<body>
    <p>Points: <span id="points">0</span></p>
  

    <img id="click" src="https://i1.sndcdn.com/artworks-gH94b9xbnZlh5baH-kynzaw-t1080x1080.jpg" alt="click">
    <img id="click2" src="https://static.vecteezy.com/system/resources/thumbnails/055/608/060/small/cursor-icon-pointer-cursor-finger-pointer-clicking-mouse-cursor-png.png" alt="">
    <div></div>
    <audio id="mouseclick" src="https://cdn.pixabay.com/download/audio/2026/02/09/audio_e7f34e8398.mp3?filename=soundreality-sound-of-mouse-click-4-478760.mp3"></audio>

    <aside id="upgradeBar">
        <h2>Upgrades</h2>

        <p class="upgradeStat">Points per click: <span id="pointsPerClick">1</span></p>
        <p class="upgradeStat">Clicks per second: <span id="clicksPerSecond">0</span></p>
        <p class="upgradeStat">Upgrade cost: <span id="upgradecost">20</span></p>
        <progress id="upgradeCostBar" value="0" max="20"></progress>

        <button id="pointUpgrade" type="button">
            Upgrade points per click
        </button>

        <button id="secondUpgrade" type="button">
            Upgrade clicks per second
        </button>
    </aside>

    <?php $smartschoolboynein = 20;
    if ($smartschoolboynein >= 18) {
        echo "du är en bajsapa.";
    }else{
        echo "du är inte en bajsapa.";
    }
?>

</body>
<?php if(!isset($_SESSION["logged_in"])): ?>
    <form action="index.php" method="POST">
        <input type="text" name="username">
        <input type="password" name="password">
        <button type="submit">LOGGA IN</button>
</form>
<?php endif; ?>
</html>