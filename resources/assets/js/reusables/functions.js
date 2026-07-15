/**
 * Returns the next element that matches the desired matching element
 *
 * @param $this
 * @param el
 * @returns {*|Element|boolean}
 */
export function nextAllVisible($this, el) {
  // eslint-disable-next-line max-len
  for (; $this && typeof $this !== undefined; $this = $this.nextElementSibling) {
    if ($this.matches(el)) {
      return $this;
    }
  }

  return true;
}

/**
 * Checks if the next matching element is visible or not
 *
 * @param $this
 * @param el
 * @return {boolean}
 */
export function nextAll($this, el) {
  // eslint-disable-next-line max-len
  for (; $this && typeof $this !== undefined; $this = $this.nextElementSibling) {
    if ($this.matches(el) && $this.offsetParent === null) {
      return false;
    }
  }

  return false;
}

/**
 * A chainable function for using classlist
 *
 * @param el
 * @return {{add: (function(*=): add), toggle: (function(*=): toggle), remove: (function(*=): remove)}}
 */
export function classList(el) {
  const list = el.classList;

  return {
    toggle: function(c) {
      list.toggle(c);
      return this;
    },
    add: function(c) {
      list.add(c);
      return this;
    },
    remove: function(c) {
      list.remove(c);
      return this;
    },
  };
}

/**
 * Get the closest parent that matches the desired element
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


/**
 * Makes it possible to only fire one event at a time
 *
 * @param func
 * @return {(function(*): void)|*}
 */
export function debounce(func) {
  let timer;

  return function(event) {
    if (timer) clearTimeout(timer);
    timer = setTimeout(func, 100, event);
  };
}
