
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Icon favicon -->
    <link rel="icon" type="image/png" href="{{ asset('media/favicon2.png')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/select2@4.1.0.min.css') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .lds-dual-ring:after {
            content: " ";
            position: absolute;
            width: calc(1.5vw + 5vh);
            height: calc(1.5vw + 5vh);
            font-size: 1vw;
            border-radius: 50%;
            border: 6px solid #fff;
            border-color: #fff transparent #fff transparent;
            animation: lds-dual-ring 1.2s linear infinite;
        }
        .overlay.hidden {
            visibility: hidden;
            opacity: 0;
            transition: all 0.5s ease-in;
        }
        .lds-dual-ring {
            visibility: visible;
            opacity: 1;
            align-items: center;
            background-color: black;
            transition: all 0.1s ease-in;
            margin: 0 auto;
            position: absolute;
            left: 30%;
            top: 1.5rem;
        }
        @keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
        }
        .overlay {
            position: fixed;
            display: flex;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: #303030;
            z-index: 999;
            opacity: 1;
            transition: all 0.5s;
        }
        .imgContainer {
            position: relative;
        }
        .loading {
            margin: auto;
            padding-top: calc((1.5vw + 5vh) + 3rem);
            color: #fff;
            font-size: calc(1vw + 1.5vh);
            position: relative;
        }
        .loading span{
            /* font-size: calc(1vw + 1.5vh); */
            font-family: "Times New Roman", Times, serif;
        }
        .l {
            position: fixed;
            font-size: 18px;
            top: 38%;
            left: 47.3%;
            color: #fff;
        }
        @keyframes lds-dual-ring {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        @keyframes blink {50% { color: transparent }}
        .loading__dot { animation: 2s blink infinite }
        .loading__dot:nth-child(2) { animation-delay: 250ms }
        .loading__dot:nth-child(3) { animation-delay: 500ms }

        .select2-container .select2-dropdown .select2-results__options {
            max-height: 360px !important;
        }
        .select2 {
            width: 100%!important; /* force fluid responsive */
        }
        .loading_load {
            display: flex;
            align-items: center;
            justify-content: center;
            /* background-color: rgb(55 53 53 / 80%); */
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        .logo-text-cps {
            font-size: 30px;
        }

        @font-face {
            font-family: 'Bromello';
        }

        .logo-text-ll {
            font-family: 'Bromello', cursive;
            font-size: 22px;
            color: white;
        }

        .logo-text-bb {
            font-size: 22px;
        }


        .loaderslide {
            width: 100%;
            height: 100%;
            /* background-color: black; */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 9999;
            animation: slide_up 1s linear 0.7s forwards;
        }

        @keyframes slide_up {
            0% { height: 100%; }
            70% { height: 10%; }
            100% { height: 0%; display: none; }
        }

        .bg-image {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .slide-up {
            transform: translateY(-100%);
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 1rem 2rem;
            border-radius: 12px;
        }

        img {
            width: 65px;
            /* mix-blend-mode: multiply; */
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(-25%);
                animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
            }
            50% {
                transform: translateY(0);
                animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
            }
        }

        .animate-bounce {
            animation: bounce 1s infinite;
        }
    </style>
</head>

<body>

    @php
        $text0 = "SSUP";
        $text1 = "cute press";
        $text2 = "Lalil";
        $text3 = "BISOUS";
        $logo = "Product Master";
    @endphp

    <div id="slide" class="loaderslide"></div>
    <!-- <div class="min-h-screen p-10" style="background-image: url('https://www.pixelstalk.net/wp-content/uploads/2016/07/1080p-Full-HD-Images-For-Desktop.jpg')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('https://www.ssup.co.th/wp-content/uploads/2024/04/new-member-april.jpg')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('https://www.orientalprincess.com/pub/media/wysiwyg/block-img-m2/beneficial/Getthelook-Website-04.jpg')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('https://www.orientalprincess.com/pub/media/wysiwyg/block-img-m2/beneficial/colors-hero-banner.jpg')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('https://www.ssup.co.th/wp-content/uploads/2022/11/shutterstock_2079577573.png')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/shutterstock_2079577573 - Copy-min.png')}}')"> -->
        <!-- <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/ChatGPT Image 21 ส.ค. 2568 16_26_32.png')}}')"> -->
            <!-- <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/redesign_guess_my_age_Content-02.jpg')}}')"> -->
        <!-- <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/npd-formenedt__.jpg')}}')"> -->
    <!-- <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/Research-6.svg')}}')"> -->
    <div class="min-h-screen p-10" style="background-image: url('{{ asset('media/makeup-cosmetics-1.png')}}')">
        <div class="flex">
            {{-- Left 60% (ว่างไว้ หรือใส่อะไรเพิ่มทีหลัง) --}}
            <div class="w-3/5 text-white dark:text-white">
                <!-- XXXXX -->
            </div>
            {{-- Right 40% (ข้อความโลโก้) --}}
            <div class="w-4/5 flex flex-col justify-center -mt-6 ml-5">

                <!-- <div style="margin-top: -20px; margin-right: 85px; margin-left: -90px;">
                    <img src="{{URL::asset('media/Logo-company.png')}}">
                </div> -->

                {{-- Logo Horse + SSUP --}}
                <div class="relative">
                    <!-- <img src="{{ URL::asset('media/Logo-company.png') }}" class="absolute -top-6 -left-24 z-0 animate-bounce" /> -->
                    <!-- <span class="relative z-10 self-start logo-text-cps font-serif font-semibold whitespace-nowrap text-white dark:text-white -ml-48 animate-fade-in-up">
                        @foreach(collect(mb_str_split($text0)) as $index => $char)
                            <span class="opacity-0 animate-slide-in" style="animation-delay: {{ $index * 0.1 }}s">
                                {!! $char === ' ' ? '&nbsp;' : $char !!}
                            </span>
                        @endforeach
                    </span> -->
                </div>
            </div>
        </div>

        <div class="g-2 flex flex-wrap items-center justify-center lg:justify-between">
            <div class="mb-12 grow-0 basis-auto md:mb-0 md:w-8/12 lg:w-6/12 xl:w-6/12 xl:ml-12">
            </div>
            <!-- <div class="mb-12 md:mb-0 md:w-8/12 lg:w-5/12 xl:w-4/12"> -->
            <div class="mb-12 md:mb-0 md:w-5/12 lg:w-5/12 xl:w-3/12">
                <div class="relative max-w-7xl rounded-md p-5 border-2 text-black dark:text-white shadow-md shadow-[#202020] dark:shadow-blue-500 mt-16 mr-10 -ml-1 backdrop-blur-sm" style="background-color: rgba(128, 128, 128, 0.3); border-color: #000;">
                    <form id="from_user" class="group js-validation-signin" action="javascript:void(0)" method="POST">
                        <div class="flex flex-row items-center justify-center lg:justify-start">
                            <div class="flex text-center">
                                <p class="mb-0 me-4 text-lg -mt-2 font-semibold">Sign in with</p>
                            </div>
                            <!-- SSUP -->
                            <button
                                type="button"
                                data-twe-ripple-init
                                data-twe-ripple-color="light"
                                class="justify-items-center mr-2 mb-2 inline-block rounded bg-[#333] px-6 py-2 text-xs font-medium uppercase leading-normal text-white shadow-md transition duration-150 ease-in-out hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg">
                                <span class="[&>svg]:h-5 [&>svg]:w-5 grid justify-items-center">
                                    <img src="https://www.ssup.co.th/wp-content/uploads/2022/11/site-logo-g.png" width="65px" height="65px">
                                </span>
                                <p>Extra SSUP</p>
                            </button>
                        </div>
    
                        <div class="my-4 flex items-center before:mt-0.5 before:flex-1 before:border-t before:border-black dark:before:border-blue-500 after:mt-0.5 after:flex-1 after:border-t after:border-black dark:after:border-blue-500">
                            <p class="mx-4 mb-0 text-center font-semibold dark:text-white">
                            <!-- Or -->
                             <span class="self-start font-serif font-semibold whitespace-nowrap text-black dark:text-white ml-2.5 animate-fade-in-up">
                                NEW
                                <!-- @foreach(collect(mb_str_split($logo)) as $index => $char)
                                    <span class="text-black dark:text-white opacity-0 animate-slide-in" style="animation-delay: {{ $index * 0.1 }}s">
                                        {!! $char === ' ' ? '&nbsp;' : $char !!}
                                    </span>
                                @endforeach -->
                            </span>
                            </p>
                        </div>
                        <div class="flex flex-col gap-3">
                            <!-- <label for="" class="block text-sm font-normal text-black dark:text-white"><strong>Prodcut Master</strong></label> -->
                            <label for="" class="block text-sm font-normal text-black dark:text-white">กรอกรหัสพนักงานและรหัสผ่าน(ใช้ข้อมูลเดียวกับระบบ Extra SSUP) เพื่อเข้าใช้</label>
                            <div class="flex w-full flex-col items-start ">
                                <label for="" class="block text-sm font-normal text-black dark:text-white">Username</label>
                                <input type="text" id="username" name="username" class="peer block w-full rounded-sm border-black dark:border-gray-100 p-2.5 text-xs text-gray-900  placeholder:text-xs placeholder:font-light placeholder:text-gray-400 focus:border-none focus:outline-none focus:ring-1 focus:ring-sky-500 invalid:[&:not(:placeholder-shown):not(:focus)]:border-red-500" placeholder="Username" required pattern="^([A-Z][A-Za-z ,.'`-]{3,30})$" />
                                <span class="mt-2 hidden text-sm text-red-500 peer-[&:not(:placeholder-shown):not(:focus):invalid]:block">Please enter a valid username </span>
                            </div>
                            
                            <div class="flex w-full flex-col items-start ">
                                <label for="password" class="block text-sm font-normal text-black dark:text-white">Password</label>
                                <input type="password" id="password" name="password" class="peer block w-full rounded-sm border-black dark:border-gray-100 p-2.5 text-xs text-gray-900 placeholder:text-xs placeholder:font-light placeholder:text-gray-400 focus:border-none focus:outline-none focus:ring-1 focus:ring-sky-500 invalid:[&:not(:placeholder-shown):not(:focus)]:border-red-500" placeholder="*********" required pattern=".{4,}" />
                                <!-- <input type="password" id="password" name="password" class="peer block w-full rounded-sm border-black dark:border-gray-100 p-2.5 text-xs text-gray-900 placeholder:text-xs placeholder:font-light placeholder:text-gray-400 focus:border-none focus:outline-none focus:ring-1 focus:ring-sky-500 invalid:[&:not(:placeholder-shown):not(:focus)]:border-red-500" placeholder="*********" pattern=".{4,}" /> -->
                                <span class="mt-2 hidden text-sm text-red-500 peer-[&:not(:placeholder-shown):not(:focus):invalid]:block">Please enter a valid password</span>
                            </div>
                        </div>
    
                        <div class="inline-flex items-center">
                            <label
                                class="relative -ml-2.5 flex cursor-pointer items-center rounded-full p-3"
                                htmlFor="checkbox"
                                data-ripple-dark="true"
                            >
                            </label>
                            <label class="mt-px cursor-pointer select-none font-light" htmlFor="checkbox">
                                <p class="flex items-center font-sans text-sm font-normal leading-normal antialiased">
                                    <!-- I agree the -->
                                    <Link class="font-medium transition-colors hover:text-blue-500" href="#" >
                                        <!-- &nbsp;Terms and Conditions -->
                                    </Link>
                                </p>
                            </label>
                        </div>
    
                        <div class="flex w-full">
                            <button 
                                onClick="checkLogin()"
                                type="submit"
                                class="w-full cursor-pointer rounded bg-primary-600 px-5 py-1 text-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-blue-300 group-invalid:pointer-events-none group-invalid:opacity-60">
                                Login
                            </button>
                            <!-- class="w-full cursor-pointer rounded bg-primary-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-blue-300 group-invalid:pointer-events-none group-invalid:opacity-60"> -->
                        </div>
                        <div id="loading_form" class="loading_ absolute !hidden bg-[#e4e4e4e3] dark:bg-[#2e2d2dd5]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-10 h-10 animate-spin dark:text-white">
                                <path d="M17.004 10.407c.138.435-.216.842-.672.842h-3.465a.75.75 0 0 1-.65-.375l-1.732-3c-.229-.396-.053-.907.393-1.004a5.252 5.252 0 0 1 6.126 3.537ZM8.12 8.464c.307-.338.838-.235 1.066.16l1.732 3a.75.75 0 0 1 0 .75l-1.732 3c-.229.397-.76.5-1.067.161A5.23 5.23 0 0 1 6.75 12a5.23 5.23 0 0 1 1.37-3.536ZM10.878 17.13c-.447-.098-.623-.608-.394-1.004l1.733-3.002a.75.75 0 0 1 .65-.375h3.465c.457 0 .81.407.672.842a5.252 5.252 0 0 1-6.126 3.539Z" />
                                <path fill-rule="evenodd" d="M21 12.75a.75.75 0 1 0 0-1.5h-.783a8.22 8.22 0 0 0-.237-1.357l.734-.267a.75.75 0 1 0-.513-1.41l-.735.268a8.24 8.24 0 0 0-.689-1.192l.6-.503a.75.75 0 1 0-.964-1.149l-.6.504a8.3 8.3 0 0 0-1.054-.885l.391-.678a.75.75 0 1 0-1.299-.75l-.39.676a8.188 8.188 0 0 0-1.295-.47l.136-.77a.75.75 0 0 0-1.477-.26l-.136.77a8.36 8.36 0 0 0-1.377 0l-.136-.77a.75.75 0 1 0-1.477.26l.136.77c-.448.121-.88.28-1.294.47l-.39-.676a.75.75 0 0 0-1.3.75l.392.678a8.29 8.29 0 0 0-1.054.885l-.6-.504a.75.75 0 1 0-.965 1.149l.6.503a8.243 8.243 0 0 0-.689 1.192L3.8 8.216a.75.75 0 1 0-.513 1.41l.735.267a8.222 8.222 0 0 0-.238 1.356h-.783a.75.75 0 0 0 0 1.5h.783c.042.464.122.917.238 1.356l-.735.268a.75.75 0 0 0 .513 1.41l.735-.268c.197.417.428.816.69 1.191l-.6.504a.75.75 0 0 0 .963 1.15l.601-.505c.326.323.679.62 1.054.885l-.392.68a.75.75 0 0 0 1.3.75l.39-.679c.414.192.847.35 1.294.471l-.136.77a.75.75 0 0 0 1.477.261l.137-.772a8.332 8.332 0 0 0 1.376 0l.136.772a.75.75 0 1 0 1.477-.26l-.136-.771a8.19 8.19 0 0 0 1.294-.47l.391.677a.75.75 0 0 0 1.3-.75l-.393-.679a8.29 8.29 0 0 0 1.054-.885l.601.504a.75.75 0 0 0 .964-1.15l-.6-.503c.261-.375.492-.774.69-1.191l.735.267a.75.75 0 1 0 .512-1.41l-.734-.267c.115-.439.195-.892.237-1.356h.784Zm-2.657-3.06a6.744 6.744 0 0 0-1.19-2.053 6.784 6.784 0 0 0-1.82-1.51A6.705 6.705 0 0 0 12 5.25a6.8 6.8 0 0 0-1.225.11 6.7 6.7 0 0 0-2.15.793 6.784 6.784 0 0 0-2.952 3.489.76.76 0 0 1-.036.098A6.74 6.74 0 0 0 5.251 12a6.74 6.74 0 0 0 3.366 5.842l.009.005a6.704 6.704 0 0 0 2.18.798l.022.003a6.792 6.792 0 0 0 2.368-.004 6.704 6.704 0 0 0 2.205-.811 6.785 6.785 0 0 0 1.762-1.484l.009-.01.009-.01a6.743 6.743 0 0 0 1.18-2.066c.253-.707.39-1.469.39-2.263a6.74 6.74 0 0 0-.408-2.309Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </form>
                    <p class="mt-4 block text-center font-sans text-base font-normal leading-relaxed antialiased">
                        Already have an account?
                    </p>
                    <span class="mt-4 block font-sans text-xs font-bold text-center">
                        NEW
                        <a href="{{ route('register') }}" class="cursor-pointer space-y-2 border-black dark:border-blue-500 group">
                            DEV
                        </a>
                        (V 2.04.0 © 2024)
                    </span> 
                </div>
            </div>
        </div>
        <div class="imgContainer">
            <div id="loader" class="overlay hidden">
                <div class="loading">
                    LOADING
                    <span class="loading__dot">.</span>
                    <span class="loading__dot">.</span>
                    <span class="loading__dot">.</span>
                    <div class="lds-dual-ring "></div>
                </div>
                 <!-- <img src="https://mir-s3-cdn-cf.behance.net/project_modules/fs/02b374101705095.5f24d5db1096f.gif" alt="" style="width: 100%;">  -->
            </div>
        </div>
        <!-- @php
        session('role', 'default');
        @endphp -->
    </div>
