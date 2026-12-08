@extends('layouts.app')

@section('title', 'Nageldesign')

@section('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, hier erfährst du mehr über Nageldesign.')

@section('styles')
    <style>
        @keyframes bg-scroll {
            from {
                background-position: 40% 50%;
            }

            to {
                background-position: 60% 50%;
            }
        }

        @keyframes bg-scroll2 {
            from {
                background-position: 80% 50%;
            }

            to {
                background-position: 20% 50%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="standard-section">
        <h1 style="display: none;"> Nageldesign </h1>
        <h2> Nageldesign </h2>

        <section id="home-nageldesign" class="home-section">
            <div class="home-section-block home-section-block-reverse">
                <div class="bildseite">
                    <div class="bg-image-container"
                        style="background-image: url('{{ asset('images/Bild01.png') }}');
                        background-position: 0% 50%; 
                        animation: bg-scroll 180s linear infinite alternate;">
                        <a href="{{ route('galerie') }}#nageldesign" class="btn overlay-btn">Zur Galerie</a>
                    </div>
                </div>
                <div class="textseite">
                    <h3>Preise Nailart</h3>
                    <p class="text-xs font-light">(Ein Auszug)<br> &nbsp;</p>
                    <p>Wir sind der Überzeugung, dass Ihre perfekten Nägel das Ergebnis eines ständigen Strebens nach
                        Exzellenz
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
        </section>

        <section id="home-nageldesign" class="home-section">
            <div class="home-section-block ">
                <div class="textseite">
                    <h3>Preise Nailart</h3>
                    <p class="text-xs font-light">(Fortsetzung)<br> &nbsp;</p>
                    <div class="price_list">

                        <div class="price_list_artikel">
                            <div class="price-row">
                                <span class="price-row__name">Manitüre</span>
                                <span class="price-row__line"></span>
                                <span class="price-row__price">15€</span>
                            </div>
                            <div class="artikel_text">
                                Kürzen, Pfeilen und Ölen.
                            </div>
                        </div>

                        <div class="price_list_artikel">
                            <div class="price-row">
                                <span class="price-row__name">Nageldesign</span>
                                <span class="price-row__line"></span>
                                <span class="price-row__price">ab 2,50€ je Finger</span>
                            </div>
                            <div class="artikel_text">
                                Wir bieten Airbrush, One-Stroke, Gelmalerei, Stempeltechnik und vieles Mehr.
                            </div>
                        </div>

                        <div class="price_list_artikel">
                            <div class="price-row">
                                <span class="price-row__name">Steinchen, Inlays, Piercings</span>
                                <span class="price-row__line"></span>
                                <span class="price-row__price">ab 0,10€</span>
                            </div>
                            <div class="artikel_text">
                                auch Aufkleber, Glitzerpulver, Blattgold ...
                            </div>
                        </div>

                        <div class="price_list_artikel">
                            <div class="price-row">
                                <span class="price-row__name">extra lange Nägel</span>
                                <span class="price-row__line"></span>
                                <span class="price-row__price">+ 1€ je Finger</span>
                            </div>
                            <div class="artikel_text">
                                Wir haben auch Stilettos im Angebot.
                            </div>
                        </div>

                        <div class="price_list_artikel">
                            <div class="price-row">
                                <span class="price-row__name">Pediküre</span>
                                <span class="price-row__line"></span>
                                <span class="price-row__price">ab 25€</span>
                            </div>
                            <div class="artikel_text">
                                Klassischer Babyboomer mit weisser Spitze und rosa Aufbau
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bildseite">
                    <div class="bg-image-container"
                        style="background-image: url('{{ asset('images/NailFrench.png') }}');
                        background-position: 0% 50%; 
                        animation: bg-scroll2 90s linear infinite alternate;">
                        <a href="{{ route('galerie') }}#nageldesign" class="btn overlay-btn">Zur Galerie</a>
                    </div>
                </div>
            </div>
        </section>

        <p>
            Weitere Preise und Dienstleistungen erhalten Sie auf Anfrage.
        </p>

    </div>

@endsection
