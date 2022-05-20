<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Davton Learning | Home</title>
    <link href="{{ asset('upgrade/css/slick.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('upgrade/css/styles.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('upgrade/css/custom.css') }}" rel="stylesheet" type="text/css">
    <!-- <link rel="stylesheet" href="https://fonts.sandbox.google.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,600,1,0" /> -->
</head>
<body class="font-poppins text-base font-normal relative bg-black overflow-x-hidden">
<header class="relative text-white before:h-full before:w-full before:absolute before:top-0 before:right-0 before:z-0 before:rotate-180 bg-cover">
    <nav class="py-7 px-5 sm:px-12 lg:px-[67px] flex justify-between items-center z-50 relative">
        <div class="gap-12 flex">
            <div class="flex items-center mr-2 sm:mr-6">
                <img src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <p class="font-semibold text-lg -mt-1"><span class="uppercase font-bold">Davton</span>Learn</p>
            </div>
            <p class="hidden sm:flex hide-sm">Trending</p>
            <p class="hidden md:flex">My Course</p>
        </div>
        <div class="gap-8 items-center flex">
            <a class="font-medium cursor-pointer mr-2 hidden lg:flex">Return To Dashboard</a>
            <span class="material-symbols-outlined cursor-pointer text-[27px] hide-xsm">
                    mail
                </span>
            <span class="material-symbols-outlined cursor-pointer text-[27px] !hidden xs:!inline-block">
                    notifications
                </span>
            <div class="gap-2 items-center xl:flex hidden">
                <p class="px-2 py-[3px] bg-[#FF4F6D] rounded">M</p>
                <a class="font-medium flex items-center cursor-pointer text-[15px]">
                    Hr247@asanta.com
                    <span class="material-symbols-outlined !text-[17px]">
                            expand_more
                        </span>
                </a>
            </div>
            <div class="menu-icon ineline-block xl:hidden hover:cursor-pointer" onclick="openMenu()">
                    <span class="material-symbols-outlined !text-4xl">
                        menu
                    </span>
            </div>
        </div>


        <div id="menu" class="bg-white font-montserrat text-black z-[999] w-0 h-full fixed right-0 top-0 overflow-hidden transition-all duration-500 flex flex-col items-center justify-center">
            <a class="absolute top-3 right-8 hover:cursor-pointer" onclick="closeMenu()">
                    <span class="material-symbols-outlined !text-4xl">
                        close
                    </span>
            </a>
            <ul class="my-auto mobile-nav-items opacity-100 disappear flex flex-col items-start gap-[30px]">
                <li class="font-semibold text-sm relative">
                    <a class="flex flex-row gap-1 before:absolute hover:before:bg-brand-pink before:w-8 before:bg-brand-pink before:h-0.5 before:top-full before:translate-x-0 before:translate-y-0 before:transition-all before:ease-out before:duration-[350ms] before:-z-index-[1] hover:before:w-full before:mt-1" href="index.html#">
                        Home
                        <span class="material-symbols-outlined">
                                chevron_right
                            </span>
                    </a>
                </li>
                <li class="font-semibold text-sm relative sm:flex hidden">
                    <a class="flex flex-row gap-1 before:absolute hover:before:bg-brand-pink before:w-8 before:bg-brand-pink before:h-0.5 before:top-full before:translate-x-0 before:translate-y-0 before:transition-all before:ease-out before:duration-[350ms] before:-z-index-[1] hover:before:w-full before:mt-1" href="shop.html#">
                        Trending
                        <span class="material-symbols-outlined">
                                chevron_right
                            </span>
                    </a>
                </li>
                <li class="font-semibold text-sm relative flex md:hidden">
                    <a class="flex flex-row gap-1 before:absolute hover:before:bg-brand-pink before:w-8 before:bg-brand-pink before:h-0.5 before:top-full before:translate-x-0 before:translate-y-0 before:transition-all before:ease-out before:duration-[350ms] before:-z-index-[1] hover:before:w-full before:mt-1" href="shop.html#">
                        My Course
                        <span class="material-symbols-outlined">
                                chevron_right
                            </span>
                    </a>
                </li>
                <li class="font-semibold text-sm relative">
                    <a class="flex flex-row gap-1 before:absolute hover:before:bg-brand-pink before:w-8 before:bg-brand-pink before:h-0.5 before:top-full before:translate-x-0 before:translate-y-0 before:transition-all before:ease-out before:duration-[350ms] before:-z-index-[1] hover:before:w-full before:mt-1" href="demo.html#">
                        Login
                    </a>
                </li>
                <li class="font-semibold text-sm relative">
                    <a class="flex flex-row gap-1" href="demo.html#">
                        <button class="bg-brand-pink text-white border-2 border-white hover:bg-white hover:border-brand-pink hover:text-brand-pink px-6 py-3 text-sm font-semibold rounded-xl transition-all hover:transition-all duration-300 !hover:duration-250">
                            <a href="#">Visit Account</a>
                        </button>
                    </a>
                </li>
                <li class="font-semibold text-sm relative flex lg:hidden -mt-5">
                    <a class="flex flex-row gap-1" href="demo.html#">
                        <button class="bg-brand-pink border-2 border-white hover:bg-white hover:border-brand-pink hover:text-brand-pink text-white px-6 py-3 text-sm font-semibold rounded-xl transition-all hover:transition-all duration-300 !hover:duration-250">
                            <a href="#">Return To Dashboard</a>
                        </button>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="mt-14 sm:mt-28 md:mt-40 px-8 sm:px-12 lg:px-[67px] z-10 relative mb-5">
        <img class="mt-1" src="{{ asset('upgrade/images/davton-logo.svg') }}">
        <h3 class="uppercase font-bold text-xl mb-2">Project Management</h3>
        <h1 class="uppercase font-extrabold text-6xl text-[67px] mb-3">The Essential</h1>
        <p class="w-full sm:w-8/12 md:w-8/12 lg:5/12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
        <div class="mt-8 flex gap-3">
            <button class="bg-white px-7 py-3 text-brand-pink rounded-md font-semibold hover:bg-brand-pink hover:text-white transition-all duration-100 ease-linear hover:duration-150">Watch Now</button>
            <button class="flex items-center pl-5 px-7 py-3 border-2 border-white rounded-md gap-3 font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150">
                    <span class="material-symbols-outlined">
                        info
                    </span>
                More Info
            </button>
        </div>
    </div>

    <div class="mt-5 pt-[72px] pb-10 text-white z-10 relative before:h-full before:w-full before:absolute before:top-0 before:right-0 before:z-0 before:rotate-180 header-bg2">
        <div class="relative">
            <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Courses In Progress</h3>
            <div class="all-course-sliders course-slider-1">
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <!-- onmouseover="bringOut()" onmouseout="removeCard()" -->
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
            </div>
            <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
            </div>
        </div>

        <div class="relative mt-14">
            <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Company Videos</h3>
            <div class="all-course-sliders course-slider-1">
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
                <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                    <div class="relative">
                        <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                        <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                        <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                    </div>
                    <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                        <div class="flex justify-between items-center mb-5">
                                <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                                    play_circle
                                </span>
                            <div class="flex gap-7 items-center">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                                <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-5">
                            <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                            <p class="text-[#ABABAB]">12:36mins</p>
                        </div>
                        <p class="uppercase text-[17px] font-medium">Project Management</p>
                    </div>
                </div>
            </div>
            <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
            </div>
        </div>
    </div>
