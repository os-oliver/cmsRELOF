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
					<img src="/uploads/csr-zgrada.jpg" alt="" class="rounded-xl shadow-lg w-full mb-10">
				</div>
			<p class="font-body mb-8 text-left">
				Centar za socijalni rad „Ćuprija“ u Ćupriji (u daljem tekstu Centar) je osnovan rešenjem Skupštine Opštine Ćuprija br. 323/1-58 od 01.03.1958. godine, ovo je ustanova socijalne zaštite koja se bavi poslovima, aktivnostima i stvaranjem uslova za ostvarivanje zaštitne funkcije porodice, uslova za samostalan život i rad lica u stanju socijalne potrebe, obezbeđivanju sredstava materijalno neobezbeđenih, za rad nesposobnim licima i drugim licima u stanju socijalne potrebe, pruža i druge usluge u pomoći i socijalne zaštite.
			</p>
			<p class="font-body mb-8 text-left">
				Delatnost Centra prvenstveno se zasniva na praktičnoj primeni Zakona o socijalnoj zaštiti i obezbeđivanju socijalne sigurnosti građana. Centar preduzima niz aktivnosti kako bi se građani u stanju socijalne potrebe omogućilo ostvarivanje i realizacija:
			</p>
			<ul class="list-disc mb-8 text-left">
				<li>materijalno obezbeđenje porodice,</li>
				<li>dodatak za pomoć i negu drugog lica,</li>
				<li>pomoć u kući, dnevnog boravka, smeštaj u ustanovu socijalne zaštite ili u drugu (srodničku ili hraniteljsku) porodicu,</li>
				<li>pruža usluge socijalnog rada</li>
			</ul>
			<p class="font-body mb-8 text-left">
				U sprovođenju socijalne zaštite i socijalnog rada Centar vrši niz javnih ovlašćenja i to:
			</p>
			<ul class="list-disc mb-8 text-left">
				<li>zaštitu materijalno neobezbeđenih porodica (novčana socijalna pomoć, jednokratne novčane pomoći, zdravstvena zaštita i dr.);</li>
				<li>zaštitu i zbrinjavanje dece bez roditeljskog staranja (starateljstvo, smeštaj u drugu porodicu, jednokratna novčana davanja, usluge socijalnog rada i dr.);</li>
				<li>zaštitu dece sa posebnim potrebama (uključivanje u specijalno školovanje, praćenje, pomoć za osposobljavanje za rad i različite oblike materijalne pomoći),</li>
				<li>zaštitu dece iz porodica sa poremećenim porodičnim odnosima (pomoć u rešavanju porodične problematike, regulisanje ličnih odnosa, sintetizovani izveštaji sudu sa predlogom o poveravanju i izmeni odluke o poveri i dr.);</li>
				<li>zaštitu dece i omladine sa poremećajima u ponašanju (procena ličnosti maloletnih počinioca krivičnog dela ili prekršaja, procena porodičnog statusa, davanje predloga o izricanju vaspitne mere, rad na usmeravanju i praćenju i dr.)</li>
				<li>zaštitu odraslih lica sa posebnim potrebama (dodatak za pomoć i negu drugog lica kao i za iste uvećani dodatak, jednokratna novčana davanja i dr.)</li>
				<li>zadovoljavanje socijalno-zaštitnih potreba starih (materijalno obezbeđenje, smeštaj u porodicu, dodatak za pomoć drugog lica, jednokratnu pomoć i dr.)</li>
				<li>zaštitu svih ostalih pojedinaca i porodica iz svih kategorija dece, odraslih i starih za koja stručni timovi Centra procene potrebu primene odgovarajućih oblika socijalne zaštite i usluga socijalnog rada</li>
			</ul>

			<p class="font-body mb-8 text-left">
				Centar obavlja stručne poslove:
			</p>
			<ul class="list-disc mb-8 text-left">
				<li>Otkriva i prati probleme građana i promene u oblasti socijalne zaštite</li>
				<li>Organizuje i sprovodi odgovarajuće oblike socijalne zaštite i neposredno pruža usluge socijalne zaštite i socijalnog rada</li>
				<li>Predlaže i preduzima potrebne mere u rešavanju kretanja socijalnih potreba građana i prati njihovo izvršenje,</li>
				<li>Organizuje radnu i životnu sredinu,</li>
				<li>Pruža dijagnostičke usluge, sprovodi odgovarajući tretman, savetodavne – terapeutske usluge i stručnu pomoć korisnika,</li>
				<li>Radi i unapređuje preventivne aktivnosti koji doprinose sprečavanju, suzbijanju socijalnih problema,</li>
				<li>Podstiče i organizuje i koordinira profesionalni, dobrovoljni humanitarni rad u oblasti socijalne zaštite,</li>
				<li>Vodi evidenciju i dokumentaciju o pruženim uslugama i preduzimanju mera u okviru svoje delatnosti,</li>
				<li>Vodi evidenciju o deci za usvojenje i potencijalnim usvojiocima, za područje opštine za koji je osnovan,</li>
				<li>Vrši i druge poslove utvrđene Zakonom i Odlukom Skupštine Opštine.</li>
			</ul>
			<p class="font-body mb-8 text-left">
				Deo poslova i zadataka proističe iz Porodičnog zakona ( „Sl. glasnik RS“, br.18/2005,72/2011-dr. zakon i 6/2015) i odnosima na ostvarivanju porodično-pravne zaštite. U delu koji se odnosi na brakorazvodne sporove Centar ima aktivnu ulogu u postupku procene podobnosti roditelja za poveravanje dece i davanja mišljenja sudu kome od bračnih drugova treba poveravati maloletnu decu, kod regulisanja dece sa drugim roditeljem, kod izdržavanja, davanju saveta kom organu da se obrate, kao i kompletan postupak poveravanja dece iz vanbračnih zajednica.
			</p>
			<p class="font-body mb-8 text-left">
				Centar je angažovan u rešavanju sukoba i vršenja roditeljskih prava, kod utvrđivanja i osporavanja očinstva i materinstva, promene ličnog imena deteta i slično.
			</p>
			<p class="font-body mb-8 text-left">
				Starateljstvo kako maloletnih lica tako odraslih i starih lica je u nadležnosti Centra kao organa starateljstva kao i kompletan postupak usvajanja i podobnosti kako budućih usvojioca tako i usvojenika.
			</p>

			<p class="font-body mb-8 text-left">
				Prema Zakoniku o krivičnom postupku („Sl. glasnik RS“, br.72/2011, 101/2011, 121/2012, 32/2013, 45/2013 i 55/2014) Centar je nadležan za davanje mišljenja sudu o duševnoj zrelosti maloletnih počinilaca krivičnih dela i aktivno učestvuje u izvršenju vaspitnih mera prema maloletnim licima, ako su određene Zakonikom.
			</p>

			<p class="font-body mb-8 text-left">
				Centar sprovodi postupke po Odluci o pravima u socijalnoj zaštiti Opštine Ćuprija („Službeni glasnik opštine Ćuprija“ br. 23/13 od 30.12.2013. god.) i Odluci pravima u socijalnoj zaštiti Opštine Ćuprija („Službeni glasnik opštine Ćuprija“ br. 23/13, br.36/14, br.3/15 i br.23/15,); davanje jednokratnih novčanih pomoći, subvencije plaćanja komunalija, pogrebnih troškova, prevoznih troškova, pomoć u plaćanju lekova za korisnike.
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
