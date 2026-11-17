<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <title>Committees - ICTS 2023</title>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WSRWN3075V"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-WSRWN3075V');
    </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
        theme: {
            extend: {
                backgroundImage: {
                    gradientradial: 'radial-gradient(var(--tw-gradient-stops))',
                },
                colors: {
                    primary: '#3D2874',
                    secondary: '#E2FF56',
                    cyanest : '#4EF1E0',
                    darkest : '#090116'
                }
            },
            fontFamily: {
            sans: ['Poppins'],
            space: ['Space Grotesk']
            }
        },
    }
  </script>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <nav class="sticky w-full bg-primary shadow-lg top-0 z-50 rounded-b-3xl">
        <div class="justify-between px-8 py-4 mx-auto rounded-b-3xl lg:px-4 lg:max-w-7xl lg:items-center lg:flex">
            <div>
                <div class="flex items-center justify-between">
                    <div class="ml-10 py-3 lg:py-0 lg:mx-0">
                        <a href="./">
                            <img class="about-img h-36 mr-3 lg:h-14 hover:scale-105 transition-all duration-300" src="./assets/img/logo-header.png" alt="ICTS 2023 Logo" />
                        </a>
                    </div>
                </div>
            </div>
            <div>
                <div class="flex-1 justify-self-center pb-3 mt-8 lg:block lg:pb-0 lg:mt-0">
                    <ul class="text-center text-white justify-center space-y-8 lg:text-left lg:flex lg:space-x-16 lg:space-y-0">
                        <li class="my-12 font-space font-bold text-4xl lg:text-lg lg:my-0 hover:scale-105 transition-all duration-300">
                            <a href="./guidelines">Submission Guidelines</a>
                        </li>
                        <li class="my-12 font-space font-bold text-4xl lg:text-lg lg:my-0 hover:scale-105 transition-all duration-300">
                            <a href="./registration">Registration Guidelines</a>
                        </li>
                        <li class="my-12 font-space font-bold text-4xl lg:text-lg lg:my-0 hover:scale-105 transition-all duration-300">
                            <a href="./program-schedule">Program Schedule</a>
                        </li>
                        <li class="my-12 font-space font-bold text-4xl lg:text-lg lg:my-0 hover:scale-105 transition-all duration-300">
                            <a href="./committee">Committees</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-primary text-white relative -mt-12 px-8 lg:px-36 lg:py-4 z-0">
        <div class="flex items-center h-screen">
            <img
                class="invisible absolute left-0 sm:top-32 lg:visible lg:top-16 lg:absolute "
                src="./assets/img/Asset 5 2.png"
                alt="ast1"
            />

            <img
                class="invisible fixed lg:visible lg:absolute lg:right-0 lg:top-0"
                src="./assets/img/Asset 5 1.png"
                alt="ast2"
            />
            <img
                class="invisible top-96 lg:-top-10 lg:visible lg:absolute lg:right-0"
                src="./assets/img/committee-hero.png"
                alt="icts"
            />
            <div class="absolute px-10 lg:mt-0 lg:px-0">
                <div class="flex flex-col space-y-8 mb-12 sm:w-2.5/3 lg:mb-8 lg:w-2/3">
                    <p class="font-space text-9xl lg:text-9xl font-bold">
                        THE — COMMITTEES
                    </p>
                    <p class="text-secondary font-medium text-5xl sm:text-4xl lg:text-3xl">
                        14th International Conference on Information, Communication Technology
                        and System (ICTS)
                    </p>
                </div>
                <a href="#general">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- General COMMITTEE --}}
        <div id="general" class="mt-30 mb-32 lg:mr-96">
            <div class="flex items-center -mx-8 lg:-mx-36 space-x-8">
                <svg
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-6xl font-extrabold">
                    General <span class="text-secondary text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <div class="my-16 space-y-16 lg:space-x-20 lg:space-y-0 lg:ml-6 lg:my-8 lg:flex lg:flex-row items-end">
                    <div class="text-center font-space text-4xl">
                        <img class="h-96 mx-auto lg:w-180 lg:h-44 hover:scale-105 transition-all duration-300" src="./assets/img/baskoro.png" alt="" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Dr. Baskoro Adi Pratomo
                        </p>
                        <p class="lg:text-xl">
                            ITS, Indonesia
                        </p>
                        <p class="lg:text-xl">
                            as <span class="font-bold">GENERAL CHAIR</span>
                        </p>
                    </div>
                    <div class="text-center font-space text-4xl">
                        <img class="h-96 mx-auto lg:h-32 lg:max-w-134 lg:max-h-134 rounded-full hover:scale-105 transition-all duration-300" src="./assets/img/ratih.png" alt="" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Dr. Ratih Nur Esti Anggraini
                        </p>
                        <p class="lg:text-xl">
                            ITS, Indonesia
                        </p>
                        <p class="lg:text-xl">
                            as <span class="font-bold">TECHNICAL PROGRAM COMMITTEE</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <img
            class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Scientific COMMITTEE --}}
        <div class="mt-30 mb-32 lg:mr-96">
            <div class="flex items-center -mx-8 lg:-mx-36 space-x-8">
                <svg
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-6xl font-extrabold">
                    Scientific <span class="text-secondary text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Prof. Tohari Ahmad (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Eraclito de Souza Argolo (Universidade Federal do Rio Grande do Sul, Brazil)</li>
                    <li>Prof. Akira Asano (Kansai University, Japan)</li>
                    <li>Prof. Gamantyo Hendrantoro (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Annappa B (National Institute of Technology Karnataka Surathkal, India)</li>
                    <li>Dr. Ahmad Hoirul Basori (King Abdulaziz University, Saudi Arabia)</li>
                    <li>Prof. Rodrigo Campos Bortoletto (Federal University of the ABC, Brazil)</li>
                    <li>Prof. Joko Buliali (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Chastine Fatichah (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Pitoyo Hartono (Chukyo University, Japan)</li>
                    <li>Dr. Darlis Herumurti (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Royyana Ijtihadie (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. K V Krishna Kishore (Vignan University, India)</li>
                    <li>Mr. Shan Sung Liew (Universiti Teknologi Malaysia, Malaysia)</li>
                    <li>Dr. Taras Maksymyuk (Lviv Polytechnic National University, Korea)</li>
                    <li>Dr. Suraya Mohammad (University Kuala Lumpur British Malaysian Institute, Malaysia)</li>
                    <li>Mrs. Nursabillilah Binti Mohd Ali (Universiti Teknikal Malaysia Melaka Malaysia)</li>
                    <li>Dr. Manoochehr Nahvi (University of Guilan, Iran)</li>
                    <li>Dr. Anders Nilsson Plymoth (Maxentric Technologies Inc.TelHoc AB, USA)</li>
                    <li>Mr. Junfei Qiu (PLA University of Science and Technology P.R., China)</li>
                    <li>Dr. Faisal Rahutomo (Sebelas Maret University, Indonesia)</li>
                    <li>Dr. Siti Rochimah (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Riyanarto Sarno (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Mr. Gulshan Shrivastava (Galgotias University, India)</li>
                    <li>Dr. Indah Agustien Siradjuddin (University of Trunojoyo Madura, Indonesia)</li>
                    <li>Dr. Ravi Subban (Pondicherry University, India)</li>
                    <li>Dr. Nanik Suciati (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Heru Suhartanto (Universitas Indonesia, Indonesia)</li>
                    <li>Dr. Erma Suryani ((Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Hengky Susanto (Hong Kong University of Science and Technology, Hong Kong)</li>
                    <li>Prof. Handayani Tjandrasa (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Tsuyoshi Usagawa (Kumamoto University, Japan)</li>
                    <li>Dr.Eng. I Gede Pasek Suta Wijaya (Mataram University, Indonesia)</li>
                    <li>Mr. Sven Zehl (Technische Universitat Berlin, Germany)</li>
                    <li>Rayi Yanu Tara, Ph.D. (National Taiwan Univ. of Science and Technology)</li>
                    <li>Dr. Arif Muntasa (Trunojoyo University, Indonesia)</li>
                    <li>Prof. Paul Strooper (University of Queensland, Australia)</li>
                    <li>Dr. Eng. Vecky C. Poekoel (Sam Ratulangi University, Indonesia)</li>
                    <li>Dr. Indah Agustien S. (Trunojoyo University, Indonesia)</li>
                </ol>
            </div>
        </div>

        {{-- Publication COMMITTEE --}}
        <div class="mt-30 mb-32 lg:mr-96">
            <div class="flex items-center -mx-8 lg:-mx-36 space-x-8">
                <svg
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-6xl font-extrabold">
                    Publication <span class="text-secondary text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Ary Mazharuddin Shiddiqi, Ph.D. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Hudan Studiawan, Ph.D. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Bagus Jati Santoso, Ph.D. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                </ol>
                <img
                    class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0"
                    src="./assets/img/Asset 5 3.png"
                    alt="icts"
                />
            </div>
        </div>
        

        {{-- Student COMMITTEE --}}
        <div class="mt-30 mb-32 lg:mr-96">
            <div class="flex items-center -mx-8 lg:-mx-36 space-x-8">
                <svg
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-6xl font-extrabold">
                    Student <span class="text-secondary text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Moh. Fadhil Rasyidin P. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Nur Muhammad A. Y. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Angela Oryza P. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                </ol>
            </div>
        </div>
    </div>

    <footer class="-mt-10 bg-primary py-4 px-8 pt-24 pb-24 lg:pb-2 lg:pt-9 lg:px-28 mx-auto items-center drop-shadow-2xl shadow-2xl z-50 rounded-t-3xl">
        <div class="lg:flex lg:flex-row font-space text-4xl lg:text-base font-normal text-white space-x-1.5 lg:visible justify-between">
            <div>
                <p class="visible font-bold lg:visible lg:text-left text-center">
                    14th International Conference <br>
                    on Information, Communication <br> 
                    Technology and System (ICTS) <br>2023
                </p>
                    
            </div>
            <br></br>
            <div>
                <p class="visible item-center lg:visible lg:text-left text-center">
                    <span class="font-bold">Dr. Baskoro Adi Pratomo (General Chair) </span><br>
                    Department of Informatics, Faculty of <br>
                    Information Technology, <br>
                    Institut Teknologi Sepuluh Nopember (ITS) <br>
                    Jl. Teknik Kimia, Kampus ITS, <br>
                    Sukolilo, Surabaya, Indonesia 60111 <br>
                    Email: icts.if[@t]its.ac.id
                </p>
            </div>
            <br></br>
            <div class="item-center text-center">
                <p class="font-bold mb-8">
                    “Securing the future, one byte at a time”
                </p>
                <img class="h-20 lg:h-10 mx-auto" src="./assets/img/logofooter.svg" alt="" />
            </div>
        </div>

        <div class="flex items-center sm:justify-between my-4 mt-8">
        </div>
    </footer>
</body>
</html>