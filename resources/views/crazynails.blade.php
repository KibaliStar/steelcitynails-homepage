@extends('layouts.app')

@section('title', 'Crazy Nails - Du wählst die Farbe, ich mache das Design')

@section('description',
    'Crazy Nails bei Steelcitynails Eisenhüttenstadt: Du sagst mir deine Lieblingsfarbe, ich mache
    daraus ein erstklassiges Design. Einmalig 20 €.')

@section('styles')
    <style>
        .crazy-hero {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: center;
            max-width: 1270px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            background: #ffffff50;
            border-radius: 0.9rem;
        }

        .crazy-hero__text h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.1;
            margin: 0 0 1rem;
        }

        .crazy-hero__lead {
            font-size: 1.15rem;
            line-height: 1.6;
            margin: 0 0 1.5rem;
        }

        .crazy-price {
            display: inline-block;
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-h2);
            border: 2px solid var(--color-h2);
            border-radius: 999px;
            padding: 0.35rem 1.4rem;
            margin-bottom: 1.5rem;
        }

        .crazy-hero__image {
            aspect-ratio: 4 / 5;
            background: #f2ece9 center/cover no-repeat;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8a7f7c;
            font-size: 0.95rem;
            text-align: center;
            padding: 1rem;
        }

        .crazy-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .crazy-section h3 {
            font-size: 1.6rem;
            margin: 0 0 1rem;
        }

        .crazy-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.9rem;
        }

        .crazy-list li {
            position: relative;
            padding-left: 1.8rem;
            line-height: 1.6;
        }

        .crazy-list li::before {
            content: "✦";
            position: absolute;
            left: 0;
            color: var(--color-h2);
        }

        .crazy-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
        }

        .crazy-card {
            border: 1px solid #e3dbd8;
            border-radius: 0.9rem;
            padding: 1.4rem;
        }

        .crazy-card h4 {
            margin: 0 0 0.6rem;
            font-size: 1.1rem;
        }

        .crazy-card p {
            margin: 0;
            line-height: 1.55;
        }

        .crazy-card--yes {
            border-color: #c9a7ab;
            background: #fdf7f7;
        }

        .crazy-card--no {
            background: #fafafa;
        }

        .crazy-cta {
            text-align: center;
            padding: 3rem 1.5rem;
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff50;
            border-radius: 0.9rem;
        }

        .crazy-cta p {
            font-size: 1.15rem;
            margin: 0 0 1.5rem;
        }

        .crazy-signature {
            display: block;
            text-align: right;
            font-family: 'Satisfy', cursive;
            font-weight: 300;
            font-style: italic;
            color: var(--color-h2);
            font-size: 1.2rem;
            margin-top: 1rem;
        }

        .price_list {
            display: flex;
            flex-direction: column;
            width: 100%;
            justify-content: flex-start;
            align-items: flex-start;

            .price_list_artikel {
                display: flex;
                flex-direction: column;
                width: 100%;
                justify-content: start-flex;
                align-items: start-flex;
                margin: 1rem 0;

                .price-row {
                    display: flex;
                    flex-direction: row;
                    width: 100%;
                    align-items: flex-end;
                    gap: 0.25rem;

                    .price-row__name,
                    .price-row__price {
                        flex: 0 0 auto;
                        line-height: 1.2;
                        font-family: 'Playfair Display', serif;
                        font-size: var(--text-h4);
                        color: var(--color-h2);
                    }

                    .price-row__line {
                        flex: 1 1 auto;
                        border-bottom: 2px dotted currentColor;
                        opacity: 0.4;
                        margin-bottom: 0.2em;
                        /* hebt die Linie auf Höhe der Textunterkante */
                    }
                }

                .artikel_text {
                    font-size: calc(var(--text-base) * 0.8);
                }
            }
        }

        @media (max-width: 767px) {
            .crazy-hero {
                grid-template-columns: 1fr;
                padding: 2rem 1.2rem;
            }

            .crazy-hero__image {
                order: -1;
                aspect-ratio: 1 / 1;
            }

            .crazy-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <h1 style="display: none;">Crazy Nails - Du wählst die Farbe, ich mache das Design</h1>
    <h2>Crazy Nails</h2>
    {{-- HERO --}}
    <section class="crazy-hero">
        <div class="crazy-hero__text">
            <h3>Du wählst die Farbe.<br>Ich mache das Design.</h3>
            <p class="crazy-hero__lead">
                Crazy Nails ist meine einmalige Aktion: Du sagst mir deine Lieblingsfarbe -
                ich mache daraus ein erstklassiges Design, das du dir selbst nie ausgesucht hättest.
                Weil ich zeigen will, was 17 Jahre Nageldesign können.
            </p>
            <div class="price_list">
                <div class="price_list_artikel">
                    <div class="price-row">
                        <span class="price-row__name">Crazy Nails</span>
                        <span class="price-row__line"></span>
                        <span class="price-row__price">20€</span>
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('buchen') }}" class="btn">Jetzt Termin buchen</a>
            </div>
        </div>
        <div class="crazy-hero__image" style="background-image: url('{{ asset('images/Nageldesign6.jpg') }}');">
        </div>
    </section>

    {{-- WARUM DIESE AKTION --}}
    <section class="crazy-section">
        <h3>Warum mache ich das?</h3>
        <p>
            Ganz einfach: Die meisten Kundinnen wählen immer dieselben Designs - und das ist schade.
            Ich will zeigen, was in deinen Nägeln steckt, wenn ich freie Hand habe.
            Also: Du sagst mir deine Farbe, ich mache daraus ein Design, das auffällt.
            Du bekommst die Fotos - und ich bekomme eine neue Arbeit für meine Galerie.
        </p>
    </section>

    {{-- WAS DU BEKOMMST --}}
    <section class="crazy-section">
        <h3>Was du bekommst</h3>
        <ul class="crazy-list">
            <li><strong>Deine Farbe, mein Design:</strong> Du sagst, welche Farbe dir gefällt - den Rest übernehme ich.</li>
            <li><strong>5-10 mm Überlänge:</strong> Damit das Design wirklich wirkt.</li>
            <li><strong>Fotos inklusive:</strong> Professionelle Aufnahmen für dein Social Media - du bekommst sie auch.
            </li>
            <li><strong>20 € - einmalig:</strong> Kein Rabatt, kein Lockangebot. Ein fairer Preis für ein Design, das du
                sonst nicht bekommst.</li>
        </ul>
    </section>

    {{-- FÜR WEN --}}
    <section class="crazy-section">
        <h3>Für wen ist Crazy Nails?</h3>
        <div class="crazy-cards">
            <div class="crazy-card crazy-card--yes">
                <h4>Richtig für dich, wenn …</h4>
                <p>du offen für Überraschungen bist und mir vertraust. Du gibst die Kontrolle ab - und bekommst ein Design,
                    das dich umhaut.</p>
            </div>
            <div class="crazy-card crazy-card--no">
                <h4>Nichts für dich, wenn …</h4>
                <p>du kurze oder dezente Nägel willst. Dann bist du bei meinen klassischen Designs besser aufgehoben.
                    <a href="{{ route('galerie') }}#nageldesign">→ Zur Galerie</a>
                </p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="crazy-cta">
        <p><strong>Bereit für Crazy?</strong><br>Dann sichere dir deinen Termin - die Aktion ist begrenzt.</p>
        <a href="{{ route('buchen') }}" class="btn">Termin buchen</a>
        <span class="crazy-signature">— dein Steelcitynails-Team</span>
    </section>
@endsection
