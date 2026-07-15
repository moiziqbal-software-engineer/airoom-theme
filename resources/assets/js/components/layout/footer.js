

window.addEventListener('DOMContentLoaded', () => {


    /**
    *
    * Handles the mobile buttons and form
    *
    */
    //const mobileButtonString = '.form-mobile';
    let mobileFooterButton = document.querySelector('button.start-project');
    if ( mobileFooterButton ) {
        const url = mobileFooterButton.dataset.action;

        mobileFooterButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.href = url;
        });

        /*let mobileFooterWrapper = document.querySelector('.form-footer-mobile');
        // let mobileForm = mobileWrapper.getElementsByTagName('div')[0];
        mobileFooterWrapper.insertAdjacentHTML('afterbegin','<div class="modalClose"><a href="#">X</a></div>');
        mobileFooterButton.addEventListener('click', (e) => {
            e.preventDefault();
            Velocity(mobileFooterWrapper, {opacity: 1}, {duration: 400})
                .then(_ => {
                    //mobileWrapper.parentElement.classList.remove('add-position');
                });

            if (e.target === mobileFooterButton) {
                e.target.style.setProperty('display', 'none', 'important');
            } else{
                e.target.parentNode.style.setProperty('display', 'none', 'important');
            }
        });

        let closeButton = mobileFooterWrapper.querySelector('.modalClose');
        if(closeButton){
            closeButton.getElementsByTagName('a')[0].addEventListener('click', (e) => {
                e.preventDefault();
                mobileFooterButton.style.display = "inline-block";
                Velocity(mobileFooterWrapper, {opacity: 0}, {duration: 400});
            });
        }*/

    }

});
