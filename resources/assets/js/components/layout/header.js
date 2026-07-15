import * as Velocity from "velocity-animate";
import {getClosest} from "../../reusables/functions";


window.addEventListener('DOMContentLoaded', () => {

    if(window.innerWidth > 991) {
        const navHeader = document.querySelectorAll('.airoom-header:not(.search)');
        document.querySelector('.airoom-mobile').style.display = 'none';
        if (navHeader) {
            navHeader.forEach(i => {
                document.addEventListener('scroll', e => {
                    if (window.scrollY > 50 && !i.classList.contains('scrolled')) {
                        i.classList.add('scrolled');
                        i.querySelector('.airoom-standard').style.display = 'none';
                        i.querySelector('.airoom-scrolled').style.display = 'block';
                    } else if (window.scrollY < 10 && i.classList.contains('scrolled')) {
                        i.classList.remove('scrolled');
                        i.querySelector('.airoom-scrolled').style.display = 'none';
                        i.querySelector('.airoom-standard').style.display = 'block';
                    }

                });

                if (window.scrollY > 50) {
                    i.classList.add('scrolled');
                    i.querySelector('.airoom-standard').style.display = 'none';
                    i.querySelector('.airoom-scrolled').style.display = 'block';
                }
            });
        }
    } else{
        if(document.querySelector('.airoom-standard')) {
            document.querySelector('.airoom-standard').style.display = 'none';
        }
        if(document.querySelector('.airoom-scrolled')) {
            document.querySelector('.airoom-scrolled').style.display = 'none';
        }
    }


    /**
     * Handles the display of the header search form
     *
     * @type {*|Element|HTMLElement}
    **/
    let headerSearch = document.querySelectorAll('.search-toggle');
    if ( headerSearch.length ) {
        headerSearch.forEach( i => {
            i.addEventListener('click', e => {
                e.preventDefault();

                /*var element = document.getElementById('airoom-search-form');
                if(element.style.display === "none"){
                    element.style.display = "block";
                }else{
                    element.style.display = "none";
                }*/

                let wrapper = getClosest(e.target, 'header');
                let searchWrap = wrapper.querySelector('.airoom-search-form');

                if( ! wrapper.classList.contains('mobile') ) {
                    if ( searchWrap.clientWidth > 0 ) {
                        Velocity(searchWrap, {width: 0}, {duration: 400})
                            .then( _ => {
                                searchWrap.parentElement.classList.remove('add-position');
                            });
                    } else {
                        searchWrap.parentElement.classList.add('add-position');
                        Velocity(searchWrap, {width: '400px'}, {duration: 400});
                    }

                } else {
                    if(searchWrap.offsetParent){
                        Velocity(searchWrap, "slideUp", {duration: 400});
                    } else {
                        Velocity(searchWrap, "slideDown", {duration: 400});
                    }

                }
            });
        });
    }

    /**
     * Handles mobile drawer
     *
     * @type {*|Element}
     */
    let mobileDisplay = document.querySelector('.mobile-btn'),
    mobileDrawer = document.querySelector('.mobile-menu-drawer');
    if ( mobileDisplay ) {
        let mobileHeaderSize = document.querySelector('.airoom-prime-header.mobile').clientHeight;
        mobileDrawer.style.maxHeight = (window.innerHeight - mobileHeaderSize) + 'px';

        //Update on resize
        window.addEventListener('resize', e => {
            mobileHeaderSize = document.querySelector('.airoom-prime-header.mobile').clientHeight;
            mobileDrawer.style.maxHeight = (window.innerHeight - mobileHeaderSize) + 'px';
        });

        mobileDisplay.addEventListener('click', e => {
            e.preventDefault();

            if(e.currentTarget.classList.contains('active')){
                e.currentTarget.classList.remove('active');
                Velocity(mobileDrawer, "slideUp", {duration: 300});
            }else{
                e.currentTarget.classList.add('active');
                Velocity(mobileDrawer, "slideDown", {duration: 300});
            }
        });
    }


/**
 *
 * Handles the hover functionality for the bottom menu area
 *
 */
const headerSearchString = ".airoom-prime-header.mobile .primaryNavigationContainer > ul > li.menu-item-has-children > span";
const desktopHeaderTopLevelNav = document.querySelectorAll( headerSearchString );
if ( desktopHeaderTopLevelNav.length ) {
    desktopHeaderTopLevelNav.forEach(e => {
        subMenuControl(e, headerSearchString);
    });
}

function subMenuControl ( el, string ) {
    el.addEventListener('click', i => {
        i.preventDefault();

        let currentState = i.target.classList.contains('active');
        document.querySelectorAll(string + '.active').forEach( o => {
            toggleHeader(o);
        });

        if ( ! currentState ) {
            toggleHeader(i.target);
        }

    });
}

function toggleHeader( e ) {
    e.classList.toggle('active');
    e.nextElementSibling.classList.toggle('active');
}

    /**
     *
     * Handles the mobile buttons and form
     *
     */
    //const mobileButtonString = '.form-mobile';
    let mobilebutton = document.querySelector('button.main-mobile-button');
    if ( mobilebutton ) {
        let mobileWrapper = document.querySelector('.mobile-form');
        // let mobileForm = mobileWrapper.getElementsByTagName('div')[0];
        mobileWrapper.insertAdjacentHTML('afterbegin','<div class="modalClose"><a href="#">X</a></div>');
        mobilebutton.addEventListener('click', (e) => {
            mobileWrapper.style.display = 'block';
            e.preventDefault();
            Velocity(mobileWrapper, {opacity: 1}, {duration: 400})
                .then(_ => {
                    //mobileWrapper.parentElement.classList.remove('add-position');
                });

            if (e.target === mobilebutton) {
                e.target.style.setProperty('display', 'none', 'important');
            } else{
                e.target.parentNode.style.setProperty('display', 'none', 'important');
            }
        });

        let closeButton = mobileWrapper.querySelector('.modalClose');
        if(closeButton){
            closeButton.getElementsByTagName('a')[0].addEventListener('click', (e) => {
                e.preventDefault();
                mobilebutton.style.display = "inline-block";
                Velocity(mobileWrapper, {opacity: 0}, {duration: 400});
                mobileWrapper.style.display = 'none';
            });
        }

    }

    /*
    *
    *  Auto load mobile form
     */
    if(loadMobileForm){
        if(window.innerWidth < 992) {
            let mainmobilebutton = document.querySelector('button.main-mobile-button');
            if(mainmobilebutton){
                mainmobilebutton.click();
            }
        }
    }
});
