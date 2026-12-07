@extends('layouts.app')

@section('title', 'Bewertung')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, hier kannst du eine Google Bewertung für
    unser Studio abgeben.')

@section('styles')
    <style>
        .bewertungsdiv {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 90%;
            margin: 1rem auto;
            padding: 1rem;
            border-radius: 0.66rem;
            background-color: #FFFFFF50;
            p {
                margin: 2rem auto 0rem auto;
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
    </style>
@endsection

@section('content')
    <div class="standard-section">
        <h1 style="display: none;">Hier kannst du unser Studio bewerten</h1>
        <h2>Bewertung</h2>
        <h3>Hier kannst du unser Studio bewerten</h3>

        <div class="bewertungsdiv">
            <h4>
                Hier kannst du eine Google Bewertung für unser Nagelstudio abgeben.
            </h4>
            <p>
                Wie würden uns sehr über eine positive Bewertung freuen, da dies uns hilft, unser Studio zu verbessern und
                anderen
                Kunden zu zeigen, dass wir ein vertrauenswürdiges Nagelstudio sind.
                <span class="dank">Vielen Dank für deine Unterstützung!</span>
            </p>
            <p>
                Solltest du einmal nicht zu frieden sein, kontaktiere uns bitte direkt, damit wir das Problem lösen können,
                bevor du eine Bewertung abgibst. <br>
                Wir möchten sicherstellen, dass jeder Kunde mit unserem Service zufrieden ist.
                <span class="dank">Auch dafür Vielen Dank</span>
            </p>
            <p>Du kannst uns auch direkt über den folgenden Link bewerten:</p>
            <a href="https://g.page/r/CWl73Yo2nm00EBM/review" target="_blank" class="btn" rel="noopener noreferrer">Bewertung
                abgeben</a>
            <p>Oder scanne den QR-Code unten, um direkt zur Bewertungsseite zu gelangen:</p>
            <div class="qrcontainer" id="qr-container">
                <div class="qr-image-wrapper" id="qr-trigger" title="Klicken zum Vergrößern">
                    <x-steelcitynails_bewertung_qr />
                </div>
            </div>
            {{-- <div class="qrcontainer" id="qr-container">
                <div class="qr-image-wrapper" id="qr-trigger" title="Klicken zum Vergrößern">
                    <x-bumblebeetattoo_bewertung_qr />
                </div>
            </div> --}}

        </div>

    </div>

@endsection
