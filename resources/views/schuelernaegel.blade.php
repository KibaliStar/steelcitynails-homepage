@extends('layouts.app')

@section('title', 'Schülernägel')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt,
    Schülernägel 20€*.')

@section('styles')
    <style>
        .dank {
            display: block;
            width: 100%;
            text-align: right;
            color: var(--color-h2);
            font-size: 1.2rem;
            line-height: 1.3;
            margin: 0rem auto;
            padding-right: 2rem;
            font-family: 'Satisfy', cursive;
            font-weight: 300;
            font-style: italic;
            overflow-wrap: break-word;
            word-wrap: break-word;
            min-width: 0;
            max-width: 100%;
            white-space: normal;
        }

        .hero {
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
                object-position: right center;
                border-radius: 1rem;
                display: block;
            }
        }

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
                    font-size: 1rem;
                    color: var(--color-text-primaer);
                }

                .price-row__price {
                    font-size: 1.2rem;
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

        @media (max-width: 767px) {
            .hero {
                grid-template-columns: 1fr;

                img {
                    order: -1;
                    aspect-ratio: 1 / 1;
                }
            }
        }
    </style>
@endsection

@section('content')
    <h1 style="display: none;">Schülernägel</h1>
    <h2>Schülernägel</h2>

    <h3>20 € - für Schüler, Azubis und Studierende.</h3>
    <section class="hero">
        <div>
            <p>
                Du bist Schüler, Azubi oder Student?<br>
                Dann bekommst du deine Nägel bei uns für 20 €.
                <br>&nbsp;
            </p>
            <div class="price_list">
                <div class="price_list_artikel">
                    <div class="price-row">
                        <span class="price-row__name">Schülernägel</span>
                        <span class="price-row__line"></span>
                        <span class="price-row__price">20€</span>
                    </div>
                </div>
            </div>
            <p>&nbsp;</p>
            <p>
                <a href="{{ route('buchen') }}" class="btn">Jetzt Termin buchen</a>
            </p>
        </div>
        <img src="{{ asset('images/Bild07.png') }}" alt="Schülernägel bei Steelcitynails">
    </section>

    <section>
        <p>
            Sobald du dein eigenes Geld verdienst, gelten die normalen Preise.
            <br>
            Das gilt auch, wenn du Umschüler bist oder berufsbegleitend studierst.
        </p>
        <p>&nbsp;</p>
        <p>
            Du möchtest trotzdem günstige Nägel?
            Trau dir was zu, buche <a href="{{ route('crazynails') }}" class="spezial_card_link">Crazy Nails</a>.<br>
            Du bekommst großartige Nägel für 20 €.
        </p>
        <p>
            <a href="{{ route('buchen') }}" class="btn">Crazy Nails buchen</a>
        </p>
    </section>

    <p>
        <span class="dank">— dein Steelcitynails-Team</span>
    </p>
@endsection
