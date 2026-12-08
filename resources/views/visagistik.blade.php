@extends('layouts.app')

@section('title', 'Visagistik')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, hier erfährst du mehr über Visagistik und
    Make Up.')

@section('styles')
    <style>
        @keyframes bg-scroll {
            from {
                background-position: 30% 50%;
            }

            to {
                background-position: 100% 50%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="standard-section-left">
        <h1 style="display: none;">Visagistik und Make Up</h1>
        <h2>Visagistik und Make Up</h2>
    </div>


    <section id="home-visagistik" class="home-section">
        <div class="home-section-block home-section-block-reverse">
            <div class="bildseite">
                <div class="bg-image-container"
                    style="background-image: url('{{ asset('images/Visagistik_300x300.png') }}'); 
                    background-position: 80% 50%;
                    animation: bg-scroll 90s linear infinite alternate;">
                    <a href="{{ route('galerie') }}#visagistik" class="btn overlay-btn">Zur Galerie</a>
                </div>
            </div>
            <div class="textseite">
                <h2>Visagistik</h2>
                <h3>Preise Visagistik</h3>
                <p class="text-xs font-light">(Ein Auszug)<br> &nbsp;</p>
                Make-up ist Handwerk. Visagistik ist Kunst. Exzellenz ist unser Maßstab.
                <div class="price_list">

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Tages MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">30€</span>
                        </div>
                        <div class="artikel_text">
                            Stylisches MakeUp für jede Gelegenheit bei Tageslicht und für Ihre Top-Fotoaufnahmen.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Abend MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">45€</span>
                        </div>
                        <div class="artikel_text">
                            MakeUp mit kräftigen Kontrasten, ideal für schwächeres Licht.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Probe MakeUp für Hochzeiten</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">30€</span>
                        </div>
                        <div class="artikel_text">
                            Wir findes das MakeUp für Ihre Hochzeit, Liste benötigter Materialien, Bestell-Liste. In unserem
                            Studio.
                        </div>
                    </div>

                    <div class="price_list_artikel">
                        <div class="price-row">
                            <span class="price-row__name">Hochzeits-MakeUp</span>
                            <span class="price-row__line"></span>
                            <span class="price-row__price">55€</span>
                        </div>
                        <div class="artikel_text">
                            Das erprobte Hochzeits-MakeUp bei uns im Studio oder gegen Aufpreis bei Ihnen vor Ort.
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection
