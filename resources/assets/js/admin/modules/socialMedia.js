import Sortable from "sortablejs";
import tippy from "tippy.js";
import * as socialicons from "../../../json/social_media";
import * as Velocity from "velocity-animate";
import {notification_start} from "../utilities/functions";

let tippyControl, socialHtml;

export function socialMedia(){
    var socialSort = document.getElementById('social-sort');
    if(socialSort) {
        Sortable.create(socialSort, {
            handle: ".sort"
        });
    }

    //Initial load enable hover
    let elSwitch = document.querySelector('.socialMedia.switch:not(.active)');
    tippyControl = tippy(elSwitch, {
        content: 'Remove current selection to change icon type.'
    });



    let socialIcons = document.querySelectorAll('.social-icons a');
    if(socialIcons.length){
        socialIcons.forEach(e => {
            e.addEventListener('click', i => {
                i.preventDefault();

                let id = i.currentTarget.dataset.id,
                    social = i.currentTarget.dataset.icon,
                    type = i.currentTarget.dataset.type;

                if( !i.currentTarget.classList.contains('chosen')){
                    i.currentTarget.classList.add('chosen');

                    socialHtml = '<div class="ant-row '+ social +'">';
                    socialHtml += '<div class="ant-col-2 d-flex align-items-center"><div class="sort"><i class="fas fa-bars"></i></div> <div class="media-icon"><i class="fab fa-fw '+ socialicons['default'][type][social] +'"></i></div></div>';
                    socialHtml += '<div class="ant-col-22"><label>' + social + '</label><input name="' + id + '[urls][' + social + ']" class="form-control" type="text"></div>';
                    socialHtml += '</div>';

                    let choices = document.querySelector('.social-choices'),
                        alert = choices.querySelector('.alert');

                    if(alert){
                        alert.remove();
                    }

                    choices.innerHTML += socialHtml;
                    tooltip_control();
                    notification_start();
                }else{
                    i.currentTarget.classList.remove('chosen');
                    var socialDiv = document.querySelector("div." + social);

                    if(socialDiv){
                        Velocity(socialDiv, 'fadeOut', {duration: 300}).then(() => {
                            socialDiv.remove();
                            social_count();
                            tooltip_control();
                            notification_start();
                        });
                    }
                }
            });
        });
    }
}

function social_count(){
    let choices = document.querySelector('.social-choices');
    let count = choices.querySelector('div');

    if(!count){
        choices.innerHTML += ('<div class="alert alert-info">Add some social media profiles for sorting and url options.</div>');
    }
}


function tooltip_control(){
    let elSwitch = document.querySelector('.socialMedia.switch:not(.active)');
    let count = document.querySelectorAll('.social-choices > div:not(.alert)');
    let attributes = {
        'data-toggle': 'tooltip',
        'data-placement' : 'top'
    };

    if(count.length){
        if(!tippyControl) {
            for (let i in attributes) {
                elSwitch.setAttribute(i, attributes[i]);
            }

            tippyControl = tippy(elSwitch, {
                content: 'Remove current selection to change icon type.'
            });
        }
    }else{

        for(let i in attributes){
            elSwitch.removeAttribute(i);
        }
        tippyControl.destroy();
        tippyControl = '';
    }
}