</body>

<script src="{{ asset('js/jquery-3.7.1.js') }}"></script>
<script src="{{ asset('js/flowbite-2.3.0.min.js') }}"></script>
<script src="{{ asset('js/toastr.min.js') }}"></script>
<script src="{{ asset('js/select2@4.1.0.min.js') }}"></script>
<script src="{{ asset('js/sweetalert2@11.min.js') }}"></script>

<script>

    document.addEventListener("DOMContentLoaded", function () {
        const images = [
            "{{ asset('media/Ci-Lab_Sunscreen_-_Product_Details_-_Body_-_03.jpg') }}",
            "{{ asset('media/npd-formenedt__.jpg') }}"
        ];

        let current = 0;
        const bg1 = document.getElementById("bg1");
        const bg2 = document.getElementById("bg2");

        // Set image เริ่มต้น
        bg1.style.backgroundImage = `url('${images[0]}')`;
        bg2.style.backgroundImage = `url('${images[1]}')`;

        // วนลูป slide ขึ้นทุก 3 วิ
        setInterval(() => {
            const top = current % 2 === 0 ? bg1 : bg2;
            const bottom = current % 2 === 0 ? bg2 : bg1;

            top.style.zIndex = 10;
            bottom.style.zIndex = 0;

            top.classList.add("slide-up");

            // เมื่อภาพบนเลื่อนหาย → reset class และสลับภาพ
            setTimeout(() => {
                top.classList.remove("slide-up");
                top.style.zIndex = 0;
                bottom.style.zIndex = 10;

                top.style.backgroundImage = `url('${images[(current + 2) % images.length]}')`;
            }, 1000);

            current = (current + 1) % images.length;
        }, 3000);
    });

    
    $(document).ready(function() {
        $('.js-example-basic-single').select2();
    });

    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }

    function checkLogin() {
        let dataForm = $(".js-validation-signin").serialize();

        jQuery.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            }
        });
        jQuery.ajax({
            // type: "GET",
            type: "POST",
            // url: "/api/api_apps_login",
            // url: "/api_bypass_login",
            url: "/api_bypass_login_user",
            // url: "/checkLogin",
            data: dataForm,
            beforeSend: function () {
                $('#loader').removeClass('hidden')
            },
            success: (res) => {
                console.log("🚀 ~ checkLogin ~ res.response:", res)
                sessionStorage.setItem("first_login", "Y")
                sessionStorage.setItem("credetail", JSON.stringify(res.response))
                sessionStorage.setItem("role", res.response.data.roles[0])
                if(res.status == 'success') {
                    // window.location.replace('/product')
                    window.location = res.route
                } else if (res.status == 'fail') {
                    errorMessage('Check Username Or Password!')
                }
            },
            error: (params) => {
                console.log("🚀 ~ checkLogin ~ params:", params)

                errorMessage('Check Username Or Password!')
            }
        });
    }
    function errorMessage(text) {
        console.log("🚀 ~ errorMessage ~ text:", text)
        $('#loader').addClass('hidden');
        $('#username').val('')
        $('#password').val('')
        toastr.error("Check Username Or Password!");
    }
</script>
</html>