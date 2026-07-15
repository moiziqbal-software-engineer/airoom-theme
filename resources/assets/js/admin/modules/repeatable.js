import {getClosest} from '../utilities/functions';
import {quillBox} from './quill';
import * as Velocity from 'velocity-animate';

/**
 * Handles adding new repeatable rows on demand
 */
export function repeatFields() {
  checkRowCount();
  clearRow();

  const btn = document.querySelectorAll('.repeat-add-row');
  if (btn.length) {
    btn.forEach((p) => {
      p.addEventListener('click', (e) => {
        e.preventDefault();

        const data = {
          'action': 'add_repeat',
          'next': e.target.dataset.next,
          'fields': e.target.dataset.fields,
        };
        let fields = '';

        for (const i in data) {
          fields += i + '=' + data[i] + '&';
        }

        fetch(adminjsvars.ajax, {
          method: 'POST',
          body: fields,
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
        })
            .then((i) => i.text())
            .then((i) => {
              const parent = getClosest(e.target, '.airoom-repeat-wrap');

              parent.insertAdjacentHTML('beforeend', i);
              e.target.dataset.next = Number(e.target.dataset.next) + 1;

              quillBox();
              checkRowCount();
            })
            .catch((e) => {
              console.log(e);
            });
      });
    });
  }
}

/**
 * Handles adding the clean button to rows when more than one exists
 */
function checkRowCount() {
  const rows = document.querySelectorAll('.repeat-row');
  if (rows.length > 1) {
    rows.forEach((e) => {
      if (!e.querySelector('.row-clear')) {
        const el = document.createElement('div');
        el.classList.add('row-clear');
        el.innerHTML = '<i class="fas fa-times-circle"></i>';

        e.insertBefore(el, e.childNodes[0]);
      }
    });
  } else {
    rows.forEach((e) => {
      if (e.querySelector('.row-clear')) {
        e.querySelector('.row-clear').remove();
      }
    });
  }
}


/**
 * Handles removing rows when more than one exists
 */
function clearRow() {
  document.addEventListener('click', (e) => {
    if (e.target.classList.contains('row-clear') || e.target.parentElement.classList.contains('row-clear')) {
      e.preventDefault();

      // Get the parent element
      const parent = getClosest(e.target, '.repeat-row');

      // Check if the parent was found
      if (parent) {
        Velocity(parent, 'fadeOut', {duration: 400})
            .then(() => {
              parent.remove();
              checkRowCount();
            });
      }
    }
  });
}

