import * as googleFonts from "../../../json/google_fonts";
import * as jQuery from "jquery";



/**
 * Replaces the font weight
 *
 * @param weight
 * @returns {string}
 */
function weight_replace( weight ){
    let find = ["100", "100italic", "200", "200italic", "300", "300italic", "regular", "italic", "500", "500italic", "600", "600italic", "700", "700italic", "800", "800italic", "900", "900italic"];
    let replace = ['Ultra Light', 'Ultra Light Italic', 'Extra Light', 'Extra Light Italic', 'Semi Light', 'Semi Light Italic', 'Normal', 'Normal Italic', 'Medium', 'Medium Italic', 'Semi Bold', 'Semi Bold Italic', 'Bold', 'Bold Italic', 'Extra Bold', 'Extra Bold Italic', 'Black', 'Black Italic'];
    let index = find.indexOf( weight );

    if(index != -1){
        return replace[index];
    }
}


let font, selected = false;
function fontUpdate( element  ){
    font = element.value;
    font = font.split(':');

    if(font[0] != 'default') {
        let fontOption = element.dataset.send;
        let selectData = document.querySelector('select[data-receive=' + fontOption + ']');
        let currentFont = selectData.dataset.current;
        if (typeof currentFont != 'undefined') {
            currentFont = currentFont.replace(" ", "");
            currentFont = currentFont.split(",");
        }

        selectData.innerHTML = '';
        for (let i = 0; i < googleFonts.items[font[0]].variants.length; i++) {
            if (typeof currentFont != typeof undefined && currentFont != false) {
                for (let o = 0; o < currentFont.length; o++) {
                    if (googleFonts.items[font[0]].variants[i] === currentFont[o]) {
                        selected = true;
                        break;
                    } else {
                        selected = false;
                    }

                }
            }

            var newOption = new Option(weight_replace( googleFonts.items[font[0]].variants[i] ), googleFonts.items[font[0]].variants[i], selected, selected);
            selectData.append(newOption);
        }
    }

}

/**
 * Exports the start of typography handling
 */
export function typography() {
    var fontFamily = document.querySelectorAll('.airoom-font_family');
    if (fontFamily.length) {

        fontFamily.forEach(e => {
            fontUpdate(e);

            jQuery(e).on('change', e => {
                let selectData = e.target.dataset.send;
                document.querySelector('select[data-receive=' + selectData + ']').removeAttribute('data-current');
                fontUpdate(e.target);
            });
        });
    }
}
