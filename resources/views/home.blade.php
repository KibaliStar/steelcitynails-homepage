@extends('layouts.app')

@section('title', 'Startseite')

@section('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, willkommen.')

@section('styles')
    <style>
    </style>
@endsection

@section('scripts')
@endsection

@section('content')
    <hero>
        <h1 style="display: none;">Willkommen bei Steelcitynails</h1>

        {{-- WILLKOMMEN NailCare --}}

        <section id="home-welcome" class="home-section">
            <div class="home-section-block">
                <div class="textseite">
                    <h2>Nail Care</h2>
                    <div class="h1_text">
                        ENJOY THE BEST NAIL CARE IN EISENHÜTTENSTADT
                    </div>
                    <h4>Make your nails perfect right now!</h4>
                    <div style="margin-top: 1rem;">
                        <a href="{{ route('buchen') }}" class="btn">Buche einen Termin</a>
                    </div>
                </div>
                <div class="bildseite">
                    <picture class="hero_img" style="height: 400px;">
                        <source srcset="{{ asset('images/Bild04.avif') }}" type="image/avif">
                        <img src="{{ asset('images/Bild04.png') }}" alt="Steelcitynails Welcome Picture">
                    </picture>
                </div>
            </div>
            {{-- <div class="top-link">
                <a href="#top">
                    <x-toparrow />
                </a>
            </div> --}}
        </section>
    </hero>


    {{-- Nav enthält: LOGO - Angebot, Über Mich, Nageldesign, Visagistik, Kontakt - Buchen-Button --}}
    {{-- Die Links führen nur zu Ankern auf der Home-Seite --}}
    {{-- Der Buchen-Button Routet zu einer Seite mit Iframe SuperSass-Buchung  --}}


    {{-- Besonderheiten --}}

    <section id="spezial" class="home-section">
        <div class="home-section-wide">
            <h2>Spezials</h2>
            <h3>
                Was uns besonders macht.
            </h3>
            <div class="spezial_grid">
                <div class="spezial_card">
                    <div class="spezial_card_oben">
                        <div class="spezial_card_logo">
                            <x-fingernail1 />
                        </div>
                        <div class="spezial_card_text">
                            <span class="spezial_title">Nagelkauer</span>
                            Du wirst überall abgewiesen weil du Nagelkauer bist? <br>
                            Wir helfen. Nagelkauer-Kur ab 45€*.
                        </div>
                    </div>
                    <a href="{{ route('nagelkauer') }}" class="spezial_card_link">Mehr Info</a>
                </div>

                <div class="spezial_card">
                    <div class="spezial_card_oben">
                        <div class="spezial_card_logo">
                            <x-airbrushpistol />
                        </div>
                        <div class="spezial_card_text">
                            <span class="spezial_title">Airbrush-Design</span>
                            Wunderschöne Airbrush-Designs vom Spezialisten.
                            <br> Airbrush-Nägel ab 2,50€/Nagel*.
                        </div>
                    </div>
                    <a href="{{ route('airbrush') }}" class="spezial_card_link">Mehr Info</a>
                </div>

                <div class="spezial_card">
                    <div class="spezial_card_oben">
                        <div class="spezial_card_logo">
                            <x-fingernail2 />
                        </div>
                        <div class="spezial_card_text">
                            <span class="spezial_title">Schüler-Nägel</span>
                            Du bist Schüler, Azubi oder Student?<br>
                            Nägel komplett <br>
                            20€*.
                        </div>
                    </div>
                    <a href="{{ route('schuelernaegel') }}" class="spezial_card_link">Mehr Info</a>
                </div>

                <div class="spezial_card">
                    <div class="spezial_card_oben">
                        <div class="spezial_card_logo">
                            <x-fingernail3 />
                        </div>
                        <div class="spezial_card_text">
                            <span class="spezial_title">Crazy-Nails</span>
                            Schräger Name,
                            schräge Aktion.<br>
                            Lass uns Nägel für Sozial Media machen. Du suchst die Farbe aus, ich das Design.<br>
                            nur 20€* komplett.
                        </div>
                    </div>
                    <a href="{{ route('crazynails') }}" class="spezial_card_link">Mehr Info</a>
                </div>

            </div>
            <div class="top-link">
                <a href="#top">
                    <x-toparrow />
                </a>
            </div>
        </div>
    </section>

    {{-- AUSGEWÄHLTE SERVICES Angebot --}}

    <section id="home-angebot" class="home-section">
        <div class="home-section-wide">
            <h2>Angebot</h2>
            <h3>AUSGEWÄHLTE SERVICES</h3>
            <h4>Verschiedene Behandlungen für Gesicht und Hände</h4>
            <div class="service_slider">

                <x-services-slider :services="[
                    ['name' => 'Manicure', 'price' => '15€', 'image' => asset('images/Nageldesign7.jpg')],
                    ['name' => 'Nagelmodelage', 'price' => '30€', 'image' => asset('images/Bild01.png')],
                    ['name' => 'Nailart', 'price' => '2,50€/Nagel', 'image' => asset('images/Nageldesign2.jpg')],
                    ['name' => 'Babyboomer', 'price' => '38€', 'image' => asset('images/Nageldesign7.jpg')],
                    ['name' => 'French', 'price' => '39€', 'image' => asset('images/NailFrench.png')],
                    ['name' => 'Pediküre', 'price' => '35€', 'image' => asset('images/Pedikuere.jpg')],
                    ['name' => 'Tages MakeUp', 'price' => '30€', 'image' => asset('images/MakeUp1.jpg')],
                    ['name' => 'Abend MakeUp', 'price' => '45€', 'image' => asset('images/MakeUp3.jpg')],
                    ['name' => 'Hochzeits MakeUp', 'price' => '55€', 'image' => asset('images/MakeUp4.jpg')],
                ]" />

            </div>
        </div>
        <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div>
    </section>

    {{-- ÜBER MICH --}}

    <section id="home-ueber-mich" class="home-section">
        <div class="home-section-block">
            <div class="textseite">
                <h2>Über Mich</h2>
                <h3>Handwerk mit Erfahrung</h3>
                <h4>Seit 15 Jahren mache ich Nägel - mit Liebe zum Detail und einem Blick für das, was zu dir passt.</h4>
                <p>Bei mir bekommst du Zeit, Ruhe und Designs, die zu dir passen.
                </p>
                <div class="home_ueber_mich_tel" style="margin-top: 1rem;">
                    <div class="icon_div">
                        <x-whatsapp />
                    </div>
                    <div class="schreibe_uns_div">
                        <div class="schreibe_uns_text">Schreibe uns</div>
                        <x-encrypt-phone phone="+49 157 850 672 49" class="linkgeschuetzt schreibe_uns_tel" />
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="{{ route('about') }}" class="btn">Erfahre mehr</a>
                </div>
            </div>
            <div class="bildseite">
                <picture class="hero_img" style="height: 560px;">
                    <source srcset="{{ asset('images/Bild02.avif') }}" type="image/avif">
                    <img src="{{ asset('images/Bild02.png') }}" alt="Steelcitynails Welcome Picture">
                </picture>
            </div>
        </div>

        {{-- <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div> --}}
    </section>

    {{-- STAFF --}}

    <section id="staff" class="home-section">
        <div class="staff_grid">
            <div class="staff_card">
                <div class="staff_card_oben">
                    <div class="staff_card_logo">
                        <x-scissor />
                    </div>
                    <div class="staff_card_text">
                        <span class="staff_title">Sterile Tools</span>
                        Wir benutzen Einwegmaterialien und desinfizieren unsere Werkzeuge.
                    </div>
                </div>
                <a href="{{ route('produkte') }}#Tools" class="staff_card_link">Mehr Info</a>
            </div>

            <div class="staff_card">
                <div class="staff_card_oben">
                    <div class="staff_card_logo">
                        <x-fingernail1 />
                    </div>
                    <div class="staff_card_text">
                        <span class="staff_title">Zertifikate</span>
                        Deine ausgebildeten Artists arbeiten schnell und sicher.
                    </div>
                </div>
                <a href="{{ route('about') }}#zertifikate" class="staff_card_link">Mehr Info</a>
            </div>

            <div class="staff_card">
                <div class="staff_card_oben">
                    <div class="staff_card_logo">
                        <x-nail-polish />
                    </div>
                    <div class="staff_card_text">
                        <span class="staff_title">100+ Colors</span>
                        Du kannst aus einer großen Palette von Farben und Materialien wählen.
                    </div>
                </div>
                <a href="{{ route('produkte') }}#Colors" class="staff_card_link">Mehr Info</a>
            </div>

            <div class="staff_card">
                <div class="staff_card_oben">
                    <div class="staff_card_logo">
                        <x-cosmetic />
                    </div>
                    <div class="staff_card_text">
                        <span class="staff_title">Brands</span>
                        Unsere Produktpartner.<br>
                        Nail:Code, Toni, Beni Durrer, etc.
                    </div>
                </div>
                <a href="{{ route('produkte') }}#Brands" class="staff_card_link">Mehr Info</a>
            </div>

        </div>
        <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div>
    </section>

    {{-- NAGELDESIGN --}}

    <section id="home-nageldesign" class="home-section">
        <div class="home-section-block home-section-block-reverse">
            <div class="bildseite">
                {{-- <picture class="hero_img" style="height: 630px;">
                    <source srcset="{{ asset('images/Bild01.avif') }}" type="image/avif">
                    <img src="{{ asset('images/Bild01.png') }}" alt="Steelcitynails Welcome Picture">
                </picture> --}}
                {{-- Neuer Container für das Hintergrundbild --}}
                <div class="bg-image-container" style="background-image: url('{{ asset('images/Bild01.png') }}');">
                    <a href="{{ route('nageldesign') }}" class="btn overlay-btn">mehr Nageldesign</a>
                </div>
            </div>
            <div class="textseite">
                <h2>Nageldesign</h2>
                <h3>Preise Nailart</h3>
                <p class="text-xs font-light">(Ein Auszug)<br> &nbsp;</p>
                <p>Wir sind der Überzeugung, dass Ihre perfekten Nägel das Ergebnis eines ständigen Strebens nach Exzellenz
                    und
                    einer ausgeprägten Liebe zum Detail sind.</p>
                <div class="price_list">

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Nagelmodelage</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">ab 30€</span>
                        </div>
                        <div class="artikel_text">
                            Klassischer Nagelaufbau mit klarem oder rosa Gel.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Nagelmodelage mit Farbe</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">ab 35€</span>
                        </div>
                        <div class="artikel_text">
                            Nagelmodelage mit einer Farbe aus unserer großen Auswahl
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Nagelmodelage mit French</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">ab 39€</span>
                        </div>
                        <div class="artikel_text">
                            rosa Aufbau mit French in Wunschfarbe
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Babyboomer</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">ab 38€</span>
                        </div>
                        <div class="artikel_text">
                            Klassischer Babyboomer mit weisser Spitze und rosa Aufbau
                        </div>
                    </div>

                </div>
            </div>
        </div>
        {{-- <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div> --}}
    </section>

    {{-- VISAGISTIK --}}

    <section id="home-visagistik" class="home-section">
        <div class="home-section-block">
            <div class="textseite">
                <h2>Visagistik</h2>
                <h3>Preise Visagistik</h3>
                <p class="text-xs font-light">(Ein Auszug)<br> &nbsp;</p>
                Make-up ist Handwerk. Visagistik ist Kunst. Exzellenz ist unser Maßstab.
                <div class="price_list">

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Tages MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">30€</span>
                        </div>
                        <div class="artikel_text">
                            Stylisches MakeUp für jede Gelegenheit bei Tageslicht und für Ihre Top-Fotoaufnahmen.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Abend MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">45€</span>
                        </div>
                        <div class="artikel_text">
                            MakeUp mit kräftigen Kontrasten, ideal für schwächeres Licht.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Probe MakeUp für Hochzeiten</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">30€</span>
                        </div>
                        <div class="artikel_text">
                            Wir finden das MakeUp für Ihre Hochzeit, Liste benötigter Materialien, Bestell-Liste. In unserem
                            Studio.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Hochzeits-MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">55€</span>
                        </div>
                        <div class="artikel_text">
                            Das erprobte Hochzeits-MakeUp bei uns im Studio oder gegen Aufpreis bei Ihnen vor Ort.
                        </div>
                    </div>

                </div>
            </div>
            <div class="bildseite">
                {{-- <picture class="hero_img" style="height: 630px;">
                    <source srcset="{{ asset('images/Bild06.avif') }}" type="image/avif">
                    <img src="{{ asset('images/Bild06.png') }}" alt="Steelcitynails Welcome Picture"
                        style="transform: scaleX(-1);  display: inline-block;">
                </picture> --}}
                <div class="bg-image-container"
                    style="background-image: url('{{ asset('images/Visagistik_300x300.png') }}'); 
                    transform: scaleX(-1); background-position: 85% 50%;">
                    <a href="{{ route('visagistik') }}" class="btn overlay-btn"
                        style="transform: translateX(-50%) scaleX(-1);">mehr Visagistik</a>
                </div>
            </div>
        </div>
        <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div>
    </section>

    {{-- PRODUKTE - Die wir im Studio verkaufen - zZ keine --}}

    {{-- <section id="home-produkte" class="home-section">
        <div class="home-section-block">
            <div class="nail_produkte">
                <h2>Produkte</h2>
                <h3>Produkte <br> für Ihre Nagelpflege</h3>
                Kaufen Sie Feilen, Buffer, Pflegeöl bei und im Salon.
                <div style="margin-top: 3rem;">
                    <a href="{{ route('produkte') }}" class="btn">Erfahre mehr</a>
                </div>
            </div>
        </div>
        <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div>
    </section> --}}

    {{-- KUNDENMEINUNGEN --}}

    <section id="home-rezensionen" class="home-section">
        <div class="home-section-wide">
            <h2>Kundenmeinungen</h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <p class="review-card-name">Lotty Müller</p>
                    <p class="review-card-stars">★★★★★</p>
                    <p class="review-card-text">
                        Sehr gute Qualität und Arbeit, er ist freundlich und kompetent. Bin seit 2 Monaten bei ihm und gehe
                        zu
                        keinem anderen mehr. Er geht auf die Wünsche ein bleibt aber auch realistisch was möglich ist und
                        was
                        nicht. Bei Terminen sehr kooperativ und die Terminbuchung über die Website ist sehr einfach.
                        Die Nägel halten sehr lange und sind sehr robust gerade auch bei der Arbeit mit Reinigungsmitteln
                        und
                        anderen Chemikalien halten sie einiges aus.
                    </p>
                </div>

                <div class="review-card">
                    <p class="review-card-name">Sophie Hobritz</p>
                    <p class="review-card-stars">★★★★★</p>
                    <p class="review-card-text">
                        Seit mehreren Jahren eine sehr zufriedene Kundin. Nägel halten immer und auch mal länger als 4
                        Wochen.
                        Für jeden ist das passende für die Nägel dabei. Egal ob kurz, lang, schlicht oder auffällig.
                        Wunderschöne und vielfältige Farbauswahl und diverse Gestaltungsmöglichten werden geboten und von
                        mir
                        sehr gerne genutzt. Er arbeitet sehr vorsichtig, meinen Naturnägeln wurde noch nie geschadet.
                    </p>
                </div>

                <div class="review-card">
                    <p class="review-card-name">Simone Nekat</p>
                    <p class="review-card-stars">★★★★★</p>
                    <p class="review-card-text">
                        Ich bin immer sehr unentschlossen welches Nageldesign es denn sein soll ,mit Marcos Hilfe und
                        Beratung
                        werden wir aber immer fündig ,egal ob saisonal oder festlich .Für seine Ratschläge bin ich immer
                        offen .
                        Das Ergebnis kann sich immer sehen lassen. Seit 4 Jahren bin ich eine zufriedene Kundin . Danke
                        Marco
                    </p>
                </div>

                <div class="review-card">
                    <p class="review-card-name">Monika Marx</p>
                    <p class="review-card-stars">★★★★★</p>
                    <p class="review-card-text">
                        Spitze, besser gehts nicht. Ich liebe diese Nägel. Danke, Danke, Danke
                    </p>
                </div>
            </div>

            <div style="width: 100%; display: flex; flex-direction: row; align-items: center; justify-content: center;">
                <a href="https://www.google.com/maps/place/Steelcitynails+Nageldesign+und+MakeUp/@52.1456507,14.6287148,14z/data=!3m1!5s0x4707b87b65d1abbb:0xca6b23de11afb381!4m8!3m7!1s0x4707b87b68f34f3f:0x346d9e368add7b69!8m2!3d52.1412903!4d14.6509096!9m1!1b1!16s%2Fg%2F11c0xr7mq0?entry=ttu&g_ep=EgoyMDI2MTIwMi4wIKXMDSoASAFQAw%3D%3D"
                    target="_blank" rel="noopener" class="btn">
                    Mehr Kundenmeinungen
                </a>
            </div>

            <div class="top-link">
                <a href="#top">
                    <x-toparrow />
                </a>
            </div>
        </div>
    </section>


    {{-- KONTAKT BEREICH --}}

    <section id="home-kontakt" class="home-section">
        <div class="home-section-wide">
            <h2>Kontakt</h2>
            <h3>Kontaktiere uns jetzt</h3>
            <h4>Vergessen Sie nicht, einen Termin zu vereinbaren, um den besten Service zu erhalten!</h4>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d153.038554886753!2d14.650748686661!3d52.14129032947743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4707b87b68f34f3f%3A0x346d9e368add7b69!2sSteelcitynails%20Nageldesign%20und%20MakeUp!5e0!3m2!1sde!2sde!4v1794924509379!5m2!1sde!2sde"
                width="100%" height="240" style="border: 0.66rem solid white; display: block" allowfullscreen=""
                loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
            </iframe>

            {{-- KONTAKT / Cards --}}

            <div class="kontakt_grid">

                <div class="kontakt_card">
                    <div class="kontakt_card_oben">
                        <div class="kontakt_card_logo">
                            <x-map />
                        </div>
                        <div class="kontakt_card_text">
                            <span class="kontakt_title">Adresse</span>
                            Fröbelring Passage 24/25 <br>
                            15890 Eisenhüttenstadt
                        </div>
                    </div>
                </div>

                <div class="kontakt_card">
                    <div class="kontakt_card_oben">
                        <div class="kontakt_card_logo">
                            <x-smartphone />
                        </div>
                        <div class="kontakt_card_text">
                            <span class="kontakt_title">Telefon</span>
                            <x-encrypt-phone phone="+49 157 850 672 49" class="linkgeschuetzt" /> <br>
                            <div class="nur_text">(nur Textnachrichten in WhatsApp oder SMS)</div>
                        </div>
                    </div>
                </div>

                <div class="kontakt_card">
                    <div class="kontakt_card_oben">
                        <div class="kontakt_card_logo">
                            <x-umschlag />
                        </div>
                        <div class="kontakt_card_text">
                            <span class="kontakt_title">Email</span>
                            <x-encrypt-email email="studio@steelcitynails.de" class="linkgeschuetzt" />
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="top-link">
            <a href="#top">
                <x-toparrow />
            </a>
        </div>
    </section>

    {{-- GALERIE SLIDER --}}

    <section id="home-kontakt" class="home-section">
        <div class="home-section-wide">
            <h2>Galerie</h2>
            <div class="gallery-link-wrapper">
                {{-- Der unsichtbare Link --}}
                <a href="{{ route('galerie') }}" class="gallery-overlay-link" aria-label="Zur gesamten Galerie"></a>

                <x-gallery-slider id="gallerySlider" :images="[
                    ['image' => asset('images/Bild01.png'), 'alt' => 'Maniküre Beispiel'],
                    ['image' => asset('images/Bild02.png'), 'alt' => 'Nail Art Beispiel'],
                    ['image' => asset('images/Bild03.png'), 'alt' => 'Maniküre Beispiel'],
                    ['image' => asset('images/Bild04.png'), 'alt' => 'Nail Art Beispiel'],
                    ['image' => asset('images/Bild05.png'), 'alt' => 'Maniküre Beispiel'],
                    ['image' => asset('images/Bild06.png'), 'alt' => 'Nail Art Beispiel'],
                ]" :per-view="4" :per-view-xl="5"
                    :per-view-md="3" :per-view-sm="2" :space="15" />
            </div>
            <a href="{{ route('galerie') }}" style="margin: 0.5rem auto;" class="btn"
                aria-label="Zur gesamten Galerie"> Zur Galerie</a>
        </div>
    </section>

    {{-- Footer hat: AGB, Impressum, Datenschutz, FAQ,Sitemap, Cokie Einstellungen ändern --}}
@endsection
