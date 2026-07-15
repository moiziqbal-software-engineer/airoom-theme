import * as Velocity from "velocity-animate";

/**
 * Alerts the user that they have made changes the need to be saved
 */
export function notification_start(){
  let notify = document.querySelector('.need-save');
  if(notify){
    if(notify.offsetParent === null){

      Velocity(notify, "fadeIn", {duration: 300});

      window.onbeforeunload = function(e){

        let confirmationChange = "The changes that you made have not been changed.";
        e.returnValue = confirmationChange;
        return confirmationChange;
      };
    }
  }
}

/**
 * Checks to see if a value has changed were a notification needs to be displayed
 */
export function value_change(){
  let optionList = ['SELECT', 'INPUT', 'TEXTAREA'];
  document.addEventListener('change', e => {
    if(optionList.includes(e.target.nodeName) && !e.target.classList.contains('social-select-two') && e.target.id != '_import_text'){
      notification_start();
    }
  });
}

/**
 * Determines if the user can toggle the social media tabs
 *
 * @returns {boolean}
 */
export function stop_toggle(){
  let count = document.querySelectorAll('.social-choices > div:not(.alert)');

  if(count.length > 0){
    return false;
  }else{
    return true;
  }
}

/**
 * Returns the closest element of type
 *
 * @param elem
 * @param select
 * @return {*}
 */
export function getClosest(elem, select) {
  for (; elem && elem !== document; elem = elem.parentNode) {
    if (elem.matches(select)) {
      return elem;
    }
  }
}
