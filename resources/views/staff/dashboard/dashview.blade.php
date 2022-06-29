<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Davton Learning | Home </title>
    <link rel="stylesheet" href="{{ asset('netflix/css/plyr.css') }}" />
    <link href="{{ asset('netflix/css/slick.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('netflix/css/styles.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('netflix/css/custom.css') }}" rel="stylesheet" type="text/css">
    <!-- <link rel="stylesheet" href="https://fonts.sandbox.google.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,600,1,0" /> -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/clappr@latest/dist/clappr.min.js"></script>
</head>
<body class="font-poppins text-base font-normal relative bg-black overflow-x-hidden">
    <header class="first-header relative text-white before:h-full before:w-full before:absolute before:top-0 before:right-0 before:z-0 before:rotate-180 bg-cover">
        <nav class="py-[17px] px-5 sm:px-12 lg:px-[67px] flex justify-between items-center z-50 fixed bg-white text-black w-full">
            <div class="gap-12 flex">
                <div class="flex items-center mr-2 sm:mr-6">
                    <img src="{{ asset('netflix/images/davton-logo.svg') }}">
                    <p class="font-semibold text-lg -mt-1"><span class="uppercase font-bold">Davton</span>Learn</p>
                </div>
                <!-- <p class="hidden sm:flex hide-sm">Trending</p> -->
                <!-- <p class="hidden md:flex">My Course</p> -->
            </div>
            <div class="gap-8 items-center flex">
                <!-- <a class="font-medium cursor-pointer mr-2 hidden lg:flex">Return To Dashboard</a> -->
                <!-- <span class="material-symbols-outlined cursor-pointer text-[27px] hide-xsm">
                    mail
                </span> -->
                <span class="relative material-symbols-outlined cursor-pointer text-[27px] !hidden xs:!inline-block after:absolute after:w-3 after:h-3 after:bg-brand-pink after:rounded-full after:top-0 after:right-0" data-micromodal-trigger="notification-modal">
                    notifications
                </span>
                <div class="gap-2 items-center xl:flex hidden">
                    <p class="px-2 py-[3px] bg-[#FF4F6D] text-white rounded">M</p>
                    <a class="font-medium flex items-center cursor-pointer text-[15px]" onclick="showDropdown()">
                        {{ Auth::user()->email }}
                        <span class="material-symbols-outlined !text-[17px]">
                            expand_more
                        </span>
                    </a>
                </div>
                <div class="bg-white py-5 px-10 flex flex-col gap-4 absolute top-[65px] right-px-5 right:px-12 lg:right-[67px] -translate-y-16 invisible opacity-0 profileDropdown duration-[250ms] ease-in">
                    <a href="{{ url('dashboard') }}" class="flex gap-3">
                        <img src="{{ asset('netflix/images/dashboard.svg') }}">
                        Dashboard
                    </a>
                    <a href="{{ url('logout') }}" class="flex gap-3 -ml-1">
                        <img src="{{ asset('netflix/images/logout.svg') }}">
                        Logout
                    </a>
                </div>
                <div class="menu-icon leading-none inline-block xl:hidden hover:cursor-pointer" onclick="openMenu()">
                    <span class="material-symbols-outlined !text-[33px]">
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

        <div class="pt-28 sm:pt-44 md:pt-56 px-8 sm:px-12 lg:px-[67px] z-10 relative mb-5">
            <img class="mt-1" src="{{ asset('netflix/images/davton-logo.svg') }}">
            <h3 class="uppercase font-bold text-xl mb-2">Project Management</h3>
            <h1 class="uppercase font-extrabold text-6xl text-[67px] mb-3">The Essential</h1>
            <p class="w-full sm:w-8/12 md:w-8/12 lg:5/12">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education</p>
            <div class="mt-8 flex gap-3">
                <button class="bg-white px-7 py-3 text-brand-pink rounded-md font-semibold hover:bg-brand-pink hover:text-white transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="video-modal">Watch Now</button>
                <!-- <button class="flex items-center pl-5 px-7 py-3 border-2 border-white rounded-md gap-3 font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150">
                    <span class="material-symbols-outlined">
                        info
                    </span>
                    More Info
                </button> -->
            </div>
        </div>

        <div class="mt-5 pt-[72px] pb-10 text-white z-10 relative before:h-full before:w-full before:absolute before:top-0 before:right-0 before:z-0 before:rotate-180 header-bg2">
            <div class="relative">
                <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Courses In Progress</h3>
                <div class="all-course-sliders course-slider-1">


                    @foreach($course_in_progress as $ass)
                        @if(is_object($ass->course))
                            <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                                <div class="relative">
                                    <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                                    <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">
                                    <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">{{ $ass->course->name }}</h4>
                                </div>
                                <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                                    <div class="flex justify-between items-center mb-5">
                                        <h4 class="uppercase text-[15px] font-semibold">{{ $ass->course->name }}</h4>
                                        <div class="flex gap-7 items-center">
                                            <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                        </div>
                                    </div>
                                    <div class="flex gap-3 mb-[14px]">
                                        <img src="{{ asset('netflix/images/clock.svg') }}">
                                        <p class="text-xs text-[13px]">Days left: 16 days</p>
                                    </div>
                                    <div class="flex items-center gap-3 mb-[14px]">
                                        <img src="{{ asset('netflix/images/calendar.svg') }}">
                                        <p class="text-xs text-[13px]">Date assigned: {{ date('d-m-Y', strtotime($ass->assigned_date)) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">--}}
{{--                        <div class="relative">--}}
{{--                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">--}}
{{--                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img.png') }}">--}}
{{--                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-white left-3">Project Management</h4>--}}
{{--                        </div>--}}
{{--                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">--}}
{{--                            <div class="flex justify-between items-center mb-5">--}}
{{--                                <h4 class="uppercase text-[15px] font-semibold">Project Management</h4>--}}
{{--                                <div class="flex gap-7 items-center">--}}
{{--                                    <img class="w-6 cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="flex gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/clock.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Days left: 16 days</p>--}}
{{--                            </div>--}}
{{--                            <div class="flex items-center gap-3 mb-[14px]">--}}
{{--                                <img src="{{ asset('netflix/images/calendar.svg') }}">--}}
{{--                                <p class="text-xs text-[13px]">Date assigned: 22nd May, 2022</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--               --}}

                </div>
                <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
                </div>
            </div>

            <div class="relative mt-14">
                <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Company Videos</h3>
                <div class="all-course-sliders course-slider-1">
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                    <div onmouseenter="openCard(this)" onmouseleave="closeCard(this)" class="relative mr-2 drop-shadow-[0px_4px_20px_rgba(0,0,0,0.8)] card transition-all duration-200 ease-linear z-20 w-[290px]">
                        <div class="relative">
                            <img class="absolute !w-auto top-4 left-3" src="{{ asset('netflix/images/davton-logo.svg') }}">
                            <img class="!w-full object-cover image h-40" src="{{ asset('netflix/images/course-img-2.png') }}">
                            <h4 class="leading-6 uppercase absolute font-bold text-lg bottom-4 w-min text-brand-yellow left-3">Project Management</h4>
                        </div>
                        <div class="bg-[#141414] invisible opacity-0 w-0 h-0 absolute bottom-0">
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="material-symbols-outlined !text-[36px] cursor-pointer">
                                    play_circle
                                </span>
                                <div class="flex gap-7 items-center">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/like.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/share.svg') }}">
                                    <img class="!w-[18.4px] cursor-pointer" src="{{ asset('netflix/images/info.svg') }}">
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-[10px]">
                                <span class="w-48 max-w-[60%] bg-white h-1 relative before:bg-[#FF4F6D] before:h-full before:w-8/12 before:absolute before:top-0 before:left-0"></span>
                                <p class="text-[#ABABAB] text-sm">12:36mins</p>
                            </div>
                            <p class="uppercase text-[13px] font-medium">Project Management</p>
                        </div>
                    </div>
                </div>
                <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
                </div>
            </div>

            <div class="relative mt-20">
                <h3 class="font-bold text-xl mb-6 ml-12 relative w-auto">Company News</h3>
                <div class="all-course-sliders news-slider">
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-1.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-2.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-3.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-4.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-5.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-1.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-2.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-3.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-4.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-5.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-1.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-2.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-3.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-4.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                    <div class="relative mr-4 transition-all duration-200 ease-linear z-20 w-[290px]">
                        <img class="!w-full object-cover h-[110px]" src="{{ asset('netflix/images/news-img-5.png') }}">
                        <div class="bg-[#141414] w-full h-[283px] px-4 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <p class="font-semibold text-[15px] uppercase">Seed Funding: Y combinators $ 3million to Promote E-learning platform </p>
                            </div>
                            <p class="text-sm mb-5">Understand your audience, envision a creative solution, and test your prototype by Cooper Professional Education | By Cooper Professional Education...</p>
                            <button class="cursor-pointer flex text-sm items-center pl-3 px-4 py-[10px] border-2 border-white rounded-md gap-[10px] font-semibold hover:bg-white hover:text-brand-pink transition-all duration-100 ease-linear hover:duration-150" data-micromodal-trigger="news-modal">
                                <span class="material-symbols-outlined text-sm">
                                    info
                                </span>
                                More Info
                            </button>
                        </div>
                    </div>
                </div>
                <div class="slider-nav-div-1 absolute top-0 right-0 z-10 flex gap-2 pr-[67px]">
                </div>
            </div>
        </div>
    </header>



    <div class="modal micromodal-slide" id="video-modal" aria-hidden="true">
        <div class="modal__overlay" tabindex="-1" data-micromodal-close>
            <span class="material-symbols-outlined cursor-pointer !text-[40px] absolute top-7 right-8 bg-white border-brand-pink text-brand-pink hover:bg-brand-pink hover:text-white ease-linear duration-150 transition-all" data-micromodal-close>
                close
            </span>
            <div class="modal__container bg-white max-w-[95%] max-h-[95%] rounded-md w-[85%] sm:w-[80%] lg:w-[80%] xl:w-[80%] h-fit" role="dialog" aria-modal="true" aria-labelledby="news-modal-title">
                <video class="w-full mx-auto" id="player" playsinline controls data-poster="images/modal-thumbnail.png') }}">
                    <source src="/path/to/video.mp4" type="video/mp4" />
                    <source src="{{ asset('netflix/images/test-video.webm') }}" type="video/webm" />
                </video>
            </div>
        </div>
    </div>

    <div class="modal micromodal-slide" id="news-modal" aria-hidden="true">
        <div class="modal__overlay" tabindex="-1" data-micromodal-close>
            <span class="material-symbols-outlined cursor-pointer !text-[40px] absolute top-7 right-8 bg-white border-brand-pink text-brand-pink hover:bg-brand-pink hover:text-white ease-linear duration-150 transition-all" data-micromodal-close>
                close
            </span>
            <div class="modal__container bg-white max-w-[95%] max-h-[95%] rounded-md w-[85%] sm:w-[80%] lg:w-[77%] xl:w-[68%] h-fit relative" role="dialog" aria-modal="true" aria-labelledby="news-modal-title">
                <img class="w-full object-cover h-[35vh]" src="{{ asset('netflix/images/modal-img.png') }}">
                <div class="w-full h-[60vh] pt-10 pb-10 px-7 md:px-12 lg:px-[70px] bg-white max-h-[500px] overflow-y-scroll">
                    <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-3">
                        <h2 class="uppercase font-semibold text-2xl lg:max-w-[70%]">Seed Funding: Y combinators $ 3million to Promote E-learning platform</h2>
                        <div class="flex text-sm gap-3">
                            <img class="w-4" src="{{ asset('netflix/images/clock-dark.svg') }}">
                            <p>Posted 12 hours ago</p>
                        </div>
                    </div>
                    <p class="mt-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Velit diam, imperdiet est suscipit arcu, volutpat. Neque congue congue egestas felis senectus purus ultrices id posuere. Nunc diam tortor est gravida. Est diam sit mus pharetra tortor elit tellus consequat, purus. Turpis pretium lorem mauris id vivamus netus commodo bibendum libero. In nec suscipit varius condimentum urna, vestibulum odio. Dapibus aliquam augue eget consequat. Convallis quis in mattis nisl fames. Porttitor cras semper at lectus nec vel, at vulputate dolor. Malesuada nulla penatibus volutpat, nisi, tristique amet pretium consectetur. A amet, pharetra dui dolor quam non vel.
                        <br><br>
                        Elit fames quis varius viverra. Vulputate pulvinar velit, sem placerat. Dui nam nibh at sem id in odio nulla commodo. Tortor, interdum nunc massa a aenean eget in. Massa neque quam nibh facilisi aliquet. Tincidunt integer euismod purus a. Nisi, et tempor, tellus quis nec. Facilisi neque eu, fusce egestas nec malesuada at.
                        <br><br>
                        Vel purus ultricies penatibus ipsum diam hac nunc. Facilisis quisque arcu blandit feugiat turpis sed lacus etiam gravida. Habitasse eget integer morbi aenean elit sit in facilisis. Pellentesque vulputate amet, cursus porta a risus enim. Habitasse enim, et odio in. Massa adipiscing enim, hac aliquam nisi mattis. Purus augue congue nunc elementum dictum vitae tortor praesent et. Convallis nibh curabitur in est tempor mi dui morbi nec. Laoreet amet diam egestas ac nam ut. Proin aenean et ut nulla nibh.
                        <br><br>
                        Elit fames quis varius viverra. Vulputate pulvinar velit, sem placerat. Dui nam nibh at sem id in odio nulla commodo. Tortor, interdum nunc massa a aenean eget in. Massa neque quam nibh facilisi aliquet. Tincidunt integer euismod purus a. Nisi, et tempor, tellus quis nec. Facilisi neque eu, fusce egestas nec malesuada at.
                        <br><br>
                        Vel purus ultricies penatibus ipsum diam hac nunc. Facilisis quisque arcu blandit feugiat turpis sed lacus etiam gravida. Habitasse eget integer morbi aenean elit sit in facilisis. Pellentesque vulputate amet, cursus porta a risus enim. Habitasse enim, et odio in. Massa adipiscing enim, hac aliquam nisi mattis. Purus augue congue nunc elementum dictum vitae tortor praesent et. Convallis nibh curabitur in est tempor mi dui morbi nec. Laoreet amet diam egestas ac nam ut. Proin aenean et ut nulla nibh.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal micromodal-slide font-poppins font-regular text-base" id="notification-modal" aria-hidden="true">
        <div class="modal__overlay" tabindex="-1" data-micromodal-close>
            <!-- w-[85%] sm:w-[80%] lg:w-[77%] xl:w-[68%] -->
            <div class="modal__container bg-white max-w-[95%] max-h-[90%] my-auto h-full rounded-md w-11/12" role="dialog" aria-modal="true" aria-labelledby="news-modal-title">
                <div class="w-full bg-white px-8 md:px-10 lg:px-12 xl:px-16 py-10 overflow-y-scroll max-h-full">
                    <div class="flex justify-between">
                        <h3 class="font-light mb-8 text-4xl">Notifications</h3>
                        <span class="material-symbols-outlined cursor-pointer !text-[32px]" data-micromodal-close>
                            close
                        </span>
                    </div>
                    <div class="-mx-10 -my-8">
                        <table class="w-full table-auto text-left border-separate notifications-table">
                            <thead class="mb-10 text-sm font-regular">
                                <th class="font-normal">Type</th>
                                <th class="font-normal">Subject</th>
                                <th class="font-normal">Date</th>
                                <th class="font-normal">View</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td class="notificat-1">
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm notificat-1-preview">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]"><p>5 Minutes ago</p></td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer" onclick="showNotification('notificat-1')" data-micromodal-trigger="notification-details">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-[rgba(200,200,200,1)] p-3 rounded-full w-11 flex justify-center"><img src="{{ asset('netflix/images/bell.svg') }}"></td>
                                    <td>
                                        <p class="mb-2">DavtonLMS Payment Receipt</p>
                                        <p class="text-[rgba(142,142,142,1)] text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis malesuada enim est in nunc...</p>
                                    </td>
                                    <td class="text-sm text-[rgba(142,142,142,1)]">5 Minutes ago</td>
                                    <td class="font-medium">
                                        <div class="flex flex-nowrap cursor-pointer">
                                            View
                                            <img class="inline-block ml-1" src="{{ asset('netflix/images/down-caret.svg') }}">
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal micromodal-slide font-poppins font-regular text-base" id="notification-details" aria-hidden="true">
        <div class="modal__overlay" tabindex="-1" data-micromodal-close>
            <!-- w-[85%] sm:w-[80%] lg:w-[77%] xl:w-[68%] -->
            <div class="modal__container bg-white max-w-[95%] max-h-[90%] my-auto h-full rounded-md w-11/12" role="dialog" aria-modal="true" aria-labelledby="news-modal-title">
                <div class="w-full bg-white px-8 md:px-10 lg:px-12 xl:px-16 py-10 overflow-y-scroll max-h-full">
                    <div class="flex justify-between">
                        <h3 class="font-light mb-8 text-4xl">Notifications</h3>
                        <span class="material-symbols-outlined cursor-pointer !text-[32px]" data-micromodal-close>
                            close
                        </span>
                    </div>
                    <div class="">
                        <h3 class="text-3xl">DavtonLMS Payment Receipt</h3>
                        <p>
                            Hello Tobi,
Lorem ipsum dolor sit amet, consectetur adipiscing elit. Interdum accumsan, nunc condimentum semper convallis rhoncus lectus sollicitudin lobortis. In risus urna, ac risus faucibus pharetra, placerat eget. Id nisl adipiscing aliquet neque sit amet. Volutpat vestibulum, volutpat, interdum nulla orci ut euismod. Pharetra malesuada lorem ac nunc nullam quis. Enim, odio maecenas auctor sit tortor dui neque sagittis. Habitant vitae pharetra, dictum odio. Pretium dictum venenatis amet tincidunt quam felis, in. Purus at tincidunt gravida morbi ultricies laoreet pellentesque fames. Sed quam nec placerat eu facilisis at amet, purus aliquet. Proin nullam feugiat risus risus morbi condimentum aliquet eu lacinia. Cras viverra ut in morbi vulputate. Turpis tortor porta mi bibendum arcu in ipsum, feugiat.
Tellus scelerisque interdum quis interdum pretium. Magna egestas massa tellus eu. Vitae pellentesque malesuada amet etiam eros. Mauris gravida sit a justo, odio lacus, diam quisque. Vel fermentum at pellentesque volutpat pretium magnis. Est erat dui sed mauris, sed id. Arcu, fringilla imperdiet faucibus gravida tellus tortor. Justo, ullamcorper bibendum dolor mi mi, leo. Neque morbi at duis ultrices eget. Egestas sem et at et amet condimentum leo, mauris vestibulum. Nulla quisque sit non nunc morbi. A sed ornare donec eu aenean consectetur morbi neque sagittis. Turpis phasellus amet mus integer arcu. Pellentesque tincidunt sed ipsum aliquam nam rhoncus. Sed euismod vitae lorem velit dictumst neque, tortor, amet, et.
Adipiscing volutpat, morbi consectetur porta semper. Ultrices potenti convallis in tempus enim, sapien neque. Tempor ut urna, malesuada arcu lectus gravida. Dignissim tincidunt donec sit tristique rutrum dolor aliquam. E
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-36">
        <img class="w-full" src="{{ asset('netflix/images/footer.png') }}">
    </footer>

    <div id="player"></div>

    <script>
        var player = new Clappr.Player({source: "images/.web", parentId: "#player"});
    </script>
    <script src="{{ asset('netflix/js/jquery.min.js') }}"></script>
    <script src="{{ asset('netflix/js/slick.min.js') }}"></script>
    <script src="{{ asset('netflix/js/plyr.polyfilled.js') }}"></script>
    <script src="{{ asset('netflix/js/micromodal.min.js') }}"></script>
    <script src="{{ asset('netflix/js/custom.js') }}"></script>
</body>
</html>
