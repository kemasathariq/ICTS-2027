<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <title>Paper Regist - ICTS 2023</title>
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
                        REGIST GUIDELINES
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
        
        {{-- Paper Registration --}}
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
                Paper <span class="text-secondary text-7xl">REGISTRATION</span>
            </p>
            </div>
                <div class="text-4xl mx-24 text-left lg:text-left lg:text-xl lg:-mx-4">
                    <p class="my-6 font-bold">
                        Uploading your paper to IEEE PDF Express:
                    </p>
                    <ol class="flex flex-col space-y-2 list-decimal ml-6 mb-20">
                    <li>
                        Create an account on <b class="hover:scale-105 transition-all duration-300"><a href="https://ieee-pdf-express.org/" target="_blank">https://ieee-pdf-express.org</a></b>.
                    </li>
                    <li>
                        Enter ICTS Conference ID: <b>58770X</b>
                    </li>  
                    <li>
                        Upload your paper!
                    </li>  
                    </ol>
                    
                            
                    <p class="my-6 font-bold">
                        The following information is provided to help you with the paper registration process:
                    </p>
                <ol class="flex flex-col space-y-2 list-decimal ml-6">
                    <li>
                        Open your web browser and navigate to <b class="hover:scale-105 transition-all duration-300"><a href="https://www.edas.info/" target="_blank">https://www.edas.info/</a></b>.
                    </li>                    
                    <li>
                    Upon reaching the homepage of EDAS, locate and click on the "Register" menu.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar1.svg"
                        />
                    </div>

                    <li>In the "Register" section, you will find a list of currently active conferences. Search for the "ICTS 2023" conference.</li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar2.svg"
                        />
                    </div>

                    <li>
                    Click on the "Register Self" icon corresponding to the ICTS 2023 conference, which will take you to the registration page.
                    </li>
                    <li>Review the available registration options and select the one that best suits your needs. To proceed, click on the "Cart" icon located on the right side.</li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar3.svg"
                        />
                    </div>

                    <li>
                    After clicking the icon, a new section labeled "Register but not paid" will appear below the main page.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar4.svg"
                        />
                    </div>

                    <li>
                    Before making the payment, you are required to complete a questionnaire. Click on the text that reads "Answer the Registration Questions."
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar5.svg"
                        />
                    </div>

                    <li>
                    The questionnaire will inquire about your attendance preference for ICTS 2023, whether it's online or offline.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar6.svg"
                        />
                    </div>

                    <li>
                    Once you have completed the questionnaire, you will be redirected back to the previous page. However, now you will see various payment options to choose from.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar7.svg"
                        />
                    </div>

                    <li>
                        Select a preferred payment method and follow the provided instructions. For instance, if you opt for Credit Card payment, you will need to fill out the corresponding form.    
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar8.svg"
                        />
                    </div>

                    <li>
                        Ensure that you accurately enter your credentials in the form. After completing the form, click the "Pay Now" button to initiate the payment process, which should be confirmed within minutes.
                    </li>
                    <li>
                        Following the successful payment, you will be directed to the Payment Invoice page, displaying the time of your payment and indicating a "Paid" status.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar9.svg"
                        />
                    </div>

                    <li>
                        If the payment status still indicates unpaid, consider refreshing the page to update the information.
                    </li>
                    <li>
                        To verify your registration, return to the "Register" page. The page should resemble a layout similar to the example.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar10.svg"
                        />
                    </div>

                    <li>
                        Lastly, navigate back to the homepage. Here, you should be able to view the active paper you registered for at the ICTS 2023 conference.
                    </li>
                    <div class="flex flex-row space-x-10 hover:scale-105 transition-all duration-300">
                        <img
                            src="./assets/img/Gambar11.svg"
                        />
                    </div>

                    <li>
                        Congratulations! Your registration process is now complete. Remember to upload your final manuscript for the conference proceedings.
                    </li>
                    <li>
                        If you encounter any difficulties during the registration process, feel free to seek assistance from our committee. You can get in touch with our General Chair by contacting them at <b class="hover:scale-105 transition-all duration-300"><a href="mailto:icts.if@its.ac.id" target="_blank">icts.if@its.ac.id</a></b>.
                    </li>                    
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