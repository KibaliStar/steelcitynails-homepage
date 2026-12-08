@extends('layouts.app')

@section('title', 'Über mich')

@section('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, hier kannst du mehr über mich erfahren.')

@section('styles')
    <style>
        .about-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: center;
            max-width: 1270px;
            margin: 1rem auto;
            padding: 1.5rem;
            background: #ffffff50;
            border-radius: 0.9rem;

            .about-hero-text {
                display: flex;
                flex-direction: column;
                justify-content: flex-start;
                align-items: flex-start;
                p {
                    margin: 0 0 0.8rem;
                    line-height: 1.6;
                }
            }

            .about-hero-image {
                aspect-ratio: 4 / 5;
                border-radius: 1rem;
                overflow: hidden;
                background: #f2ece9;

                img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                }
            }
        }

        .about-detail {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            align-items: center;
            max-width: 1270px;
            margin: 0 auto;
            padding: 3rem 1.5rem;

            .about-detail-text {
                margin: 1rem;

                p {
                    margin: 0 0 0.8rem;
                    line-height: 1.6;
                }
            }

            .about-detail-image {
                aspect-ratio: 4 / 5;
                border-radius: 1rem;
                overflow: hidden;
                background: #f2ece9;

                img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                }
            }
        }

        .about-certs {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem;

            p {
                margin: 0 0 1.5rem;
                line-height: 1.6;
            }
        }

        .cert-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
            justify-items: center;
        }

        .cert-card {
            width: 100%;
            max-width: 300px;

            .cert-card-image {
                aspect-ratio: 210 / 297;
                border-radius: 0.5rem;
                overflow: hidden;

                img {
                    width: 300px;
                    height: 424px;
                    /* object-fit: contain; */
                    display: block;
                }
            }

            .cert-card-title {
                font-size: 0.8rem;
                font-weight: 500;
                margin: 0.7rem 0 0.2rem;
                color: var(--color-h2);
            }
        }

        @media (max-width: 767px) {
            .about-hero {
                grid-template-columns: 1fr;
                padding: 2rem 1.2rem;

                .about-hero-image {
                    order: -1;
                    aspect-ratio: 1 / 1;
                }
            }

            .cert-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <h1 style="display: none;">Hier kannst du mehr über mich erfahren</h1>
    <h2>Über mich</h2>

    {{-- HERO --}}
    <section class="about-hero">
        <div class="about-hero-text">
            <h3>Handwerk mit Erfahrung</h3>
            <p>
                15 Jahre Nageldesign.<br> 10 Jahre Diplomvisagist.
            </p>
            <p>
                Zwei Handwerke, eine Leidenschaft: Menschen verschönern.
            </p>
            <p>&nbsp;<br>&nbsp;</p>
            <a href="{{ route('buchen') }}" class="btn">Jetzt Termin buchen</a>
        </div>
        <div class="about-hero-image">
            <img src="{{ asset('images/studiofront.jpg') }}" alt="Nagelstudio Steelcitynails Eisenhüttenstadt - Studiofront">
        </div>
    </section>

    {{--  Ausführlicher --}}
    <section id="about-detail" class="about-detail">
        <div class="about-detail-text">
            <h3>Was ich kann, habe ich gelernt</h3>
            <p>
                Ich bin Naildesigner und Diplomvisagist - und beides mit Leidenschaft. Seit 15 Jahren mache ich Nägel, seit
                10 Jahren schminke ich Menschen für besondere Anlässe.
            </p>
            <p>

                Mein Handwerk umfasst mehr als den Standard: Ich beherrsche Airbrush und On-Stroke - Techniken, die
                filigrane Designs und realistische Übergänge möglich machen. Für Hochzeiten, Musicals und Kinderrevuen habe
                ich zahlreiche Menschen geschminkt und dabei gelernt, dass jedes Gesicht und jeder Nagel eine eigene
                Geschichte erzählt.
            </p>
            <p>
                Bei mir bekommst du Zeit, Ruhe und Designs, die zu dir passen - ob für den Alltag oder für deinen großen
                Tag.
            </p>
        </div>
        <div class="about-detail-image">
            <img src="{{ asset('images/Bild10.png') }}" alt="Nagelstudio Steelcitynails Eisenhüttenstadt">
        </div>

    </section>

    {{-- ZERTIFIKATE --}}
    <section id="Zertifikate" class="about-certs">
        <h3>Meine Zertifikate</h3>
        <p>
            Was ich kann, habe ich gelernt - und das lasse ich mir bescheinigen.
            Hier findest du meine Ausbildungen und Diplome.
        </p>

        <div class="cert-grid">
            <div class="cert-card">
                <div class="cert-card-image">
                    <img src="{{ asset('images/Nageldesign1.jpg') }}"
                        alt="Platzhalter: Zertifikat Nageldesign Grundausbildung">
                </div>
                <p class="cert-card-title">Zertifikat Grundausbildung.</p>
            </div>

            <div class="cert-card">
                <div class="cert-card-image">
                    <img src="{{ asset('images/Nageldesign2.jpg') }}"
                        alt="Platzhalter: Zertifikat Nageldesign Fortgeschrittenenausbildung">
                </div>
                <p class="cert-card-title">Zertifikat Fortgeschrittenenausbildung.</p>

            </div>

            <div class="cert-card">
                <div class="cert-card-image">
                    <img src="{{ asset('images/Visagist_Zertifikat_75dpi.JPG') }}" alt="Platzhalter: Zertifikat Visagistik">
                </div>
                <p class="cert-card-title">Visagistik - Zertifikat</p>
            </div>

            <div class="cert-card">
                <div class="cert-card-image">
                    <img src="{{ asset('images/Visagist_Diplom_75dpi.JPG') }}" alt="Platzhalter: Diplom Visagistik">
                </div>
                <p class="cert-card-title">Visagistik - Diplom</p>
            </div>
        </div>
    </section>
@endsection
