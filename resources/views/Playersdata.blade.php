<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>List User</h1>
    <ul id="list"></ul>
</body>
<script>
    // const posts = {{ $posts }}
    const list = document.getElementById("list")
    fetch("/api/players")
    .then(res=>res.json())
    .then(data=>{
        data.data.forEach((a)=>{
            list.innerHTML+=`
            <li>${a.username}</li>
            `
        })
    })
</script>
</html>