<?php
defined('ABSPATH') || exit;

define('PV_VERSION', '1.0.0');
define('PV_DIR',     get_template_directory());
define('PV_URI',     get_template_directory_uri());

/* ============================================================
   SUPORTE AO TEMA
   ============================================================ */
function pv_setup() {
    load_theme_textdomain('placasveiculos', PV_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ]);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-style');

    register_nav_menus([
        'primary' => __('Menu Principal', 'placasveiculos'),
        'footer'  => __('Menu Rodapé',   'placasveiculos'),
    ]);

    add_image_size('pv-card',  600, 400, true);
    add_image_size('pv-thumb', 800, 500, true);
    add_image_size('pv-hero', 1400, 700, true);
}
add_action('after_setup_theme', 'pv_setup');

/* ============================================================
   SCRIPTS E ESTILOS
   ============================================================ */
function pv_enqueue_assets() {
    wp_enqueue_style(
        'pv-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@700;800;900&display=swap',
        [],
        null
    );

    wp_enqueue_style('pv-style', get_stylesheet_uri(), ['pv-fonts'], PV_VERSION);

    wp_enqueue_style('pv-main', PV_URI . '/assets/css/main.css', ['pv-style'], PV_VERSION);

    wp_enqueue_script('pv-main', PV_URI . '/assets/js/main.js', [], PV_VERSION, true);

    wp_localize_script('pv-main', 'pvData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('pv_nonce'),
        'siteUrl' => get_site_url(),
    ]);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'pv_enqueue_assets');

/* ============================================================
   SIDEBAR
   ============================================================ */
