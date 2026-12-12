@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $primary = $c['PRIMARY_COLOR'] ?? '#C8A46A';
    $accentText = $c['PRIMARY_CONTRAST'] ?? \App\Services\TemplateGeneratorService::contrastColor($primary, '#FFFFFF', '#0B0A09');

    $heroImage = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? '/images/setores/generico-hero.jpg';
    $aboutImage = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImage;
    $servicesImage = $c['MEDIA_SERVICES_IMAGE'] ?? $c['SERVICES_IMAGE'] ?? $heroImage;
    $contactImage = $c['MEDIA_CTA_IMAGE'] ?? $c['CTA_IMAGE'] ?? ($c['GALLERY_IMAGES'][0] ?? $heroImage);
    $logo = $c['LOGO_URL'] ?? null;

    $frames = $c['MEDIA_HERO_FRAMES'] ?? null;
    if (is_string($frames)) {
        $frames = json_decode($frames, true) ?: null;
    }
    if (! is_array($frames) || empty($frames['total'])) {
        $frames = null;
    }
    $poster = $c['MEDIA_HERO_POSTER'] ?? ($frames['poster'] ?? $heroImage);

    $phoneDigits = preg_replace('/\D/', '', (string) ($c['TELEFONE'] ?? $lead?->phone ?? ''));
    if (strlen($phoneDigits) === 10 || strlen($phoneDigits) === 11) {
        $phoneDigits = '55'.$phoneDigits;
    }
    $whatsappNumber = $phoneDigits;
    $whatsappUrl = ! empty($c['WHATSAPP_LINK']) && str_starts_with((string) $c['WHATSAPP_LINK'], 'http')
        ? (string) $c['WHATSAPP_LINK']
        : ($phoneDigits !== '' ? 'https://wa.me/'.$phoneDigits : '#contato');
    $email = trim((string) ($c['EMAIL'] ?? $lead?->email ?? ''));
    $formEmail = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    $address = $c['ENDERECO'] ?? $lead?->address ?? '';

    $title = $c['HERO_TITULO'] ?? ('Conheça a '.$brand);
    $intro = $c['HERO_PARAGRAFO'] ?? ('Atendimento em '.$niche.' com cuidado em cada detalhe.');
    $momento2 = $c['HERO_SUBTITULO'] ?? ($c['HERO_BADGE_TITULO'] ?? $niche);
    $momento3 = $c['CTA_FINAL_TITULO'] ?? 'Vamos conversar sobre o seu projeto.';
    $cta = $c['HERO_BTN_1'] ?? 'Solicitar atendimento';

    $sobreTitulo = $c['SOBRE_TITULO'] ?? ('Sobre a '.$brand);
    $sobreTexto = $c['SOBRE_PARAGRAFO'] ?? $intro;

    $servicosTitulo = $c['SERVICOS_TITULO'] ?? ('O que fazemos em '.$niche);
    $servicos = [];
    for ($i = 1; $i <= 3; $i++) {
        $servicos[] = [
            'titulo' => $c["SERVICO_CARD_{$i}_TITULO"] ?? ($i === 1 ? $niche : 'Atendimento '.$brand),
            'texto' => $c["SERVICO_CARD_{$i}_TEXTO"] ?? 'Atendimento próximo, com escuta e soluções sob medida para o seu caso.',
        ];
    }

    $processo = [];
    for ($i = 1; $i <= 4; $i++) {
        $titulo = trim((string) ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? ''));
        $texto = trim((string) ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? ''));
        if ($titulo !== '') {
            $processo[] = ['titulo' => $titulo, 'texto' => $texto];
        }
    }
    if (empty($processo)) {
        $processo = [
            ['titulo' => 'Conversa inicial', 'texto' => 'Entendemos o seu momento e o que você precisa resolver.'],
            ['titulo' => 'Diagnóstico e proposta', 'texto' => 'Apresentamos o caminho mais adequado, com clareza e sem promessas vazias.'],
            ['titulo' => 'Execução e acompanhamento', 'texto' => 'Acompanhamos cada etapa até a entrega, com contato próximo.'],
        ];
    }

    $contatoTitulo = $c['CTA_FINAL_TITULO'] ?? 'Vamos conversar';
    $contatoTexto = $c['CTA_FINAL_SUBTITULO'] ?? 'Conte o que você precisa. Respondemos pelo WhatsApp ou e-mail.';

    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
    if (in_array(mb_strtolower($registro), ['', 'atendimento certificado'], true)) {
        $registro = '';
    }

    $faqTitulo = $c['FAQ_TITULO'] ?? 'Perguntas Frequentes';
    $faq = [];
    for ($i = 1; $i <= 4; $i++) {
        $pergunta = trim((string) ($c["FAQ_{$i}_PERGUNTA"] ?? ''));
        $resposta = trim((string) ($c["FAQ_{$i}_RESPOSTA"] ?? ''));
        if ($pergunta !== '' && $resposta !== '') {
            $faq[] = ['pergunta' => $pergunta, 'resposta' => $resposta];
        }
    }

    $metaDescription = $c['META_DESCRIPTION'] ?? $intro;
    $year = date('Y');
    $assetVersion = fn (string $path) => is_file(public_path($path)) ? filemtime(public_path($path)) : '1';

    $siteConfig = [
        'nome' => $brand,
        'whatsapp' => [
            'numero' => $whatsappNumber,
            'mensagem' => 'Olá! Vim pelo site da '.$brand.' e gostaria de solicitar um atendimento.',
        ],
        'contato' => [
            'email' => $formEmail ?? '',
            'web3formsChave' => '',
            'assunto' => 'Novo contato pelo site '.$brand,
        ],
        'frames' => $frames,
        'poster' => $poster,
    ];
