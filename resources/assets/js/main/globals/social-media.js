window.addEventListener('DOMContentLoaded', () => {

    /**
     * Handles the click event when sharing to social media
     *
     * @type {[]|NodeListOf<HTMLElementTagNameMap[string]>|NodeListOf<Element>|NodeListOf<SVGElementTagNameMap[string]>}
     */
    var social = document.querySelectorAll('.social-click');
    if (social.length) {
        social.forEach(i => {
            i.addEventListener('click', e => {
                e.preventDefault();

                window.open(e.currentTarget.href, '_blank', 'location=yes, height=570, width=520');
            });
        });
    }
});
