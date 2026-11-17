<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <title>Guidelines - ICTS 2023</title>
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
                class="invisible top-96 lg:-top-16 lg:visible lg:absolute lg:right-0"
                src="./assets/img/guidelines-hero.png"
                alt="icts"
            />
            <div class="absolute px-10 lg:mt-0 lg:px-0">
                <div class="flex flex-col space-y-8 mb-12 sm:w-2.5/3 lg:mb-8 lg:w-2/3">
                    <p class="font-space text-9xl lg:text-9xl font-bold">
                        SUBMISSION GUIDELINES
                    </p>
                    <p class="text-secondary font-medium text-5xl sm:text-4xl lg:text-3xl">
                        14th International Conference on Information, Communication Technology
                        and System (ICTS)
                    </p>
                </div>
                <a href="#the-paper">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- Paper Submission --}}
        <div id="the-paper" class="mt-30 mb-32 lg:mr-96">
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
                Paper <span class="text-secondary text-7xl">SUBMISSION</span>
            </p>
            </div>
                <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    The following information is provided to help you with the paper
                    submission:
                </p>
                <ol class="flex flex-col space-y-2 list-decimal ml-6">
                    <li>
                    The length of the submitted ICTS paper is at least four pages and
                    no more than six pages.
                    </li>
                    <li>
                    All papers should meet the ICTS template, and the committee
                    reserves the right not to accept and not to proceed with any
                    documents that do not meet this template.
                    </li>
                    <li>All review processes are blind reviews.</li>
                    <li>
                    To ensure the blind review process, please do not enter the author
                    names in the paper that will be reviewed. Keep the author fields
                    as is. The author names are required for the camera-ready version
                    one.
                    </li>
                    <li>The paper should not have a page number, header or footer.</li>
                    <li>
                    The paper should be written in English, including tables and
                    figures content. The paper may be rejected due to poor English
                    writing quality.
                    </li>
                    <li>
                    All papers are subject to plagiarism checking using iThenticate.
                    The papers are expected to have a plagiarism score of less than
                    30%. The documents may be rejected due to high similarity after
                    checking with iThenticate. We will inform the authors about
                    plagiarism checking results before the review process to allow
                    authors to revise their paper(s).
                    </li>
                </ol>
                <p class="my-6 font-bold">
                    We are using the IEEE Conference Proceedings template, which can be downloaded here.
                </p>
                <div class="flex flex-row space-x-10">
                    <a href="https://www.ieee.org/conferences/publishing/templates.html" target="_blank">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                            Download
                        </button>
                    </a>
                </div>
            
            </div>
        </div>

        <img
            class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Paper Indexes --}}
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
                    Paper <span class="text-secondary text-7xl">INDEXES</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    IEEEXplore Indexing
                </p>
                <div class="flex flex-col space-y-2">
                    ICTS 2023 is technically co-sponsored by IEEE. Therefore, we have the opportunity to include your submitted paper to be indexed by IEEEXplore. However, to ensure the quality of the paper, the committee will select papers that are suitable for indexing. We define papers that are not suitable for indexing are papers that:
                    <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                        <li>
                            not presented or presented by someone who is not on the paper’s author list,
                        </li>
                        <li>
                            have poor written English.
                        </li>
                    </ol>
                </div>

                <p class="my-6 font-bold">
                    List of our indexed papers by IEEEXplore
                </p>
                <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/conhome/9607426/proceeding" class="hover:underline" target="_blank">2021 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8843554" class="hover:underline" target="_blank">2019 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8259051" class="hover:underline" target="_blank">2017 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7899014" class="hover:underline" target="_blank">2016 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7368257" class="hover:underline" target="_blank">2015 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=6996713" class="hover:underline" target="_blank">2014 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                </ol>

                <p class="my-6 font-bold">
                    Scopus Indexing
                </p>
                <div class="flex flex-col space-y-2">
                    According to IEEE Publication Policies, IEEE assures wide distribution of conference proceedings by providing abstracting and indexing of all individual conference papers for inclusion in worldwide databases (e.g. Scopus). IEEE makes every reasonable attempt to ensure that abstracts and index entries of content accepted into the program are included in databases provided by independent abstracting and indexing (A&I) services. Each A&I partner makes its own editorial decision on what content it will index. IEEE cannot guarantee entries are included in any particular database.
                </div>
                <br />
                <div class="flex flex-col space-y-2">
                    Scopus has indexed our previous conferences (ICTS 2014, ICTS 2015, ICTS 2016, ICTS 2017, ICTS 2019, and ICTS 2021).
                </div>
            </div>
        </div>

        <img
            class="invisible fixed lg:visible lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Registration FEE --}}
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
                    Registration <span class="text-secondary text-7xl">FEE</span>
                </p>
            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    Authors – Early Bird (before the 1st of September 2023)
                </p>
                <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                    <li>
                    (STUDENT) Indonesian: IDR 1,750,000
                    </li>
                    <li>
                    (STUDENT) International: USD 175
                    </li>
                    <li>
                    (NON-STUDENT) Indonesian: IDR 2,000,000
                    </li>
                    <li>
                    (NON-STUDENT) International: USD 200
                    </li>
                </ol>

            </div>
            <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    Authors – Regular Price
                </p>
                <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                    <li>
                    (STUDENT) Indonesian: IDR 2,000,000
                    </li>
                    <li>
                    (STUDENT) International: USD 190
                    </li>
                    <li>
                    (NON-STUDENT) Indonesian: IDR 2,500,000
                    </li>
                    <li>
                    (NON-STUDENT) International: USD 250
                    </li>
                </ol>
            </div>

            <p class="ml-24 my-6 font-bold text-secondary text-4xl lg:-mx-4 lg:text-2xl hover:scale-110 transition-all duration-300">
                A 10% additional discount is available for IEEE members.
            </p>
        </div>

        {{-- Submission PAGE --}}
        <div class="mt-30 mb-36 lg:mr-96">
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
                Submission <span class="text-secondary text-7xl">PAGE</span>
            </p>
            </div>
            <div class="ml-24 text-4xl lg:text-xl lg:flex lg:flex-row lg:space-x-6 my-6 items-center lg:-mx-4 ">
                <p class="">
                    All papers can be submitted to our page on EDAS.
                </p>
                <br></br>
                <a href="https://icts2023.edas.info/" target="_blank">
                    <button class="bg-secondary py-3 px-9 text-primary rounded-lg font-bold text-4xl sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300">
                        Proceed to EDAS!
                    </button>
                </a>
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