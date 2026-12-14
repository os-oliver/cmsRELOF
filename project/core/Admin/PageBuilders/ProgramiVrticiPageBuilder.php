<?php

namespace App\Admin\PageBuilders;

class ProgramiVrticiPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="min-h-screen bg-background">
    <section class="container mx-auto px-4 py-12 md:py-16">
        <header class="mb-10 w-full">
            <p class="mb-3 text-sm font-bold uppercase tracking-[0.22em] text-primary">Predškolsko obrazovanje</p>
            <h1 class="mb-5 font-heading text-4xl font-bold text-primary_text md:text-5xl">Program i grupe</h1>
            <div class="rounded-3xl border border-primary/10 bg-white p-6 shadow-lg md:p-8">
                <p class="mb-4 text-xl leading-9 text-secondary_text">
                    U „Čuperku” radimo po novim Osnovama programa predškolskog vaspitanja „Godine uzleta”, koje dete stavljaju u centar procesa učenja i razvoja.
                </p>
                <p class="text-lg leading-8 text-secondary_text">
                    Savremeni pristup podstiče radoznalost, kreativnost, samostalnost i istraživački duh, a učenje se odvija kroz igru, praktične aktivnosti i iskustvo. Kroz kreativne radionice, rad sa prirodnim materijalima i istraživačke projekte deca razvijaju znanje, maštu, socijalne veštine i ljubav prema učenju.
                </p>
            </div>
        </header>

        <section class="mb-14">
            <h2 class="mb-5 font-heading text-2xl font-bold text-primary_text">Obeležavamo</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-amber-50 p-5 text-center shadow-sm">
                    <p class="font-bold text-primary_text">Uskrs</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-5 text-center shadow-sm">
                    <p class="font-bold text-primary_text">Božić</p>
                </div>
                <div class="rounded-2xl bg-violet-50 p-5 text-center shadow-sm">
                    <p class="font-bold text-primary_text">Dečija nedelja</p>
                </div>
                <div class="rounded-2xl bg-orange-50 p-5 text-center shadow-sm">
                    <p class="font-bold text-primary_text">Dan planete Zemlje</p>
                </div>
            </div>
            <p class="mt-5 max-w-4xl text-lg leading-8 text-secondary_text">
                Tokom godine obeležavamo i mnoge druge važne datume kroz posebne radionice, igre i priredbe koje neguju tradiciju, kulturu i zajedništvo.
            </p>
        </section>

        <section>
            <h2 class="mb-7 font-heading text-3xl font-bold text-primary_text">Grupe</h2>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                    <div class="bg-emerald-600 px-6 py-8 text-center text-white">
                        <p class="font-heading text-5xl font-bold">1–3</p>
                        <p class="mt-2 text-sm font-bold uppercase tracking-widest">Jaslena grupa</p>
                    </div>
                    <div class="p-6">
                        <p class="mb-4 text-secondary_text">U ovom uzrastu fokus je na ranom razvoju deteta.</p>
                        <ul class="space-y-3 text-secondary_text">
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>Razvijanje osnovnih motoričkih veština kroz igru i pokret.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>Prve korake ka samostalnosti i higijenskim navikama.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>Socijalizacija kroz zajedničke igre, pesme i ritam.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>Upoznavanje boja, oblika, zvukova i senzorne igre.</li>
                        </ul>
                    </div>
                </article>

                <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                    <div class="bg-amber-500 px-6 py-8 text-center text-white">
                        <p class="font-heading text-5xl font-bold">3–5</p>
                        <p class="mt-2 text-sm font-bold uppercase tracking-widest">Vaspitna grupa</p>
                    </div>
                    <div class="p-6">
                        <p class="mb-4 text-secondary_text">Deca razvijenijih motoričkih sposobnosti spremna su za istraživačke i kreativne aktivnosti.</p>
                        <ul class="space-y-3 text-secondary_text">
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>Razvoj govora i komunikacionih veština.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>Kreativnost kroz likovne, muzičke i dramske radionice.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>Osnovni logički pojmovi kroz igru.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>Saradnja i zajedničko rešavanje zadataka.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>Upoznavanje prirode i rad sa prirodnim materijalima.</li>
                        </ul>
                    </div>
                </article>

                <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                    <div class="bg-primary px-6 py-8 text-center text-white">
                        <p class="font-heading text-5xl font-bold">5–7</p>
                        <p class="mt-2 text-sm font-bold uppercase tracking-widest">Predškolci</p>
                    </div>
                    <div class="p-6">
                        <p class="mb-4 text-secondary_text">Ova grupa je posvećena pripremi za polazak u školu.</p>
                        <ul class="space-y-3 text-secondary_text">
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>Radne navike, koncentracija i samostalno učenje.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>Osnovni pojmovi potrebni za školu.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>Fine motoričke veštine kroz pisanje, crtanje i rezanje.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>Logika i rešavanje problema.</li>
                            <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>Samopouzdanje i spremnost za novi period obrazovanja.</li>
                        </ul>
                    </div>
                </article>
            </div>
        </section>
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