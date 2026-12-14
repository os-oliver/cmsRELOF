<?php

namespace App\Admin\PageBuilders;

class AktivnostiPageBuilder extends BasePageBuilder
{
    protected string $html = <<<'HTML'
<main class="min-h-screen bg-background">
    <section class="container mx-auto px-4 py-12 md:py-16">
        <header class="mb-10 w-full">
            <p class="mb-3 text-sm font-bold uppercase tracking-[0.22em] text-primary">Tokom školske godine</p>
            <h1 class="mb-5 font-heading text-4xl font-bold text-primary_text md:text-5xl">Dodatne aktivnosti</h1>
            <div class="rounded-3xl border border-primary/10 bg-white p-6 shadow-lg md:p-8">
                <p class="text-xl leading-9 text-secondary_text">
                    Pored redovnog programa, deci u „Čuperku” nudimo niz dodatnih aktivnosti koje obogaćuju iskustvo, razvijaju nove veštine i pružaju nezaboravne trenutke. Aktivnosti se realizuju redovno tokom školske godine, nisu uključene u redovnu cenu vrtića i ostvaruju se u saradnji sa stručnjacima i partnerima naše ustanove.
                </p>
            </div>
        </header>

        <div class="mb-14 grid grid-cols-1 gap-6 lg:grid-cols-3">
            <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                <div class="flex h-36 items-center justify-center bg-emerald-100">
                </div>
                <div class="p-6 md:p-7">
                    <h2 class="mb-3 font-heading text-2xl font-bold text-primary_text">Gimnastika</h2>
                    <p class="mb-4 leading-7 text-secondary_text">
                        Namenjena deci od 3 do 7 godina i značajno doprinosi zdravom i pravilnom razvoju. U saradnji sa „Delfin” Kraljevo, stručni treneri kroz igru i prilagođene vežbe razvijaju koordinaciju, ravnotežu, fleksibilnost i snagu.
                    </p>
                    <p class="leading-7 text-secondary_text">
                        Zimi se treninzi održavaju u vrtiću na bezbednim podlogama i sa profesionalnim rekvizitima, dok leti aktivnosti selimo na dvorište. Gimnastika takođe razvija samopouzdanje, disciplinu i timski duh.
                    </p>
                </div>
            </article>

            <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                <div class="flex h-36 items-center justify-center bg-amber-100">
                </div>
                <div class="p-6 md:p-7">
                    <h2 class="mb-3 font-heading text-2xl font-bold text-primary_text">Plivanje</h2>
                    <p class="mb-4 leading-7 text-secondary_text">
                        Plivanje jača mišiće, poboljšava izdržljivost i razvija sigurnost u vodi. U saradnji sa „Delfin” Kraljevo i licenciranim trenerima organizujemo časove uz korišćenje dasaka, pojaseva i druge specijalne opreme.
                    </p>
                    <p class="leading-7 text-secondary_text">
                        Zimski časovi održavaju se u zatvorenom bazenu hotela „Mineral”, uz obezbeđen prevoz i vikend termine. Leti se treninzi organizuju na gradskom bazenu. Program je namenjen deci od 4 do 7 godina i počinje procenom trenera.
                    </p>
                </div>
            </article>

            <article class="overflow-hidden rounded-3xl border border-primary/10 bg-white shadow-lg">
                <div class="flex h-36 items-center justify-center bg-violet-100">
                </div>
                <div class="p-6 md:p-7">
                    <h2 class="mb-3 font-heading text-2xl font-bold text-primary_text">Engleski jezik</h2>
                    <p class="mb-4 leading-7 text-secondary_text">
                        U saradnji sa školom Go Kids iz Čačka i kreatorima programa YouGotIt, organizujemo časove engleskog jezika svake srede.
                    </p>
                    <p class="leading-7 text-secondary_text">
                        Jezik se uči prirodno, kroz igru, dijalog i teme koje decu zanimaju, bez napamet učenja i suvoparne gramatike. Iskusni instruktori podstiču spontanu komunikaciju i samopouzdanje, uz STEAM aktivnosti koje časove čine raznovrsnim i zanimljivim.
                    </p>
                </div>
            </article>
        </div>

        <section class="mb-12">
            <h2 class="mb-3 font-heading text-3xl font-bold text-primary_text">Kulturne i obrazovne aktivnosti</h2>
            <p class="mb-7 max-w-5xl text-lg leading-8 text-secondary_text">
                U skladu sa školskim kalendarom i aktuelnim kulturnim događajima u gradu, organizujemo posete sadržajima koji obogaćuju kulturno i obrazovno iskustvo dece.
            </p>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <article class="rounded-3xl bg-rose-50 p-6 shadow-md">
                    <h3 class="mb-2 font-heading text-xl font-bold text-primary_text">Bioskop „Kvarta”</h3>
                    <p class="leading-7 text-secondary_text">Projekcije prilagođene uzrastu dece tokom redovnog boravka.</p>
                </article>
                <article class="rounded-3xl bg-amber-50 p-6 shadow-md">
                    <h3 class="mb-2 font-heading text-xl font-bold text-primary_text">Narodno pozorište Kraljevo</h3>
                    <p class="leading-7 text-secondary_text">Pažljivo odabrane edukativne i zabavne predstave u pratnji vaspitača.</p>
                </article>
                <article class="rounded-3xl bg-emerald-50 p-6 shadow-md">
                    <h3 class="mb-2 font-heading text-xl font-bold text-primary_text">NB „Stefan Prvovenčani”</h3>
                    <p class="leading-7 text-secondary_text">Radionice, susreti sa piscima i aktivnosti posvećene čitanju i knjigama.</p>
                </article>
            </div>

            <p class="mt-6 rounded-2xl border border-primary/10 bg-white p-5 leading-7 text-secondary_text">
                Sa ovim ustanovama negujemo dugogodišnju saradnju kako bismo kod dece razvili ljubav prema umetnosti i pisanoj reči. Mališani redovno učestvuju u gostovanjima i radionicama organizovanim u njihovim prostorima.
            </p>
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