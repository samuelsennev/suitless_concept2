<template>
    <div class="w-full bg-gray-100">
        <div class="intro h-screen flex items-center justify-center static">
            <p class="absolute w-full text-center text-3xl">Olá, {{ $page.props.user.name.split(' ')[0] }}!</p>
        </div>
        <div class="walkthrough-root">
            <div class="walkthrough h-screen flex items-center justify-center">
                <p class="w-full text-3xl px-4 text-center">Vamos dar uma voltinha pela Suitless...</p>
                <img src="../../../../public/images/suitless_logo_white_490x490.png" alt="" class="absolute w-20 h-20">
            </div>
        </div>
        <div class="max-w-lg mx-auto mt-auto">
            <div class="disclaimer h-screen flex items-center justify-center">
                <div class="w-full bg-white rounded-2xl shadow-md mx-4">
                    <div class="flex items-center justify-between px-4 py-2">
                        <div class="left flex items-center">
                            <img src="../../../../public/images/suitless_logo_orange_490x490.png" alt="" class="w-10 h-10 rounded-full">
                            <div class="left-info ml-2">
                                <p class="text-sm font-bold">Suitless</p>
                                <p class="text-xs text-gray-500">Suitless</p>
                            </div>
                        </div>
                        <div class="right">
                            <p class="text-xs text-gray-500">Agora há pouco</p>
                        </div>
                    </div>
                    <div class="px-4 py-2">
                        <p class="text-lg font-semibold">Vamos começar pelo Feed...</p>
                        <p class="text-md">Aqui você pode ver as ideias de projetos que acabaram de ser publicadas por outros usuários!</p>
                    </div>
                </div>
            </div>
            <div class="feed-disclaimer h-screen flex items-center justify-center">
                <div class="w-full bg-white rounded-2xl shadow-md mx-4">
                    <div class="flex items-center justify-between px-4 py-2">
                        <div class="left flex items-center">
                            <img src="../../../../public/images/suitless_logo_orange_490x490.png" alt="" class="w-10 h-10 rounded-full">
                            <div class="left-info ml-2">
                                <p class="text-sm font-bold">Suitless</p>
                                <p class="text-xs text-gray-500">Suitless</p>
                            </div>
                        </div>
                        <div class="right">
                            <p class="text-xs text-gray-500">Agora há pouco</p>
                        </div>
                    </div>
                    <div class="px-4 py-2">
                        <p class="text-lg font-semibold">O feed aqui na Suitless é mais ou menos assim:</p>
                    </div>
                </div>
            </div>
            <div class="max-w-lg mx-auto">
                <div class="feed-posts min-h-screen rounded-2xl overflow-hidden relative">
                    <div class="flex items-start justify-between">
                        <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                            <div class="flex flex-col mt-12 mx-4">
                                <!-- Fake Idea 1 -->
                                <div class="shadow-md rounded-2xl p-4 bg-white w-full mb-4">
                                    <!-- Idea Header -->
                                    <div class="w-full flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <span class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-base text-black dark:text-white ml-2">
                                                    Fulano
                                                </p>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Agora há pouco
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Idea body -->
                                    <div class="flex items-center justify-between space-x-12">
                                        <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                                            <div class="flex inline-flex items-center">
                                                <p class="font-bold text-lg ml-2">App de Cervejada</p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <!-- <div v-else>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                </div> -->
                                            </div>
                                            <p class="text-sm ml-2" style="word-wrap: break-word;">Um app pra facilitar a vida do universitário, com um marketplace de compra e venda de ingressos, entre outros...</p>
                                        </div>
                                    </div>
                            
                                    <div class="w-full mt-2 flex inline-flex">
                                        <div class="flex inline-flex items-center mx-2">
                                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas: 5</span>
                                        </div>
                                    </div>
                        
                                    <div class="mt-4 border-b border-gray-200"></div>
                
                                    <div class="mt-3 grid grid-cols-2 items-center">
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-green-400 shadow-md hover:shadow-none hover:bg-green-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                            </button>
                                        </div>
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-gray-400 shadow-md hover:shadow-none hover:bg-gray-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Informações</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fake Idea 2 -->
                                <div class="shadow-md rounded-2xl p-4 bg-white w-full mb-4">
                                    <!-- Idea Header -->
                                    <div class="w-full flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <span class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-base text-black dark:text-white ml-2">
                                                    Beltrano
                                                </p>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Há 30 minutos
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Idea body -->
                                    <div class="flex items-center justify-between space-x-12">
                                        <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                                            <div class="flex inline-flex items-center">
                                                <p class="font-bold text-lg ml-2">Óculos com realidade aumentada</p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm ml-2" style="word-wrap: break-word;">
                                                Um óculos que permite a visualização de informações sobre o mundo real, como mapas, informações de pessoas, etc.
                                            </p>
                                        </div>
                                    </div>
                            
                                    <div class="w-full mt-2 flex inline-flex">
                                        <div class="flex inline-flex items-center mx-2">
                                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas: 32</span>
                                        </div>
                                    </div>
                        
                                    <div class="mt-4 border-b border-gray-200"></div>
                
                                    <div class="mt-3 grid grid-cols-2 items-center">
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-green-400 shadow-md hover:shadow-none hover:bg-green-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                            </button>
                                        </div>
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-gray-400 shadow-md hover:shadow-none hover:bg-gray-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Informações</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fake Idea 3 -->
                                <div class="shadow-md rounded-2xl p-4 bg-white w-full mb-4">
                                    <!-- Idea Header -->
                                    <div class="w-full flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <span class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-base text-black dark:text-white ml-2">
                                                    Ciclano
                                                </p>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Há 2 dias
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Idea body -->
                                    <div class="flex items-center justify-between space-x-12">
                                        <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                                            <div class="flex inline-flex items-center">
                                                <p class="font-bold text-lg ml-2">
                                                    IA para auxiliar no combate a pandemia
                                                </p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm ml-2" style="word-wrap: break-word;">
                                                Uma inteligência artificial que auxilia no combate a pandemia, como por exemplo, a identificação de pessoas infectadas, a identificação de pessoas que estão com sintomas, etc.
                                            </p>
                                        </div>
                                    </div>
                            
                                    <div class="w-full mt-2 flex inline-flex">
                                        <div class="flex inline-flex items-center mx-2">
                                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas: 12</span>
                                        </div>
                                    </div>
                        
                                    <div class="mt-4 border-b border-gray-200"></div>
                
                                    <div class="mt-3 grid grid-cols-2 items-center">
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-green-400 shadow-md hover:shadow-none hover:bg-green-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                            </button>
                                        </div>
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-gray-400 shadow-md hover:shadow-none hover:bg-gray-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Informações</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fake Idea 4 -->
                                <div class="shadow-md rounded-2xl p-4 bg-white w-full mb-4">
                                    <!-- Idea Header -->
                                    <div class="w-full flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <span class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-base text-black dark:text-white ml-2">
                                                    Deltrano
                                                </p>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Há 2 dias
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Idea body -->
                                    <div class="flex items-center justify-between space-x-12">
                                        <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                                            <div class="flex inline-flex items-center">
                                                <p class="font-bold text-lg ml-2">
                                                    Metaverso para o ensino a distância
                                                </p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm ml-2" style="word-wrap: break-word;">
                                                Literalmente, um metaverso para o ensino a distância, onde os alunos poderiam interagir com os professores e com os colegas de classe, de forma mais dinâmica e interativa.
                                            </p>
                                        </div>
                                    </div>
                            
                                    <div class="w-full mt-2 flex inline-flex">
                                        <div class="flex inline-flex items-center mx-2">
                                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas: 9</span>
                                        </div>
                                    </div>
                        
                                    <div class="mt-4 border-b border-gray-200"></div>
                
                                    <div class="mt-3 grid grid-cols-2 items-center">
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-green-400 shadow-md hover:shadow-none hover:bg-green-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                            </button>
                                        </div>
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-gray-400 shadow-md hover:shadow-none hover:bg-gray-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Informações</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fake Idea 5 -->
                                <div class="shadow-md rounded-2xl p-4 bg-white w-full mb-4">
                                    <!-- Idea Header -->
                                    <div class="w-full flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <span class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-base text-black dark:text-white ml-2">
                                                    Geltrano
                                                </p>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Há 3 dias
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Idea body -->
                                    <div class="flex items-center justify-between space-x-12">
                                        <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                                            <div class="flex inline-flex items-center">
                                                <p class="font-bold text-lg ml-2">
                                                    Restaurantes autônomos
                                                </p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm ml-2" style="word-wrap: break-word;">
                                                O cliente escolhe o que quer comer e o restaurante faz a comida na hora, sem intermediários.
                                            </p>
                                        </div>
                                    </div>
                            
                                    <div class="w-full mt-2 flex inline-flex">
                                        <div class="flex inline-flex items-center mx-2">
                                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas: 2</span>
                                        </div>
                                    </div>
                        
                                    <div class="mt-4 border-b border-gray-200"></div>
                
                                    <div class="mt-3 grid grid-cols-2 items-center">
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-green-400 shadow-md hover:shadow-none hover:bg-green-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                            </button>
                                        </div>
                                        <div class="mx-1">
                                            <button class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl bg-gray-400 shadow-md hover:shadow-none hover:bg-gray-500 transition duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Informações</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="disclaimer-2 h-screen flex items-center justify-center">
                <div class="w-full bg-white rounded-2xl shadow-md mx-4">
                    <div class="flex items-center justify-between px-4 py-2">
                        <div class="left flex items-center">
                            <img src="../../../../public/images/suitless_logo_orange_490x490.png" alt="" class="w-10 h-10 rounded-full">
                            <div class="left-info ml-2">
                                <p class="text-sm font-bold">Suitless</p>
                                <p class="text-xs text-gray-500">Suitless</p>
                            </div>
                        </div>
                        <div class="right">
                            <p class="text-xs text-gray-500">Agora há pouco</p>
                        </div>
                    </div>
                    <div class="px-4 py-2">
                        <p class="text-lg font-semibold">Agora, vamos supor que você se interessou por alguma ideia...</p>
                        <p class="text-md">Basta clicar em "Quero participar" (botão verde no post de qualquer ideia) e o autor será notificado. Podendo até criar um grupo e te adicionar lá... e sabe o que é melhor? Isso tudo é aqui dentro da Suitless ;)</p>
                    </div>
                </div>
            </div>
            <div class="h-screen flex items-center justify-center">
                <div class="w-full bg-white rounded-2xl shadow-md mx-4">
                    <div class="flex items-center justify-between px-4 py-2">
                        <div class="left flex items-center">
                            <img src="../../../../public/images/suitless_logo_orange_490x490.png" alt="" class="w-10 h-10 rounded-full">
                            <div class="left-info ml-2">
                                <p class="text-sm font-bold">Suitless</p>
                                <p class="text-xs text-gray-500">Suitless</p>
                            </div>
                        </div>
                        <div class="right">
                            <p class="text-xs text-gray-500">Agora há pouco</p>
                        </div>
                    </div>
                    <div class="px-4 py-2">
                        <p class="text-lg font-semibold">Isso é o suficiente hehe</p>
                        <p class="text-md mb-8">Agora você pode começar... Ah, quase me esqueci, queria saber duas coisinhas só, pode ser? Vai ser rápido e não vai exigir quase nenhum esforço da sua parte!</p>
                        <p class="text-md mt-8">Prometo!</p>
                    </div>
                </div>
            </div>
            <div class="h-screen flex items-center justify-center">
                <div class="shadow-md rounded-2xl mb-4 p-4 bg-white" id="intentionFormCard">
                    <div class="w-full p-2">
                        <div class="text-gray-500">
                            <div class="mt-4 p-2">
                                <p class="mb-2">O que procura aqui na Suitless?</p>
                                <select name="user_intention" id="user_intention" v-model="storeIntentionForm.user_intention" class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200">
                                    <option value="1" selected>Ideias de projetos</option>
                                    <option value="2">Pessoas para o meu projeto</option>
                                    <option value="3">Os dois</option>
                                </select>
    
                                <div class="mt-2">
                                    <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.user_intention.error)" />
                                </div>
    
                                <p class="my-2">Como ficou sabendo da gente?</p>
                                <input class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200" type="text" name="found_us_from" id="found_us_from" v-model="storeIntentionForm.found_us_from" placeholder="Sua resposta" required>
                                
                                <div class="mt-2">
                                    <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.found_us_from.error)" />
                                </div>
    
                                <div class="flex items-center justify-end mt-4">
                                    <jet-button @click="submitForm()" class="shadow-md" :class="{ 'opacity-25': storeIntentionForm.processing }" :disabled="storeIntentionForm.processing">
                                        Enviar
                                    </jet-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetApplicationMark from '@/Jetstream/ApplicationMark.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import { Link } from '@inertiajs/inertia-vue3'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Inertia } from '@inertiajs/inertia'
    import ScrollMagic from 'scrollmagic'
    import { ScrollMagicPluginGsap, ScrollMagicPluginIndicator } from "scrollmagic-plugins";
    import TweenMax from 'gsap'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationMark,
            JetInputError,
            Link,
            JetSecondaryButton,
            JetNavLink,
            JetButton
        },
        data() {
            return {
                storeIntentionForm: this.$inertia.form({
                    method: '_POST',
                    user_intention: '1',
                    found_us_from: '',
                }),
            }
        },
        methods: {
            submitForm: function(){
                if(this.storeIntentionForm.user_intention != '' && this.storeIntentionForm.found_us_from.trim() != ''){
                    axios.post(route('api.store-intention', this.$page.props.user.id), {
                        user_intention: this.storeIntentionForm.user_intention,
                        found_us_from: this.storeIntentionForm.found_us_from
                    }).then(response => {
                        if(!response.data.errors){
                            this.storeIntentionForm.reset()
                            Inertia.get(route('home'))
                        } else {
                            this.storeIntentionForm.error = response.data.error
                        }
                    })
                } else {
                    this.storeIntentionFormError = 'Todos os campos precisam ser preenchidos!'
                }
            },
            errorFormat: function(errors){
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        },
        mounted(){
            //INTRO SECTION
            const intro = document.querySelector('.intro');
            const introText = intro.querySelector('p');

            //WALKTHROUGH SECTION
            const walkthroughRoot = document.querySelector('.walkthrough-root');
            const walkthrough = document.querySelector('.walkthrough');
            const walkthroughText = walkthrough.querySelector('p');
            const suitlessLogo = walkthrough.querySelector('img');
            TweenMax.set(suitlessLogo, {autoAlpha: 0});

            //DISCLAIMER SECTION
            const disclaimer = document.querySelector('.disclaimer');

            //FEED SECTION
            const feed = document.querySelector('.feed-disclaimer');

            //FEED POSTS SECTION
            const feedPosts = document.querySelector('.feed-posts');

            //DISCLAIMER 2
            const disclaimer2 = document.querySelector('.disclaimer-2');

            //SCROLLMAGIC
            ScrollMagicPluginGsap(ScrollMagic, TweenMax);
            ScrollMagicPluginIndicator(ScrollMagic);
            const controller = new ScrollMagic.Controller();
            
            //INTRO
            let scene = new ScrollMagic.Scene({
                duration: 500,
                triggerElement: intro,
                triggerHook: 0
            })
            .setPin(intro)
            .addTo(controller);
            
            //INTRO - Text Animation
            const textAnim = TweenMax.fromTo(introText, {opacity: 1}, {opacity: 0, overwrite: false}).duration(3);
            let scene2 = new ScrollMagic.Scene({
                duration: 500,
                triggerElement: intro,
                triggerHook: 0
            })
            .setTween(textAnim)
            .addTo(controller);
            
            //WALKTHROUGH
            let scene3 = new ScrollMagic.Scene({
                duration: 4000,
                triggerElement: walkthrough,
                triggerHook: 0
            })
            .setPin(walkthrough)
            .addTo(controller);
            
            //WALKTHROUGH - Background Animation
            const walkthroughBackground = TweenMax.to(walkthroughRoot, {backgroundColor: '#FF7247', overwrite: false}).duration(0.5);
            let scene4 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: walkthroughRoot,
                triggerHook: 0
            })
            .setTween(walkthroughBackground)
            .addTo(controller);
            
            //WALKTHROUGH - Text Animation
            const textAnim2 = TweenMax.fromTo(walkthroughText, {color: '#000'}, {color: '#fff', overwrite: false}).duration(3);
            let scene5 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: walkthrough,
                triggerHook: 0
            })
            .setTween(textAnim2)
            .addTo(controller);

            const fadeTextAfterBackground = TweenMax.fromTo(walkthroughText, {opacity: 1}, {opacity: 0, overwrite: false}).duration(3);
            let scene6 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: walkthroughRoot,
                triggerHook: 0,
                offset: 1000
            })
            .setTween(fadeTextAfterBackground)
            .addTo(controller);

            //WALKTHROUGH - Logo Animation
            const logoAnim = TweenMax.fromTo(suitlessLogo, {display: 'hidden', opacity: 0}, {autoAlpha: 1, opacity: 1, overwrite: false}).duration(3);
            let scene7 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: walkthrough,
                triggerHook: 0,
                offset: 2000
            })
            .setTween(logoAnim)
            .addTo(controller);

            //Logo Zoomed after text animation ends
            const logoZoom = TweenMax.fromTo(suitlessLogo, {scale: 1}, {scale: 5, overwrite: false}).duration(10);
            let scene8 = new ScrollMagic.Scene({
                duration: 500,
                triggerElement: walkthrough,
                triggerHook: 0,
                offset: 3000
            })
            .setTween(logoZoom)
            .addTo(controller);

            //DISCLAIMER
            let scene9 = new ScrollMagic.Scene({
                duration: 500,
                triggerElement: disclaimer,
                triggerHook: 0
            })
            .setPin(disclaimer)
            .addTo(controller);

            //DISCLAIMER - Swipe Left Animation
            const swipeLeft = TweenMax.fromTo(disclaimer, {x: 0}, {x: -1000, overwrite: false}).duration(3);
            let scene10 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: disclaimer,
                triggerHook: 0
            })
            .setTween(swipeLeft)
            .addTo(controller);

            //FEED
            let scene11 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: feed,
                triggerHook: 0
            })
            .setPin(feed)
            .addTo(controller);

            //FEED - Fade Out Animation
            const fadeOut = TweenMax.fromTo(feed, {opacity: 1}, {opacity: 0, overwrite: false}).duration(3);
            let scene13 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: feed,
                triggerHook: 0,
                offset: 100
            })
            .setTween(fadeOut)
            .addTo(controller);

            //FEED POSTS
            let scene14 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: feedPosts,
                triggerHook: 0
            })
            .setPin(feedPosts)
            .addTo(controller);

            //FEED POSTS - Fade In Animation
            const fadeIn = TweenMax.fromTo(feedPosts, {opacity: 0}, {opacity: 1, overwrite: false}).duration(3);
            let scene15 = new ScrollMagic.Scene({
                duration: 2000,
                triggerElement: feedPosts,
                triggerHook: 0,
                offset: 100
            })
            .setTween(fadeIn)
            .addTo(controller);

            //DISCLAIMER 2
            let scene17 = new ScrollMagic.Scene({
                duration: 1000,
                triggerElement: disclaimer2,
                triggerHook: 0
            })
            .setPin(disclaimer2)
            .addTo(controller);

            //DISCLAIMER 2 - Swipe Right Animation
            const swipeRight = TweenMax.fromTo(disclaimer2, {x: -1000}, {x: 0, overwrite: false}).duration(3);
            let scene18 = new ScrollMagic.Scene({
                duration: 500,
                triggerElement: disclaimer2,
                triggerHook: 0
            })
            .setTween(swipeRight)
            .addTo(controller);
        },
    })
</script>

<style>
.bg-suitless-orange {
    background-color: #FF7247;
}
</style>