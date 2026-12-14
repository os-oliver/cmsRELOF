<?php

namespace App\Admin\PageBuilders;

class IzletiPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="min-h-screen bg-background">
    <section class="container mx-auto w-full px-4 py-12 md:py-16">
        <header class="mb-12 w-full">
            <p class="mb-3 text-sm font-bold uppercase tracking-[0.22em] text-primary">Upoznavanje i druženje</p>
            <h1 class="mb-5 font-heading text-4xl font-bold text-primary_text md:text-5xl">Jednodnevni izleti</h1>
            <div class="w-full rounded-3xl border border-primary/10 bg-white p-6 shadow-lg md:p-8">
                <p class="text-xl leading-9 text-secondary_text">
                    Pored redovnih dodatnih aktivnosti, u „Čuperku” organizujemo i posebne povremene događaje koji obogaćuju iskustvo naših mališana. Jednodnevni izleti kombinuju igru, učenje, druženje i upoznavanje novih prostora uz organizovan prevoz i odgovorno praćenje od strane vaspitača.
                </p>
            </div>
        </header>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Dino park, Kruševac</h2>
                <p class="leading-7 text-secondary_text">Dan ispunjen igrom i istraživanjem u avantura parku, uz organizovan prevoz i obrok.</p>
            </article>

            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Akva park, Jagodina</h2>
                <p class="leading-7 text-secondary_text">Letnja avantura u pratnji trenera iz škole plivanja „Delfin”.</p>
            </article>

            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Zoološki vrt, Čačak</h2>
                <p class="leading-7 text-secondary_text">Edukativno druženje sa životinjama i radionice o prirodi i ekologiji.</p>
            </article>

            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Konjički klub „Griva”, Čačak</h2>
                <p class="leading-7 text-secondary_text">Druženje sa konjima i prve lekcije jahanja u prirodi.</p>
            </article>

            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Šarengrad</h2>
                <p class="leading-7 text-secondary_text">Igra i istraživanje u prirodi, dan pun boja i zabave.</p>
            </article>

            <article class="rounded-3xl border border-primary/10 bg-white p-6 shadow-md md:p-7">
                <h2 class="mb-3 font-heading text-xl font-bold text-primary_text">Planinarenje, Ćava</h2>
                <p class="leading-7 text-secondary_text">Šetnja, igra i istraživanje prirode na svežem planinskom vazduhu.</p>
            </article>
        </div>
    </section>
</main>
HTML;

    public function buildPage(): string
    {
        $content = $this->getHeader();
        $content .= $this->getCommonIncludes();
        $content .= $this->html;
        $content .= $this->getFooter();
        return $content;
    }
}
