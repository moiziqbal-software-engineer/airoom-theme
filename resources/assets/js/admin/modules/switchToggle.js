import {stop_toggle} from "../utilities/functions";
import {nextAllVisible} from "../../reusables/functions";

export function switchToggle(){
    var switchHold = document.querySelectorAll('.switch-hold .switch');
    if(switchHold.length){
        switchHold.forEach( e => {
            e.addEventListener( 'click',i => {
                let switch_change = i.target.dataset.value;
                let itemClass = i.target.dataset.class;

                if(i.target.classList.contains('socialMedia')){
                    let stop = stop_toggle();

                    if( !stop ){
                        return;
                    }

                    nextAllVisible(i.target,'input').value = switch_change;
                }

                document.querySelector(".switch.active[data-class='"+ itemClass +"']").classList.remove('active');
                i.target.classList.add('active');

                document.querySelector(".airoom-switch-hold.active." + itemClass).classList.remove('active');
                document.querySelector("div[data-option="+ switch_change +"]").classList.add('active');
            });
        });
    }

}
