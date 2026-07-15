//wcolpick ColorPicker
import Pickr from "@simonwep/pickr";

export function colorPicker() {
    var colorPicker = document.querySelectorAll('.color-picker'), pickr = null;
    colorPicker.forEach(e => {
        var el = e.getElementsByTagName('p'),
            defaultColor = e.previousSibling.value;

        pickr = new Pickr({
            el: el[0],
            theme: 'nano',
            defaultRepresentation: 'HEX',
            default: defaultColor,
            swatches: null,
            components: {
                preview: true,
                opacity: false,
                hue: true,
                interaction: {
                    hex: true,
                    rgba: true,
                    hsva: false,
                    input: true,
                    clear: true,
                    save: true
                }
            },
            strings: {
                save: 'Save',  // Default for save button
                clear: 'Clear', // Default for clear button
                cancel: 'Cancel' // Default for cancel button
            }
        });

        pickr.on('save', (color, instance) => {
            e.previousSibling.value = color ? color.toHEXA().toString() : null;
        });
    });
}
