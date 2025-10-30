<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="bg-neutral-50">
    <form action="{{ route('api/register') }}" method="post" class="p-4">
        @csrf
        {{-- <form> --}}
        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12 w-[75dvw] my-8 mx-auto bg-neutral-800 p-8 rounded-4xl">
                <h2 class="font-semibold text-white text-lg text-center  ">Welcome To Laggy-Bird</h2>
                <p class="mt-1 text-gray-400 font-light text-center text-sm  ">Please complete these form first</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8">
                    <div class="sm:col-span-3">
                        <label for="first-name" class="block text-sm/6 font-medium text-white">Username</label>
                        <div class="mt-2">
                            <input id="first-name" type="text" name="username" autocomplete="given-name"
                                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>

                        <div class="sm:col-span-4">
                            <label for="email" class="block text-sm/6 font-medium text-white">Email address</label>
                            <div class="mt-2">
                                <input id="email" type="email" name="email" autocomplete="email"
                                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                            </div>
                        </div>

                        <div class="col-span-full">
                            <label for="street-address" class="block text-sm/6 font-medium text-white">Password</label>
                            <div class="mt-2 flex">
                                <input id="input_pw" name="password" type="password"
                                    autocomplete="street-address"
                                    class="block w-100 rounded-l-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                <button id="show" type="button" class="w-25 bg-white text- rounded-r-md text-neutral-400 duration-500 hover:text-black bi bi-eye">
                                </button>
                            </div>
                            <input type="submit"
                                class="text-white p-2 px-4 rounded-md bg-white/5 outline-1 -outline-offset-1 outline-white/10 mt-4 duration-500 cursor-pointer hover:bg-white hover:text-black"
                                value="Submit">
                        </div>
                    </div>

                </div>
            </div>
    </form>

</body>
<script>
    const show = document.getElementById("show")
    const pw_input = document.getElementById("input_pw")
    let isShow = false

    show.addEventListener("click",()=>{
        if(!isShow){
            show.classList.remove("bi-eye")
            show.classList.add("bi-eye-slash")
            pw_input.setAttribute('type','text')
            isShow = !isShow
        }else{
            show.classList.add("bi-eye")
            show.classList.remove("bi-eye-slash")
            pw_input.setAttribute('type','password')
            isShow = !isShow
        }
    })
</script>
</html>
