<?php

namespace App\Admin\PageBuilders;

class ZiselPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="bg-surface">
  <div>
    <button id="increaseFontBtn"
            class="fixed bottom-6 z-20 right-6 bg-primary hover:bg-primary_hover text-background font-bold py-3 px-5 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 transition"
            aria-label="Povećaj veličinu fonta">A+
    </button>
  </div>

    <!-- Hero -->
    <section class="relative py-16 md:py-24 overflow-hidden">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-12 items-center">

                <div>
                    <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                        Festival filma i umetničke fotografije
                    </span>

                    <h1 class="text-primary_text text-5xl md:text-6xl font-heading font-bold my-6">
                        ŽISEL
                    </h1>

                    <p class="text-secondary_text text-lg leading-relaxed">
                        Festival koji kroz film i fotografiju čuva,
                        istražuje i predstavlja život sela.
                        Tradicija koja traje od 1971. godine.
                    </p>

                    <a href="https://www.facebook.com/zisel.ifpf.omoljica/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-3 mt-8 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:opacity-90 transition">
                       <i class="fa-brands fa-facebook"></i>
                        Pratite ŽISEL
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 17L17 7M7 7h10v10"/>
                        </svg>
                    </a>
                </div>

                <div class="relative mt-20">
                    <img
                        src="/uploads/zisel_logo.jpg"
                        alt="Život sela kroz fotografiju"
                        class="w-full h-80 md:h-96 object-cover rounded-2xl shadow-lg"
                    />
                </div>

            </div>
        </div>
    </section>


    <!-- Festival timeline / facts -->
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid sm:grid-cols-3 gap-8">

                <div class="border-l-4 border-primary pl-5">
                    <p class="text-4xl font-bold text-primary_text">1968.</p>
                    <p class="text-secondary_text mt-2">
                        Osnivanje Foto kino kluba ŽISEL
                    </p>
                </div>

                <div class="border-l-4 border-primary pl-5">
                    <p class="text-4xl font-bold text-primary_text">1971.</p>
                    <p class="text-secondary_text mt-2">
                        Prvi festival amaterskog filma
                    </p>
                </div>

                <div class="border-l-4 border-primary pl-5">
                    <p class="text-4xl font-bold text-primary_text">1973.</p>
                    <p class="text-secondary_text mt-2">
                        Prvi Salon umetničke fotografije
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- History -->
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-10 md:gap-16">

                <div>
                    <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                        O festivalu
                    </span>

                    <h2 class="text-primary_text text-3xl md:text-4xl font-heading font-bold mt-4">
                        Život sela kroz objektiv
                    </h2>
                </div>

                <div class="md:col-span-2 space-y-6 text-secondary_text leading-relaxed">

                    <p>
                        Foto kino klub "Žisel" pokrenut je 1968. godine.
                        Ime predstavlja akronim od "život sela".
                        Nastao je na inicijativu kreativnih i mahom mladih ljudi.
                    </p>

                    <p>
                        Uspešan rad kluba podstakao je osnivanje festivala
                        filma koji su pokrenuli Panta Marjanović, fotograf
                        iz Omoljice, Georgije Đukić i Aleksandar Tanasijević,
                        učitelj.
                    </p>

                    <p>
                        Festival amaterskog filma na temu život sela je prvi
                        put održan 03.08.1971. godine, a dve godine
                        kasnije pridodat mu je Salon umetničke fotografije
                        na temu život sela.
                    </p>

                    <p>
                        Festival "Žisel" se tradicionalno održava početkom
                        avgusta i traje tri dana.
                    </p>

                    <p>
                        U organizaciji festivala, Dom kulture ima podršku
                        Foto saveza Srbije, Centra za amaterski film Srbije,
                        Etnografskog muzeja, brojnih foto i kino klubova,
                        kao i ljudi iz sveta filma i fotografije.
                    </p>

                </div>

            </div>
        </div>
    </section>


    <!-- Sunflower symbol -->
    <section class="py-16">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-12 items-center">

                <div class="relative">
                    <img
                        src="/uploads/sunflower.jpg"
                        alt="Suncokret – simbol festivala Žisel"
                        class="w-full h-72 md:h-96 object-cover rounded-2xl"
                    />
                </div>

                <div>
                    <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                        Simbol festivala
                    </span>

                    <h2 class="text-primary_text text-3xl md:text-4xl font-heading font-bold mt-4 mb-6">
                        Suncokret – simbol ŽISEL-a
                    </h2>

                    <p class="text-secondary_text leading-relaxed mb-5">
                        Simbol festivala je suncokret. Dobitnici nagrada
                        za film i fotografiju dobijaju plakete "Zlatni",
                        "Srebrni" i "Bronzani" suncokret.
                    </p>

                    <p class="text-secondary_text leading-relaxed">
                        U znak sećanja i zahvalnosti za doprinos razvoju
                        festivala, danas se dodeljuje nagrada za fotografiju
                        "Memorijal Pantelija Panta Marjanović".
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- Competition -->
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6">

            <div class="max-w-2xl mb-12">
                <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                    Učešće na festivalu
                </span>

                <h2 class="text-primary_text text-3xl md:text-4xl font-heading font-bold mt-4 mb-5">
                    Konkurs i uslovi učešća
                </h2>

                <p class="text-secondary_text leading-relaxed">
                    Festival okuplja autore iz zemlje i inostranstva
                    koji kroz film i fotografiju istražuju različite
                    aspekte života na selu.
                </p>
            </div>


            <div class="grid md:grid-cols-2 gap-8">

                <!-- Film competition -->
                <div class="rounded-2xl overflow-hidden border border-primary/10">

                    <div class="h-2 bg-primary"></div>

                    <div class="p-7 md:p-9">

                        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                            <i class="fa-solid fa-film"></i>
                        </div>

                        <h3 class="text-2xl font-heading font-bold text-primary_text mb-3">
                            Konkurs za najbolji film
                        </h3>

                        <p class="text-secondary_text leading-relaxed mb-7">
                            Namenjen neprofesionalnim autorima iz zemlje
                            i inostranstva.
                        </p>

                        <div class="space-y-4">

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">05</span>
                                <p class="text-secondary_text">
                                    Maksimalno pet filmova po autoru.
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">15'</span>
                                <p class="text-secondary_text">
                                    Maksimalno trajanje pojedinačnog filma.
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">01</span>
                                <p class="text-secondary_text">
                                    Tema: "Život sela".
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">!</span>
                                <p class="text-secondary_text">
                                    Radovi ne smeju biti prethodno prikazani
                                    na dosadašnjim festivalima.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- Photography competition -->
                <div class="rounded-2xl overflow-hidden border border-primary/10">

                    <div class="h-2 bg-primary"></div>

                    <div class="p-7 md:p-9">

                        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                            <i class="fa-solid fa-camera"></i>
                        </div>

                        <h3 class="text-2xl font-heading font-bold text-primary_text mb-3">
                            Konkurs za najbolju fotografiju
                        </h3>

                        <p class="text-secondary_text leading-relaxed mb-7">
                            Namenjen profesionalnim i amaterskim
                            autorima iz zemlje i inostranstva.
                        </p>

                        <div class="space-y-4">

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">04</span>
                                <p class="text-secondary_text">
                                    Maksimalno četiri fotografije po autoru.
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">JPG</span>
                                <p class="text-secondary_text">
                                    Fotografije je potrebno dostaviti u
                                    JPG formatu.
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">01</span>
                                <p class="text-secondary_text">
                                    Tema: "Život sela".
                                </p>
                            </div>

                            <div class="flex gap-4 items-start">
                                <span class="text-primary font-bold text-xl">02</span>
                                <p class="text-secondary_text">
                                    Nagrade se dodeljuju za pojedinačnu
                                    fotografiju i kolekciju fotografija.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- Photography themes -->
            <div class="mt-10 rounded-2xl p-7 md:p-9">

                <h3 class="text-xl font-heading font-bold text-primary_text mb-3">
                    Teme za kolekciju fotografija
                </h3>

                <p class="text-secondary_text leading-relaxed mb-6">
                    Za nagradu za kolekciju fotografija potrebno je
                    obraditi najmanje tri različite teme:
                </p>

                <div class="flex flex-wrap gap-3">

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Mladi na selu
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Staro i novo
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Narodni običaji
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Portret
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Seoska arhitektura
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Pejzaž
                    </span>

                    <span class="px-4 py-2 bg-background rounded-full text-primary_text text-sm">
                        Žene na selu
                    </span>

                </div>
            </div>

        </div>
    </section>


    <!-- Application deadline -->
    <section class="pb-20">
        <div class="max-w-6xl mx-auto px-6">

            <div class="bg-primary rounded-2xl p-8 md:p-12 text-white">

                <div class="grid md:grid-cols-2 gap-10 items-center">

                    <div>
                        <span class="text-white/70 font-semibold uppercase tracking-widest text-sm">
                            Prijava za učešće
                        </span>

                        <h2 class="text-3xl md:text-4xl font-heading font-bold mt-4 mb-5">
                            Pokažite svoj pogled na život sela.
                        </h2>

                        <p class="text-white/80 leading-relaxed">
                            Propozicije i uslovi učešća objavljuju se
                            na sajtu i društvenim mrežama Doma kulture.
                            Pratite obaveštenja o narednom izdanju festivala.
                        </p>
                    </div>

                    <div class="md:border-l border-white/20 md:pl-10">

                        <p class="text-white/70 font-semibold mb-3">
                            Period trajanja konkursa
                        </p>

                        <p class="text-3xl md:text-4xl font-bold mb-6">
                            15. maj – 15. jul
                        </p>

                        <div class="flex flex-col gap-4 mt-6">

                            <a href="https://www.facebook.com/zisel.ifpf.omoljica/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-3 bg-white text-primary font-semibold px-6 py-3 w-fit rounded-lg hover:bg-gray-100 transition">
                            <i class="fa-brands fa-facebook"></i>
                                Pratite objave festivala
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 17L17 7M7 7h10v10"/>
                                </svg>
                            </a>
                            <a href="mailto:zisel.festival@gmail.com"
                                class="inline-flex items-center gap-2 text-white font-semibold hover:underline break-all">
                                    <i class="fa-regular fa-envelope"></i>
                                    zisel.festival@gmail.com
                                </a>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
</main>
HTML;

    public function buildPage(): string
    {
        $additionalPHP = <<<'PHP'
    $dataAboutUS = new AboutUs();
PHP;

        $content = $this->getHeader(additionalPhp: $additionalPHP);
        $content .= $this->getCommonIncludes();
        $content .= $this->html;
        $content .= $this->getFooter();
        return $content;
    }
}
