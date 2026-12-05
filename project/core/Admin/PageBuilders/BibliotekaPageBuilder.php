<?php

namespace App\Admin\PageBuilders;

class BibliotekaPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="bg-surface">
  <div>
    <button id="increaseFontBtn"
            class="fixed bottom-6 z-20 right-6 bg-primary hover:bg-primary_hover text-background font-bold py-3 px-5 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 transition"
            aria-label="Povećaj veličinu fonta">A+
    </button>
  </div>

    <section class="py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-10 md:gap-16 items-center">

                <div>
                    <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                        Dom kulture "Vuk Karadžić"
                    </span>

                    <h1 class="text-primary_text text-5xl md:text-6xl font-heading font-bold mt-4 mb-6">
                        Biblioteka
                    </h1>

                    <p class="text-secondary_text text-lg leading-relaxed">
                        Biblioteka Doma kulture predstavlja mesto susreta
                        sa knjigama, znanjem i književnošću. Sa bogatim
                        knjižnim fondom i brojnim kulturnim aktivnostima,
                        otvorena je za sve ljubitelje čitanja.
                    </p>
                </div>

                <div class="relative mt-20">
                    <img
                        src="/uploads/books.jpg"
                        alt="Enterijer biblioteke"
                        class="w-full h-72 md:h-96 object-cover rounded-2xl shadow-lg"
                    />
                </div>

            </div>

        </div>
    </section>


    <section class="pb-16">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-surface rounded-2xl p-7 shadow-sm border border-primary/10">

                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6 text-primary"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <h2 class="text-xl font-heading font-bold text-primary_text mb-5">
                        Radno vreme
                    </h2>

                    <div class="space-y-4 text-secondary_text">

                        <div>
                            <p class="font-semibold text-primary_text">Ponedeljak</p>
                            <p>10:00 – 18:00</p>
                        </div>

                        <div>
                            <p class="font-semibold text-primary_text">Utorak – petak</p>
                            <p>07:00 – 14:30</p>
                        </div>

                    </div>
                </div>


                <div class="bg-surface rounded-2xl p-7 shadow-sm border border-primary/10">

                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6 text-primary"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                        </svg>
                    </div>

                    <h2 class="text-xl font-heading font-bold text-primary_text mb-5">
                        Pozajmljivanje
                    </h2>

                    <div class="space-y-5 text-secondary_text">

                        <div>
                            <p class="text-2xl font-bold text-primary_text">3 knjige</p>
                            <p class="text-sm mt-1">Maksimalan broj knjiga koje možete pozajmiti odjednom.</p>
                        </div>

                        <div>
                            <p class="text-2xl font-bold text-primary_text">1 mesec</p>
                            <p class="text-sm mt-1">Rok za vraćanje pozajmljenih knjiga.</p>
                        </div>

                    </div>
                </div>


                <div class="bg-surface rounded-2xl p-7 shadow-sm border border-primary/10">

                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6 text-primary"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>

                    <h2 class="text-xl font-heading font-bold text-primary_text mb-5">
                        Kontakt
                    </h2>

                    <p class="text-secondary_text leading-relaxed mb-5">
                        Za dodatne informacije o biblioteci i njenom
                        radu možete nas kontaktirati putem emaila.
                    </p>

                    <a href="mailto:biblioteka.omoljica@gmail.com"
                       class="text-primary font-semibold hover:underline break-all">
                        biblioteka.omoljica@gmail.com
                    </a>

                </div>

            </div>
        </div>
    </section>


    <section class="py-16">
        <div class="max-w-6xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-10 md:gap-16">

                <div>
                    <span class="text-primary font-semibold uppercase tracking-widest text-sm">
                        O biblioteci
                    </span>

                    <h2 class="text-primary_text text-3xl md:text-4xl font-heading font-bold mt-4">
                        Knjige, znanje i kulturni susreti
                    </h2>
                </div>

                <div class="md:col-span-2 space-y-6 text-secondary_text leading-relaxed">

                    <p>
                        Biblioteka Doma kulture "Vuk Karadžić" ima 1030
                        članova i poseduje više od 9000 knjiga.
                    </p>

                    <p>
                        Knjižni fond se svake godine obogaćuje novim
                        naslovima, kupovinom knjiga i poklonom čitalaca.
                    </p>

                    <p>
                        U biblioteci, i u drugim prostorijama Doma
                        kulture, organizuju se književni susreti i radionice.
                    </p>

                    <p>
                        Prva bibliotekarka biblioteke Doma kulture bila je
                        Milka Petrović, a zatim Jožica Vasić. Trenutno, u
                        biblioteci radi knjižničarka Ksenija Jovanov.
                    </p>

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
