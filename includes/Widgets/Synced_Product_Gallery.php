<?php

namespace ESPG\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Synced_Product_Gallery extends Widget_Base {
    public function get_name(): string {
        return 'espg-synced-product-gallery';
    }

    public function get_title(): string {
        return esc_html__( 'Galería Sincronizada de Producto', 'espg' );
    }

    public function get_icon(): string {
        return 'eicon-product-images';
    }

    public function get_categories(): array {
        return [ 'general' ];
    }

    public function get_keywords(): array {
        return [ 'galeria', 'producto', 'imagenes', 'slider', 'miniaturas', 'gallery' ];
    }

    public function get_style_depends(): array {
        return [ 'espg-widget' ];
    }

    public function get_script_depends(): array {
        return [ 'espg-widget' ];
    }

    protected function is_dynamic_content(): bool {
        return false;
    }

    protected function register_controls(): void {
        $this->register_content_controls();
        $this->register_style_controls();
    }

    private function register_content_controls(): void {
        $this->start_controls_section(
            'section_gallery',
            [
                'label' => esc_html__( 'Galería', 'espg' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label'   => esc_html__( 'Imagen principal', 'espg' ),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'thumbnail_image',
            [
                'label'       => esc_html__( 'Miniatura personalizada', 'espg' ),
                'type'        => Controls_Manager::MEDIA,
                'description' => esc_html__( 'Si la dejas vacía, se usará la imagen principal como miniatura.', 'espg' ),
            ]
        );

        $repeater->add_control(
            'custom_alt',
            [
                'label'       => esc_html__( 'Texto alt', 'espg' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'item_title',
            [
                'label'       => esc_html__( 'Título', 'espg' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'item_description',
            [
                'label' => esc_html__( 'Descripción', 'espg' ),
                'type'  => Controls_Manager::TEXTAREA,
                'rows'  => 3,
            ]
        );

        $repeater->add_control(
            'item_link',
            [
                'label'         => esc_html__( 'Enlace opcional', 'espg' ),
                'type'          => Controls_Manager::URL,
                'label_block'   => true,
                'show_external' => true,
                'placeholder'   => 'https://example.com',
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => esc_html__( 'Imágenes', 'espg' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'item_title' => esc_html__( 'Imagen 1', 'espg' ),
                    ],
                    [
                        'item_title' => esc_html__( 'Imagen 2', 'espg' ),
                    ],
                ],
                'title_field' => '{{{ item_title || "Imagen" }}}',
            ]
        );

        $this->add_responsive_control(
            'main_aspect_ratio',
            [
                'label'   => esc_html__( 'Proporción imagen principal', 'espg' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '1 / 1',
                'options' => [
                    '1 / 1'  => '1:1',
                    '4 / 3'  => '4:3',
                    '3 / 4'  => '3:4',
                    '16 / 9' => '16:9',
                    '3 / 2'  => '3:2',
                    '2 / 3'  => '2:3',
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-main-frame' => '--espg-aspect-ratio: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'show_thumbs',
            [
                'label'        => esc_html__( 'Mostrar miniaturas', 'espg' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Sí', 'espg' ),
                'label_off'    => esc_html__( 'No', 'espg' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_responsive_control(
            'thumbs_visible',
            [
                'label'      => esc_html__( 'Miniaturas visibles', 'espg' ),
                'type'       => Controls_Manager::NUMBER,
                'default'    => 5,
                'min'        => 2,
                'max'        => 8,
                'step'       => 1,
                'condition'  => [
                    'show_thumbs' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-gallery' => '--espg-thumbs-visible: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_size',
            [
                'label'      => esc_html__( 'Tamaño de miniaturas', 'espg' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [
                        'min' => 40,
                        'max' => 140,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 76,
                ],
                'condition'  => [
                    'show_thumbs' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-gallery' => '--espg-thumb-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_alignment',
            [
                'label'   => esc_html__( 'Alineación', 'espg' ),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__( 'Izquierda', 'espg' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Centro', 'espg' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__( 'Derecha', 'espg' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'   => 'center',
                'selectors' => [
                    '{{WRAPPER}} .espg-thumbs' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label'        => esc_html__( 'Mostrar flechas', 'espg' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Sí', 'espg' ),
                'label_off'    => esc_html__( 'No', 'espg' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'enable_lightbox',
            [
                'label'        => esc_html__( 'Lightbox', 'espg' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Sí', 'espg' ),
                'label_off'    => esc_html__( 'No', 'espg' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label'        => esc_html__( 'Autoplay', 'espg' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Sí', 'espg' ),
                'label_off'    => esc_html__( 'No', 'espg' ),
                'return_value' => 'yes',
                'default'      => '',
                'description'  => esc_html__( 'Se pausa cuando el usuario interactúa con la galería.', 'espg' ),
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label'     => esc_html__( 'Intervalo autoplay (ms)', 'espg' ),
                'type'      => Controls_Manager::NUMBER,
                'default'   => 4500,
                'min'       => 2000,
                'max'       => 12000,
                'step'      => 100,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'transition_speed',
            [
                'label'   => esc_html__( 'Velocidad de transición (ms)', 'espg' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 280,
                'min'     => 120,
                'max'     => 1200,
                'step'    => 10,
            ]
        );

        $this->end_controls_section();
    }

    private function register_style_controls(): void {
        $this->start_controls_section(
            'section_style_main',
            [
                'label' => esc_html__( 'Imagen principal', 'espg' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'gallery_gap',
            [
                'label'      => esc_html__( 'Separación', 'espg' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 40,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 14,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .espg-gallery' => '--espg-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'main_radius',
            [
                'label'      => esc_html__( 'Borde redondeado imagen principal', 'espg' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 18,
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-gallery' => '--espg-main-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'main_background',
                'label'    => esc_html__( 'Fondo', 'espg' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .espg-main-frame',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'main_border',
                'selector' => '{{WRAPPER}} .espg-main-frame',
            ]
        );

        $this->add_responsive_control(
            'main_padding',
            [
                'label'      => esc_html__( 'Espaciado interno', 'espg' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .espg-main-frame' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_thumbs',
            [
                'label' => esc_html__( 'Miniaturas', 'espg' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_thumbs' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_gap',
            [
                'label'      => esc_html__( 'Separación entre miniaturas', 'espg' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 12,
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-thumbs' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_radius',
            [
                'label'      => esc_html__( 'Borde redondeado miniaturas', 'espg' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 999,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 999,
                ],
                'selectors' => [
                    '{{WRAPPER}} .espg-gallery' => '--espg-thumb-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'thumb_background',
                'label'    => esc_html__( 'Fondo miniaturas', 'espg' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .espg-thumb',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'thumb_border',
                'selector' => '{{WRAPPER}} .espg-thumb',
            ]
        );

        $this->add_control(
            'active_thumb_border_color',
            [
                'label'     => esc_html__( 'Color borde miniatura activa', 'espg' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .espg-thumb.is-active' => 'border-color: {{VALUE}}; box-shadow: 0 0 0 1px {{VALUE}} inset;',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void {
        $settings = $this->get_settings_for_display();
        $slides   = $this->prepare_slides( $settings['items'] ?? [] );

        if ( empty( $slides ) ) {
            echo '<div class="espg-empty">' . esc_html__( 'Agrega imágenes para mostrar la galería.', 'espg' ) . '</div>';
            return;
        }

        $first_slide = $slides[0];
        $gallery_id  = 'espg-' . esc_attr( $this->get_id() );
        $has_caption = ! empty( $first_slide['title'] ) || ! empty( $first_slide['description'] ) || ! empty( $first_slide['link']['url'] );

        $this->add_render_attribute(
            'wrapper',
            [
                'id'                    => $gallery_id,
                'class'                 => 'espg-gallery',
                'data-transition-speed' => (string) max( 120, (int) ( $settings['transition_speed'] ?? 280 ) ),
                'data-autoplay'         => ( ! empty( $settings['autoplay'] ) ) ? 'true' : 'false',
                'data-autoplay-delay'   => (string) max( 2000, (int) ( $settings['autoplay_delay'] ?? 4500 ) ),
                'data-lightbox'         => ( ! empty( $settings['enable_lightbox'] ) ) ? 'true' : 'false',
                'data-show-thumbs'      => ( ! empty( $settings['show_thumbs'] ) ) ? 'true' : 'false',
                'data-thumb-label'      => esc_attr__( 'Miniaturas de la galería', 'espg' ),
            ]
        );
        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
            <script type="application/json" class="espg-data"><?php echo wp_json_encode( $slides, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>

            <div class="espg-main">
                <div class="espg-main-frame" tabindex="0" aria-label="<?php echo esc_attr__( 'Galería principal', 'espg' ); ?>">
                    <button
                        type="button"
                        class="espg-main-trigger"
                        <?php disabled( empty( $settings['enable_lightbox'] ) ); ?>
                        aria-label="<?php echo esc_attr__( 'Abrir imagen ampliada', 'espg' ); ?>"
                    >
                        <?php echo $this->render_main_image( $first_slide ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </button>

                    <?php if ( ! empty( $settings['show_arrows'] ) && count( $slides ) > 1 ) : ?>
                        <button type="button" class="espg-arrow espg-arrow--prev" aria-label="<?php echo esc_attr__( 'Imagen anterior', 'espg' ); ?>">
                            <span aria-hidden="true">&#10094;</span>
                        </button>
                        <button type="button" class="espg-arrow espg-arrow--next" aria-label="<?php echo esc_attr__( 'Imagen siguiente', 'espg' ); ?>">
                            <span aria-hidden="true">&#10095;</span>
                        </button>
                    <?php endif; ?>
                </div>

                <p class="espg-sr-only espg-status" aria-live="polite"></p>

                <div class="espg-caption" <?php echo $has_caption ? '' : 'hidden'; ?>>
                    <div class="espg-caption-title" <?php echo empty( $first_slide['title'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $first_slide['title'] ); ?></div>
                    <div class="espg-caption-description" <?php echo empty( $first_slide['description'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $first_slide['description'] ); ?></div>
                    <a
                        class="espg-caption-link"
                        <?php echo empty( $first_slide['link']['url'] ) ? 'hidden' : ''; ?>
                        href="<?php echo ! empty( $first_slide['link']['url'] ) ? esc_url( $first_slide['link']['url'] ) : '#'; ?>"
                        <?php echo ! empty( $first_slide['link']['target'] ) ? 'target="' . esc_attr( $first_slide['link']['target'] ) . '"' : ''; ?>
                        <?php echo ! empty( $first_slide['link']['rel'] ) ? 'rel="' . esc_attr( $first_slide['link']['rel'] ) . '"' : ''; ?>
                    >
                        <?php esc_html_e( 'Ver más', 'espg' ); ?>
                    </a>
                </div>
            </div>

            <?php if ( ! empty( $settings['show_thumbs'] ) && count( $slides ) > 1 ) : ?>
                <div class="espg-thumbs" role="tablist" aria-label="<?php echo esc_attr__( 'Miniaturas de la galería', 'espg' ); ?>">
                    <?php foreach ( $slides as $index => $slide ) : ?>
                        <button
                            type="button"
                            class="espg-thumb<?php echo 0 === $index ? ' is-active' : ''; ?>"
                            role="tab"
                            aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
                            tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>"
                            data-index="<?php echo esc_attr( (string) $index ); ?>"
                            aria-label="<?php echo esc_attr( $this->get_thumbnail_label( $slide, $index + 1, count( $slides ) ) ); ?>"
                        >
                            <?php echo $this->render_thumbnail_image( $slide ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function prepare_slides( array $items ): array {
        $slides = [];

        foreach ( $items as $item ) {
            $main_id = isset( $item['image']['id'] ) ? (int) $item['image']['id'] : 0;
            $main_url = isset( $item['image']['url'] ) ? esc_url_raw( $item['image']['url'] ) : '';

            if ( ! $main_id && '' === $main_url ) {
                continue;
            }

            $main_image_data = $this->get_image_data( $main_id, 'large', $main_url );
            $full_image_data = $this->get_image_data( $main_id, 'full', $main_url );

            if ( empty( $main_image_data['src'] ) ) {
                continue;
            }

            $thumb_id   = isset( $item['thumbnail_image']['id'] ) ? (int) $item['thumbnail_image']['id'] : 0;
            $thumb_url  = isset( $item['thumbnail_image']['url'] ) ? esc_url_raw( $item['thumbnail_image']['url'] ) : '';
            $thumb_data = $this->get_image_data(
                $thumb_id ?: $main_id,
                'thumbnail',
                $thumb_url ?: $main_url
            );

            $custom_alt = isset( $item['custom_alt'] ) ? sanitize_text_field( $item['custom_alt'] ) : '';
            $title      = isset( $item['item_title'] ) ? sanitize_text_field( $item['item_title'] ) : '';
            $description = isset( $item['item_description'] ) ? sanitize_textarea_field( $item['item_description'] ) : '';

            $alt = $custom_alt;
            if ( '' === $alt && $main_id ) {
                $alt = trim( wp_strip_all_tags( (string) get_post_meta( $main_id, '_wp_attachment_image_alt', true ) ) );
            }
            if ( '' === $alt ) {
                $alt = $title;
            }

            $slides[] = [
                'main'        => [
                    'src'    => $main_image_data['src'],
                    'srcset' => $main_image_data['srcset'],
                    'sizes'  => $main_image_data['sizes'],
                    'width'  => $main_image_data['width'],
                    'height' => $main_image_data['height'],
                    'alt'    => $alt,
                ],
                'full'        => [
                    'src'    => $full_image_data['src'] ?: $main_image_data['src'],
                    'width'  => $full_image_data['width'] ?: $main_image_data['width'],
                    'height' => $full_image_data['height'] ?: $main_image_data['height'],
                ],
                'thumbnail'   => [
                    'src'    => $thumb_data['src'] ?: $main_image_data['src'],
                    'srcset' => $thumb_data['srcset'],
                    'sizes'  => $thumb_data['sizes'],
                    'width'  => $thumb_data['width'] ?: 150,
                    'height' => $thumb_data['height'] ?: 150,
                ],
                'title'       => $title,
                'description' => $description,
                'link'        => $this->sanitize_link( $item['item_link'] ?? [] ),
            ];
        }

        return $slides;
    }

    private function get_image_data( int $attachment_id, string $size, string $fallback_url = '' ): array {
        $data = [
            'src'    => '',
            'srcset' => '',
            'sizes'  => '',
            'width'  => 0,
            'height' => 0,
        ];

        if ( $attachment_id > 0 ) {
            $image = wp_get_attachment_image_src( $attachment_id, $size );
            if ( is_array( $image ) ) {
                $data['src']    = esc_url_raw( $image[0] );
                $data['width']  = (int) $image[1];
                $data['height'] = (int) $image[2];
                $data['srcset'] = (string) wp_get_attachment_image_srcset( $attachment_id, $size );
                $data['sizes']  = (string) wp_get_attachment_image_sizes( $attachment_id, $size );
            }
        }

        if ( '' === $data['src'] && '' !== $fallback_url ) {
            $data['src'] = $fallback_url;
        }

        return $data;
    }

    private function sanitize_link( array $link ): array {
        $url = isset( $link['url'] ) ? esc_url_raw( $link['url'] ) : '';
        $target = ! empty( $link['is_external'] ) ? '_blank' : '';

        $rel = [];
        if ( ! empty( $link['nofollow'] ) ) {
            $rel[] = 'nofollow';
        }
        if ( '_blank' === $target ) {
            $rel[] = 'noopener';
            $rel[] = 'noreferrer';
        }

        return [
            'url'    => $url,
            'target' => $target,
            'rel'    => implode( ' ', array_unique( $rel ) ),
        ];
    }

    private function render_main_image( array $slide ): string {
        $attributes = [
            'class'         => 'espg-main-image',
            'src'           => esc_url( $slide['main']['src'] ),
            'alt'           => esc_attr( $slide['main']['alt'] ),
            'width'         => (int) $slide['main']['width'],
            'height'        => (int) $slide['main']['height'],
            'decoding'      => 'async',
            'fetchpriority' => 'high',
        ];

        if ( ! empty( $slide['main']['srcset'] ) ) {
            $attributes['srcset'] = esc_attr( $slide['main']['srcset'] );
        }

        if ( ! empty( $slide['main']['sizes'] ) ) {
            $attributes['sizes'] = esc_attr( $slide['main']['sizes'] );
        }

        return sprintf( '<img %s />', $this->build_html_attributes( $attributes ) );
    }

    private function render_thumbnail_image( array $slide ): string {
        $attributes = [
            'class'    => 'espg-thumb-image',
            'src'      => esc_url( $slide['thumbnail']['src'] ),
            'alt'      => '',
            'width'    => (int) $slide['thumbnail']['width'],
            'height'   => (int) $slide['thumbnail']['height'],
            'loading'  => 'lazy',
            'decoding' => 'async',
        ];

        if ( ! empty( $slide['thumbnail']['srcset'] ) ) {
            $attributes['srcset'] = esc_attr( $slide['thumbnail']['srcset'] );
        }

        if ( ! empty( $slide['thumbnail']['sizes'] ) ) {
            $attributes['sizes'] = esc_attr( $slide['thumbnail']['sizes'] );
        }

        return sprintf( '<img %s />', $this->build_html_attributes( $attributes ) );
    }

    private function build_html_attributes( array $attributes ): string {
        $parts = [];

        foreach ( $attributes as $name => $value ) {
            if ( '' === $value || null === $value ) {
                continue;
            }
            $parts[] = sprintf( '%s="%s"', sanitize_key( $name ), esc_attr( (string) $value ) );
        }

        return implode( ' ', $parts );
    }

    private function get_thumbnail_label( array $slide, int $position, int $total ): string {
        $title = $slide['title'] ?: sprintf(
            /* translators: 1: current image number, 2: total images. */
            __( 'Imagen %1$d de %2$d', 'espg' ),
            $position,
            $total
        );

        return sprintf(
            /* translators: 1: current image number, 2: total images, 3: slide title. */
            __( 'Ver imagen %1$d de %2$d: %3$s', 'espg' ),
            $position,
            $total,
            $title
        );
    }
}
