@extends('layouts.app')

@section('title', 'Nagelkauer - Kurzfristig schön oder langfristig gesund')

@section('description',
    'Nagelkauer bei Steelcitynails Eisenhüttenstadt: Nagelkauerverlängerung ab 45 € oder die
    Nagelkauer-Kur für dauerhaft gesunde Nägel.')

@section('styles')
    <style>
        .nagelkauer-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: center;
            max-width: 1270px;
            margin: 0 auto;
            padding: 3rem 1.5rem;

            img {
                width: 100%;
                aspect-ratio: 4 / 5;
                object-fit: cover;
                object-position: right center;
                border-radius: 1rem;
                display: block;
            }
        }

        .kurz_vs_lang {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            max-width: var(contentWidth);
            margin: 0 auto;
            padding: 0;

            .kurz_vs_lang_kontainer {
                background: #ffffff50;
                width: calc(var(--contentWidth) / 2);
                border-radius: 0.9rem;
                margin: 0.5rem;
                padding: 1.5rem;
                text-align: left;

                h3 {
                    font-size: var(--text-h4);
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
            }
        }

        .nk-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem;

            >div {
                background: #ffffff50;
                border-radius: 0.9rem;
                padding: 1.5rem;
                margin-top: 1rem;
                margin-left: 2rem;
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
        }

        .nk-abschluss-section {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .nk-price-row {
            display: flex;
            justify-content: space-between;
            padding: 0.35rem 0;
            border-bottom: 1px dotted #d9cfcc;

            &:last-of-type {
                border-bottom: 0;
                font-weight: 700;
                padding-top: 0.6rem;
                margin-top: 0.3rem;
                border-top: 2px solid #c9a7ab;
            }
        }

        .nk-cta {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem 1.5rem;
            max-width: 700px;
            margin: 1rem auto;
            background: #ffffff50;
            border-radius: 0.9rem;
        }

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

        .mini {
            font-size: 0.8rem;
            color: #6b6360;
        }

        @media (max-width: 767px) {

            .nagelkauer-hero,
            .nagelkauer-ways {
                grid-template-columns: 1fr;
            }

            .nagelkauer-hero img {
                order: -1;
                aspect-ratio: 1 / 1;
            }

            .kurz_vs_lang {
                grid-template-columns: 1fr;

                .kurz_vs_lang_kontainer {
                    width: var(--contentWidth);

                    h3 {
                        font-size: var(--text-h3);
                    }
                }
            }
        }

        @media (min-width: 1024px) {
            .kurz_vs_lang {
                grid-template-columns: 1fr 1fr;

                .kurz_vs_lang_kontainer {

                    h3 {
                        font-size: var(--text-h3);
                    }
                }
            }
        }
    </style>
@endsection

@section('content')
    <h1 style="display: none;">Nagelkauer - Kurzfristig schön oder langfristig gesund</h1>
    <h2>Nagelkauer</h2>

    <section class="nagelkauer-hero">
        <div>
            <h3>Nagelkauer?</h3>
            <h4>Wir helfen dir - kurz oder lang.</h4>
            <p>
                Ob du nur vorübergehend schöne Nägel willst oder deine Nägel dauerhaft gesund bekommen möchtest:
                Wir haben den passenden Weg für dich. Beide starten mit einer Nagelkauerverlängerung -
                der Unterschied liegt darin, wie es danach weitergeht.
            </p>
            <p>&nbsp;</p>
            <a href="{{ route('buchen') }}" class="btn">Jetzt Termin buchen</a>
        </div>
        <img src="{{ asset('images/Nageldesign11.jpg') }}" alt="Nagelkauer-Behandlung, Nageldesign bei Steelcitynails">
    </section>

    <section class="kurz_vs_lang">
        <div class="kurz_vs_lang_kontainer">
            <h2>Kurzfristig:</h2>
            <h3>Nagelkauerverlängerung</h3>
            <p>Ein Termin, ca. 2-2,5 Stunden. Verlängerung bis ca. 2 mm über den Finger.</p>
            <p>Unifarbenes Gel inklusive.</p>
            <div class="price_list">
                <div class="price_list_artikel">
                    <div class="price-row">
                        <span class="price-row__name">Nagelkauerverlängerung</span>
                        <span class="price-row__line"></span>
                        <span class="price-row__price">45€</span>
                    </div>
                </div>
            </div>
            <p>&nbsp;<br>&nbsp;</p>
            <p><a href="{{ route('buchen') }}" class="btn">Termin buchen</a></p>
        </div>
        <div class="kurz_vs_lang_kontainer">
            <h2>Langfristig:</h2>
            <h3>Die Nagelkauer-Kur</h3>
            <p>Erstbehandlung 45 €, danach 4-8 Nachmodellagen à 20 € im Rhythmus von ca. 14 Tagen.</p>
            <p>Pflege-Tipps und Motivation inklusive.</p>

            <div class="price_list_artikel">
                <div class="price-row">
                    <span class="price-row__name">Nagelkauerverlängerung</span>
                    <span class="price-row__line"></span>
                    <span class="price-row__price">45€</span>
                </div>
                <div class="price-row">
                    <span class="price-row__name">Folge-Termin</span>
                    <span class="price-row__line"></span>
                    <span class="price-row__price">20€</span>
                </div>
            </div>
            <p>&nbsp;<br>&nbsp;</p>
            <p><a href="{{ route('buchen') }}" class="btn">Kur starten</a></p>
        </div>
    </section>

    <section class="nk-section">
        <h3>Die Nagelkauerverlängerung im Detail</h3>
        <p>
            Egal welchen Weg du wählst - am Anfang steht immer die Nagelkauerverlängerung.<br>
            Sie ist aufwendiger als eine normale Nagelverlängerung,<br>
            weil wir deine Nägel besonders sorgfältig vorbereiten müssen.
        </p>
        <div>
            <h4>Die Behandlung</h4>
            <p>
                Je nachdem, wie viel Nagelstruktur noch vorhanden ist, müssen wir einschätzen,<br>
                wie weit wir deine Nägel überhaupt gefahrlos verlängern können.
            </p>
            <p>
                Erfahrungsgemäß ist eine Verlängerung bis ca. <strong>2 mm über den Finger</strong>
                in den meisten Fällen möglich.
            </p>
            <p>Für die Behandlung solltest du <strong>2 bis 2,5 Stunden</strong> einplanen.</p>
        </div>
    </section>

    <section class="nk-section">
        <h3>Die Nagelkauer-Kur im Detail</h3>
        <p>
            Die Kur ist unsere <strong>langfristige Lösung</strong>. Wir helfen dir,
            deine Nägel wieder gesund zu bekommen - und dass sie es bleiben.
        </p>
        <div>
            <h4>So läuft die Kur ab</h4>
            <p>
                Zusätzlich zur Erstbehandlung vereinbaren wir mit dir einen Terminplan,
                der auf deine Bedürfnisse abgestimmt ist.
            </p>
            <p>
                Wir empfehlen <strong>4 bis 8 Termine im Abstand von ca. 14 Tagen</strong>.
                Bei jedem Termin kontrollieren wir deine Nägel und modellieren sie nach Bedarf nach.
            </p>
            <p>
                Du bekommst von uns Pflege-Tipps, damit deine Nägel nicht wieder abbrechen -
                und wir motivieren dich, damit du die Kur durchhältst.
            </p>
        </div>

        <div>
            <h4>Was die Kur kostet</h4>
            <div class="price_list_artikel">
                <div class="price-row">
                    <span class="price-row__name">Nagelkauerverlängerung</span>
                    <span class="price-row__line"></span>
                    <span class="price-row__price">45€</span>
                </div>
                <div class="price-row">
                    <span class="price-row__name">Folge-Termin</span>
                    <span class="price-row__line"></span>
                    <span class="price-row__price">20€</span>
                </div>
            </div>
            <p class="mini">Unifarbenes Gel inklusive - French oder Nailart gegen Aufpreis.</p>
        </div>
    </section>

    <section class="nk-abschluss-section">
        <div>
            <h4>Damit die Kur funktioniert</h4>
            <p>
                Die Kur lebt von Regelmäßigkeit. Wenn Termine wiederholt nicht eingehalten werden
                oder die Nägel absichtlich belastet werden, müssen wir die Kur leider abbrechen.
                Das klingt streng - ist aber fair, damit deine Nägel wirklich gesund werden.
            </p>
        </div>
        <div>
            <h4>Warum ist die Kur so günstig?</h4>
            <p>
                Dieses einmalig günstige Angebot machen wir, weil wir wirklich helfen wollen,
                langfristig schöne Nägel zu bekommen. Wir investieren Zeit und Geduld -
                und du investierst Regelmäßigkeit.
            </p>
        </div>
    </section>

    <section class="nk-cta">
        <p><strong>Bereit für gesunde Nägel?</strong><br>Dann sichere dir deinen Termin für die Erstbehandlung.</p>
        <a href="{{ route('buchen') }}" class="btn">Termin buchen</a>
        <span class="dank">— dein Steelcitynails-Team</span>
    </section>
@endsection
