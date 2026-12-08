@extends('layouts.app')

@section('title', 'Anfrage / Kontaktformular')

@section('description',
    'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, du suchst Kontakt zu uns?
    Hier findest du unser Kontaktformular, Teile deine Wünsche und Vorstellungen mit uns.')

@section('styles')
    <style>
        .anfrageformular {
            margin: 1rem auto;
            width: var(--contentWidth);

            h1 {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
            }

            p.einleitung {
                font-size: 0.95rem;
                color: #555;
                margin-bottom: 1.5rem;
            }
        }

        fieldset.tab-content {
            padding: 15px;
            border: 2px solid var(--color-border);
            border-radius: 6px;
            background: var(--color-faqfieldset);
            margin: 0;

            legend {
                display: none;
            }

            h2 {
                font-size: 1.2rem;
                margin-top: 0;
                margin-bottom: 15px;
            }
        }

        .form-group {
            margin-bottom: 12px;
            display: flex;
            flex-direction: column;

            label {
                font-weight: bold;
                margin-bottom: 4px;
                font-size: 0.85rem;
            }

            input,
            select,
            textarea {
                padding: 8px;
                border: 1px solid var(--color-border);
                border-radius: 4px;
                font-family: inherit;
                font-size: 0.95rem;
                width: 100%;
                box-sizing: border-box;
                max-width: 100%;
            }

            textarea {
                resize: vertical;
                min-height: 80px;
            }

            small {
                font-size: 0.75rem;
                color: #666;
                margin-top: 4px;
            }
        }

        .form-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            width: 100%;

            .form-group {
                flex: 1 1 100%;
                min-width: 0;
            }

            @media (min-width: 600px) {
                .form-group {
                    flex: 1 1 calc(50% - 12px);
                }
            }
        }

        .form-group.checkbox-group {
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            text-align: left;

            input[type="checkbox"] {
                width: auto;
                margin: 0;
            }

            label {
                margin-bottom: 0;
                font-weight: normal;
                font-size: 0.85rem;
                text-align: left;
            }
        }

        .erfolgsmeldung {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }

        .fehlermeldung {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;

            ul {
                margin: 0;
                padding-left: 20px;
            }
        }

        hr.trennlinie {
            margin: 15px 0;
            border: 0;
            border-top: 1px solid var(--color-border);
            opacity: 0.5;
        }

        p.pflicht-hinweis {
            font-size: 0.8rem;
            color: #666;
            margin: 10px 0;
        }

        .hp-field {
            position: absolute;
            left: -9999px;
            top: -9999px;
            opacity: 0;
            height: 0;
            width: 0;
            overflow: hidden;
            z-index: -1;
        }
    </style>
@endsection

@section('content')
    <div class="anfrageformular">
        <h1>Kontaktformular</h1>
        <p class="einleitung">Teile uns deine Wünsche und Vorstellungen mit – wir melden uns bei dir.</p>

        @if (session('success'))
            <div class="erfolgsmeldung">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="fehlermeldung">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kontakt.senden') }}" method="POST">
            @csrf

            {{-- HONEYPOT --}}
            <div class="hp-field" aria-hidden="true">
                <label for="website">Bitte lassen Sie dieses Feld leer</label>
                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
            </div>

            {{-- ZEITSTEMPEL --}}
            <input type="hidden" name="form_start_time" id="form_start_time" value="{{ time() }}">

            <p class="pflicht-hinweis">
                Mit * markierte Felder sind Pflichtfelder (Name & Telefonnummer).
                Alle anderen Angaben helfen uns bei der Bearbeitung.
            </p>

            <fieldset class="tab-content">
                <h2>Deine Anfrage</h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="vorname">Vorname *</label>
                        <input id="vorname" type="text" name="vorname" value="{{ old('vorname') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="nachname">Nachname *</label>
                        <input id="nachname" type="text" name="nachname" value="{{ old('nachname') }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">E-Mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label for="telefon">Telefonnummer *</label>
                        <input id="telefon" type="tel" name="telefon" value="{{ old('telefon') }}" required>
                    </div>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" name="schueler_azubi_student" id="schueler_azubi_student" value="1">
                    <label for="schueler_azubi_student">Ich bin Schüler, Azubi, Student</label>
                </div>

                <hr class="trennlinie">

                <div class="form-group">
                    <label for="nachricht">Deine Nachricht</label>
                    <textarea id="nachricht" name="nachricht" rows="4">{{ old('nachricht') }}</textarea>
                </div>
            </fieldset>
            <div style="width: 100%; display: flex; flex-direction: row; align-items: center; justify-content: center;">
                <button type="submit" class="btn">Anfrage absenden</button>
            </div>
        </form>
    </div>
@endsection
