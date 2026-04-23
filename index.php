<!DOCTYPE html>
<html>
<head>
<title>Cinematic Story</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    margin: 0;
    font-family: Georgia, serif;
    background: black;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* background glow */
.bg {
    position: fixed;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at center, #111, #000);
    z-index: 0;
}

.container {
    text-align: center;
    z-index: 1;
    position: relative;
    animation: fadeIn 2s ease;
}

h1 {
    font-size: 50px;
    letter-spacing: 3px;
    text-shadow: 0 0 20px rgba(255,255,255,0.2);
}

p {
    font-size: 18px;
    opacity: 0.8;
    margin-bottom: 30px;
}

.start-btn {
    display: inline-block;
    padding: 15px 30px;
    font-size: 18px;
    color: black;
    background: white;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.start-btn:hover {
    background: #ddd;
    transform: scale(1.05);
}

/* fade animation */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>

</head>

<body>

<div class="bg"></div>

<div class="container">

    <h1>💔 A STORY OF MEMORY</h1>

    <p>
        Some love stories are never written…  
        they are only remembered.
    </p>

    <a class="start-btn" href="chapter.php?page=1">
        ▶ Start Story
    </a>

</div>

</body>
</html>