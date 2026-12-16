<?php

namespace App\Admin\PageBuilders;

class KampoviPageBuilder extends BasePageBuilder
{
    protected string $css = <<<'CSS'
#kampovi {
    --ink-soft: #667085;
    background: #f8fafc;
    color: #1f2937;
    padding: 3rem 1rem;
}

#kampovi .container {
    margin: 0 auto;
    max-width: 72rem;
}

#kampovi .section-head {
    margin-bottom: 2.5rem;
}

#kampovi .eyebrow {
    color: #27866e;
    display: inline-block;
    font-size: .8rem;
    font-weight: 700;
    letter-spacing: .16em;
    margin-bottom: .75rem;
    text-transform: uppercase;
}

#kampovi .intro-copy,
#kampovi .kamp-card p {
    color: #475569;
    line-height: 1.75;
    margin: 0;
}

#kampovi .card-grid {
    display: grid;
    gap: 1.25rem;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

#kampovi .kamp-card {
    align-items: start;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-left: 5px solid #27866e;
    border-radius: 1rem;
    box-shadow: 0 8px 24px rgb(15 23 42 / 6%);
    display: grid;
    gap: 1.25rem;
    grid-template-columns: 7rem minmax(0, 1fr);
    padding: 1.5rem;
}

#kampovi .kamp-card.c-green {
    border-left-color: #65a30d;
}

#kampovi .kamp-card.c-coral {
    border-left-color: #f07867;
}

#kampovi .kamp-card.c-purple {
    border-left-color: #8b5cf6;
}

#kampovi .kamp-logo {
    align-items: center;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: .75rem;
    display: flex;
    justify-content: center;
    min-height: 6rem;
    padding: .5rem;
}

#kampovi .kamp-logo img {
    height: auto;
    max-height: 5rem;
    max-width: 100%;
    object-fit: contain;
    width: auto;
}

#kampovi .kamp-card h4 {
    color: #183b35;
    font-size: 1.15rem;
    font-weight: 700;
    line-height: 1.4;
    margin: 0 0 .65rem;
}

@media (max-width: 700px) {
    #kampovi .card-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    #kampovi .kamp-card {
        grid-template-columns: 1fr;
        padding: 1.25rem;
    }

    #kampovi .kamp-logo {
        justify-self: start;
        width: 7rem;
    }
}
CSS;

    protected string $html = <<<'HTML'
<main class="min-h-screen bg-background">
    <section id="kampovi">
        <div class="container">
            <header class="mb-10 w-full">
                <h1 class="text-4xl font-bold font-heading text-primary_text mb-2 mt-16 text-center">Kampovi</h1>
            </header>
            <div class="card-grid">
                <div class="kamp-card">
                    <div class="kamp-logo"><img src="/assets/img/kamp-ntc-logo.png" alt="NTC kamp logo"></div>
                    <div>
                        <h4>NTC kamp · Kopaonik–Gučevo</h4>
                        <p>Više puta smo učestvovali na NTC kampu dr Ranka Rajovića, koji kombinuje planinski boravak sa razvojem pažnje, memorije, logičkog razmišljanja i kreativnosti. Deca učestvuju u mozgalicama, logičkim igrama, timskim izazovima i sportskim aktivnostima na svežem vazduhu. Posebna draž ovog kampa je što se znanje stiče spontano, kroz igru i druženje.</p>
                    </div>
                </div>
                <div class="kamp-card c-green">
                    <div class="kamp-logo"><img src="/assets/img/kamp-super-raspust-logo.png" alt="Super raspust kamp logo"></div>
                    <div>
                        <h4>Super raspust kamp</h4>
                        <p>Ovaj dinamičan letnji kamp pruža deci nezaboravno iskustvo raspusta. Kroz sportske igre, kreativne radionice, istraživanje prirode, takmičenja i zajedničke izlete, naši mališani razvijaju samostalnost, timski duh i kreativnost. Više puta smo ga posećivali i uvek se vraćali sa pregršt osmeha, novih znanja i uspomena.</p>
                    </div>
                </div>
                <div class="kamp-card c-coral">
                    <div class="kamp-logo"><img src="/assets/img/kamp-skouras-logo.png" alt="Skouras kamp logo"></div>
                    <div>
                        <h4>Skouras kamp · Grčka <span style="font-weight:600;font-size:.85rem;color:var(--ink-soft);">(stariji uzrast)</span></h4>
                        <p>Skouras kamp je jedan od najpoznatijih međunarodnih dečjih kampova u Grčkoj, a na njemu su učestvovala deca starijeg uzrasta iz naše ustanove. U prelepom letovalištu pored mora, učesnici se bave sportovima na pesku, plivanjem, veslanjem, plesom, kreativnim radionicama i druženjem sa vršnjacima iz različitih zemalja. Pored zabave, kamp pruža priliku da deca upoznaju nove kulture i probaju osnovnu komunikaciju na stranim jezicima — sve kroz igru i zajedničke aktivnosti.</p>
                    </div>
                </div>
                <div class="kamp-card c-purple">
                    <div class="kamp-logo"><img src="/assets/img/kamp-delfin-logo.jpg" alt="Delfin Kraljevo logo"></div>
                    <div>
                        <h4>Škola skijanja <span style="font-weight:600;font-size:.85rem;color:var(--ink-soft);">(stariji uzrast)</span></h4>
                        <p>Naša Škola skijanja u saradnji sa „Delfin” Kraljevo namenjena je deci starijeg uzrasta i održava se svake godine tokom zimskog raspusta. Lokacije poput Mokre Gore, Kopaonika i Golije pružaju idealne uslove za prve korake na skijama ili usavršavanje tehnike. Stručni instruktori rade u malim grupama, prilagođavajući tempo svakom detetu, a pored skijanja program uključuje igre na snegu, takmičenja i druženje u večernjim satima. Naši mališani su i ovde više puta učestvovali, vraćajući se sa velikim samopouzdanjem i prelepim uspomenama.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
HTML;

    public function buildPage(): string
    {
        $content = $this->getHeader($this->css);
        $content .= $this->getCommonIncludes();
        $content .= $this->html;
        $content .= $this->getFooter();
        return $content;
    }
}
