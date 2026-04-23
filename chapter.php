<?php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$chapters = [

1 => [
"title" => "Chapter 1: The Beginning of Everything",
"text" => "He was just a boy in a world that never paused for him.\nSchool bells echoed, friends laughed, and life kept moving.\nBut somewhere quietly… she became part of his thoughts.",
"image" => "assets/images/ch1.jpg"
],

2 => [
"title" => "Chapter 2: The Quiet Presence",
"text" => "She wasn’t loud. She didn’t try to be noticed.\nBut to him… she was everything without trying.",
"image" => "assets/images/ch2.jpg"
],

3 => [
"title" => "Chapter 3: Silent Love",
"text" => "He found comfort in her presence.\nEven in arguments… he never stayed to win.\nHe would walk away silently.\nNot because he stopped caring… but because he cared too much to hurt her.",
"image" => "assets/images/ch3.jpg"
],

4 => [
"title" => "Chapter 4: The Question",
"text" => "“Do you love me?” she asked.\n\nHis heart already knew.\nBut fear kept him silent.\n\n“No… I don’t.”\n\nAnd that silence changed everything.",
"image" => "assets/images/ch4.jpg"
],

5 => [
"title" => "Chapter 5: Unchanged Heart",
"text" => "Time passed… but nothing inside him changed.\nNo one replaced her place.\nHe never moved on… because he never stopped loving her.",
"image" => "assets/images/ch5.jpg"
],

6 => [
"title" => "Final Chapter: Always Hers",
"text" => "Years went by.\nLife continued.\nBut his heart stayed there… with her.\nHe never said it… but he lived it every day.",
"image" => "assets/images/ch6.jpg"
],

7 => [
"title" => "Final Echo: She Was Always the Ending",
"text" => "Years passed…\nLife kept moving forward like it always does… college, friends, laughter, new days that never paused for anyone.\n\nBut he never really learned one thing… how to let her go.\n\nHe never told her what he truly felt.\nNot because it wasn’t real… but because he kept believing there would be more time.\n\nAnd that became his quiet mistake.\n\nBecause some feelings don’t wait for the future…\nand some people don’t stay long enough for courage to arrive.\n\nStill, he stayed silent.\nAfraid that one truth might end even the small connection they still had.\n\nThey rarely meet anymore.\nBut they still talked… through texts, late nights, short replies that meant everything to him.\n\nAnd even as distance slowly grew between their lives…\nhis heart never moved away from her.\n\nBecause no matter how far she went,\nsome part of him always stayed with her.\n\nEven if she never knew it.",
"image" => ""
]

];

if (!isset($chapters[$page])) $page = 1;

$data = $chapters[$page];
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $data["title"]; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&family=Playfair+Display:wght@400;600&display=swap');

body {
    margin: 0;
    font-family: 'Playfair Display', serif;
    color: white;
    overflow-x: hidden;
    background: black;
}

/* glowing animated background */
body::before {
    content: "";
    position: fixed;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 20% 20%, #ff00cc33, transparent 40%),
                radial-gradient(circle at 80% 80%, #00ffff22, transparent 40%),
                radial-gradient(circle at 50% 50%, #ffffff10, transparent 50%);
    animation: moveBg 10s infinite alternate;
    z-index: 0;
}

@keyframes moveBg {
    from { transform: translate(0,0); }
    to { transform: translate(-50px,-50px); }
}

.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.65);
    z-index: 1;
}

.container {
    position: relative;
    z-index: 2;
    padding: 60px 20px;
    text-align: center;
}

/* title glow */
h1 {
    font-size: 38px;
    font-family: 'Orbitron', sans-serif;
    text-shadow: 0 0 10px #ff00cc, 0 0 20px #00ffff;
    margin-bottom: 20px;
}

/* image glow */
.story-img {
    width: 70%;
    max-width: 450px;
    border-radius: 20px;
    transition: 0.5s;
    box-shadow: 0 0 25px rgba(255,255,255,0.2);
}

.story-img:hover {
    transform: scale(1.03);
    box-shadow: 0 0 40px #ff00cc88, 0 0 60px #00ffff55;
}

/* text */
#story {
    font-size: 20px;
    max-width: 700px;
    margin: 30px auto;
    line-height: 1.7;
}

/* navigation */
.nav {
    display: flex;
    justify-content: space-between;
    max-width: 500px;
    margin: 40px auto;
}

.nav a {
    padding: 12px 18px;
    border: 1px solid #fff;
    text-decoration: none;
    color: white;
    border-radius: 12px;
    transition: 0.3s;
}

.nav a:hover {
    background: white;
    color: black;
}

/* music */
.music-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 10px 14px;
    cursor: pointer;
    border: 1px solid white;
    background: rgba(255,255,255,0.1);
    color: white;
    border-radius: 10px;
    z-index: 3;
}

/* FINAL QUOTE */
.final-quote {
    margin-top: 50px;
    font-size: 22px;
    max-width: 750px;
    margin-left: auto;
    margin-right: auto;
    padding: 25px;
    border-radius: 20px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
    text-shadow: 0 0 15px #ff4fd8, 0 0 25px #00f7ff;
    animation: glowPulse 3s infinite alternate;
}

@keyframes glowPulse {
    from { box-shadow: 0 0 10px #ff4fd833; }
    to { box-shadow: 0 0 35px #00f7ff55; }
}
</style>
</head>

<body>

<div class="overlay"></div>

<audio id="bgmusic" loop>
    <source src="assets/music/sad-piano.mp3" type="audio/mp3">
</audio>

<button onclick="startMusic()" class="music-btn">🎵 Play</button>

<div class="container">

    <h1><?= $data["title"]; ?></h1>

    <?php if(!empty($data["image"])): ?>
        <img src="<?= $data["image"]; ?>" class="story-img">
    <?php endif; ?>

    <p id="story"></p>

    <?php if($page == 7): ?>
        <div class="final-quote">
            “Some people never leave your life…  
            they just stop walking beside you,  
            and start living inside your memory.”
        </div>
    <?php endif; ?>

    <div class="nav">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page-1; ?>">⬅ Previous</a>
        <?php endif; ?>

        <?php if($page < count($chapters)): ?>
            <a href="?page=<?= $page+1; ?>">Next ➡</a>
        <?php endif; ?>
    </div>

</div>

<script>
let music = document.getElementById("bgmusic");

window.onload = function () {
    let time = localStorage.getItem("musicTime");
    if (time) music.currentTime = time;

    if (localStorage.getItem("musicPlaying") === "true") {
        music.play().catch(() => {});
    }
};

setInterval(() => {
    localStorage.setItem("musicTime", music.currentTime);
}, 1000);

function startMusic() {
    music.play().then(() => {
        localStorage.setItem("musicPlaying", "true");
    });
}

// typewriter
let text = <?= json_encode($data["text"]); ?>;
let i = 0;

function typeWriter() {
    if (i < text.length) {
        document.getElementById("story").innerHTML += text.charAt(i);
        i++;
        setTimeout(typeWriter, 20);
    }
}

typeWriter();
</script>

</body>
</html>