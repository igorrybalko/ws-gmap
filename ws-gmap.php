<?php
/*
Plugin Name: WS GMaps
Plugin URI: https://webstep.top
Description: Classic widget Google maps
Version: 0.1.0
Author: Ihor Rybalko
Author URI: https://webstep.top/
*/

/*  Copyright 2025  Ihor Rybalko  (email : igorryb@proton.me)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

class WsGmap extends WP_Widget
{
    public function __construct() {
        parent::__construct("ws_gmap", "ws-gmap",
            array("description" => "Google maps"));
    }

    public function form($instance) {

        $zoom = 14;
        $height = 300;
        $key = '';

        $latCenter = '';
        $lngCenter = '';

        $fields = !empty($instance['fields']) ? $instance['fields'] : array(array('lat' => '', 'lng' => '', 'desc' => ''));

        foreach($instance as $k => $v){
            if($v){
                ${$k} = $v;
            }
        }

        $titleFieldId = $this->get_field_id("title");
        $titleFieldName = $this->get_field_name("title");
        echo '<p><label for="' . $titleFieldId . '">Title:</label><br>';
        echo '<input id="' . $titleFieldId . '" type="text" name="'
            . $titleFieldName . '" value="' . $title . '"></p>';

        $keyFieldId = $this->get_field_id("key");
        $keyFieldName = $this->get_field_name("key");
        echo '<p><label for="' . $keyFieldId . '">API key:</label><br>';
        echo '<input id="' . $keyFieldId . '" type="text" name="' .
            $keyFieldName . '" value="' . $key . '"></p>';

        $zoomFieldId = $this->get_field_id("zoom");
        $zoomFieldName = $this->get_field_name("zoom");
        echo '<p><label for="' . $zoomFieldId . '">Zoom:</label><br>';
        echo '<input id="' . $zoomFieldId . '" type="number" name="' .
            $zoomFieldName . '" value="' . $zoom . '"></p>';

        $heightFieldId = $this->get_field_id("height");
        $heightFieldName = $this->get_field_name("height");
        echo '<p><label for="' . $heightFieldId . '">Height (px):</label><br>';
        echo '<input id="' . $heightFieldId . '" type="number" name="' .
            $heightFieldName . '" value="' . $height . '"></p>';

        $latCenterFieldId = $this->get_field_id("latCenter");
        $latCenterFieldName = $this->get_field_name("latCenter");
        echo '<p><label for="' . $latCenterFieldId . '">Lat Center:</label><br>';
        echo '<input id="' . $latCenterFieldId . '" type="number" placeholder="Latitude" name="' .
            $latCenterFieldName . '" value="' . $latCenter . '"></p>';

        $lngCenterFieldId = $this->get_field_id("lngCenter");
        $lngCenterFieldName = $this->get_field_name("lngCenter");
        echo '<p><label for="' . $lngCenterFieldId . '">Lng Center:</label><br>';
        echo '<input id="' . $lngCenterFieldId . '" type="number" placeholder="Longitude" name="' .
            $lngCenterFieldName . '" value="' . $lngCenter . '"></p>';

       ?>

        <div class="repeatable-fields" id="<?php echo uniqid('wsg_')?>">
            <h4>Points</h4>
            <div class="wsgm-field-group" data-name="<?php echo $this->get_field_name('fields'); ?>">
                <?php foreach ($fields as $index => $field){ ?>
                    <div class="wsgm-field">
                        <div class="wsgm-field-input">
                            <input type="number" 
                            class="wsgm-field-lat"
                            name="<?php echo $this->get_field_name('fields') . "[$index][lat]"; ?>" 
                            value="<?php echo esc_attr($field['lat']); ?>" 
                            placeholder="Latitude"  />
                        </div>
                        
                        <div class="wsgm-field-input">
                            <input type="number" 
                            class="wsgm-field-lng"
                            name="<?php echo $this->get_field_name('fields') . "[$index][lng]"; ?>" 
                            value="<?php echo esc_attr($field['lng']); ?>" 
                            placeholder="Longitude" />
                        </div>

                        <div class="wsgm-field-textarea">
                            <textarea
                            class="wsgm-field-desc"
                            name="<?php echo $this->get_field_name('fields') . "[$index][desc]"; ?>"  
                            placeholder="Description"><?php echo htmlspecialchars($field['desc']);?></textarea>
                        </div>

                        <button class="wsgm-remove-field">Remove</button>
                </div>
                <?php } ?>
            </div>
            <button class="wsgm-add-field">Add Field</button>
        </div>

    <?php }

    public function update($newInstance, $oldInstance) {
        $values = [];
        $values["title"] = htmlentities($newInstance["title"]);
        $values["zoom"] = abs(intval($newInstance["zoom"]));
        $values["key"] = htmlentities($newInstance["key"]);
        $values["height"] = abs(intval($newInstance["height"]));
        $values["latCenter"] = (float)sanitize_text_field($newInstance["latCenter"]);
        $values["lngCenter"] = (float)sanitize_text_field($newInstance["lngCenter"]);
 
        
        $values['fields'] = [];
        if (!empty($newInstance['fields']) && is_array($newInstance['fields'])) {
            foreach ($newInstance['fields'] as $field) {
                $values['fields'][] = array(
                    'lat' => (float)sanitize_text_field($field['lat']),
                    'lng' => (float)sanitize_text_field($field['lng']),
                    'desc' => $field['desc'],
                );
            }
        }

        return $values;
    }

    public function widget($args, $instance) {

        echo $args['before_widget'];

        $title = $instance["title"];
        $zoom = $instance["zoom"];
        $key = $instance["key"];
        $height = $instance["height"];
        $latCenter = 0;
        $lngCenter = 0;

        wp_enqueue_script('wsgmap_api_script', 'https://maps.googleapis.com/maps/api/js?key=' . $key . '&libraries=places,marker');
  
        $fields = [];
    
        if (!empty($instance['fields'])) {
            $fields = $instance['fields'];

            $count = count($fields);

            if($count){

                $latCenter = $fields[0]['lat'];
                $lngCenter = $fields[0]['lng'];

                if($count > 1 && $instance["latCenter"] && $instance["lngCenter"]){

                    $latCenter = $instance["latCenter"];
                    $lngCenter = $instance["lngCenter"];

                }
                
            }
        }

        $mapId = uniqid('wsgmid_');

        $data = [
            'points' => $fields,
            'mapId' => $mapId,
            'center' => [
                'lat' => $latCenter,
                'lng' => $lngCenter,
            ],
            'zoom' => $zoom,
        ];

        require( __DIR__ . '/tpl/default.php');

        echo $args['after_widget'];
    }

}
add_action("widgets_init", function () {
    register_widget("WsGmap");
});


add_action('admin_enqueue_scripts', function($hook) {
    
    if ($hook === 'widgets.php' || $hook === 'customize.php') {

        wp_enqueue_script('wsgmap-admin-script', plugin_dir_url(__FILE__) . 'js/wsgmap-admin.js', array('jquery'), null, true);
        wp_enqueue_style(
            'wsgmap-admin-style',
            plugins_url('css/wsgmap-admin.css', __FILE__),
            array(),
            '1.0.0'
        );
    }
});


function wsgmap_scripts_method() {
    
    wp_enqueue_script('wsgmap_front_script', plugin_dir_url(__FILE__) . 'js/wsgmap-script.js');
}
add_action('wp_enqueue_scripts', 'wsgmap_scripts_method');