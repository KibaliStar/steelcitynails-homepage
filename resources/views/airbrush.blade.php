@extends('layouts.app')

@section('title', 'Airbrush - Handwerk trifft Nageldesign')

@section('description',
    'Airbrush-Nageldesign bei Steelcitynails Eisenhüttenstadt: Über 30 Jahre Airbrush-Erfahrung,
    seit 17 Jahren auf Nägeln. Individuelle Designs, die es sonst nirgends gibt.')

@section('styles')
    <style>
        .airbrush-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: center;
            max-width: 1270px;
            margin: 0 auto;
            margin-bottom: 2rem;
            padding: 3rem 1.5rem;
            background: #ffffff50;
            border-radius: 0.9rem;

            img {
                width: 100%;
                aspect-ratio: 4 / 5;
                object-fit: cover;
                object-position: center;
                border-radius: 1rem;
                display: block;
            }
        }

        .airbrush-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem;

            h3 {
                font-size: 1.6rem;
                margin: 0 0 1rem;
            }

            p {
                margin: 0 0 1rem;
                line-height: 1.6;

                &:last-child {
                    margin-bottom: 0;
                }
            }
        }

        .airbrush-card {
            background: #ffffff50;
            border-radius: 0.9rem;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }

        .airbrush-cta {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 2rem 1.5rem;
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff50;
            border-radius: 0.9rem;

            p {
                font-size: 1.15rem;
                margin: 0 0 1.5rem;
            }
        }

        .dank {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            width: 100%;
            text-align: right;
            font-family: 'Satisfy', cursive;
            font-weight: 300;
            font-style: italic;
            color: var(--color-h2);
            font-size: 1.2rem;
            margin-top: 1rem;
            padding-right: 2rem;
        }

        @media (max-width: 767px) {
            .airbrush-hero {
                grid-template-columns: 1fr;
                padding: 2rem 1.2rem;

                &__image {
                    order: -1;
                    aspect-ratio: 1 / 1;
                }
            }
        }
    </style>
@endsection

@section('content')
    <h1 style="display: none;">Airbrush - Handwerk trifft Nageldesign</h1>
    <h2>Airbrush</h2>

    {{-- HERO --}}
    <section class="airbrush-hero">
        <div class="airbrush-hero__text">
            <h3>30 Jahre Airbrush.<br>17 Jahre auf Nägeln.</h3>
            <p>
                Ich arbeite seit über 30 Jahren mit Airbrush - und seit 17 Jahren mit Nägeln.
                Als ich anfing, Nägel zu machen, habe ich schnell gemerkt: Meine Airbrush-Kenntnisse
                passen perfekt zu wunderschönen Nageldesigns. Heute bin ich Airbrush-Spezialistin
                im Bereich Nageldesign - und das zeige ich dir hier.
            </p>
            <p>&nbsp;</p>
            <a href="{{ route('buchen') }}" class="btn">Jetzt Termin buchen</a>
        </div>
        <img src="{{ asset('images/Bild01.png') }}" alt="Airbrush-Nageldesign bei Steelcitynails">
    </section>

    {{-- WAS AIRBRUSH BESONDERS MACHT --}}
    <section class="airbrush-section">
        <h3>Was Airbrush besonders macht</h3>
        <p>
            Airbrush ist kein Pinsel, kein Stempel, kein Aufkleber. Es ist Farbe, die in feinen
            Schichten auf den Nagel gesprüht wird - dadurch entstehen weiche Übergänge,
            realistische Verläufe und Details, die mit keiner anderen Technik möglich sind.
        </p>
        <p>
            Das Ergebnis: Designs, die nicht von der Stange kommen. Jedes Motiv ist ein Unikat -
            auf deinen Nagel gebracht, in deiner Farbwahl, in deinem Stil.
        </p>
    </section>

    {{-- WAS DU BEKOMMST --}}
    <section class="airbrush-section">
        <h3>Was du bekommst</h3>
        <div class="airbrush-card">
            <p>
                <strong>Individuelle Designs:</strong> Von dezenten Verläufen bis zu aufwendigen Motiven -
                ich setze um, was du dir vorstellst.
            </p>
            <p>
                <strong>Weiche Übergänge:</strong> Farbverläufe, die mit Pinsel oder Gel nicht möglich sind.
            </p>
            <p>
                <strong>Handwerk mit Erfahrung:</strong> 30 Jahre Airbrush, 17 Jahre Nageldesign -
                du bekommst keine Anfängerarbeit.
            </p>
            <p>
                <strong>Unikate:</strong> Dein Design gibt es nur einmal - auf deinen Nägeln.
            </p>
        </div>
    </section>

    {{-- FÜR WEN --}}
    <section class="airbrush-section">
        <h3>Für wen ist Airbrush-Nageldesign?</h3>
        <p>
            Für alle, die mehr wollen als eine Uni-Farbe. Für alle, die ein Design wollen,
            das auffällt - ohne aufdringlich zu sein. Für alle, die Handwerk schätzen
            und bereit sind, für ein Unikat etwas mehr Zeit einzuplanen.
        </p>
        <p>
            Du willst erst sehen, was möglich ist? Schau dir meine Galerie an -
            dort findest du Beispiele aus meiner Arbeit.
            <a href="{{ route('galerie') }}#nageldesign">→ Zur Galerie</a>
        </p>
    </section>

    {{-- CTA --}}
    <section class="airbrush-cta">
        <p><strong>Bereit für ein Design, das es nur einmal gibt?</strong><br>
            Dann sichere dir deinen Termin - ich freue mich auf dein Motiv.</p>
        <a href="{{ route('buchen') }}" class="btn">Termin buchen</a>
        <span class="dank">— dein Steelcitynails-Team</span>
    </section>
@endsection
