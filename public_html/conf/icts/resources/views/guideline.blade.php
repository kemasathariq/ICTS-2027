<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
  <title>Submission Guidelines - ICTS 2027</title>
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
    @include('partials.nav')

    <div class="bg-primary text-white relative -mt-12 px-5 lg:px-36 lg:py-4 z-0">
        <div class="flex items-center h-screen">
            <img
                class="hidden absolute left-0 sm:top-32 lg:block lg:top-16 lg:absolute"
                src="./assets/img/Asset 5 2.png"
                alt="ast1"
            />

            <img
                class="hidden fixed lg:block lg:absolute lg:right-0 lg:top-0"
                src="./assets/img/Asset 5 1.png"
                alt="ast2"
            />
            <div class="absolute inset-x-0 px-5 lg:inset-x-auto lg:mt-0 lg:px-0">
                <div class="flex flex-col space-y-8 mb-12 sm:w-2.5/3 lg:mb-8 lg:w-2/3">
                    <p class="font-space text-5xl lg:text-9xl font-bold">
                        SUBMISSION GUIDELINES
                    </p>
                    <p class="text-secondary font-medium text-3xl sm:text-4xl lg:text-3xl">
                        International Conference on Information and Communication Technology
                        and Systems (ICTS) 2027
                    </p>
                </div>
                <a href="#the-paper">
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- Paper Submission --}}
        <div id="the-paper" class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
            <svg
                class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                width="96"
                height="60"
                viewBox="0 0 96 60"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <rect width="95.3547" height="60" fill="#E2FF56" />
            </svg>
            <p class="font-space text-4xl font-extrabold lg:text-6xl">
                Paper <span class="text-secondary text-4xl lg:text-7xl">SUBMISSION</span>
            </p>
            </div>
                <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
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
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                            Download
                        </button>
                    </a>
                </div>
            
            </div>
        </div>

        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Paper Indexes --}}
        <div class="mb-16 lg:mr-48 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Paper <span class="text-secondary text-4xl lg:text-7xl">INDEXES</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    IEEEXplore Indexing
                </p>
                <div class="flex flex-col space-y-2">
                    Previous editions of ICTS were technically co-sponsored by IEEE, which gave accepted papers the opportunity to be indexed by IEEE Xplore. The publication and indexing arrangement for ICTS 2027 will be announced. To ensure the quality of the proceedings, the committee selects papers that are suitable for indexing. We define papers that are not suitable for indexing are papers that:
                    <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                        <li>
                            not presented or presented by someone who is not on the paper’s author list,
                        </li>
                        <li>
                            have poor written English.
                        </li>
                    </ol>
                </div>

                @php
                    $previousConferences = [
                        [
                            'year' => 2025,
                            'dates' => '12–13 November 2025',
                            'location' => 'Prama Sanur Beach Bali, Indonesia',
                            'format' => 'Hybrid',
                            'details' => 'https://elib.its.ac.id/conf/icts/public/program-schedule',
                            'ieee' => 'https://ieeexplore.ieee.org/document/11369509',
                        ],
                        [
                            'year' => 2023,
                            'dates' => '4–5 October 2023',
                            'location' => 'Institut Teknologi Sepuluh Nopember, Surabaya, Indonesia',
                            'format' => 'Hybrid',
                            'details' => 'https://www.its.ac.id/informatika/icts-2023-angkat-isu-keamanan-siber/',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/conhome/10330802/proceeding',
                        ],
                        [
                            'year' => 2021,
                            'dates' => '20–21 October 2021',
                            'location' => 'Surabaya, Indonesia',
                            'format' => 'Online conference',
                            'details' => 'https://www.its.ac.id/informatika/icts-2021-the-13th-international-conference-on-information-comunication-technology-and-system-2/',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/conhome/9607426/proceeding',
                        ],
                        [
                            'year' => 2019,
                            'dates' => '18 July 2019',
                            'location' => 'Surabaya, Indonesia',
                            'details' => 'https://www.its.ac.id/agenda/icts-2019-the-12th-international-conference-on-information-communication-technology-and-system-2/',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8843554',
                        ],
                        [
                            'year' => 2017,
                            'dates' => '31 October 2017',
                            'location' => 'Surabaya, Indonesia',
                            'details' => 'https://www.proceedings.com/content/038/038029webtoc.pdf#page=1',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8259051',
                        ],
                        [
                            'year' => 2016,
                            'dates' => '12 October 2016',
                            'location' => 'Surabaya, Indonesia',
                            'details' => 'https://repository.dinamika.ac.id/id/eprint/5605/1/1.%20Dokumen%20ICTS2016.pdf#page=2',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7899014',
                        ],
                        [
                            'year' => 2015,
                            'dates' => '16 September 2015',
                            'location' => 'Surabaya, Indonesia',
                            'details' => 'https://www.proceedings.com/29116.html',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7368257',
                        ],
                        [
                            'year' => 2014,
                            'dates' => '24 September 2014',
                            'location' => 'Surabaya, Indonesia',
                            'details' => 'https://www.proceedings.com/content/024/024930webtoc.pdf#page=1',
                            'ieee' => 'https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=6996713',
                        ],
                    ];
                @endphp

                <section class="relative my-10 overflow-hidden rounded-2xl border-t-4 border-secondary bg-violet-50 text-primary" aria-labelledby="previous-conferences">
                    <div class="flex items-center gap-4 bg-gradient-to-b from-secondary/20 to-transparent px-5 py-6 sm:px-8 lg:gap-6 lg:py-8">
                        <span class="h-px flex-1 bg-primary/20" aria-hidden="true"></span>
                        <h2 id="previous-conferences" class="text-center font-space text-2xl font-bold tracking-tight sm:text-3xl">
                            Previous <span class="rounded bg-secondary px-1.5">Conferences</span>
                        </h2>
                        <span class="h-px flex-1 bg-primary/20" aria-hidden="true"></span>
                    </div>
                    <div class="hidden gap-5 border-y border-primary/20 bg-white/60 px-8 py-3 text-xs font-semibold uppercase tracking-wider lg:grid lg:grid-cols-[1fr_1.2fr_1.8fr_9rem]" aria-hidden="true">
                        <span>Conference</span>
                        <span>Date</span>
                        <span>Location</span>
                        <span>Publication</span>
                    </div>
                    <ul class="divide-y divide-primary/20 px-5 text-sm sm:px-8 sm:text-base" role="list">
                        @foreach ($previousConferences as $conference)
                            <li class="grid items-start gap-3 py-5 sm:py-6 lg:grid-cols-[1fr_1.2fr_1.8fr_9rem] lg:gap-5">
                                <a href="{{ $conference['details'] }}" class="w-fit font-space text-lg font-bold underline decoration-primary/40 underline-offset-4 hover:decoration-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4" target="_blank" rel="noopener noreferrer">
                                    ICTS {{ $conference['year'] }} <span aria-hidden="true">↗</span>
                                </a>
                                <p class="text-slate-700"><span class="sr-only">Date: </span>{{ $conference['dates'] }}</p>
                                <p class="text-slate-700">
                                    <span class="sr-only">Location: </span>{{ $conference['location'] }}
                                    @isset($conference['format'])
                                        <span class="mt-2 block w-fit rounded-full bg-secondary/40 px-2.5 py-0.5 text-xs font-semibold text-primary">{{ $conference['format'] }}</span>
                                    @endisset
                                </p>
                                <a href="{{ $conference['ieee'] }}" class="group inline-flex w-fit items-center gap-2 whitespace-nowrap rounded font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4" target="_blank" rel="noopener noreferrer">
                                    <span class="underline decoration-primary/40 underline-offset-4 group-hover:decoration-primary">IEEE Xplore</span>
                                    <span class="sr-only"> for ICTS {{ $conference['year'] }}</span>
                                    <span class="grid h-6 w-6 place-items-center rounded-md bg-secondary/60 leading-none group-hover:bg-secondary" aria-hidden="true">↗</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>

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
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Registration FEE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Registration <span class="text-secondary text-4xl lg:text-7xl">FEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6">
                    Registration fees for ICTS 2027 will be announced soon.
                </p>
            </div>
        </div>

        {{-- Submission PAGE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-36">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
            <svg
                class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                width="96"
                height="60"
                viewBox="0 0 96 60"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <rect width="95.3547" height="60" fill="#E2FF56" />
            </svg>
            <p class="font-space text-4xl font-extrabold lg:text-6xl">
                Submission <span class="text-secondary text-4xl lg:text-7xl">PAGE</span>
            </p>
            </div>
            <div class="ml-0 text-base lg:text-xl my-6 lg:-mx-4">
                <p>
                    All papers will be submitted through EDAS. The ICTS 2027 submission link will be announced soon.
                </p>
            </div>
        </div>
    </div>

    <footer class="-mt-10 bg-primary py-4 px-5 pt-24 pb-24 lg:pb-2 lg:pt-9 lg:px-28 mx-auto items-center drop-shadow-2xl shadow-2xl z-50 rounded-t-3xl">
        <div class="lg:flex lg:flex-row font-space text-base lg:text-base font-normal text-white space-x-1.5 lg:block justify-between">
            <div>
                <p class="visible font-bold lg:block lg:text-left text-center">
                    International Conference on <br>
                    Information and Communication <br>
                    Technology and Systems (ICTS) 2027 <br>
                    29&ndash;30 September 2027, Lombok, Indonesia
                </p>
                    
            </div>
            <br></br>
            <div>
                <p class="visible item-center lg:block lg:text-left text-center">
                    <span class="font-bold">Dr. Kelly Rossa Sungkono (General Chair)</span><br>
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
                    “Empowering the Future through Intelligent and Connected Technologies”
                </p>
                <div class="flex flex-wrap items-center justify-center gap-6 lg:gap-8">
                    <img class="h-10 w-auto" src="./assets/img/footer/its-advancing-humanity.png" alt="Institut Teknologi Sepuluh Nopember" width="133" height="40" loading="lazy" />
                    <img class="h-10 w-auto" src="./assets/img/footer/informatics-its.png" alt="Department of Informatics, ITS" width="57" height="40" loading="lazy" />
                    <img class="h-10 w-auto" src="./assets/img/footer/ieee-indonesia-section.png" alt="IEEE Indonesia Section" width="104" height="40" loading="lazy" />
                </div>
            </div>
        </div>

        <div class="flex items-center sm:justify-between my-4 mt-8">
        </div>
    </footer>
</body>
</html>