@endphp
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $brand }} | {{ $niche }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $brand }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ url($poster) }}">
    <meta name="theme-color" content="#0b0a09">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Inter+Tight:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ $poster }}">
    <link rel="stylesheet" href="{{ asset('css/cinematic-skill.css') }}?v={{ $assetVersion('css/cinematic-skill.css') }}">
    <style>
        :root {
            --fundo: #0b0a09;
            --fundo-2: #14120f;
            --texto: #f2ede4;
            --texto-suave: #b9b1a3;
            --acento: {{ $primary }};
            --acento-texto: {{ $accentText }};
            --linha: rgb(242 237 228 / 0.12);
            --painel: rgb(20 18 15 / 0.62);
        }
        .cine-canvas { background-size: cover; background-position: center; }
        .painel--form .form { margin-top: 24px; }
    </style>
</head>
<body>

<header class="topo">
    <a href="#inicio" class="marca" aria-label="{{ $brand }}">
        @if($logo)
            <img src="{{ $logo }}" alt="{{ $brand }}" class="marca-logo">
        @else
            <span class="marca-texto">{{ $brand }}</span>
        @endif
    </a>
    <nav class="menu" aria-label="Seções">
        <a href="#sobre">{{ $c['MENU_3'] ?? 'Sobre' }}</a>
        <a href="#servicos">{{ $c['MENU_1'] ?? 'Serviços' }}</a>
        <a href="#processo">{{ $c['MENU_2'] ?? 'Como funciona' }}</a>
        @if(! empty($faq))
            <a href="#faq">Dúvidas</a>
        @endif
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="menu-cta">Fale conosco</a>
    </nav>
</header>

