// DreamHost's firewall refuses some passwords for what they hold. Send each
// password field as the hex of its UTF-8 bytes under "<name>_hex", and leave
// "<name>" out of the request. Hex is only 0-9a-f, which matches no rule.
//
// This runs in "formdata", which fires as the entry list is built: the field
// on the page keeps its name and its value, so a password manager saves what
// was typed. Changing the field itself would make it save the hex.
(function () {
    'use strict';
    if (typeof TextEncoder === 'undefined' || typeof FormDataEvent === 'undefined') {
        return;
    }
    var encoder = new TextEncoder();

    function toHex(text) {
        return Array.from(encoder.encode(text), function (byte) {
            return byte.toString(16).padStart(2, '0');
        }).join('');
    }

    document.addEventListener('formdata', function (event) {
        var form = event.target;
        var fields = form.querySelectorAll('input[data-send-as-hex][name]');
        fields.forEach(function (field) {
            var name = field.name;
            if (!event.formData.has(name)) {
                return;
            }
            event.formData.set(name + '_hex', toHex(String(event.formData.get(name))));
            event.formData.delete(name);
        });
    }, true);
}());
