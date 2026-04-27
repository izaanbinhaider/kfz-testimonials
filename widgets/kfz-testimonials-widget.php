<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class KFZ_Testimonials_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'kfz_testimonials'; }
    public function get_title() { return 'KFZ Testimonials'; }
    public function get_icon() { return 'eicon-testimonial-carousel'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords() { return [ 'testimonial', 'review', 'marquee', 'kfz', 'scroll' ]; }

    protected function register_controls() {

        /* ═══ CONTENT ═══ */

        /* ── LAYOUT ──────────────────────────────── */
        $this->start_controls_section( 'layout_section', [
            'label' => 'Layout',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'layout_direction', [
            'label'   => 'Layout Direction',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'vertical',
            'options' => [
                'vertical'   => 'Vertical (columns scroll up/down)',
                'horizontal' => 'Horizontal (rows scroll left/right)',
            ],
        ]);

        $this->add_responsive_control( 'track_size', [
            'label'      => 'Track Size (column width / row height)',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 200, 'max' => 800 ] ],
            'default'    => [ 'size' => 360, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-track-size: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control( 'card_min_height', [
            'label'      => 'Card Height (horizontal mode only)',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 100, 'max' => 600 ] ],
            'default'    => [ 'size' => 280, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-card-h: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [ 'layout_direction' => 'horizontal' ],
        ]);

        $this->add_responsive_control( 'gap', [
            'label'      => 'Gap Between Tracks & Cards',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'    => [ 'size' => 20, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'mask_amount', [
            'label'      => 'Fade Mask Amount',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ '%' ],
            'range'      => [ '%' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'size' => 14, 'unit' => '%' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-mask: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'pause_on_hover', [
            'label'   => 'Pause on Hover',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'track',
            'options' => [
                'track' => 'Only hovered track',
                'all'   => 'All tracks',
                'none'  => 'Disabled',
            ],
        ]);

        $this->add_control( 'max_height', [
            'label'      => 'Max Height (vertical mode only)',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 300, 'max' => 1400 ] ],
            'default'    => [ 'size' => 740, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-tracks--vertical' => 'max-height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [ 'layout_direction' => 'vertical' ],
        ]);

        $this->end_controls_section();

        /* ── TRACKS ──────────────────────────────── */
        $this->start_controls_section( 'tracks_section', [
            'label' => 'Tracks',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $track = new \Elementor\Repeater();
        $track->add_control( 'track_direction', [
            'label'   => 'Direction',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'forward',
            'options' => [
                'forward' => 'Forward (up / left)',
                'reverse' => 'Reverse (down / right)',
            ],
        ]);
        $track->add_control( 'track_speed', [
            'label'       => 'Speed (seconds per loop)',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 22,
            'min'         => 5,
            'max'         => 200,
            'step'        => 1,
            'description' => 'Lower = faster.',
        ]);
        $track->add_control( 'track_delay', [
            'label'       => 'Start Offset (seconds)',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 0,
            'min'         => -120,
            'max'         => 120,
            'step'        => 0.5,
            'description' => 'Negative values shift the loop forward so tracks don\'t start in sync. e.g. 0, -3, -6 for three tracks.',
        ]);

        $this->add_control( 'tracks', [
            'label'   => 'Tracks',
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $track->get_controls(),
            'default' => [
                [ 'track_direction' => 'forward', 'track_speed' => 22, 'track_delay' => 0 ],
                [ 'track_direction' => 'forward', 'track_speed' => 28, 'track_delay' => -3 ],
                [ 'track_direction' => 'forward', 'track_speed' => 25, 'track_delay' => -6 ],
            ],
            'title_field' => 'Track ({{{ track_direction }}} · {{{ track_speed }}}s)',
        ]);

        $this->end_controls_section();

        /* ── TESTIMONIALS ────────────────────────── */
        $this->start_controls_section( 'testimonials_section', [
            'label' => 'Testimonials',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $t = new \Elementor\Repeater();
        $t->add_control( 'track_id', [
            'label'       => 'Track #',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 1,
            'min'         => 1,
            'max'         => 12,
            'description' => 'Which track this testimonial belongs to (1 = first track).',
        ]);
        $t->add_control( 'rating', [
            'label'   => 'Stars',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '5',
            'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5' ],
        ]);
        $t->add_control( 'quote', [
            'label'   => 'Quote',
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'rows'    => 4,
            'default' => '„Quote text goes here."',
        ]);
        $t->add_control( 'avatar_text', [
            'label'   => 'Avatar Initials',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'XY',
        ]);
        $t->add_control( 'name', [
            'label'   => 'Name',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Person Name',
        ]);
        $t->add_control( 'role', [
            'label'   => 'Role / Location',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'City · Service',
        ]);

        $this->add_control( 'testimonials', [
            'label'   => 'Testimonials',
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $t->get_controls(),
            'default' => [
                [ 'track_id'=>1, 'rating'=>'5', 'avatar_text'=>'MK', 'name'=>'Markus K.', 'role'=>'Nürnberg · Unfallgutachten', 'quote'=>'„Nach meinem Unfall auf der A73 war Herr Sattar innerhalb einer Stunde vor Ort. Das Gutachten kam pünktlich am nächsten Tag. Von der Versicherung wurde alles 1:1 anerkannt. Absolut empfehlenswert."' ],
                [ 'track_id'=>1, 'rating'=>'5', 'avatar_text'=>'SB', 'name'=>'Sandra B.', 'role'=>'Fürth · Parkschadengutachten', 'quote'=>'„Unser Firmenwagen wurde auf dem Parkplatz touchiert — keine Spuren vom Verursacher. Herr Sattar hat den Schaden so präzise dokumentiert, dass die Versicherung ohne Diskussion gezahlt hat."' ],
                [ 'track_id'=>1, 'rating'=>'5', 'avatar_text'=>'TW', 'name'=>'Thomas W.', 'role'=>'Erlangen · Wertgutachten', 'quote'=>'„Ich wollte meinen Gebrauchtwagen vor dem Verkauf bewerten lassen. Das Wertgutachten war professionell und nachvollziehbar — eine starke Verhandlungsgrundlage mit dem Käufer."' ],
                [ 'track_id'=>2, 'rating'=>'5', 'avatar_text'=>'SH', 'name'=>'Stefan H.', 'role'=>'Erlangen · Oldtimergutachten', 'quote'=>'„Top-Kommunikation per WhatsApp, faire Bewertung meines Oldtimers für die H-Zulassung. Der Versicherung gegenüber hatte ich endlich Zahlen, denen sie sich nicht entziehen konnten."' ],
                [ 'track_id'=>2, 'rating'=>'5', 'avatar_text'=>'CM', 'name'=>'Claudia M.', 'role'=>'Schwabach · Heckaufprall', 'quote'=>'„Ein Heckaufprall auf der Umgehungsstraße — der Verursacher wollte nur einen Kratzer gesehen haben. Herr Sattar hat die wahren Kosten schwarz auf weiß belegt. Klarer Fall gewonnen."' ],
                [ 'track_id'=>2, 'rating'=>'5', 'avatar_text'=>'PR', 'name'=>'Peter R.', 'role'=>'Nürnberg · Strukturschadengutachten', 'quote'=>'„Mein BMW hatte nach einem Unfall versteckte Rahmenschäden. Herr Sattar erkannte das sofort — die Versicherung musste deutlich mehr erstatten als ursprünglich angeboten."' ],
                [ 'track_id'=>3, 'rating'=>'5', 'avatar_text'=>'AS', 'name'=>'Anna S.', 'role'=>'Fürth · Schadensregulierung', 'quote'=>'„Die komplette Abwicklung mit der gegnerischen Versicherung lief über Herrn Sattar – ich musste keinen Anruf selbst tätigen. Entspannt, schnell, transparent. Genau so stellt man sich Service vor."' ],
                [ 'track_id'=>3, 'rating'=>'5', 'avatar_text'=>'MD', 'name'=>'Michael D.', 'role'=>'Erlangen · Nachteinsatz Gutachten', 'quote'=>'„Mitten in der Nacht auf der A9 — Auffahrunfall. Herr Sattar war um 1 Uhr nachts erreichbar und am Morgen bereits mit dem Fahrzeug beschäftigt. So eine Reaktionszeit hätte ich nicht erwartet."' ],
                [ 'track_id'=>3, 'rating'=>'5', 'avatar_text'=>'LK', 'name'=>'Lena K.', 'role'=>'Zirndorf · Fahrzeugbewertung Ankauf', 'quote'=>'„Ich wollte sichergehen, dass der Gebrauchtwagen unfallfrei ist. Das Gutachten hat das bestätigt — und mir beim Händler eine starke Position gegeben. Sehr seriös und präzise."' ],
            ],
            'title_field' => 'T{{{ track_id }}} · {{{ name }}}',
        ]);

        $this->end_controls_section();

        /* ═══ STYLE ═══ */

        /* ── COLORS ──────────────────────────────── */
        $this->start_controls_section( 'colors_section', [
            'label' => 'Colors',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $colors = [
            'section_bg'      => [ 'Section Background', '#FAFBFC', '--ktt-paper', '{{WRAPPER}} .ktt-section' ],
            'card_bg'         => [ 'Card Background',    '#FFFFFF', '--ktt-card-bg', '{{WRAPPER}} .ktt-section' ],
            'card_border'     => [ 'Card Border',        '#E4E7EB', '--ktt-line',    '{{WRAPPER}} .ktt-section' ],
            'card_border_soft'=> [ 'Author Divider',     '#EDF0F3', '--ktt-line-soft','{{WRAPPER}} .ktt-section' ],
            'quote_color'     => [ 'Quote Text',         '#2A2E37', '--ktt-ink-500', '{{WRAPPER}} .ktt-section' ],
            'name_color'      => [ 'Name Text',          '#0F1419', '--ktt-ink',     '{{WRAPPER}} .ktt-section' ],
            'role_color'      => [ 'Role Text',          '#6B7280', '--ktt-muted',   '{{WRAPPER}} .ktt-section' ],
            'star_color'      => [ 'Star Color',         '#F59E0B', '--ktt-amber',   '{{WRAPPER}} .ktt-section' ],
            'avatar_start'    => [ 'Avatar Gradient Start','#1FB5E8','--ktt-cyan',    '{{WRAPPER}} .ktt-section' ],
            'avatar_end'      => [ 'Avatar Gradient End', '#0E9ACB', '--ktt-cyan-600','{{WRAPPER}} .ktt-section' ],
        ];
        foreach ( $colors as $key => $cfg ) {
            $this->add_control( $key, [
                'label'     => $cfg[0],
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => $cfg[1],
                'selectors' => [ $cfg[3] => $cfg[2] . ': {{VALUE}};' ],
            ]);
        }
        $this->end_controls_section();

        /* ── TYPOGRAPHY ──────────────────────────── */
        $this->start_controls_section( 'typography_section', [
            'label' => 'Typography',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'quote_typography',
            'label'    => 'Quote',
            'selector' => '{{WRAPPER}} .ktt-card p',
        ]);
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'name_typography',
            'label'    => 'Name',
            'selector' => '{{WRAPPER}} .ktt-n',
        ]);
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'role_typography',
            'label'    => 'Role',
            'selector' => '{{WRAPPER}} .ktt-m',
        ]);
        $this->end_controls_section();

        /* ── CARD STYLE ──────────────────────────── */
        $this->start_controls_section( 'card_style_section', [
            'label' => 'Card',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_responsive_control( 'card_padding', [
            'label'      => 'Padding',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 8, 'max' => 80 ] ],
            'default'    => [ 'size' => 32, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-card-padding: {{SIZE}}{{UNIT}};',
            ],
        ]);
        $this->add_responsive_control( 'card_radius', [
            'label'      => 'Border Radius',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'    => [ 'size' => 22, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => '--ktt-card-radius: {{SIZE}}{{UNIT}};',
            ],
        ]);
        $this->add_responsive_control( 'section_padding', [
            'label'      => 'Section Padding',
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '96', 'right' => '0', 'bottom' => '96', 'left' => '0', 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .ktt-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);
        $this->end_controls_section();
    }

    private function star_svg() {
        return '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        $direction = ( $s['layout_direction'] ?? 'vertical' ) === 'horizontal' ? 'horizontal' : 'vertical';

        $hover_mode = $s['pause_on_hover'] ?? 'track';
        $section_classes = 'ktt-section ktt-pause-' . ( in_array( $hover_mode, [ 'track', 'all', 'none' ], true ) ? $hover_mode : 'track' );

        $tracks = is_array( $s['tracks'] ?? null ) ? $s['tracks'] : [];
        if ( empty( $tracks ) ) {
            $tracks = [ [ 'track_direction' => 'forward', 'track_speed' => 22, 'track_delay' => 0 ] ];
        }

        // Group testimonials by track_id (1-based).
        $by_track = [];
        if ( ! empty( $s['testimonials'] ) && is_array( $s['testimonials'] ) ) {
            foreach ( $s['testimonials'] as $item ) {
                $tid = max( 1, intval( $item['track_id'] ?? 1 ) );
                $by_track[ $tid ][] = $item;
            }
        }

        $star = $this->star_svg();
        ?>
        <section class="<?php echo esc_attr( $section_classes ); ?>">
          <div class="ktt-wrap">
            <div class="ktt-tracks ktt-tracks--<?php echo esc_attr( $direction ); ?>">
              <?php foreach ( $tracks as $idx => $tcfg ) :
                  $i      = $idx + 1;
                  $dir    = ( $tcfg['track_direction'] ?? 'forward' ) === 'reverse' ? 'reverse' : 'forward';
                  $speed  = max( 1, floatval( $tcfg['track_speed'] ?? 22 ) );
                  $delay  = floatval( $tcfg['track_delay'] ?? 0 );

                  $items  = $by_track[ $i ] ?? [];
                  if ( empty( $items ) ) continue;

                  $inner_style = sprintf(
                      'animation-duration:%ss;animation-delay:%ss;',
                      esc_attr( $speed ),
                      esc_attr( $delay )
                  );
                  $rev_class = ( $dir === 'reverse' ) ? ' ktt-rev' : '';
                  ?>
                  <div class="ktt-track ktt-track-<?php echo esc_attr( $i ); ?>">
                    <div class="ktt-track-inner<?php echo esc_attr( $rev_class ); ?>" style="<?php echo $inner_style; ?>">
                      <?php
                      // Set A
                      foreach ( $items as $it ) {
                          $this->render_card( $it, $star );
                      }
                      // Set B (duplicate for seamless loop)
                      foreach ( $items as $it ) {
                          $this->render_card( $it, $star );
                      }
                      ?>
                    </div>
                  </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
    }

    private function render_card( $it, $star_svg ) {
        $rating = max( 1, min( 5, intval( $it['rating'] ?? 5 ) ) );
        $quote  = $it['quote']       ?? '';
        $av     = $it['avatar_text'] ?? '';
        $name   = $it['name']        ?? '';
        $role   = $it['role']        ?? '';
        ?>
        <div class="ktt-card">
          <div class="ktt-stars" aria-label="<?php echo esc_attr( $rating . ' / 5' ); ?>">
            <?php for ( $j = 0; $j < $rating; $j++ ) echo $star_svg; ?>
          </div>
          <p><?php echo esc_html( $quote ); ?></p>
          <div class="ktt-author">
            <div class="ktt-avatar"><?php echo esc_html( $av ); ?></div>
            <div class="ktt-info">
              <div class="ktt-n"><?php echo esc_html( $name ); ?></div>
              <div class="ktt-m"><?php echo esc_html( $role ); ?></div>
            </div>
          </div>
        </div>
        <?php
    }
}
