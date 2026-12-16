@extends('layouts.app')

@section('title', 'Kontakt')

@section('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt, so kannst du mit uns in Kontakt treten.')

@section('content')
    <div class="standard-section">
        <h2>Kontakt</h2>
        @include('partials.card_kontakt')
    </div>
@endsection

<link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
<script type="module">
    import {
        createChat
    } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

    createChat({
        webhookUrl: 'https://n8n.trinkbecherdepot.de/webhook/ae127411-aaa5-45d8-8400-3ea8f2f2e525/chat',
        showWelcomeScreen: false,
        initialMessages: ['Hallo! Wie kann ich dir helfen?'],
        i18n: {
            de: {
                title: 'Nagelstudio',
                subtitle: 'Frag uns alles',
                footer: '',
                getStarted: 'Neue Konversation',
                inputPlaceholder: 'Deine Frage...',
            },
        },
    });
</script>
