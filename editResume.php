<?php
require_once 'core/database.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ran.dzzy</title>
    <link rel="stylesheet" href="styles.css" />
    <link
      href="https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css"
      rel="stylesheet" />
    <link
      href="https://cdn.boxicons.com/3.0.6/fonts/brands/boxicons-brands.min.css"
      rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="scripts/tailwind.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="scripts/resumeSwal.js"></script>
  
    <link rel="icon" type="image/x-icon" href="images/logo.png" />
  </head>
  <body class="bg-white text-textwhite font-roboto scroll-smooth">
    <header
      class="fixed top-0 left-0 h-full w-64 bg-main shadow-lg p-6 flex flex-col items-center">
      <div class="flex flex-col items-center mb-6">
        <img
          src="images/profile.jpg"
          class="w-32 h-32 rounded-full object-cover border-8 border-secondary" />
        <p class="mt-3 text-lg font-poppins font-semibold">Randy Cornita Jr.</p>
      </div>

      <div class="flex gap-4 text-2xl mb-8">
        <a
          href="https://www.facebook.com/randzzcornita/"
          class="hover:text-blue-400"
          ><i class="bxl bx-facebook-circle"></i
        ></a>
        <a
          href="https://www.linkedin.com/in/randy-cornita-jr-30216130b/"
          class="hover:text-blue-500"
          ><i class="bxl bx-linkedin-square"></i
        ></a>
        <a href="https://github.com/Randzzzz" class="hover:text-gray-300"
          ><i class="bxl bx-github"></i
        ></a>
        <a
          href="https://mail.google.com/mail/u/randyjr.cornita.cvt@eac.edu.ph/"
          class="hover:text-red-400"
          ><i class="bxl bx-gmail"></i
        ></a>
      </div>

      <nav class="w-full">
        <ul class="space-y-4 font-poppins">
          <li>
            <a
              href="#home"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-secondary cursor-pointer scroll-smooth"
              ><i class="bx bx-home"></i> Home
            </a>
          </li>
          <li>
            <a
              href="#about"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-secondary cursor-pointer scroll-smooth">
              <i class="bx bx-user"></i> About
            </a>
          </li>
          <li>
            <a
              href="#resume"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-secondary cursor-pointer scroll-smooth"
              ><i class="bx bx-file-detail"></i> Resume
            </a>
          </li>
          <li>
            <a
              href="#skills"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-secondary cursor-pointer scroll-smooth">
              <i class="bx bx-cog"></i> Skills
            </a>
          </li>
          <li>
            <a
              href="#portfolio"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-secondary cursor-pointer scroll-smooth">
              <i class="bx bx-git-repo-forked"></i> Portfolio
            </a>
          </li>
        </ul>
      </nav>
      <div class="mt-auto w-full space-y-2">
        <a href="index.php" class="block w-full text-center bg-secondary text-white px-4 py-2 rounded-lg hover:bg-main transition">Preview</a>
        <a href="login.php" class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">Logout</a>
      </div>
    </header>

    <main class="ml-64">
      <!-- Home -->
      <section
        id="home"
        class="h-screen relative bg-cover bg-center"
        style="background-image: url('images/hero.jpg')">
        <div class="absolute inset-0 bg-black/40"></div>
        <div
          class="relative z-10 flex items-center justify-between h-full px-12 mx-24 text-white">
          <div class="flex flex-col">
            <p class="text-6xl font-bold">Randy Cornita Jr.</p>
            <p class="text-2xl mt-2 typing-animation">
              I'm a Computer Science Student.
            </p>
          </div>

          <div class="h-[70%] rounded-2xl shadow-[0_20px_40px_rgba(0,0,0,0.6)]">
            <img
              src="images/bnw-fullpic.jpg"
              class="h-full object-cover rounded-2xl" />
          </div>
        </div>
      </section>

      <!-- About -->
      <section id="about" class="min-h-screen pt-20 px-32 text-black">
        <div class="pb-12">
          <p class="text-4xl font-poppins font-semibold">About</p>
          <p class="w-20 h-1 bg-secondary mt-4 mb-6"></p>
          <p class="text-l font-roboto">
            A quick introduction to my background, my passion for technology,
            and the journey that shaped me into the developer I am today.
          </p>
        </div>

        <div class="flex flex-col md:flex-row gap-8 items-start">
          <div class="flex justify-center md:justify-start md:flex-none">
            <img
              src="images/profile.jpg"
              alt="Profile"
              class="w-80 h-80 md:w-96 md:h-96 object-cover rounded-lg shadow-lg" />
          </div>

          <div class="font-roboto space-y-5 md:flex-1">
            <div>
              <p class="text-2xl font-poppins font-semibold">Web Developer</p>
              <p class="text-md opacity-80 py-2">
                I am a passionate web developer dedicated to creating clean,
                responsive, and user-friendly websites. I enjoy turning ideas
                into functional digital solutions and continuously improving my
                skills as technology evolves.
              </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4">
              <p>
                <span class="font-semibold">Birthday:</span> December 06, 2004
              </p>
              <p>
                <span class="font-semibold">Address:</span> Salawag, Dasmariñas
                City, Cavite
              </p>
              <p><span class="font-semibold">Phone:</span> +63 921 7000 301</p>
              <p><span class="font-semibold">Nationality:</span> Filipino</p>
              <p><span class="font-semibold">Age:</span> 21</p>
              <p>
                <span class="font-semibold">Degree:</span> Bachelor of Science
                (B.S.) in Computer Science
              </p>
              <p>
                <span class="font-semibold">Professional Email:</span>
                randzcornitajr@gmail.com
              </p>
              <p>
                <span class="font-semibold">Github:</span>
                github.com/Randzzzz
              </p>
            </div>

            <div class="opacity-70 italic">
              I continue to grow as a tech learner exploring full-stack
              development. My goal is to become a well-rounded and capable
              developer.
            </div>

            <blockquote
              class="italic opacity-80 border-l-4 border-secondary pl-4 py-1">
              “One who makes himself a worm cannot complain afterwards if people
              step on him.” ― Immanuel Kant
            </blockquote>
          </div>
        </div>

        <div class="mt-16 space-y-12 font-roboto text-black w-full">
          <div
            class="w-full border-2 border-secondary rounded-lg p-10 space-y-10">
            <div class="grid md:grid-cols-2 gap-10">
              <div>
                <h3
                  class="text-2xl font-poppins font-semibold text-center pb-4 text-secondary drop-shadow-md relative flex items-center justify-center">
                  <span
                    class="border-b-2 border-secondary w-16 mr-3 drop-shadow-md"></span>
                  Interests
                  <span
                    class="border-b-2 border-secondary w-16 ml-3 drop-shadow-md"></span>
                </h3>
                <ul class="list-disc pl-6 space-y-1">
                  <li>Web Development</li>
                  <li>Game Development</li>
                  <li>Programming & Automation</li>
                  <li>Mentorship</li>
                  <li>Music, Games, and Tech Exploration</li>
                  <li>Fitness & Outdoor Adventures</li>
                  <li>Photography & Digital Arts</li>
                </ul>
              </div>
              <div>
                <h3
                  class="text-2xl font-poppins font-semibold text-center pb-4 text-secondary drop-shadow-md relative flex items-center justify-center">
                  <span
                    class="border-b-2 border-secondary w-16 mr-3 drop-shadow-md"></span>
                  Talents
                  <span
                    class="border-b-2 border-secondary w-16 ml-3 drop-shadow-md"></span>
                </h3>
                <ul class="list-disc pl-6 space-y-1">
                  <li>Troubleshooting technical problems</li>
                  <li>Problem-solving & Innovation</li>
                  <li>AI implementation</li>
                  <li>Workflow Management</li>
                </ul>
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-10">
              <div>
                <h3
                  class="text-2xl font-poppins font-semibold text-center pb-4 text-secondary drop-shadow-md relative flex items-center justify-center">
                  <span
                    class="border-b-2 border-secondary w-16 mr-3 drop-shadow-md"></span>
                  Strengths
                  <span
                    class="border-b-2 border-secondary w-16 ml-3 drop-shadow-md"></span>
                </h3>
                <ul class="list-disc pl-6 space-y-1">
                  <li>Communication & teamwork</li>
                  <li>Detail-oriented and organized</li>
                  <li>Strong analytical thinking</li>
                  <li>Curiosity-driven learning</li>
                  <li>Adaptive learning</li>
                </ul>
              </div>
              <div>
                <h3
                  class="text-2xl font-poppins font-semibold text-center pb-4 text-secondary drop-shadow-md relative flex items-center justify-center">
                  <span
                    class="border-b-2 border-secondary w-16 mr-3 drop-shadow-md"></span>
                  Weaknesses
                  <span
                    class="border-b-2 border-secondary w-16 ml-3 drop-shadow-md"></span>
                </h3>
                <ul class="list-disc pl-6 space-y-1">
                  <li>Tends to overthink decisions</li>
                  <li>Sometimes struggles with time pacing</li>
                  <li>Prefers working in a team</li>
                  <li>Public Speaking</li>
                  <li>Struggles to multitask under high pressure</li>
                </ul>
              </div>
            </div>
          </div>

          <div
            class="bg-gray-100 rounded-lg p-8 shadow-md border-l-4 border-secondary text-secondary drop-shadow-md">
            <h3 class="text-3xl font-poppins font-semibold text-secondary">
              My Bucket List
            </h3>
            <p class="w-20 h-1 bg-secondary mt-2 mb-6"></p>

            <ul class="list-disc pl-6 space-y-2 text-black">
              <li>Become a full-stack developer & data analyst</li>
              <li>Travel to different countries</li>
              <li>Explore new activities</li>
              <li>Have a balanced life between family and career</li>
              <li>Become a professional photographer</li>
              <li>Prosperous life</li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Resume -->
      <section id="resume" class="min-h-screen pt-20 px-32 text-black">
        <div class="pb-12">
          <p class="text-4xl font-poppins font-semibold">Resume</p>
          <div class="w-20 h-1 bg-secondary mt-4 mb-6"></div>
          <p class="text-base font-roboto">
            A Computer Science student seeking to apply and further develop
            technical skills in web development or any related fields while
            gaining hands-on experience in a real-world environment. Willing to
            learn new skills and contribute to projects with the guidance of
            professionals.
          </p>
        </div>

        <div class="relative flex">
          <div class="flex-1 pr-16">
            <p class="text-2xl font-semibold font-poppins mb-8">Education</p>
            <div class="flex items-start mb-8 relative">
              <div
                class="absolute left-0 mt-1 w-4 h-4 bg-secondary rounded-full"></div>
              <div class="ml-10 flex justify-between w-full">
                <div>
                  <p class="font-semibold">
                    Bachelor of Science in Computer Science
                  </p>
                  <p class="text-sm text-gray-600">
                    Emilio Aguinaldo College - Cavite
                  </p>
                  <p class="mt-1 font-semibold">Relevant Coursework:</p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>Multimedia Development</li>
                    <li>Computer Networks and Security</li>
                    <li>Software Engineering</li>
                  </ul>
                </div>
                <div class="text-sm font-semibold text-gray-600">
                  2022 - Present
                </div>
              </div>
            </div>

            <div class="flex items-start mb-8 relative">
              <div
                class="absolute left-0 mt-1 w-4 h-4 bg-secondary rounded-full"></div>
              <div class="ml-10 flex justify-between w-full">
                <div>
                  <p class="font-semibold">Senior High School - TVL ICT</p>
                  <p class="text-sm text-gray-600">
                    Emilio Aguinaldo College - Cavite
                  </p>
                  <p class="mt-1 font-semibold">Relevant Coursework:</p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>Computer System Servicing (NC II)</li>
                  </ul>
                  <p class="mt-2 font-semibold">Awards:</p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>
                      Graduated With High Honors - General Average (94.73)
                    </li>
                  </ul>
                </div>
                <div class="text-sm font-semibold text-gray-600">
                  2020 - 2022
                </div>
              </div>
            </div>
          </div>

          <div class="flex-1 pl-16">
            <p class="text-2xl font-semibold font-poppins mb-8">
              Extracurricular Activities
            </p>

            <div class="flex items-start mb-8 relative">
              <div
                class="absolute left-0 mt-1 w-4 h-4 bg-secondary rounded-full"></div>
              <div class="ml-10 flex justify-between w-full">
                <div>
                  <p class="font-semibold">Treasurer</p>
                  <p class="text-sm text-gray-600">
                    Emilio Aguinaldo College - Cavite
                  </p>
                  <p class="mt-1 font-semibold">
                    Junior Philippine Computer Society - EACC Chapter
                  </p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>
                      Managed student council funds for school events and
                      activities.
                    </li>
                    <li>
                      Assisted in planning events and coordinating budget
                      planning with council officers.
                    </li>
                    <li>
                      Maintained all funds with accurate records and securely
                      handled them.
                    </li>
                  </ul>
                </div>
                <div
                  class="text-sm font-semibold text-gray-600 whitespace-nowrap">
                  2024 - Present
                </div>
              </div>
            </div>

            <div class="flex items-start mb-8 relative">
              <div
                class="absolute left-0 mt-1 w-4 h-4 bg-secondary rounded-full"></div>
              <div class="ml-10 flex justify-between w-full">
                <div>
                  <p class="font-semibold">
                    E-Sports Tournament Head Committee
                  </p>
                  <p class="text-sm text-gray-600">
                    Emilio Aguinaldo College - Cavite
                  </p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>
                      Organized game mechanics, tournament bracketing system,
                      and match schedules.
                    </li>
                    <li>
                      Coordinated with players, addressing inquiries, and
                      relaying decisions from higher authorities.
                    </li>
                    <li>
                      Enforced tournament rules and regulations to maintain
                      integrity and fair play.
                    </li>
                  </ul>
                </div>
                <div
                  class="text-sm font-semibold text-gray-600 whitespace-nowrap">
                  2024 - 2025
                </div>
              </div>
            </div>
            <div class="flex items-start mb-8 relative">
              <div
                class="absolute left-0 mt-1 w-4 h-4 bg-secondary rounded-full"></div>
              <div class="ml-10 flex justify-between w-full">
                <div>
                  <p class="font-semibold">Livestream and E-Sports Committee</p>
                  <p class="text-sm text-gray-600">
                    Emilio Aguinaldo College - Cavite
                  </p>
                  <ul class="list-disc pl-5 space-y-1 text-md pl-8">
                    <li>
                      Managed technical setup for livestreams, including
                      broadcasting software and stream transitions.
                    </li>
                    <li>
                      Assisted in organizing players and coordinating with
                      higher authorities the livestream status.
                    </li>
                  </ul>
                </div>
                <div
                  class="text-sm font-semibold text-gray-600 whitespace-nowrap">
                  2023 - 2024
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Skills -->
      <section
        id="skills"
        class="pt-20 px-32 pb-24 bg-gray-100 text-black rounded-lg shadow-md drop-shadow-md mt-16">
        <div class="pb-12">
          <p class="text-4xl font-poppins font-semibold">Tech Stack</p>
          <p class="w-20 h-1 bg-secondary mt-4 mb-6"></p>
          <p class="text-l font-roboto opacity-80">
            A snapshot of the technologies, tools, and skills I use in building
            and developing digital projects.
          </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10 font-roboto">
          <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-secondary">
            <div class="flex items-center justify-between">
              <h3 class="font-poppins text-xl font-semibold text-secondary">Technical Skills</h3>
              <button id="addTechnical" class="bg-secondary text-white px-3 py-1 rounded-md hover:bg-main">+ Add</button>
            </div>
            <p class="w-16 h-1 bg-secondary mt-2 mb-4"></p>
            <ul id="technicalSkills" class="list-disc pl-6 space-y-1">
              <!-- dynamic technical skills -->
            </ul>
          </div>

          <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-secondary">
            <div class="flex items-center justify-between">
              <h3 class="font-poppins text-xl font-semibold text-secondary">Soft Skills</h3>
              <button id="addSoft" class="bg-secondary text-white px-3 py-1 rounded-md hover:bg-main">+ Add</button>
            </div>
            <p class="w-16 h-1 bg-secondary mt-2 mb-4"></p>
            <ul id="softSkills" class="list-disc pl-6 space-y-1">
              <!-- dynamic soft skills -->
            </ul>
          </div>

          <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-secondary">
            <div class="flex items-center justify-between">
              <h3 class="font-poppins text-xl font-semibold text-secondary">Languages</h3>
              <button id="addLanguage" class="bg-secondary text-white px-3 py-1 rounded-md hover:bg-main">+ Add</button>
            </div>
            <p class="w-16 h-1 bg-secondary mt-2 mb-4"></p>
            <ul id="languagesList" class="list-disc pl-6 space-y-1">
              <!-- dynamic languages -->
            </ul>
          </div>

          <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-secondary lg:col-span-3">
            <div class="flex items-center justify-between">
              <h3 class="font-poppins text-xl font-semibold text-secondary">Certifications</h3>
              <button id="addCertification" class="bg-secondary text-white px-3 py-1 rounded-md hover:bg-main">+ Add</button>
            </div>
            <p class="w-16 h-1 bg-secondary mt-2 mb-4"></p>
            <ul id="certificationsList" class="list-disc pl-6 space-y-1">
              <!-- dynamic certifications -->
            </ul>
          </div>
        </div>
      </section>

      <section id="portfolio" class="pt-20 px-32 pb-24 text-black">
        <div class="pb-12 flex items-center justify-between">
          <div>
            <p class="text-4xl font-poppins font-semibold">Portfolio</p>
            <p class="w-20 h-1 bg-secondary mt-4 mb-6"></p>
            <p class="text-l font-roboto opacity-80">
              List of projects that I've built, showcasing my skills in frontend
              and backend development.
            </p>
          </div>
          
        </div>
        <div id="projectsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 font-roboto">
          <!-- Projects will be rendered here-->
        </div>
      </section>
    </main>

    <footer>
      <div
        class="bg-white border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] text-center p-4 mt-12 font-roboto text-sm text-gray-600">
        &copy; 2025 Ran.dzzy. All rights reserved.
      </div>
    </footer>
    <script>window.SKILLS_EDITABLE = true;</script>
    <script src="scripts/projects.js"></script>
    <script src="scripts/skills.js"></script>
  </body>
</html>

