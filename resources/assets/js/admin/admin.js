import * as jQuery from 'jquery';
import * as c from 'js-cookie';

import select2 from "select2";

//Import custom scripts
import './admin_save';


import {value_change} from "./utilities/functions";
import {socialMedia} from "./modules/socialMedia";
import {imageMedia, imageReset, imageSorting} from './modules/media';
import {menuControl} from './modules/menuControl';
import {typography} from "./modules/typography";
import {colorPicker} from "./modules/colorPicker";
import {switchToggle} from "./modules/switchToggle";
import {slider} from "./modules/slider";
import {metaControl} from './modules/meta';
import {codeEditor} from "./modules/editor";

import {quillBox} from './modules/quill';
import {repeatFields} from './modules/repeatable';

//Select Handler
jQuery('.select2').select2();

// Check if there is a cookie set for the theme options page
const airoomContent = document.querySelector('.airoom-content');
if (airoomContent) {
  const lastPage = c.get('airoom-clicked');

  if (typeof lastPage != 'undefined') {
    const $this = document.querySelector('a[data-content=\'' + lastPage + '\']');
    console.log($this);
    menuControl($this);
  } else {
    const btn = document.querySelector('#airoom-menu > li:first-child > a');
    menuControl(btn);
  }
}

//Apply value change check
if( document.querySelector('#airoom-control') || document.querySelector('#bandwidth-control') ){
  value_change();
}

// Meta click control
metaControl();

// Image Upload Dialogue Control
imageMedia();

/* Multi Image Sorting Control */
imageSorting();

// Image reset
imageReset();

//JS and CSS editor
codeEditor();

//Social Media Control
socialMedia();

//Switch Toggle Control
switchToggle();

//Bootstrap Slider
slider();

//Google Fonts Control
typography();

//Color Picker
colorPicker();

// Start quill editor
quillBox();

// Start Repeatable Fields
repeatFields();
