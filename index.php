<?php
$conn = new mysqli("localhost", "elliot", "ABC123_", "store");
$sql "INSERT INTO users(username, password)
VALUES ('leo_1', 'leo_1')";
session_start();
$correctPassword = "ABC123_";
$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    if($password == $correctPassword){
$_SESSION["logged_in"] = true;
$_SESSION["username"] = $username;
$message = "Du loggade in.";
    }else{
        $message = "fel lösenord.";
    }
    }

    if(isset($_SESSION["logged_in"])) {
        $username = $_SESSION["username"];
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    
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
<?php if(isset($_SESSION["logged_in"])): ?>
    <h1>
        välkommen, <?php echo $username; ?>
    </h1>
    <?php endif; ?>
    <?php if(!isset($_SESSION["logged_in"])): ?>
    <form action="index.php" method="POST">
        <input type="text" name="username">
        <input type="password" name="password">
        <button type="submit">LOGGA IN</button>
</form>
<?php endif; ?>
    <?php $smartschoolboynein = 20;
    if ($smartschoolboynein >= 18) {
        echo "du är en bajsapa.";
    }else{
        echo "du är inte en bajsapa.";
    }
?>
<?php echo $message; ?>
</body>

</html>