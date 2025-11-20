<!-- Name: Baris, Winnie Anthonette D.
    Section: WD-201
    Datw: Nov. 20, 2025
-->


<?php
    //String Variables
    $title = "Who Knows";
    $artist = "Daniel Caesar";
    $mood = "Reflective";

    //numeric variables
    $verseCount = 2;
    $repeatChorus = 2;
    $bridge = 1;

    //highlighted words
    $nouns = ["time", "chances", "line", "mind", "girl", "coward", "disguise", "flower", "steward", "power", "city", "future"];
    $verbs = ["be", "know", "step", "feel", "be", "is", "snow", "will", "be", "get", "think", "take"];
    $adjectives = ["waste", "good", "wrong", "hot", "precarious", "unsure", "sustainable", "pure", "kind", "mature", "divine", "unattainable", "ever-giving", "incompetent"];
    
    //verse
    $verse1 = [
    "I'll probably be a waste {$adjectives[0]} of your time {$nouns[0]}, but who knows? {$verbs[1]}
    Chances {$nouns[1]} are I'll step {$verbs[2]} out of line {$nouns[2]}, but who knows?
    Lately, you've set up in my mind {$nouns[3]}
    Yeah, girl{$nouns[4]}, you, and I like that"];

    $verse1lyrics = implode(" ", $verse1);

    $chorus1 = [
    "Lately, I've been thinking that perhaps I am a coward {$nouns[5]}
    Hiding in a disguise{$nouns[6]} of an ever-giving {$adjectives[1]} flower {$nouns[7]}
    Incompetent steward {$nouns[8]} of all of that sweet, sweet power {$nouns[9]}" ];

    $chorus1lyrics = implode(" ", $chorus1);  

    $verse2 = [
    "Yesterday was feeling so good {$adjectives[2]} , now it's gone
    I'd feel like that always if I could, is that wrong? {$adjectives[3]}
    Tell me 'bout the city {$nouns[10]}you're from
    Is it hot? Does it snow there?"];

    $verse2lyrics = implode(" ", $verse2);

    $chorus2 = [
    "Lately, I've been thinking 'bout my precarious {$adjectives[4]} future {$nouns[11]}
    Will you be there with me by my side, my girl, my shooter?
    Who's to say who calculates? Not me, I'm no computer"];

    $chorus2lyrics = implode(" ", $chorus2);   

    $bridge = [
    "Is it a crime to be unsure? {$adjectives[5]}  (Let me know, let me know, let me know, let me)
    In time we'll find (Let me know, let me know, let me know, let me)
    If it's sustainable {$adjectives[6]} (Let me know, let me know, let me know, let me)
    You're pure {$adjectives[7]} , you're kind (Let me know, let me know, let me know, let me)
    Mature, divine {$adjectives[8]}  (Let me know, let me know, let me know, let me)
    You might be too good for me, unattainable {$adjectives[9]}  (Let me know, let me know, let me know, let me)"];

    $bridgelyrics = implode(" ", $bridge);

    $fulltitle = $title . " " . $artist;
?>


<!-- OPERATORS -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,
    initial-scale=1">
    <title>Who Knows - Daniel Caesar</title>
    <style>
        html {
            font-family: Garamond, sans-serif;
            color: black;

        }

        body {
            background-color:rgb(131, 41, 41);
            text-align: center

        }

        .album-cover {
            background-image: url("https://t2.genius.com/unsafe/197x197/https%3A%2F%2Fimages.genius.com%2Fb24ce29c094a185880632f403290d3b7.1000x1000x1.png")
        }
    </style>
</head>
<body>
    <img src = "https://t2.genius.com/unsafe/197x197/https%3A%2F%2Fimages.genius.com%2Fb24ce29c094a185880632f403290d3b7.1000x1000x1.png">


    <h1><?= $title ?></h1>
    <h2><?= $artist ?></h2>
    <h2><?= $mood ?></h2>


    <h3>Verse 1</h3>
    <p><?= $verse1lyrics ?></p>
    <br>

    <h3>Chorus 1</h3>
    <p><?= $chorus1lyrics?></p>
    <br>

    <h3>Verse 2</h3>
    <p><?= $verse2lyrics ?></p>
    <br>

    <h3>Chorus 2</h3>
    <p><?= $chorus2lyrics ?></p>
    <br>

    <h3>Bridge</h3>
    <p><?= $bridgelyrics ?></p>
    <br>

</body>
</html>