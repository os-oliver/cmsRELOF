<?php

namespace App\Admin\PageBuilders;

use App\Models\Gallery;

class IstorijatPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main>
  <div>
    <button id="increaseFontBtn"
            class="fixed bottom-6 z-20 right-6 bg-primary hover:bg-primary_hover text-background font-bold py-3 px-5 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 transition"
            aria-label="Povećaj veličinu fonta">A+
    </button>
  </div>

  <section class="relative min-h-[70vh] overflow-hidden bg-background py-16 md:py-24">
    <div class="absolute right-0 top-0 h-64 w-64 -translate-y-1/3 translate-x-1/3 rounded-full bg-primary/10"></div>
    <div class="absolute bottom-0 left-0 h-52 w-52 -translate-x-1/3 translate-y-1/3 rounded-full bg-primary/5"></div>

    <div class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8">
      <header class="mx-auto mb-10 max-w-3xl text-center md:mb-14">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.24em] text-primary">O našoj ustanovi</p>
        <h1 class="text-4xl font-bold font-heading text-primary_text mb-2 text-center">
          Istorijat
        </h1>
        <div class="mt-5 h-1 w-200 rounded-full bg-primary"></div>
      </header>

      <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white/70 shadow-xl shadow-primary/5 backdrop-blur-sm">
        <div class="grid md:grid-cols-[1fr_280px]">
          <div class="p-7 sm:p-10 md:p-12">
            <h2 class="mb-6 font-heading text-3xl font-bold text-primary_text">
              Predškolska ustanova „Čuperak”
            </h2>

            <div class="space-y-5 text-lg leading-8 text-secondary_text">
              <p>
                Predškolska ustanova „Čuperak” deo je mreže privatnih vrtića i već dve decenije prati najmlađe kroz njihove prve korake ka samostalnosti, prijateljstvu i znanju.
              </p>
              <p>
                Naš prostor je osmišljen da deci pruži bezbedno, prijatno i podsticajno okruženje za igru, učenje i odmor.
              </p>
              <p>
                Radimo po novim Osnovama programa predškolskog vaspitanja „Godine uzleta”, koje dete stavljaju u centar učenja — kroz igru, istraživanje i lično iskustvo.
              </p>
              <p>
                Program dodatno obogaćuju dugogodišnje saradnje sa NTC sistemom učenja dr Ranka Rajovića i Montessori radionicama, koje neguju pažnju, logičko razmišljanje i samostalnost naših mališana.
              </p>
            </div>
          </div>

          <aside class="flex flex-col justify-center gap-4 border-t border-primary/10 bg-primary/5 p-7 md:border-l md:border-t-0 md:p-8">
            <div class="rounded-2xl bg-white p-5 shadow-sm">
              <span class="mb-2 block text-3xl text-primary" aria-hidden="true">✦</span>
              <h3 class="font-heading text-lg font-bold text-primary_text">Godine uzleta</h3>
              <p class="mt-1 text-sm text-secondary_text">Savremeni pristup učenju kroz igru i iskustvo</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm">
              <span class="mb-2 block text-3xl text-primary" aria-hidden="true">⏱</span>
              <h3 class="font-heading text-lg font-bold text-primary_text">NTC saradnja</h3>
              <p class="mt-1 text-sm text-secondary_text">Razvoj pažnje i logičkog razmišljanja</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm">
              <span class="mb-2 block text-3xl text-primary" aria-hidden="true">❋</span>
              <h3 class="font-heading text-lg font-bold text-primary_text">Montessori</h3>
              <p class="mt-1 text-sm text-secondary_text">Samostalnost i odgovorno učenje</p>
            </div>
          </aside>
        </div>
      </article>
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
