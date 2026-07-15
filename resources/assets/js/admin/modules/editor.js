import * as CodeMirror from "codemirror";
import "codemirror/mode/css/css";
import "codemirror/mode/javascript/javascript";
import "codemirror/addon/display/autorefresh";


export function codeEditor(){
    let textarea_edit = document.querySelectorAll("textarea[data-editor]");
    if(textarea_edit.length){
        textarea_edit.forEach(e => {
            let mode = e.dataset.editor,
                parent = e.parentElement,
                editDiv = document.createElement('div'),
                newNode = parent.insertBefore(editDiv, e);

            e.style = "visibility:hidden; position:absolute";
            var codeeditor = CodeMirror(function(elt) {
                    parent.replaceChild(elt, newNode);
                },
                {
                    value: e.value,
                    mode: mode,
                    lineNumbers: true,
                    theme: 'night',
                    autoRefresh: true
                });


            // copy back to textarea on form submit...
            codeeditor.on('change', (code, change) => {
                e.value = codeeditor.getValue();
            });
        });
    }
}
