<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <h1>This is gamedata</h1>
    <h2>Select profile</h2>
    <div id="profile" class="p-2 flex justify-center gap-4 flex-col"></div>
</body>
<script>
    const profile = document.getElementById("profile")
    fetch("/api/players")
        .then(response => response.json())
        .then(data => {
            data.data.forEach((d) => {
                profile.innerHTML += `
            <a href="gameplay/${d.id}"" class="p-4 rounded-2xl bg-neutral-200 w-full flex items-center gap-2 cursor-pointer hover:opacity-70">
                <div class="p-2 rounded-xl bg-neutral-100">
                UID 
                ${d.id}
                </div>
                    ${d.username} Highest Level : ${d.level}
            </a>
            `
            })
        })
</script>

</html>