</header>

<div class="py-10 lg:py-6 pb-16 px-12 lg:h-[550px] flex flex-col lg:flex-row gap-9 colorful-section items-center justify-center">
    <img class="h-auto order-last lg:order-first w-[650px] lg:w-[770px] lg:max-w-[50%] xxl:w-[50%]" style="transform: rotateY(180deg);" src="{{ asset('upgrade/images/bigstock-Happy-Joyful-Businesswoman-Dra-366041386 1.png') }}">
    <div class="z-10 relative mb-5 text-white">
        <h3 class="uppercase font-bold text-xl mb-2">Project Management</h3>
        <h1 class="uppercase font-semibold text-6xl mb-3">Featured Video</h1>
        <div class="mt-5 flex gap-3">
            <button class="bg-white px-7 py-3 text-brand-pink rounded-md font-semibold hover:bg-brand-pink hover:text-white transition-all duration-100 ease-linear hover:duration-150">Watch Now</button>
            <button class="flex items-center pl-5 px-7 py-3 border-2 border-white rounded-md gap-3 font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150">
                    <span class="material-symbols-outlined">
                        info
                    </span>
                More Info
            </button>
        </div>
        <p class="mt-8 font-bold text-lg mb-[10px]">#1 in Trending Today</p>
        <p class="max-w-xl">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
    </div>
