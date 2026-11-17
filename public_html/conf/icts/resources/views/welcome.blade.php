<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <title>ICTS 2023</title>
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
                src="./assets/img/home-hero.png"
                alt="icts"
            />
            <div class="absolute px-10 lg:mt-0 lg:px-0">
                <div class="flex flex-col space-y-8 mb-12 sm:w-2.5/3 lg:mb-8 lg:w-2/3">
                    <p class="font-space text-9xl lg:text-9xl font-bold">
                        CALL FOR PAPERS —
                    </p>
                    <p class="text-secondary font-medium text-5xl sm:text-4xl lg:text-3xl">
                        14th International Conference on Information, Communication Technology
                        and System (ICTS)
                    </p>
                </div>
                <a href="#what-is">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- What is ICTS? --}}
        <div  id="what-is" class="mt-30 mb-32 lg:mr-96">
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
                    What is <span class="text-secondary text-7xl">ICTS?</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6">
                    <span class="lg:font-bold">The 14th International Conference on Information and Communication Technology and System (ICTS 2023) </span>is a technical co-sponsored IEEE conference organized by the Department of Informatics, Institut Teknologi Sepuluh Nopember (ITS), Surabaya, Indonesia. This event is an international forum for computer science, information and communication technology communities to discuss and exchange information and knowledge in their areas of interest. It aims to promote activities in research, development, and application of computer science, information and communication technology. As in our previous events, the accepted publications will be considered to be published in IEEE Xplore and SCOPUS.
                </p>
            </div>
            <div class="ml-24 text-4xl lg:text-xl lg:flex lg:flex-row lg:space-x-6 my-6 items-center lg:-mx-4 ">
                <p class="">
                    This event is also co-located with CyberDas 2023.
                </p>
                <br></br>
                <a href="https://elib.its.ac.id/conf/cyberdas/" target="_blank">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                        What is CyberDas 2023?
                    </button>
                </a>
            </div>
        </div>

        <img
            class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0 -mt-56"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Important Dates --}}
        <div class="mb-32 lg:mr-96">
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
                    Important <span class="text-secondary text-7xl">DATES</span>
                </p>
            </div>
            <div class="mx-24 text-4xl lg:text-xl lg:-mx-4">
                <img src="./assets/img/timeline.svg" class="max-h-44 my-8 hover:scale-105 transition-all duration-300" alt="" />
                <p class="my-5">
                    The conference scope, but not limited to, is as follows:
                </p>
                <div class=" ml-6 lg:space-x-20 lg:flex lg:flex-row">
                    <ol class="space-y-2 list-disc my-2 lg:flex lg:flex-col">
                        <li>Bioinformatics/Biomedical Applications</li>
                        <li>Big Data</li>
                        <li>Computer Network and Architecture</li>
                        <li>Content-Based Multimedia Retrieval</li>
                        <li>Digital Forensic</li>
                        <li>Distributed System</li>
                        <li>E-Learning</li>
                        <li>Enterprise Information System</li>
                        <li>Formal Methods</li>
                        <li>Geographic Information System (GIS)</li>
                        <li>High-Performance Computing</li>
                        <li>Human-Computer Interaction</li>
                        <li>Image Processing</li>
                    </ol>
                    <ol class="space-y-2 list-disc my-2 lg:flex lg:flex-col">
                        <li>Information Retrieval</li>
                        <li>Infrastructure Systems and Services</li>
                        <li>Intelligent Systems</li>
                        <li>Knowledge Data Discovery</li>
                        <li>Modelling Simulation and Applied Computing</li>
                        <li>Multimedia Application</li>
                        <li>Network Security</li>
                        <li>Parallel Programming</li>
                        <li>Pattern Recognition</li>
                        <li>Remote Sensing</li>
                        <li>Robotic</li>
                        <li>Software Engineering</li>
                        <li>Ubiquitous System and Infrastructure</li>
                    </ol>
                </div>
            </div>
        </div>
        
        <img
            class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Keynote Speakers --}}
        <div class="mb-32 lg:mr-48">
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
                    Keynote <span class="text-secondary text-7xl">SPEAKERS</span>
                </p>
            </div>
            <div class="text-sm mx-24 lg:text-xl lg:-mx-4">
                <div class="my-16 space-y-16 lg:space-x-20 lg:space-y-0 lg:ml-6 lg:my-8 lg:flex lg:flex-row">
                    <div class="text-center font-space text-4xl">
                        <img class="h-96 mx-auto lg:w-180 lg:h-44 hover:scale-105 transition-all duration-300" src="./assets/img/speaker1.svg" alt="" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Prof. Omer F. Rana
                        </p>
                        <p class="lg:text-xl">
                            Cardiff University, UK
                        </p>
                        <p class="lg:text-xl">
                            Security and Data Privacy Challenges</br> for the Edge-Cloud Continuum
                        </p>
                    </div>
                    <div class="text-center font-space text-4xl">
                        <img class="h-96 mx-auto lg:w-180 lg:h-44  hover:scale-105 transition-all duration-300" src="./assets/img/speaker2.svg" alt="" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Prof. Tohari Ahmad
                        </p>
                        <p class="lg:text-xl">
                            ITS, Indonesia
                        </p>
                        <p class="lg:text-xl">
                            Cyber Security - TBD
                        </p>
                    </div>
                    <div class="text-center font-space text-4xl">
                        <img class="h-96 mx-auto lg:w-180 lg:h-44 hover:scale-105 transition-all duration-300" src="./assets/img/speaker3.svg" alt="" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Prof. Youki Kadobayashi
                        </p>
                        <p class="lg:text-xl">
                            Nara Institute of Science <br>and Technology, Japan
                        </p>
                        <p class="lg:text-xl">
                            AI and Cybersecurity: Gaps, Dead Ends, </br>and Opportunities

                        </p>
                    </div>
                </div>
                <p class="my-5 text-4xl text-center font-bold mx-auto lg:text-xl lg:mx-0 lg:text-left">
                    Supported by:
                </p>
                <img class="my-8 h-60 mx-auto lg:ml-2 lg:w-72 lg:h-[120px] hover:scale-105 transition-all duration-300" src="./assets/img/supported.svg" alt="" />
            </div>
        </div>

        {{-- Location and Venue --}}
        <div class="mb-36">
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
                    Location and <span class="text-secondary text-7xl">VENUE</span>
                </p>
            </div>
            <div class="mx-24 text-4xl lg:text-xl lg:-mx-4">
                <p class="my-6">
                    <span class="font-bold">ICTS 2023 will be held both offline </span>at the Informatics Department building, Institut Teknologi Sepuluh Nopember, Sukolilo campus, Surabaya, Indonesia <span class="font-bold">and online via Zoom meeting.</span>
                </p>
            </div>
            <div class="my-8 mx-24 text-4xl lg:text-xl lg:-mx-4">
                <iframe class="rounded-xl max-w-[967px] max-h-[553px] hover:scale-105 transition-all duration-300" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.641864209063!2d112.79523301165531!3d-7.2815272092560335!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbf7e10deaff%3A0x2b2bcdafc68c9a28!2sDepartemen%20Teknik%20Informatika!5e0!3m2!1sid!2sid!4v1677541058308!5m2!1sid!2sid" width="100%" height="553" style={border: 0;} allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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