<main>
    <section id="inicio" class="cine" style="--altura: 420vh">
        <div class="cine-palco">
            <canvas class="cine-canvas" aria-hidden="true" style="background-image:url('{{ $poster }}');"></canvas>
            <div class="cine-vinheta"></div>

            <div class="momento" data-de="0" data-ate="0.28">
                <div class="painel painel--vidro">
                    <h1 class="titulo-abertura">{{ $title }}</h1>
                    <p class="apoio">{{ $intro }}</p>
                </div>
            </div>
            <div class="momento momento--direita" data-de="0.36" data-ate="0.64">
                <div class="painel painel--vidro">
                    <p class="destaque">{{ $momento2 }}</p>
                </div>
            </div>
            <div class="momento momento--centro" data-de="0.72" data-ate="1">
                <div class="painel painel--vidro">
                    <p class="destaque">{{ $momento3 }}</p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="botao">{{ $cta }}</a>
                </div>
            </div>

            <div class="cine-dica" aria-hidden="true"><span></span>role</div>
        </div>
    </section>

    <section id="sobre" class="secao">
        <img class="arte arte--direita" src="{{ $aboutImage }}" alt="" loading="lazy">
        <div class="secao-grade">
            <div class="painel revelar">
                <span class="rotulo">01</span>
                <h2>{{ $sobreTitulo }}</h2>
                <p>{{ $sobreTexto }}</p>
                @if($registro !== '')
                    <p class="registro">{{ $registro }}</p>
                @endif
            </div>
        </div>
    </section>

    <section id="servicos" class="secao secao--larga">
        <img class="arte arte--fundo" src="{{ $servicesImage }}" alt="" loading="lazy">
        <div class="painel painel--cabecalho revelar">
            <span class="rotulo">02</span>
            <h2>{{ $servicosTitulo }}</h2>
        </div>
        <div class="cartoes">
            @foreach($servicos as $servico)
                <article class="painel cartao revelar">
                    <h3>{{ $servico['titulo'] }}</h3>
                    <p>{{ $servico['texto'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section id="processo" class="secao">
        <img class="arte arte--esquerda" src="{{ $aboutImage }}" alt="" loading="lazy">
        <div class="secao-grade secao-grade--direita">
            <div class="painel revelar">
                <span class="rotulo">03</span>
                <h2>{{ $c['PROCESSO_TITULO'] ?? 'Como funciona' }}</h2>
                <ol class="passos">
                    @foreach($processo as $passo)
                        <li><strong>{{ $passo['titulo'] }}</strong><span>{{ $passo['texto'] }}</span></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    @if(! empty($faq))
        <section id="faq" class="secao secao--faq">
            <div class="painel painel--faq revelar">
                <span class="rotulo">04</span>
                <h2>{{ $faqTitulo }}</h2>
                <div class="faq-lista">
                    @foreach($faq as $item)
                        <details class="faq-item">
                            <summary>{{ $item['pergunta'] }}</summary>
                            <p>{{ $item['resposta'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="contato" class="secao secao--contato">
        <img class="arte arte--fundo arte--suave" src="{{ $contactImage }}" alt="" loading="lazy">
        <div class="painel painel--form revelar">
            <span class="rotulo">{{ empty($faq) ? '04' : '05' }}</span>
            <h2>{{ $contatoTitulo }}</h2>
            <p>{{ $contatoTexto }}</p>

            @if($formEmail)
                <form class="form" novalidate>
                    <div class="campo">
                        <label for="f-nome">Nome</label>
                        <input id="f-nome" name="nome" autocomplete="name" required>
                    </div>
                    <div class="campo">
                        <label for="f-email">E-mail</label>
                        <input id="f-email" name="email" type="email" autocomplete="email" required>
                    </div>
                    <div class="campo">
                        <label for="f-tel">WhatsApp</label>
                        <input id="f-tel" name="telefone" type="tel" autocomplete="tel" inputmode="tel" required>
                    </div>
                    <div class="campo campo--inteiro">
                        <label for="f-msg">Como podemos ajudar?</label>
                        <textarea id="f-msg" name="mensagem" rows="4"></textarea>
                    </div>
                    <input type="text" name="_honey" class="pote" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <button type="submit" class="botao campo--inteiro">Enviar</button>
                    <p class="form-status campo--inteiro" role="status" aria-live="polite"></p>
                </form>
            @else
                <p style="margin-top:18px;">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="botao">{{ $cta }}</a>
                </p>
            @endif
        </div>
    </section>
</main>

<footer class="rodape">
    <div class="painel rodape-painel">
        @if($logo)
            <img src="{{ $logo }}" alt="{{ $brand }}" class="marca-logo">
        @else
            <span class="marca-texto">{{ $brand }}</span>
        @endif
        <span>{{ $address ?: $niche }}</span>
        <span>© {{ $year }} {{ $brand }}</span>
    </div>
</footer>

<a class="whats" target="_blank" rel="noopener" aria-label="Conversar no WhatsApp" href="{{ $whatsappUrl }}">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.4.7 4.7 1.9 6.7L3 29l6.9-2.1c1.9 1 4 1.6 6.1 1.6 7 0 12.7-5.6 12.7-12.6S23 3 16 3Zm0 23.1c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-4.1 1.2 1.3-4-.3-.4a10.4 10.4 0 0 1-1.6-5.6C5.5 9.8 10.2 5.2 16 5.2s10.5 4.6 10.5 10.4S21.8 26.1 16 26.1Zm5.8-7.8c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.3-.5-2.5-1.6-.9-.8-1.6-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.4c.2.2 2.4 3.6 5.7 5 .8.4 1.4.6 1.9.7.8.3 1.6.2 2.2.1.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4Z"/></svg>
</a>

<script>window.SITE = @json($siteConfig);</script>
<script src="{{ asset('js/cinematic-skill.js') }}?v={{ $assetVersion('js/cinematic-skill.js') }}"></script>
@include('gerador-template.partials.universal-polish')
</body>
</html>