function pv_register_sidebars() {
    register_sidebar([
        'name'          => __('Barra Lateral', 'placasveiculos'),
        'id'            => 'sidebar-main',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer – Coluna 1', 'placasveiculos'),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'pv_register_sidebars');

/* ============================================================
   CUSTOMIZER – HELPER
   ============================================================ */

/**
 * Registra um setting + control de texto de forma compacta.
 *
 * @param WP_Customize_Manager $c
 * @param string               $id
 * @param string               $label
 * @param string               $section
 * @param string               $default
 * @param string               $type     'text' | 'textarea' | 'url'
 */
function pv_field(WP_Customize_Manager $c, string $id, string $label, string $section, string $default, string $type = 'text'): void {
    $sanitize = match ($type) {
        'textarea' => 'sanitize_textarea_field',
        'url'      => 'esc_url_raw',
        default    => 'sanitize_text_field',
    };

    $c->add_setting($id, [
        'default'           => $default,
        'sanitize_callback' => $sanitize,
        'transport'         => 'postMessage',
    ]);
    $c->add_control($id, [
        'label'   => $label,
        'section' => $section,
        'type'    => $type,
    ]);
}

/* ============================================================
   CUSTOMIZER – REGISTRO PRINCIPAL
   ============================================================ */
function pv_customizer(WP_Customize_Manager $wp_customize): void {

    /* ----------------------------------------------------------
       PANEL: Conteúdo do Site
       ---------------------------------------------------------- */
    $wp_customize->add_panel('pv_content', [
        'title'    => __('🏠 Conteúdo do Site', 'placasveiculos'),
        'priority' => 25,
    ]);

    /* ==========================================================
       SEÇÃO: Empresa (contato global)
       ========================================================== */
    $wp_customize->add_section('pv_company', [
        'title'    => __('🏢 Informações da Empresa', 'placasveiculos'),
        'priority' => 10,
    ]);

    pv_field($wp_customize, 'pv_phone',    'Telefone / WhatsApp',   'pv_company', '(11) 9 9999-9999');
    pv_field($wp_customize, 'pv_email',    'E-mail de Contato',     'pv_company', 'contato@placasveiculos.com.br');
    pv_field($wp_customize, 'pv_address',  'Endereço',              'pv_company', 'Rua das Placas, 100 – São Paulo, SP');
    pv_field($wp_customize, 'pv_whatsapp', 'Link WhatsApp (wa.me)', 'pv_company', 'https://wa.me/5511999999999', 'url');

    /* ==========================================================
       SEÇÃO: Hero
       ========================================================== */
    $wp_customize->add_section('pv_hero', [
        'title'    => __('🦸 Seção Hero', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 10,
    ]);

    pv_field($wp_customize, 'pv_hero_badge', 'Texto do Badge',  'pv_hero', 'Padrão Mercosul Oficial · Autorizado DENATRAN');
    pv_field($wp_customize, 'pv_hero_title', 'Título Principal', 'pv_hero', 'Placas Veiculares Mercosul com Qualidade e Agilidade');
    pv_field($wp_customize, 'pv_hero_sub',   'Subtítulo',        'pv_hero',
        'Fabricamos placas para carros e motos seguindo o padrão Mercosul com tecnologia de ponta, entrega rápida e total conformidade com o DENATRAN.',
        'textarea');

    // Fotos das placas no Hero (substituem o mockup CSS quando preenchidas)
    foreach ([
        'pv_hero_plate_car_img'  => 'Foto da Placa – Carro (substitui mockup)',
        'pv_hero_plate_moto_img' => 'Foto da Placa – Moto (substitui mockup)',
    ] as $setting_id => $setting_label) {
        $wp_customize->add_setting($setting_id, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $setting_id, [
            'label'       => $setting_label,
            'description' => __('Deixe em branco para exibir a placa animada em CSS.', 'placasveiculos'),
            'section'     => 'pv_hero',
        ]));
    }

    // Estatísticas
    $stats = [
        ['pv_hero_stat1_n', 'Estatística 1 – Número',  'pv_hero', '50k+'],
        ['pv_hero_stat1_l', 'Estatística 1 – Legenda',  'pv_hero', 'Placas Entregues'],
        ['pv_hero_stat2_n', 'Estatística 2 – Número',  'pv_hero', '10+'],
        ['pv_hero_stat2_l', 'Estatística 2 – Legenda',  'pv_hero', 'Anos de Mercado'],
        ['pv_hero_stat3_n', 'Estatística 3 – Número',  'pv_hero', '98%'],
        ['pv_hero_stat3_l', 'Estatística 3 – Legenda',  'pv_hero', 'Clientes Satisfeitos'],
    ];
    foreach ($stats as [$id, $label, $section, $default]) {
        pv_field($wp_customize, $id, $label, $section, $default);
    }

    /* ==========================================================
       SEÇÃO: Diferenciais
       ========================================================== */
    $wp_customize->add_section('pv_features', [
        'title'    => __('⭐ Diferenciais', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 20,
    ]);

    pv_field($wp_customize, 'pv_features_tag',      'Tag da Seção',  'pv_features', 'Por que nos escolher');
    pv_field($wp_customize, 'pv_features_title',    'Título',        'pv_features', 'Diferenciais que nos destacam no mercado');
    pv_field($wp_customize, 'pv_features_subtitle', 'Subtítulo',     'pv_features',
        'Combinamos tecnologia de ponta, experiência e atendimento de excelência para entregar a melhor placa veicular do mercado.',
        'textarea');

    // Faixa de selos (6 itens)
    $badge_defaults = [
        1 => ['🛡️', 'Autorizado DENATRAN'],
        2 => ['✅', 'Padrão Mercosul'],
        3 => ['🏭', 'Fabricação Própria'],
        4 => ['🚀', 'Entrega Expressa'],
        5 => ['🔒', '100% Seguro'],
        6 => ['🇧🇷', 'Produto Nacional'],
    ];
    foreach ($badge_defaults as $n => [$icon, $text]) {
        pv_field($wp_customize, "pv_badge_{$n}_icon", "Selo {$n} – Ícone (emoji)", 'pv_features', $icon);
        pv_field($wp_customize, "pv_badge_{$n}_text", "Selo {$n} – Texto",         'pv_features', $text);
    }

    // Cards de diferenciais (4 itens)
    $feat_defaults = [
        1 => ['🏆', 'Qualidade Certificada',    'Materiais de alta durabilidade com tratamento UV e resistência às intempéries. Garantia de fábrica em todos os produtos.'],
        2 => ['⚡', 'Produção Ágil',            'Processo automatizado que garante entrega em 24h. Atendemos grandes volumes sem abrir mão da qualidade.'],
        3 => ['🔒', '100% Regularizado',         'Todas as placas seguem rigorosamente as normas Mercosul e DENATRAN. Documentação completa inclusa.'],
        4 => ['🚚', 'Entrega em Todo Brasil',    'Enviamos para qualquer estado. Embalagem reforçada para garantir que sua placa chegue perfeita.'],
    ];
    foreach ($feat_defaults as $n => [$icon, $title, $desc]) {
        pv_field($wp_customize, "pv_feature_{$n}_icon",  "Diferencial {$n} – Ícone",    'pv_features', $icon);
        pv_field($wp_customize, "pv_feature_{$n}_title", "Diferencial {$n} – Título",   'pv_features', $title);
        pv_field($wp_customize, "pv_feature_{$n}_desc",  "Diferencial {$n} – Descrição",'pv_features', $desc, 'textarea');
    }

    /* ==========================================================
       SEÇÃO: Produtos
       ========================================================== */
    $wp_customize->add_section('pv_products', [
        'title'    => __('📦 Produtos', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 30,
    ]);

    pv_field($wp_customize, 'pv_products_tag',      'Tag da Seção', 'pv_products', 'Nossos Produtos');
    pv_field($wp_customize, 'pv_products_title',    'Título',       'pv_products', 'Placas para todos os veículos');
    pv_field($wp_customize, 'pv_products_subtitle', 'Subtítulo',    'pv_products',
        'Linha completa de placas veiculares Mercosul para carros, motos e veículos especiais, com personalização disponível.',
        'textarea');

    $prod_defaults = [
        1 => [
            'badge'    => 'Mais Vendido',
            'category' => 'Carro / Utilitário',
            'title'    => 'Placa Mercosul para Carro',
            'desc'     => 'Placa padrão Mercosul para automóveis, seguindo todas as especificações do DENATRAN. Alumínio premium com impressão UV de alta definição.',
        ],
        2 => [
            'badge'    => '',
            'category' => 'Motocicleta',
            'title'    => 'Placa Mercosul para Moto',
            'desc'     => 'Placa Mercosul no formato menor, específica para motocicletas. Resistente a vibração, intempéries e desbotamento.',
        ],
        3 => [
            'badge'    => 'Premium',
            'category' => 'Especial / Premium',
            'title'    => 'Placa Edição Especial',
            'desc'     => 'Para veículos que merecem destaque. Placas com acabamento diferenciado, disponíveis em variações autorizadas pelo DETRAN.',
        ],
    ];
    foreach ($prod_defaults as $n => $p) {
        pv_field($wp_customize, "pv_product_{$n}_badge",    "Produto {$n} – Badge (deixe em branco para ocultar)", 'pv_products', $p['badge']);
        pv_field($wp_customize, "pv_product_{$n}_category", "Produto {$n} – Categoria",   'pv_products', $p['category']);
        pv_field($wp_customize, "pv_product_{$n}_title",    "Produto {$n} – Título",      'pv_products', $p['title']);
        pv_field($wp_customize, "pv_product_{$n}_desc",     "Produto {$n} – Descrição",   'pv_products', $p['desc'], 'textarea');

        // Foto do produto (substitui mockup da placa na área visual)
        $wp_customize->add_setting("pv_product_{$n}_img", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "pv_product_{$n}_img", [
            'label'       => "Produto {$n} – Foto da Placa",
            'description' => __('Substitui o mockup CSS. Deixe em branco para manter a animação.', 'placasveiculos'),
            'section'     => 'pv_products',
        ]));
    }

    /* ==========================================================
       SEÇÃO: Como Funciona
       ========================================================== */
    $wp_customize->add_section('pv_howto', [
        'title'    => __('🔄 Como Funciona', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 40,
    ]);

    pv_field($wp_customize, 'pv_howto_tag',      'Tag da Seção', 'pv_howto', 'Processo simples');
    pv_field($wp_customize, 'pv_howto_title',    'Título',       'pv_howto', 'Como funciona o pedido');
    pv_field($wp_customize, 'pv_howto_subtitle', 'Subtítulo',    'pv_howto',
        'Em apenas 4 passos simples você recebe sua placa Mercosul homologada, onde estiver no Brasil.',
        'textarea');
    pv_field($wp_customize, 'pv_howto_btn',      'Texto do Botão', 'pv_howto', 'Iniciar meu Pedido Agora');

    $step_defaults = [
        1 => ['Solicitação',  'Entre em contato pelo WhatsApp ou formulário e informe os dados do seu veículo.'],
        2 => ['Documentação', 'Envie o CRLV e documentos do proprietário. Verificamos tudo rapidamente.'],
        3 => ['Fabricação',   'Sua placa é produzida em nossa fábrica com equipamentos de última geração.'],
        4 => ['Entrega',      'Entregamos em todo o Brasil. Retire em nossa loja ou receba em casa com segurança.'],
    ];
    foreach ($step_defaults as $n => [$title, $desc]) {
        pv_field($wp_customize, "pv_step_{$n}_title", "Passo {$n} – Título",    'pv_howto', $title);
        pv_field($wp_customize, "pv_step_{$n}_desc",  "Passo {$n} – Descrição", 'pv_howto', $desc, 'textarea');
    }

    /* ==========================================================
       SEÇÃO: Sobre
       ========================================================== */
    $wp_customize->add_section('pv_about', [
        'title'    => __('ℹ️ Sobre a Empresa', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 50,
    ]);

    pv_field($wp_customize, 'pv_about_tag',          'Tag da Seção',       'pv_about', 'Nossa História');
    pv_field($wp_customize, 'pv_about_title',        'Título',             'pv_about', 'Tradição e inovação em placas veiculares');
    pv_field($wp_customize, 'pv_about_lead',         'Texto Destaque',     'pv_about',
        'Somos especializados na fabricação de placas veiculares Mercosul, com mais de 10 anos de experiência atendendo revendedoras, despachantes e pessoas físicas em todo o Brasil.',
        'textarea');
    pv_field($wp_customize, 'pv_about_body',         'Texto Complementar', 'pv_about',
        'Nossa fábrica utiliza tecnologia de impressão UV de alta resolução, garantindo legibilidade, durabilidade e conformidade total com as normas vigentes do DENATRAN e Resolução CONTRAN.',
        'textarea');
    pv_field($wp_customize, 'pv_about_badge_number', 'Badge – Número',     'pv_about', '+10');
    pv_field($wp_customize, 'pv_about_badge_label',  'Badge – Legenda',    'pv_about', 'Anos fabricando placas');

    // Imagem da seção Sobre
    $wp_customize->add_setting('pv_about_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'pv_about_image', [
        'label'   => 'Foto da Empresa / Fábrica',
        'section' => 'pv_about',
    ]));

    // Lista de itens (5 itens)
    $about_items = [
        1 => 'Fábrica própria com equipamentos de última geração',
        2 => 'Capacidade de produção de 500+ placas por dia',
        3 => 'Materiais certificados e de procedência garantida',
        4 => 'Atendimento personalizado para empresas e revendas',
        5 => 'Rastreabilidade completa de cada placa produzida',
    ];
    foreach ($about_items as $n => $default) {
        pv_field($wp_customize, "pv_about_item_{$n}", "Item da lista {$n}", 'pv_about', $default);
    }

    /* ==========================================================
       SEÇÃO: Depoimentos
       ========================================================== */
    $wp_customize->add_section('pv_testimonials', [
        'title'    => __('💬 Depoimentos', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 60,
    ]);

    pv_field($wp_customize, 'pv_testimonials_tag',      'Tag da Seção', 'pv_testimonials', 'Depoimentos');
    pv_field($wp_customize, 'pv_testimonials_title',    'Título',       'pv_testimonials', 'O que nossos clientes dizem');
    pv_field($wp_customize, 'pv_testimonials_subtitle', 'Subtítulo',    'pv_testimonials',
        'Mais de 50 mil clientes já confiaram em nós. Veja o que eles têm a dizer.',
        'textarea');

    $test_defaults = [
        1 => [
            'text'   => 'Serviço impecável! Recebi a placa do meu carro em 24h, perfeita, com toda a documentação. Recomendo sem hesitar.',
            'name'   => 'Carlos Silva',
            'role'   => 'Proprietário de veículo, SP',
            'avatar' => 'CS',
        ],
        2 => [
            'text'   => 'Trabalho como despachante e são meu fornecedor de placas há 5 anos. Qualidade constante, entrega pontual e atendimento excelente.',
            'name'   => 'Ana Rodrigues',
            'role'   => 'Despachante, MG',
            'avatar' => 'AR',
        ],
        3 => [
            'text'   => 'Placa da minha moto chegou em perfeito estado, embalagem ótima. O processo pelo WhatsApp foi super rápido e prático.',
            'name'   => 'Marcos Pereira',
            'role'   => 'Motociclista, RJ',
            'avatar' => 'MP',
        ],
    ];
    foreach ($test_defaults as $n => $t) {
        pv_field($wp_customize, "pv_testimonial_{$n}_text",   "Depoimento {$n} – Texto",         'pv_testimonials', $t['text'], 'textarea');
        pv_field($wp_customize, "pv_testimonial_{$n}_name",   "Depoimento {$n} – Nome",          'pv_testimonials', $t['name']);
        pv_field($wp_customize, "pv_testimonial_{$n}_role",   "Depoimento {$n} – Cargo / Cidade",'pv_testimonials', $t['role']);
        pv_field($wp_customize, "pv_testimonial_{$n}_avatar", "Depoimento {$n} – Iniciais",      'pv_testimonials', $t['avatar']);
    }

    /* ==========================================================
       SEÇÃO: CTA
       ========================================================== */
    $wp_customize->add_section('pv_cta', [
        'title'    => __('📣 Chamada para Ação (CTA)', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 70,
    ]);

    pv_field($wp_customize, 'pv_cta_title',    'Título',    'pv_cta', 'Pronto para solicitar sua placa Mercosul?');
    pv_field($wp_customize, 'pv_cta_subtitle', 'Subtítulo', 'pv_cta',
        'Entre em contato agora pelo WhatsApp e receba seu orçamento em minutos. Atendemos carros, motos e frotas.',
        'textarea');
    pv_field($wp_customize, 'pv_cta_btn_wa',      'Botão WhatsApp',         'pv_cta', 'Falar no WhatsApp');
    pv_field($wp_customize, 'pv_cta_btn_contact', 'Botão Formulário',       'pv_cta', 'Formulário de Contato');

    /* ==========================================================
       SEÇÃO: Contato
       ========================================================== */
    $wp_customize->add_section('pv_contact_section', [
        'title'    => __('📞 Seção de Contato', 'placasveiculos'),
        'panel'    => 'pv_content',
        'priority' => 80,
    ]);

    pv_field($wp_customize, 'pv_contact_tag',          'Tag da Seção',             'pv_contact_section', 'Fale Conosco');
    pv_field($wp_customize, 'pv_contact_title',        'Título',                   'pv_contact_section', 'Entre em contato');
    pv_field($wp_customize, 'pv_contact_subtitle',     'Subtítulo',                'pv_contact_section',
        'Estamos prontos para atender seu pedido. Escolha o canal de contato de sua preferência.',
        'textarea');
    pv_field($wp_customize, 'pv_contact_form_title',   'Formulário – Título',      'pv_contact_section', 'Envie uma mensagem');
    pv_field($wp_customize, 'pv_contact_form_subtitle','Formulário – Descrição',   'pv_contact_section', 'Preencha o formulário e entraremos em contato em até 2 horas.');

    /* ==========================================================
       SEÇÃO: Cores – COMPLETO
       ========================================================== */
    $wp_customize->add_section('pv_colors', [
        'title'       => __('🎨 Cores do Tema', 'placasveiculos'),
        'description' => __('Todas as cores usadas no tema. Cada alteração é refletida em tempo real no preview ao lado.', 'placasveiculos'),
        'priority'    => 40,
    ]);

    $colors = [
        // Cores principais
        'pv_color_primary'      => ['Azul Principal (botões, header)',    '#003087'],
        'pv_color_primary_dark' => ['Azul Escuro (fundo hero, footer)',   '#001a4d'],
        'pv_color_accent'       => ['Dourado / Destaque (badges, CTA)',   '#FFD700'],
        'pv_color_accent_dark'  => ['Dourado Escuro (hover do destaque)', '#e6c200'],
        // Cores de texto
        'pv_color_text'         => ['Texto Principal',                    '#2C2C2C'],
        'pv_color_text_light'   => ['Texto Secundário / Suave',           '#5a6a7e'],
        // Cores de superfície
        'pv_color_light'        => ['Fundo Claro (seções alternadas)',    '#F4F6F8'],
        'pv_color_gray'         => ['Cinza (ícones, meta)',               '#8a9bb0'],
        'pv_color_border'       => ['Bordas e Divisórias',                '#e2e8f0'],
        'pv_color_success'      => ['Sucesso (mensagens positivas)',      '#10b981'],
    ];

    foreach ($colors as $id => [$label, $default]) {
        $wp_customize->add_setting($id, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, [
            'label'   => $label,
            'section' => 'pv_colors',
        ]));
    }

    /* ==========================================================
       SELECTIVE REFRESH – Partials por seção
       ========================================================== */
    $partials = [
        'pv_partial_hero' => [
            'selector'            => '#inicio',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/hero'),
            'settings'            => [
                'pv_hero_badge', 'pv_hero_title', 'pv_hero_sub',
                'pv_hero_stat1_n', 'pv_hero_stat1_l',
                'pv_hero_stat2_n', 'pv_hero_stat2_l',
                'pv_hero_stat3_n', 'pv_hero_stat3_l',
                'pv_hero_plate_car_img', 'pv_hero_plate_moto_img',
            ],
        ],
        'pv_partial_features' => [
            'selector'            => '#diferenciais-wrap',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/features'),
            'settings'            => array_merge(
                ['pv_features_tag', 'pv_features_title', 'pv_features_subtitle'],
                array_map(fn($n) => "pv_badge_{$n}_icon",   [1,2,3,4,5,6]),
                array_map(fn($n) => "pv_badge_{$n}_text",   [1,2,3,4,5,6]),
                array_map(fn($n) => "pv_feature_{$n}_icon",  [1,2,3,4]),
                array_map(fn($n) => "pv_feature_{$n}_title", [1,2,3,4]),
                array_map(fn($n) => "pv_feature_{$n}_desc",  [1,2,3,4])
            ),
        ],
        'pv_partial_products' => [
            'selector'            => '#produtos',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/products'),
            'settings'            => array_merge(
                ['pv_products_tag', 'pv_products_title', 'pv_products_subtitle'],
                array_map(fn($n) => "pv_product_{$n}_badge",    [1,2,3]),
                array_map(fn($n) => "pv_product_{$n}_category", [1,2,3]),
                array_map(fn($n) => "pv_product_{$n}_title",    [1,2,3]),
                array_map(fn($n) => "pv_product_{$n}_desc",     [1,2,3]),
                array_map(fn($n) => "pv_product_{$n}_img",      [1,2,3])
            ),
        ],
        'pv_partial_howto' => [
            'selector'            => '#como-funciona',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/how-it-works'),
            'settings'            => array_merge(
                ['pv_howto_tag', 'pv_howto_title', 'pv_howto_subtitle', 'pv_howto_btn'],
                array_map(fn($n) => "pv_step_{$n}_title", [1,2,3,4]),
                array_map(fn($n) => "pv_step_{$n}_desc",  [1,2,3,4])
            ),
        ],
        'pv_partial_about' => [
            'selector'            => '#sobre',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/about'),
            'settings'            => array_merge(
                [
                    'pv_about_tag', 'pv_about_title', 'pv_about_lead', 'pv_about_body',
                    'pv_about_badge_number', 'pv_about_badge_label', 'pv_about_image',
                ],
                array_map(fn($n) => "pv_about_item_{$n}", [1,2,3,4,5])
            ),
        ],
        'pv_partial_testimonials' => [
            'selector'            => '#depoimentos',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/testimonials'),
            'settings'            => array_merge(
                ['pv_testimonials_tag', 'pv_testimonials_title', 'pv_testimonials_subtitle'],
                array_map(fn($n) => "pv_testimonial_{$n}_text",   [1,2,3]),
                array_map(fn($n) => "pv_testimonial_{$n}_name",   [1,2,3]),
                array_map(fn($n) => "pv_testimonial_{$n}_role",   [1,2,3]),
                array_map(fn($n) => "pv_testimonial_{$n}_avatar", [1,2,3])
            ),
        ],
        'pv_partial_cta' => [
            'selector'            => '#cta',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/cta'),
            'settings'            => ['pv_cta_title', 'pv_cta_subtitle', 'pv_cta_btn_wa', 'pv_cta_btn_contact'],
        ],
        'pv_partial_contact' => [
            'selector'            => '#contato',
            'container_inclusive' => true,
            'render_callback'     => fn() => get_template_part('template-parts/contact'),
            'settings'            => [
                'pv_contact_tag', 'pv_contact_title', 'pv_contact_subtitle',
                'pv_contact_form_title', 'pv_contact_form_subtitle',
                'pv_phone', 'pv_email', 'pv_address', 'pv_whatsapp',
            ],
        ],
    ];

    foreach ($partials as $id => $args) {
        $wp_customize->selective_refresh->add_partial($id, $args);
    }
}
add_action('customize_register', 'pv_customizer');

/* ============================================================
   CUSTOMIZER PREVIEW – carrega JS de live preview
   ============================================================ */
function pv_customizer_preview_js(): void {
    wp_enqueue_script(
        'pv-customizer-preview',
        PV_URI . '/inc/customizer-preview.js',
        ['customize-preview'],
        PV_VERSION,
        true
    );
}
add_action('customize_preview_init', 'pv_customizer_preview_js');

/* ============================================================
   CSS DINÂMICO – TODAS as cores do Customizer
   ============================================================ */
function pv_customizer_css(): void {
    $map = [
        '--color-primary'      => ['pv_color_primary',      '#003087'],
        '--color-primary-dark' => ['pv_color_primary_dark', '#001a4d'],
        '--color-accent'       => ['pv_color_accent',       '#FFD700'],
        '--color-accent-dark'  => ['pv_color_accent_dark',  '#e6c200'],
        '--color-text'         => ['pv_color_text',         '#2C2C2C'],
        '--color-text-light'   => ['pv_color_text_light',   '#5a6a7e'],
        '--color-light'        => ['pv_color_light',        '#F4F6F8'],
        '--color-gray'         => ['pv_color_gray',         '#8a9bb0'],
        '--color-border'       => ['pv_color_border',       '#e2e8f0'],
        '--color-success'      => ['pv_color_success',      '#10b981'],
    ];

    $rules = [];
    foreach ($map as $var => [$mod, $default]) {
        $val = get_theme_mod($mod, $default);
        if ($val !== $default) {
            $rules[] = $var . ':' . esc_attr($val);
        }
    }

    if ($rules) {
        echo '<style id="pv-custom-colors">:root{' . implode(';', $rules) . '}</style>' . "\n";
    }
}
add_action('wp_head', 'pv_customizer_css');

/* ============================================================
   AJAX – FORMULÁRIO DE CONTATO
   ============================================================ */
function pv_handle_contact(): void {
    check_ajax_referer('pv_nonce', 'nonce');

    $name    = sanitize_text_field($_POST['name']    ?? '');
    $email   = sanitize_email($_POST['email']         ?? '');
    $phone   = sanitize_text_field($_POST['phone']   ?? '');
    $type    = sanitize_text_field($_POST['type']    ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        wp_send_json_error(['msg' => 'Preencha todos os campos obrigatórios.']);
    }

    if (!is_email($email)) {
        wp_send_json_error(['msg' => 'E-mail inválido.']);
    }

    $to      = get_theme_mod('pv_email', get_option('admin_email'));
    $subject = sprintf('[PlacasVeículos] Contato de %s', $name);
    $body    = sprintf("Nome: %s\nE-mail: %s\nTelefone: %s\nTipo: %s\n\n%s", $name, $email, $phone, $type, $message);
    $headers = ['Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>"];

    wp_send_json_success(wp_mail($to, $subject, $body, $headers)
        ? ['msg' => 'Mensagem enviada com sucesso! Em breve entraremos em contato.']
        : ['msg' => 'Erro ao enviar. Tente novamente ou nos contate pelo WhatsApp.']
    );
}
add_action('wp_ajax_pv_contact',        'pv_handle_contact');
add_action('wp_ajax_nopriv_pv_contact', 'pv_handle_contact');

/* ============================================================
   HELPERS
   ============================================================ */
function pv_whatsapp_url(string $message = ''): string {
    $base = get_theme_mod('pv_whatsapp', 'https://wa.me/5511999999999');
    return $message ? $base . '?text=' . rawurlencode($message) : $base;
}

function pv_phone(): string    { return esc_html(get_theme_mod('pv_phone',   '(11) 9 9999-9999')); }
function pv_email(): string    { return esc_html(get_theme_mod('pv_email',   'contato@placasveiculos.com.br')); }
function pv_address(): string  { return esc_html(get_theme_mod('pv_address', 'Rua das Placas, 100 – São Paulo, SP')); }

/** Retorna o valor de um theme_mod escapado para HTML. */
function pv_mod(string $key, string $default = ''): string {
    return esc_html(get_theme_mod($key, $default));
}

/** Retorna ícone SVG inline. */
function pv_icon(string $name): string {
    $icons = [
        'check'    => '<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>',
        'phone'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.09 7.8 19.79 19.79 0 01.07 4.18 2 2 0 012.06 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.18 9.91a16 16 0 006.91 6.91l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>',
        'email'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'location' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'star'     => '<svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>',
        'shield'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'truck'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'award'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
        'zap'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    ];
    return $icons[$name] ?? '';
}
