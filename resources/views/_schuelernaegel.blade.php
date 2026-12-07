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
    </style>
@endsection

@section('content')
    {{-- <div class="standard-section-left"> --}}
    <div>
        <h1 style="display: none;">Schülernägel</h1>
        <h2>Schülernägel</h2>

        <p>
            * Schülernägel 20€. <br>
            Warum ist da ein Sternchen dran? <br>
            Du bist Schüler,
            Azubi oder Student ohne eigenes Einkommen, dann gelten die 20€.
        </p>
        <p>
            Du zahlst erst dann den normalen Preis, wenn du ein eigenes Einkommen hast. <br> &nbsp;
        </p>
        <p>
            Hast du ein eigenes Einkommen,
            weil du Umschüler bist oder neben deinem Beruf studierst,
            dann gelten die normalen Preise.<br>
            <span class="dank">Wir bitten um Verständnis.</span>
        </p>
        <p>&nbsp;<br>&nbsp;</p>
        <p>
            PS: Du möchtes trotz eigenem Einkommen günstige Nägel? <br>
            Trau dir was zu, buche <a href="{{ route('crazynails') }}" class="spezial_card_link">Crazy Nails</a>. Du
            bekommst großartige Nägel für 20€.
        </p>
    </div>
@endsection
