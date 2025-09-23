(($) => {
   const $body = $('body');

   $body.on('click', '.wsgm-add-field', function(ev){
        ev.preventDefault();

        const $curFields = $(this).parent();
        
        const $fieldGroup = $curFields.find('.wsgm-field-group');
        const fieldName = $fieldGroup.data('name');

        const index = $fieldGroup.find('.wsgm-field').length;

        const newField = `<div class="wsgm-field">
        <div class="wsgm-field-input">
        <input class="wsgm-field-lat" 
        type="number" 
        step="0.000001"
        min="-90"
        max="90"
        name="${fieldName}[${index}][lat]" 
        value="" 
        placeholder="Latitude" />
        </div>
        <div class="wsgm-field-input">
        <input class="wsgm-field-lng" 
        type="number" 
        step="0.000001"
        min="-180"
        max="180"
        name="${fieldName}[${index}][lng]" 
        value="" 
        placeholder="Longitude" />
        </div>
        <div class="wsgm-field-textarea">
        <textarea class="wsgm-field-desc" name="${fieldName}[${index}][desc]" value="" placeholder="Description"></textarea>
        </div>
        <button class="wsgm-remove-field">Remove</button>
        </div>`;
        $fieldGroup.append(newField);
    });

    $body.on('click', '.wsgm-remove-field', function(){

        const $fieldGroup = $(this).closest('.wsgm-field-group');
        const fieldName = $fieldGroup.data('name');
        $(this).parent().remove();

        $fieldGroup.find('.wsgm-field').each(function(i) {
            const comName = fieldName + '[' + i + ']';
            $(this).find('.wsgm-field-lat').attr('name', comName + '[lat]');
            $(this).find('.wsgm-field-lng').attr('name', comName + '[lng]');
        });

        $fieldGroup.trigger('change');
    });

})(jQuery);
