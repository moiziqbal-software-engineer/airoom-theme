import {
  classList,
  getClosest,
  nextAll,
  nextAllVisible,
} from '../../reusables/functions';
import * as Velocity from 'velocity-animate';
import * as c from 'js-cookie';


const animationEnd = (function(el) {
  const animations = {
    animation: 'animationend',
    OAnimation: 'oAnimationEnd',
    MozAnimation: 'mozAnimationEnd',
    WebkitAnimation: 'webkitAnimationEnd',
  };

  for (const t in animations) {
    if (el.style[t] !== undefined) {
      return animations[t];
    }
  }
})(document.createElement('div'));

let screen;
let toggle;
let airSub;
let active;
let airContent;
let airoomSub;
let currentScreen;
let activeScreen;
let parentList;

export function menuControl($this) {
  screen = $this.dataset.content;
  toggle = false;

  if (!$this.classList.contains('active')) {
    // eslint-disable-next-line max-len
    if ($this.classList.contains('parent') && nextAllVisible($this, '.airoom-sub-menu')) {
      toggle = true;

      airSub = document.querySelectorAll('.airoom-sub-menu');
      if (airSub.length) {
        airSub.forEach((e) => {
          Velocity(e, 'slideUp', {duration: 300});
        });
      }
    }

    active = document.querySelector('a.active');
    if (active) {
      active.classList.remove('active');
    }

    c.set('airoom-clicked', screen, {expires: 30});
    airContent = document.querySelector('.airoom-content.slideInUp');

    if (airContent) {
      classList(airContent).remove('slideInUp').add('slideOutDown');
      currentScreen = document.querySelector('.airoom-content.' + screen);
      classList(airContent).remove('animated').remove('slideOutDown').add('hide');
      classList(currentScreen).remove('hide').add('animated').add('slideInUp');
      /*airContent.addEventListener(animationEnd, e => {
        console.log('in animate');
        classList(airContent).remove('animated').remove('slideOutDown').add('hide');
        classList(currentScreen).remove('hide').add('animated').add('slideInUp');
      });*/
    } else {
      classList(document.querySelector('.airoom-content.' + screen)).remove('hide').add('animated').add('slideInUp');
    }

    airoomSub = nextAll($this, '.airoom-sub-menu');
    if (airoomSub) {
      if (toggle) {
        if (airoomSub.offsetParent === null) {
          Velocity(airoomSub, 'slideDown', {duration: 300});
        } else {
          Velocity(airoomSub, 'slideUp', {duration: 300});
        }
      }

      activeScreen = airoomSub.querySelector('a[data-content=' + screen + ']');
      if (activeScreen) {
        activeScreen.classList.add('active');
      }
    } else {
      $this.classList.add('active');
    }

    parentList = getClosest($this, '.airoom-sub-menu');
    if (parentList && parentList.offsetParent === null) {
      Velocity(parentList, 'slideDown', {duration: 300});
    }
  }
}

// Used specifically for the bandwidth calculator admin page
/*export function menuControlBandwidth($this) {
  screen = $this.dataset.content;
  toggle = false;

  if (!$this.classList.contains('active')) {
    if ($this.classList.contains('parent') && nextAllVisible($this, '.bandwidth-sub-menu')) {
      toggle = true;

      airSub = document.querySelectorAll('.bandwidth-sub-menu');
      if (airSub.length) {
        airSub.forEach((e) => {
          Velocity(e, 'slideUp', {duration: 300});
        });
      }
    }

    active = document.querySelector('a.active');
    if (active) {
      active.classList.remove('active');
    }

    Cookie.set('airoom-clicked', screen, {expires: 30});
    airContent = document.querySelector('.bandwidth-content.slideInUp');

    if (airContent) {
      classList(airContent).remove('slideInUp').add('slideOutDown');
      currentScreen = document.querySelector('.bandwidth-content.' + screen);
      airContent.addEventListener(animationEnd, (e) => {
        classList(airContent).remove('animated').remove('slideOutDown').add('hide');
        classList(currentScreen).remove('hide').add('animated').add('slideInUp');
      });
    } else {
      classList(document.querySelector('.bandwidth-content.' + screen)).remove('hide').add('animated').add('slideInUp');
    }

    airoomSub = nextAll($this, '.bandwidth-sub-menu');
    if (airoomSub) {
      if (toggle) {
        if (airoomSub.offsetParent === null) {
          Velocity(airoomSub, 'slideDown', {duration: 300});
        } else {
          Velocity(airoomSub, 'slideUp', {duration: 300});
        }
      }

      activeScreen = airoomSub.querySelector('a[data-content=' + screen + ']');
      if (activeScreen) {
        activeScreen.classList.add('active');
      }
    } else {
      $this.classList.add('active');
    }

    parentList = getClosest($this, '.bandwidth-sub-menu');
    if (parentList && parentList.offsetParent === null) {
      Velocity(parentList, 'slideDown', {duration: 300});
    }
  }
}*/


// Theme options click control
const airoomMenu = document.querySelectorAll('.airoom-menu a');
if (airoomMenu.length) {
  airoomMenu.forEach((e) => {
    e.addEventListener('click', (i) => {
      i.preventDefault();
      menuControl(i.currentTarget);
    });
  });
}


// Menu dropdown trigger
const subDrop = document.querySelectorAll('.sub-drop');
if (subDrop.length) {
  subDrop.forEach((e) => {
    const subMenu = e.querySelector('.airoom-sub-menu');
    e.addEventListener('click', (i) => {
      if (subMenu) {
        Velocity(subMenu, 'slideUp', {duration: 300});
      }

      const animation = i.currentTarget.nextElementSibling.offsetParent === null ? 'slideDown' : 'slideUp';
      Velocity(i.currentTarget.nextElementSibling, animation, {duration: 300});
    });
  });
}

// Menu Toggle Click
const toggleTitle = document.querySelectorAll('.toggle-title');
if (toggleTitle.length) {
  toggleTitle.forEach((i) => {
    i.addEventListener('click', (e) => {
      e.target.classList.toggle('open');
      if (e.target.classList.contains('open')) {
        Velocity(e.target.nextElementSibling, 'slideDown', {duration: 300});
      } else {
        Velocity(e.target.nextElementSibling, 'slideUp', {duration: 300});
      }
    });
  });
}

