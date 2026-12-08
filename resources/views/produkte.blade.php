@extends('layouts.app')

@section('title', 'Unsere Produkte')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, hier findest due eine Auswahl unserer verwendeten Produkte.')

@section('styles')
    <style>
        .product-section {
            display: flex;
            flex-direction: column;

            ul {
                list-style-type: none;
                padding-left: 1.5rem;
                margin-top: 0.5rem;

                li {
                    margin-bottom: 0.5rem;
                    margin-left: 1.5rem;
                }
            }
        }

        .produkt-detail-image {
            display: flex;
            flex-direction: column;
            width: var(--contentWidth);
            justify-content: center;
            align-items: center;
            margin: 2rem 0;

            img {
                width: var(--contentWidth);
                height: 150px;
                border-radius: 0.5rem;
                object-fit: cover;
            }
        }
    </style>
@endsection

@section('content')
    <div class="standard-section-left">
        <h1 style="display: none;">Hier findest due eine Auswahl unserer verwendeten Produkte</h1>
        <h2>Unsere Produkte</h2>
        <div class="produkt-detail-image">
            <img src="{{ asset('images/Nageldesign12.jpg') }}" 
            alt="Nagelstudio Steelcitynails Eisenhüttenstadt"
            style="object-position: 50% 80%;">
        </div>
        <section id="Brands" class="product-section">
            <h4>Unsere Marken</h4>
            <ul>
                <li>Nail:Code</li>
                <li>Toni Colors</li>
                <li>Jolifin</li>
                <li>Emmi Nail</li>
            </ul>
        </section>
        <section id="Colors" class="product-section">
            <h4>Unsere Farben</h4>
            <ul>
                <li>Wir haben eine Auswahl von über 500 Farben, Effekten und Glitzergelen im Sortiment.</li>
            </ul>
        </section>
        <section id="Tools" class="product-section">
            <h4>Unsere Werkzeuge</h4>
            <ul>
                <li>Wir verwenden Einwegpfeilen und Buffer.</li>
                <li>Unsere Edelstahl-Werkzeuge werden sorgfältig gereinigt,desinfiziert und sterilisiert.</li>
            </ul>
        </section>
        <div class="produkt-detail-image">
            <img src="{{ asset('images/MakeUp2.jpg') }}" alt="Nagelstudio Steelcitynails Eisenhüttenstadt">
        </div>
    </div>


@endsection