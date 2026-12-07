@extends('layouts.app')

@section('title', 'Nagelkauer')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt,
    Nagelkauer-Kur 45€*.')

@section('styles')
    <style>
        .nagelkauer_kontainer {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: flex-start;
            margin: 0.5rem;
            margin-bottom: 2rem;
            padding: 1rem;
            border-radius: 0.5rem;
            background-color: #ffffff50;

            .card_nagelkauerverlaengerung {
                display: flex;
                flex-direction: column;
                justify-content: flex-start;
                align-items: flex-start;
                margin: 0.5rem;
                padding: 1rem;
                border-radius: 0.5rem;
                background-color: #ffffff50;
                font-size: 0.9rem;
                font-weight: normal;
                border-left: 3px solid var(--color-border);

                .card_nagelkauerverlaengerung_title {
                    font-size: 1.2rem;
                    font-weight: bold;
                    margin-bottom: 0.5rem;
                }
            }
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
            font-weight: normal;
            line-height: 1.3;
        }
    </style>
@endsection

@section('content')
    {{-- <div class="standard-section-left"> --}}
    <div>
        <h1 style="display: none;">Nagelkauer</h1>
        <h2>Nagelkauer</h2>

        <h3>Kurzfristige Lösung</h3>
        <div class="nagelkauer_kontainer">
            <p>
                Du möchtest vorübergehend schöne Nägel haben, aber du bist Nagelkauer?<br>
                Dann bieten wir dir eine Nagelkauerverlängerung an.
            </p>
            <div class="card_nagelkauerverlaengerung">
                <span class="card_nagelkauerverlaengerung_title">Nagelkauerverlängerung</span>
                <p>Diese ist aufwendiger als eine normale Nagelverlängerung,
                    da wir die Nägel aufwendig vorbereiten müssen.
                </p>
                <p>
                    Je nach noch vorhandener Nagelstruktur,
                    müssen wir einschätzen wie weit die Nägel überhaupt noch gefahrlos verlängern werden können. <br>
                    Erfahrungsgemäß ist aber eine Verlängerung bis zu 2mm über dem Finger in den meisten Fällen möglich.
                </p>
                <p>Du solltest für die Behandlung 2 bis 2,5 Stunden einplanen.</p>
            </div>
            <p>Für diese Dienstleistung berechnen wir 45€.<br>
                <span class="mini">
                    (Unifarbenes Gel inklusive, French oder Nailart exklusive.)
                </span>
            </p>
        </div>

        <h3>Langfristige Lösung</h3>
        <div class="nagelkauer_kontainer">
            <p>
                Du möchtest langfristig schöne Nägel haben, dann hilft dir unsere Nagelkauer-Kur!
            </p>
            <p>
                Für die erste Behandlung bekommst du eine Nagelkauerverlängerung.
            </p>
            <div class="card_nagelkauerverlaengerung">
                <span class="card_nagelkauerverlaengerung_title">Nagelkauerverlängerung</span>
                <p>Diese ist aufwendiger als eine normale Nagelverlängerung,
                    da wir die Nägel aufwendig vorbereiten müssen.
                </p>
                <p>
                    Je nach noch vorhandener Nagelstruktur,
                    müssen wir einschätzen wie weit die Nägel überhaupt noch gefahrlos verlängern werden können. <br>
                    Erfahrungsgemäß ist aber eine Verlängerung bis zu 2mm über dem Finger in den meisten Fällen möglich.
                </p>
                <p>Du solltest für die Behandlung 2 bis 2,5 Stunden einplanen.</p>
            </div>
            <p>Für diese Dienstleistung berechnen wir 45€.<br>
                <span class="mini">
                    (Unifarbenes Gel inklusive, French oder Nailart exklusive.)
                </span>
            </p>
            <div class="card_nagelkauerverlaengerung">
                <span class="card_nagelkauerverlaengerung_title">Nagelkauer-Kur</span>
                <p>Die Nagelkauer-Kur ist eine <b>langfristige</b> Lösung für Nagelkauer. <br>
                    Wir werden dir helfen deine Nägel wieder gesund zu bekommen.
                </p>
                <p>
                    Zusätzlich zur Erstbehandlung vereinbaren wir mit dir einen Terminplan, <br>
                    der auf deine Bedürfnisse abgestimmt ist.
                </p>
                <p>
                    Wir empfehlen dir <b>4 bis 8 Termine</b> im Abstand von ca. <b>14 Tagen</b>. <br>
                    Bei jedem Termin werden die Nägel kontrolliert und nach Bedarf nachmodelliert. <br>
                    Wir werden dir auch Tipps geben, wie du deine Nägel pflegen kannst, damit sie nicht wieder abbrechen.
                    <br>
                    Wir werden dich auch motivieren, damit du die Kur durchhältst und deine Nägel wieder gesund werden. <br>
                </p>
            </div>
            <p>
                Bei jedem dieser Termine berechnen wir 20€ für die Nachmodellage. <br>
                <span class="mini">
                    (Unifarbenes Gel inklusive, French oder Nailart exklusive.)
                </span>
            </p>
            <p>&nbsp;</p>
            <p>
                Dieses einmalig günstige Angebot bieten wir,
                weil wir wirklich helfen wollen langfristig schöne Nägel zu bekommen. <br>
            </p>
            <p>&nbsp;<br>&nbsp;</p>


            <p>PS. Wir behalten und vor die Kur abzubrechen wenn wir den Erfolg der Kur wegen
                dem nicht einhalten von Terminen, ungeeignetem Gebrauch der Nägel,
                absichtlicher Beschädigung oder anderem gefährdet sehen.
                <span class="dank">Wir bitten um Verständnis.</span>
            </p>
        </div>

    </div>
@endsection
