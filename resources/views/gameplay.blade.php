<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="/css/style.css">

</head>
<body>
    <x-navbar>
        <a href="/users">Home</a>
        <div class="flex gap-2 text-white">
            {{ $post['username'] }}
            <div class=""></div>
            Current Level : {{ $post['level'] }}
        </div>
    </x-navbar>
    <h1>Laggy Bird</h1>
    
    <div id="player"></div>
    <div id="obstacle">
        <!-- <div class="wallTerrain">
            <div class="fixWalls"></div>
            <div class="fixWalls"></div>
        </div> -->
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
        <div class="wallTerrain">
            <div class="walls"></div>
            <div class="walls"></div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const level = {{ $post['level'] }}
    console.log(level)
</script>
<script src="/js/script.js"></script>
<script src="/js/obstacle.js"></script>
<script src="/js/winlose.js"></script>
</html>
