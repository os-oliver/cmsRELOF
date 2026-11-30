<?php

namespace App\Admin\PageBuilders;

use App\Models\Gallery;

class IstorijatPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="bg-background font-body text-secondary_text">
  <div>
    <button id="increaseFontBtn"
            class="fixed bottom-6 z-20 right-6 bg-primary hover:bg-primary_hover text-background font-bold py-3 px-5 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 transition"
            aria-label="Povećaj veličinu fonta">A+
    </button>
  </div>

  <!-- NASLOV -->
  <section class="relative flex items-center overflow-hidden pt-28 pb-8 bg-background">
    <div class="relative z-10 w-full max-w-5xl mx-auto px-4 text-center">
      <h1 class="text-primary_text text-4xl md:text-5xl font-heading font-bold mb-4">Istorijat naše ustanove</h1>
      <p class="text-lg text-secondary_text/90 max-w-3xl mx-auto">
        Pola veka Predškolske ustanove „Dečja radost“ Ćuprija
      </p>
    </div>
  </section>

  <div class="max-w-5xl mx-auto px-4 pb-16 space-y-10">

    <!-- KORENI PREDŠKOLSTVA -->
    <section class="bg-surface border border-secondary/20 rounded-2xl p-6 md:p-8">
      <h2 class="font-heading2 text-2xl md:text-3xl text-primary_text mb-4">Koreni predškolstva u Ćupriji</h2>
      <p class="mb-4">
        Začetak predškolstva, u zvaničnoj pedagoškoj istoriografiji, predstavlja „Škola maloletne dece od dve pune do sedam godina“,
        čiji je osnivač bio ćuprijski paroh Milovuk Tatomir.
      </p>
      <p class="mb-4">
        Škola je osnovana 3. aprila 1867. godine u Beogradu. U odnosu na istorijske činjenice, sa sigurnošću možemo reći da je
        Milovuk Tatomir, tokom života i rada u Ćupriji, napisao tekst za svoju propagandnu brošuru o osnivanju „škole maloletne dece“,
        koju je aprila 1867. godine štampao u Beogradu. Primerak ovog programa čuva se u Univerzitetskoj biblioteci
        „Svetozar Marković“ u Beogradu.
      </p>
      <img src="/assets/img/slika1.jpg" class="w-full max-w-2xl mb-10 mx-auto rounded-xl border border-secondary/20" loading="lazy">
      <p class="mb-2">Na osnovu nekih izvoda iz Programa, u radu se težilo:</p>
      <ul class="list-disc pl-6 space-y-2 mb-4">
        <li>nezi i formiranju moralnih i kulturnih navika;</li>
        <li>čitanju i pisanju, i to ne samo na srpskom, već i na francuskom i nemačkom jeziku.</li>
      </ul>
      <p class="mb-4">
        Možemo zaključiti da ideja o predškolskom obrazovanju u Srbiji, kao veoma važnom faktoru za pravilan razvoj dečje ličnosti,
        vuče korene iz našeg grada.
      </p>
      <p>
        Školske 1928/29. godine u Ćupriji je osnovana OŠ „Jan Masarik“ za decu čehoslovačkih radnika Fabrike šećera.
        Škola je imala pet razreda, a polazilo se sa šest godina. U prvoj, pripremnoj godini, deca su se upoznavala sa budućim
        obavezama u vaspitanju i obrazovanju, na principu današnjih predškolskih ustanova.
      </p>
    </section>

    <!-- PRVO OBDANIŠTE -->
    <section class="bg-surface border border-secondary/20 rounded-2xl p-6 md:p-8">
      <h2 class="font-heading2 text-2xl md:text-3xl text-primary_text mb-4">Prvo obdanište u Ćupriji</h2>
      <p class="mb-4">
        Prvo „Dečje obdanište“ u Ćupriji osnovano je 2. decembra 1946. godine i kao takvo je radilo do kraja 1951. godine,
        kada je reorganizovano.
      </p>
      <p class="mb-4">
        Uoči školske 1951/52. godine, rad ustanove je usklađen sa novim zakonskim odredbama. Na zajedničkoj sednici Saveta za
        prosvetu i kulturu i Saveta za narodno zdravlje i socijalnu politiku narodnog odbora Gradske opštine zaključeno je da se iz
        budžeta namiruju plate prosvetnog (vaspitačice) i zdravstvenog (negovateljice) osoblja, a da ostale troškove solidarno
        snose roditelji prema utvrđenoj tarifi.
      </p>
      <p class="mb-4">Sledeći oblik rada bilo je Zabavište (1952–1958. godine).</p>
      <p class="mb-2">Dokazi o ovome nalaze se u Istorijskom arhivu u Jagodini, a čine ih sledeća dokumenta:</p>
      <ul class="list-disc pl-6 space-y-2">
        <li>zapisnici sa sednica 1947–1952. godine (dve knjige);</li>
        <li>delovodni protokoli 1946–1951. godine (6 knjiga);</li>
        <li>inventari stvari 1948. godine (6 knjiga).</li>
      </ul>
    </section>

    <!-- OSNIVANJE DANAŠNJE USTANOVE -->
    <section class="bg-surface border border-secondary/20 rounded-2xl p-6 md:p-8">
      <h2 class="font-heading2 text-2xl md:text-3xl text-primary_text mb-4">Osnivanje današnje ustanove</h2>
      <p class="mb-4">
        Preteča današnjeg organizovanja Ustanove bila je radna jedinica u sastavu Centra za socijalni rad pod nazivom
        „Ustanova za dnevni boravak dece“, koja je počela sa radom 1. februara 1968. Rešenjem SO Ćuprije preneta je Ustanovi zgrada
        sadašnjeg vrtića „Bambi“ na korišćenje i namenski je bila opremljena za rad.
      </p>
      <p class="mb-4">
        Na početku je bilo upisano 19 dece, ali se odmah broj počeo povećavati. Kada je broj dece porastao na 40, formirane su dve
        grupe: grupa uzrasta od 3 do 5 godina i grupa uzrasta od 5 do 7 godina. Formirana je i jedna mešovita grupa učenika
        1–4. razreda osnovne škole koja je radila na produženom boravku. Uskoro je kapacitet vrtića „Bambi“ bio 95 dece,
        zahvaljujući obezbeđivanju dovoljno prostora za smeštaj dece svih zainteresovanih roditelja.
      </p>
           

      <figure class="my-6">
        <img src="/assets/img/slika2.jpg" alt="Početak rada vrtića „Bambi“" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 1. Početak rada vrtića „Bambi“</figcaption>
      </figure>

      <p class="mb-4">
        Od početka priprema do otvaranja vrtića „Bambi“ bilo je raznih objektivnih teškoća, ali i subjektivnih, jer je bilo teško
        zaživljavanje svesti o potrebi zaštite dece, zbrinjavanja, vaspitanja i obrazovanja dece od najranijih dana života.
        Srećom, preovladala je volja i entuzijazam onih koji su gledali u budućnost.
      </p>
      <p class="mb-4">
        Te, 1968. godine, u Ustanovi je radilo 9 radnika. Sa decom su radila dva učitelja, a zatim su počela sa radom i dva
        vaspitača, čime je stručni rad unapređen. Broj dece konstantno raste, tako da ubrzo premašuje postojeći kapacitet objekta.
      </p>

      <figure class="my-6">
        <img src="/assets/img/slika3.jpg" alt="Vrtić „Bambi“" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 2. Vrtić „Bambi“</figcaption>
      </figure>

      <p class="mb-4">
        Godine 1970. vrše se pripreme za izgradnju drugog objekta na Slaviji, sa radom se počinje 2. februara 1976. Prvi i najstariji
        objekat u centru grada dobija naziv „Bambi“, a drugi na Slaviji „Miodrag Milačić – Mija“.
      </p>

      <figure class="my-6">
        <img src="/assets/img/slika4.png" alt="Vrtić „Miodrag Milačić – Mija“" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 3. Vrtić „Miodrag Milačić – Mija“</figcaption>
      </figure>

      <p class="mb-4">
        Ustanova, u isto vreme, organizuje tri oblika rada: celodnevni, poludnevni (priprema za polazak u školu) i produženi boravak
        dece školskog uzrasta.
      </p>
      <p>
        Dana 27. februara 1977. godine, odlukom Zbora radnika Centra za socijalni rad u Ćupriji, osniva se Ustanova za dnevni
        boravak dece „Dečja radost“. Sada je to samostalna radna organizacija, a tada je bila u samom Centru za socijalni rad
        u Ćupriji.
      </p>
    </section>

    <!-- RAZVOJ MREŽE OBJEKATA -->
    <section class="bg-surface border border-secondary/20 rounded-2xl p-6 md:p-8">
      <h2 class="font-heading2 text-2xl md:text-3xl text-primary_text mb-4">Razvoj mreže objekata</h2>
      <p class="mb-4">
        Ustanova vrlo brzo razvija svoju mrežu objekata, prateći potrebe roditelja za zbrinjavanje dece. Otvaraju se novi objekti
        u gradu, ali i u seoskim sredinama.
      </p>
      <p class="mb-4">
        Otvara se „Jožek“, koji je maja 1982. krenuo sa radom. Ubrzo, 1985., ovaj vrtić menja naziv u „Leptirić“.
      </p>

      <figure class="my-6">
        <img src="/assets/img/slika5.jpg" alt="Otvaranje vrtića „Jožek“ (današnji „Leptirić“)" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 4. Otvaranje vrtića „Jožek“ (današnji „Leptirić“)</figcaption>
      </figure>

      <p class="mb-4">
        Na Dan republike, 1984. godine, u rad se pušta i objekat u selu Virine, vrtić „Boško Buha“ (sadašnji vrtić „Zvončica“),
        a 1. marta iste godine sa radom počinje i vrtić „Kurir Jovica“ (sadašnji vrtić „Petar Pan“) u selu Jovac. Tako je pružena
        mogućnost i deci iz seoskih sredina da u svom mestu pohađaju vrtić.
      </p>

      <figure class="my-6">
        <img src="/assets/img/slika5pt2.png" alt="Otvaranje vrtića „Neven“" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Otvaranje vrtića u selu Virine</figcaption>
      </figure>

      <p class="mb-4">
        Otvara se i vrtić „Neven“, zbog potrebe većeg zbrinjavanja dece, i počinje sa radom 1990. godine.
      </p>

      <figure class="my-6">
        <img src="/assets/img/slika6.png" alt="Otvaranje vrtića „Neven“" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 5. Otvaranje vrtića „Neven“</figcaption>
      </figure>

      <p class="mb-4">Vrtić u selu Batinac počinje sa radom 1997. godine.</p>

      <figure class="my-6">
        <img src="/assets/img/slika7.png" alt="Otvaranje vrtića u Batincu" class="w-full max-w-2xl mx-auto rounded-xl border border-secondary/20" loading="lazy">
        <figcaption class="text-center text-sm text-secondary_text/80 mt-2">Slika 7. Otvaranje vrtića u Batincu</figcaption>
      </figure>

      <p class="mb-4">
        Zbog postojanja potrebe zbrinjavanja i pripreme dece za polazak u školu, Ustanova organizuje rad u seoskim sredinama,
        u početku pri školi: vrtić u Isakovu, Bigrenici, Supskoj, Ivankovcu – Paljanu. Ali i u sopstvenim objektima: obdanište
        „Poletarac“ u Mijatovcu, „Kurir Jovica“ u Jovcu, „Pčelica“ u Krušaru, „Boško Buha“ u Virinu, vrtić u Dobričevu i Batincu.
        U međuvremenu, mnogi objekti su promenili naziv: vrtić „Petar Pan“ u Jovcu, „Zvončica“ u selu Virine.
      </p>
      <p class="mb-4">
        Predškolska ustanova „Dečja radost“ trenutno raspolaže sa četiri gradska i 10 seoskih vrtića (vrtić u Mijatovcu, Jovcu,
        Supskoj, Virinu, Senju, Batincu, Isakovu, Ivankovcu – Paljanu, Bigrenici, Krušaru).
      </p>
      <p class="mb-2">Delovi procesa rada u Ustanovi su radne jedinice:</p>
      <ul class="list-disc pl-6 space-y-2">
        <li>„Bambi“</li>
        <li>„Leptirić“</li>
        <li>„Šećerko“</li>
        <li>„Neven“</li>
        <li>„Poletarac“ – Mijatovac</li>
        <li>„Petar Pan“ – Jovac</li>
      </ul>
    </section>

  </div>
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