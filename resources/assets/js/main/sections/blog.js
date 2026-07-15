window.addEventListener('DOMContentLoaded', () => {
// Handles the category dropdown
    if (document.getElementById('category-js-dropdown')) {
        let cat = document.querySelector('.category-links'),
            li = cat.querySelector('ul li:first-child');

        if (li) {
            li.addEventListener('click', e => {
                cat.classList.toggle('open');
            });
        }
    }

//Handles the social share button
    let socialShare = document.querySelectorAll('.airoom-social-sharing');
    if (socialShare.length) {
        socialShare.forEach(e => {
            let button = e.querySelector('.share-button');

            button.addEventListener('click', i => {
                e.classList.toggle('open');
            });
        });
    }

// Handles the reply buttons
    let replyBtn = document.querySelectorAll('.airoom-comments-section .comment-reply-link');
    if (replyBtn.length) {
        replyBtn.forEach(e => {
            e.addEventListener('click', i => {
                i.preventDefault();

                const {dataset: {commentid, belowelement, replyto}} = i.target;
                createReplyForm(commentid, belowelement, replyto);
            });
        });

        document.addEventListener('click', e => {
            if (e.target.classList.contains('cancel-form')) {
                e.preventDefault();

                e.target.parentElement.remove();
            }
        });
    }

    /**
     * Generates the reply form.
     *
     * @param commentid
     * @param belowelement
     * @param replyto
     */
    const createReplyForm = (commentid, belowelement, replyto) => {
        let wrapper = document.createElement('div');
        wrapper.classList.add('reply-form');

        let cancel = document.createElement('div');
        cancel.classList.add('cancel-form');
        cancel.innerText = 'Cancel Reply';
        wrapper.append(cancel);

        let header = document.createElement('h4');
        header.innerText = replyto;
        wrapper.append(header);

        let form = document.getElementById('respond').cloneNode(true);
        form.querySelector('#comment_parent').value = commentid;
        wrapper.append(form);

        let append = document.getElementById(belowelement);
        append.after(wrapper);
    }

});
