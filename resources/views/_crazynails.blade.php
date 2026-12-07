@extends('layouts.app')

@section('title', 'Crazy Nails')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt,
    Crazy Nails 20€*.')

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
    </style>
@endsection

@section('content')
    {{-- <div class="standard-section-left"> --}}
    <div>
        <h1 style="display: none;">Crazy Nails</h1>
        <h2>Crazy Nails</h2>

        <p>
            * Crazy Nails 20€. <br>
            Warum ist da ein Sternchen dran? <br>
            Weil nicht alles Crazy genug ist.
        </p>
        <p>&nbsp;</p>
        <p>
            Für unseren Social Media Auftritt möchten wir gerne Nägel machen, die sich abheben.
        </p>
        <p>
            Du hast eine Vorstellung nach welcher Farbe dir ist? <br>
            Ich mache daraus ein Design das sich sehen lassen kann.
        </p>
        <p>
            Die Nägel werden ca. 5 bis 10 mm über die Fingerspitze hinaus modelliert,<br>
            damit sie sich von den normalen Nägeln abheben. <br>
            Zum Abschluss werden Fotos von den Nägeln gemacht, die wir für Social Media verwenden dürfen. <br>
            Du bekommst die Fotos von mir, damit du sie auch für dich verwenden kannst.
        </p>
        <p>&nbsp;</p>
        <p>Neugierig? Dann buche Deinen Termin und lass Dich überraschen!</p>
        <p>&nbsp;<br>&nbsp;</p>
        <p>
            Du magst nur kurze oder dezente Nägel? Dann ist Crazy Nails nichts für dich.
            <span class="dank">Wir bitten um Verständnis.</span>
        </p>
    </div>
@endsection