</div>

<div class="relative mt-12 text-white">
    <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Continue Learning</h3>
    <div class="all-course-sliders course-slider-1">
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-8 w-min left-3">Project Management</h4>
                <span class="w-10/12 block mx-auto mt-4 bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0 to-remove"></span>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
    </div>
    <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
    </div>
</div>

<div class="relative mt-12 text-white">
    <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">My Course</h3>
    <div class="all-course-sliders course-slider-1">
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
    </div>
    <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
    </div>
</div>

<div class="relative mt-12 text-white">
    <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">My Course</h3>
    <div class="all-course-sliders course-slider-1">
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
    </div>
    <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
    </div>
</div>

<div class="relative mt-12 text-white">
    <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">My Course</h3>
    <div class="all-course-sliders course-slider-1">
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
        <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
            <div class="relative">
                <img class="absolute !w-auto top-4 left-3" src="{{ asset('upgrade/images/davton-logo.svg') }}">
                <img class="!w-full object-cover image h-40" src="{{ asset('upgrade/images/course-img-2.png') }}">
                <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-[rgba(255,255,255,0.7)] left-3">Project Management</h4>
            </div>
            <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                <div class="flex justify-between items-center mb-5">
                        <span class="material-symbols-outlined !text-[45px] cursor-pointer">
                            play_circle
                        </span>
                    <div class="flex gap-7 items-center">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/like.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/share.svg') }}">
                        <img class="w-6 cursor-pointer" src="{{ asset('upgrade/images/info.svg') }}">
                    </div>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                    <p class="text-[#ABABAB]">12:36mins</p>
                </div>
                <p class="uppercase text-[17px] font-medium">Project Management</p>
            </div>
        </div>
    </div>
    <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
    </div>
</div>

<footer class="flex gap-16 px-14 md:px-20 md:flex-row mt-44 text-white lg:px-44 pb-28 justify-around flex-wrap lg:flex-nowrap">
    <div>
        <p class="font-medium mb-5">Follow Us</p>
        <div class="mb-5 flex gap-4">
            <img class="p-2 rounded-full bg-[#c4c4c4] bg-opacity-60 w-10" src="{{ asset('upgrade/images/facebook.svg') }}">
            <img class="p-2 rounded-full bg-[#c4c4c4] bg-opacity-60 w-10" src="{{ asset('upgrade/images/twitter.svg') }}">
            <img class="p-2 rounded-full bg-[#c4c4c4] bg-opacity-60 w-10" src="{{ asset('upgrade/images/linkedin.svg') }}">
            <img class="p-2 rounded-full bg-[#c4c4c4] bg-opacity-60 w-10" src="{{ asset('upgrade/images/youtube.svg') }}">
        </div>
        <p class="text-white text-opacity-50">All rights reserved 2021</p>
    </div>

    <div>
        <p class="font-medium mb-5">Company</p>
        <p class="mb-5">About Us</p>
        <p class="mb-5">Terms of Use</p>
        <p class="">Privacy Policy</p>
    </div>

    <div>
        <p class="font-medium mb-5">Contact Us</p>
        <p class="text-white text-opacity-50 mb-5">info@davtonlearn.com</p>
        <p class="text-opacity-80 leading-loose">2nd Floor, <br>RockHaven Office Suites,<br> 4 Hughes Avenue, Yaba,<br> Lagos, Nigeria</p>
    </div>
</footer>

<script src="{{ asset('upgrade/js/jquery.min.js') }}"></script>
<script src="{{ asset('upgrade/js/slick.min.js') }}"></script>
<script src="{{ asset('upgrade/js/custom.js') }}"></script>
</body>
</html>
