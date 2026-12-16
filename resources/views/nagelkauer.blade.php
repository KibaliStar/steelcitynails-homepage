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

    <section class="nk-section">
    <h3>Nagelkauerkur bei Instagram</h3>
    <p>Ich habe einen sehr schönen Beitrag auf Instagram gefunden und einen Repost in meinem Insatgram Account geteilteilt.<br>
    Hier könnt ihr eich den Betrag ansehen.<br>
    Vielen Dank @double_beauty_school für diesen tollen Beitrag.</p>
    <p>&nbsp;</p>
    <blockquote class="instagram-media" data-instgrm-captioned
        data-instgrm-permalink="https://www.instagram.com/p/Dg7Qlc4oBgc/?utm_source=ig_embed&amp;utm_campaign=loading"
        data-instgrm-version="14"
        style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);">
        <div style="padding:16px;"> <a
                href="https://www.instagram.com/p/Dg7Qlc4oBgc/?utm_source=ig_embed&amp;utm_campaign=loading"
                style=" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;"
                target="_blank">
                <div style=" display: flex; flex-direction: row; align-items: center;">
                    <div
                        style="background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;">
                    </div>
                    <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center;">
                        <div
                            style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;">
                        </div>
                        <div
                            style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;">
                        </div>
                    </div>
                </div>
                <div style="padding: 19% 0;"></div>
                <div style="display:block; height:50px; margin:0 auto 12px; width:50px;"><svg width="50px" height="50px"
                        viewBox="0 0 60 60" version="1.1" xmlns="https://www.w3.org/2000/svg"
                        xmlns:xlink="https://www.w3.org/1999/xlink">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-511.000000, -20.000000)" fill="#000000">
                                <g>
                                    <path
                                        d="M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631">
                                    </path>
                                </g>
                            </g>
                        </g>
                    </svg></div>
                <div style="padding-top: 8px;">
                    <div
                        style=" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;">
                        Sieh dir diesen Beitrag auf Instagram an</div>
                </div>
                <div style="padding: 12.5% 0;"></div>
                <div style="display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;">
                    <div>
                        <div
                            style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);">
                        </div>
                        <div
                            style="background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;">
                        </div>
                        <div
                            style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);">
                        </div>
                    </div>
                    <div style="margin-left: 8px;">
                        <div
                            style=" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;">
                        </div>
                        <div
                            style=" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)">
                        </div>
                    </div>
                    <div style="margin-left: auto;">
                        <div
                            style=" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);">
                        </div>
                        <div
                            style=" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);">
                        </div>
                        <div
                            style=" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);">
                        </div>
                    </div>
                </div>
                <div
                    style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;">
                    <div
                        style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;">
                    </div>
                    <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;">
                    </div>
                </div>
            </a>
            <p
                style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; line-height:17px; margin-bottom:0; margin-top:8px; overflow:hidden; padding:8px 0 7px; text-align:center; text-overflow:ellipsis; white-space:nowrap;">
                <a href="https://www.instagram.com/p/Dg7Qlc4oBgc/?utm_source=ig_embed&amp;utm_campaign=loading"
                    style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:normal; line-height:17px; text-decoration:none;"
                    target="_blank">Ein Beitrag geteilt von ✨️Steelcitynails✨️ (@steelcitynails)</a></p>
        </div>
    </blockquote>
    <script async src="//www.instagram.com/embed.js"></script>
    </section>
@endsection
