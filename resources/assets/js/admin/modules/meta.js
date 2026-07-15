import {getClosest} from '../utilities/functions';

export function metaControl() {
  const metaNav = document.querySelectorAll('#meta-nav a');
  if (metaNav.length) {
    metaNav.forEach((e) => {
      e.addEventListener('click', (i) => {
        i.preventDefault();

        document.querySelector('#meta-nav a.airoomactive').classList.remove('airoomactive');
        i.currentTarget.classList.add('airoomactive');

        const el = i.currentTarget.dataset.content;
        const parent = getClosest(i.target, '.airoom-metabox');

        parent.querySelector('.menu_section.active').classList.remove('active');
        document.querySelector(el).classList.add('active');
      });
    });
  }
}
