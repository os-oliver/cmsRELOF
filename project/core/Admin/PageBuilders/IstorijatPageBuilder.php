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

  <section class="relative min-h-screen flex items-center overflow-hidden pt-16 bg-background">
    <div class="absolute inset-0 z-0"></div>
    <div class="relative z-10 w-full max-w-5xl mx-auto text-center font-body text-secondary_text">
      <h1 class="text-primary_text text-5xl font-heading font-bold mt-10 mb-4">Istorijat naše ustanove</h1>
      <div class="container mx-auto px-6 flex flex-col justify-center items-center gap-10">
					<img src="/uploads/zgrada.jpg" alt="" class="rounded-xl shadow-lg w-full mb-10">
      </div>
      <p class="font-body mb-4 text-left">
        Dom kulture "Vuk Karadžić" je kulturna ustanova koja se bavi organizacijom
        kulturnih događaja. Osnovni ciljevi Doma kulture su afirmacija kulturnih
        vrednosti, negovanje tradicionalne kulture, podrška amaterskom
        stvaralaštvu, promocija savremenih umetnika i uključivanje mladih u
        aktivnosti Doma kulture.
      </p>
      <p class="font-body mb-4 text-left">
        Dom kulture obuhvata biblioteku, bioskopsku salu sa 333 sedišta, letnju
        pozornicu, dve galerije, muzički kabinet, foto-kino klub, tri kancelarije i
        prostorije za sastanke.
      </p>
      <p class="font-body mb-4 text-left">
        Dom kulture je osnovan 10.03.1953. godine.
      </p>
      <p class="font-body mb-4 text-left">
        Rad Doma kulture je, u početku, počivao na entuzijazmu mladih ljudi, tako da
        su prva tri direktora (Radisav Topalović, Šiđa Tašić i Jovan Marković)
        bili volonteri. Njihov rad nastavili su Radivoj Petrović Raja, Lazar
        Ložajić, Nikola Živanović, Đurica Jovanov (1982-2017), Nikola Đukanović
        (2018-2022) i Dušan Lukić (2022-2024).
      </p>
      <p class="font-body mb-4 text-left">
        Na poziciji v.d. direktora trenutno je Valentina Jovanović.
      </p>
      <p class="font-body mb-4 text-left">
        U svojoj bogatoj istoriji organizacije događaja, izdvajaju se manifestacija
        posvećena Vuku Karadžiću - "Dva veka Vuka", koja je održana 1987. godine,
        "Pesničko poselo" u kom je učestvovalo 28 pesnika, 1988. godine, jubilarna
        izložba o kolonizaciji Omoljice "50 godina zajedno", 1996 godine.
      </p>
      <p class="font-body mb-4 text-left">
        Od 1982. do danas, održano je preko 400 likovnih i fotografskih izložbi.
      </p>
      <p class="font-body mb-4 text-left">
        Osamdesete su obeležile bioskopske projekcije. Prikazivana su tri filma
        nedeljno po dve projekcije, svakog dana osim ponedeljka. Bioskop je bio
        najposećeniji 1982. godine, kada je prodato 36660 karata.
      </p>
      <p class="font-body mb-4 text-left">
        Do 90-tih, amatersko stvaralaštvo je činilo okosnicu rada Doma kulture,
        kroz rad veoma aktivnog Foto-kino kluba "Žisel" i udruženja žena i mladih.
      </p>
      <p class="font-body mb-4 text-left">
        U novije vreme, najviše se radi na negovanju publike od najmlađeg doba, kroz
        pojačan rad sa decom u vidu radionica, folklorne sekcije i saradnju sa
        lokalnom osnovnom školom, i manifestacijama kao što su "Dečija nedelja" i
        "Porodični dani".
      </p>
      <p class="font-body mb-4 text-left">
        Dom kulture "Vuk Karadžić" je sufinansirao izdavanje monografije
        "Omoljica", čiji su autori Aleksandar i Jelena Tanasijević.
      </p>
      <p class="font-body mb-24 text-left">
        Najznačajnija manifestacija koju organizuje Dom kulture Omoljica je "ŽISEL"
        – Međunarodni festival amaterskog filma i umetničke fotografije na temu
        život sela, koji se, bez prekida, održava od 1971. godine.
      </p>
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
