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
    // Google Fonts
    wp_enqueue_style(
        'pv-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@700;800;900&display=swap',
        [],
        null
    );

    // Estilos principais
    wp_enqueue_style(
        'pv-style',
        get_stylesheet_uri(),
        ['pv-fonts'],
        PV_VERSION
    );

    // CSS personalizado extra
    wp_enqueue_style(
        'pv-main',
        PV_URI . '/assets/css/main.css',
        ['pv-style'],
        PV_VERSION
    );

    // JS principal
    wp_enqueue_script(
        'pv-main',
        PV_URI . '/assets/js/main.js',
        [],
        PV_VERSION,
        true
    );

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
   PERSONALIZAÇÃO (CUSTOMIZER)
   ============================================================ */
function pv_customizer(WP_Customize_Manager $wp_customize) {

    // Seção de informações da empresa
    $wp_customize->add_section('pv_company', [
        'title'    => __('Informações da Empresa', 'placasveiculos'),
        'priority' => 30,
    ]);

    $fields = [
        'pv_phone'    => ['label' => 'Telefone / WhatsApp', 'default' => '(11) 9 9999-9999'],
        'pv_email'    => ['label' => 'E-mail de Contato',   'default' => 'contato@placasveiculos.com.br'],
        'pv_address'  => ['label' => 'Endereço',            'default' => 'Rua das Placas, 100 – São Paulo, SP'],
        'pv_whatsapp' => ['label' => 'Link WhatsApp',       'default' => 'https://wa.me/5511999999999'],
        'pv_hero_title' => ['label' => 'Título do Hero',    'default' => 'Placas Veiculares Mercosul com Qualidade e Agilidade'],
        'pv_hero_sub'   => ['label' => 'Subtítulo do Hero', 'default' => 'Fabricamos placas para carros e motos seguindo o padrão Mercosul com tecnologia de ponta, entrega rápida e total conformidade com o DENATRAN.'],
    ];

    foreach ($fields as $id => $args) {
        $wp_customize->add_setting($id, [
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label'   => $args['label'],
            'section' => 'pv_company',
            'type'    => 'text',
        ]);
    }

    // Seção de cores
    $wp_customize->add_section('pv_colors', [
        'title'    => __('Cores do Tema', 'placasveiculos'),
        'priority' => 40,
    ]);

    $color_settings = [
        'pv_color_primary' => ['label' => 'Cor Primária',  'default' => '#003087'],
        'pv_color_accent'  => ['label' => 'Cor de Destaque', 'default' => '#FFD700'],
    ];

    foreach ($color_settings as $id => $args) {
        $wp_customize->add_setting($id, [
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, [
            'label'   => $args['label'],
            'section' => 'pv_colors',
        ]));
    }
}
add_action('customize_register', 'pv_customizer');

/* ============================================================
   CSS DINÂMICO DO CUSTOMIZER
   ============================================================ */
function pv_customizer_css() {
    $primary = get_theme_mod('pv_color_primary', '#003087');
    $accent  = get_theme_mod('pv_color_accent',  '#FFD700');

    if ($primary === '#003087' && $accent === '#FFD700') {
        return; // usa variáveis padrão do style.css
    }

    printf(
        '<style id="pv-custom-colors">:root{--color-primary:%s;--color-accent:%s;}</style>',
        esc_attr($primary),
        esc_attr($accent)
    );
}
add_action('wp_head', 'pv_customizer_css');

/* ============================================================
   AJAX – FORMULÁRIO DE CONTATO
   ============================================================ */
function pv_handle_contact() {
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
    $body    = sprintf(
        "Nome: %s\nE-mail: %s\nTelefone: %s\nTipo de Placa: %s\n\nMensagem:\n%s",
        $name, $email, $phone, $type, $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(['msg' => 'Mensagem enviada com sucesso! Em breve entraremos em contato.']);
    } else {
        wp_send_json_error(['msg' => 'Erro ao enviar. Tente novamente ou nos contate pelo WhatsApp.']);
    }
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

function pv_phone(): string {
    return esc_html(get_theme_mod('pv_phone', '(11) 9 9999-9999'));
}

function pv_email(): string {
    return esc_html(get_theme_mod('pv_email', 'contato@placasveiculos.com.br'));
}

function pv_address(): string {
    return esc_html(get_theme_mod('pv_address', 'Rua das Placas, 100 – São Paulo, SP'));
}

/* Exibe um ícone SVG inline */
function pv_icon(string $name): string {
    $icons = [
        'check'    => '<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>',
        'phone'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.09 7.8 19.79 19.79 0 01.07 4.18 2 2 0 012.06 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.18 9.91a16 16 0 006.91 6.91l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>',
        'email'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'location' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'whatsapp' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
        'star'     => '<svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>',
        'shield'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'truck'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'award'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
        'clock'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'users'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>',
        'zap'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    ];

    return $icons[$name] ?? '';
}
