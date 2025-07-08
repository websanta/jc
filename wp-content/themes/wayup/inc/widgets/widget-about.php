<?php

class Wayup_About_Widget extends WP_Widget
{
    /**
     * General Setup
     */
    public function __construct()
    {
        /* Widget settings. */
        $widget_opts = array(
            'classname' => 'wayup_about_widget',
            'description' => 'Виджет который выводит информацию о Компании'
        );
        /* Widget control settings. */
        $control_opts = array(
            'width'     => 500,
            'height'    => 450,
            'id_base'   => 'wayup_about_widget'
        );
        /* Create the widget. */
        parent::__construct('wayup_about_widget', 'Wayup | О компании', $widget_opts, $control_opts);
    }

    /**
     * Display Widget
     * @param array $args
     * @param array $instance
     */
    public function widget($args, $instance)
    {
        extract($args);
        $title = $instance['title'];
        $text = $instance['text'];
        $link_more = $instance['link_more'];
        $link_anchor = $instance['link_anchor'];
        $link_img = $instance['link_img'];
?>

        <div class="widget banner" style="background: url(<?php if (!empty($link_img)) {
                                                                echo esc_url($link_img);
                                                            } ?>) no-repeat center top/ cover;">
            <?php
            if ($title)
                echo '<h4 class="banner__title">' . esc_html__($title, 'wayup') . '</h4>';
            ?>
            <p class="banner__text"><?php echo wp_kses_post($text); ?></p>
            <?php if ($link_more) { ?>
                <a href="<?php echo esc_url($link_more); ?>" class="banner__btn <?php if ($link_anchor !== 'Купить') { ?>btn<?php } ?>"><?php esc_html_e($link_anchor, 'wayup'); ?></a>
            <?php } ?>
        </div>
    <?php

    }
    /**
     * Update Widget
     * @param array $new_instance
     * @param array $old_instance
     * @return array
     */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = strip_tags($new_instance['title']);
        $instance['text'] = strip_tags($new_instance['text']);
        $instance['link_more'] = strip_tags($new_instance['link_more']);
        $instance['link_anchor'] = strip_tags($new_instance['link_anchor']);
        $instance['link_img'] = strip_tags($new_instance['link_img']);
        return $instance;
    }

    /**
     * Widget Settings
     * @param array $instance
     */
    public function form($instance)
    {
        //default widget settings.
        $defaults = array(
            'title'       => 'Юридические консультации для малого бизнеса',
            'text'        => 'Не позволяйте юридическим вопросам отвлекать вас от ведения бизнеса',
            'link_more'   => '',
            'link_anchor' => '',
            'link_img'    => ''
        );
        $instance = wp_parse_args((array) $instance, $defaults);

    ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Header', 'wayup') ?></label>
            <input type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" value="<?php echo esc_attr($instance['title']); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('text')); ?>"><?php esc_html_e('Description', 'wayup') ?></label>
            <textarea class="widefat" cols="100" rows="5" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_attr($instance['text']); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('link_more')); ?>"><?php esc_html_e('Link', 'wayup') ?></label>
            <input type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id('link_more')); ?>" name="<?php echo esc_attr($this->get_field_name('link_more')); ?>" value="<?php echo esc_attr($instance['link_more']); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('link_anchor')); ?>"><?php esc_html_e('Button text', 'wayup') ?></label>
            <input type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id('link_anchor')); ?>" name="<?php echo esc_attr($this->get_field_name('link_anchor')); ?>" value="<?php echo esc_attr($instance['link_anchor']); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('link_img')); ?>"><?php esc_html_e('Link to background image', 'wayup') ?></label>
            <input type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id('link_img')); ?>" name="<?php echo esc_attr($this->get_field_name('link_img')); ?>" value="<?php echo esc_attr($instance['link_img']); ?>" />
        </p>

<?php
    }
}
