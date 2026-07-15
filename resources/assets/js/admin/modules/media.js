import * as Velocity from 'velocity-animate';
import Sortable from 'sortablejs';

/**
 * Handle image uploading
 */
export function imageMedia() {
  let file_frame; let multi; let title; let id; let file; let imageSelect; let imageClass; let $html;
  let imageURL; let imageWidth; let imageHeight;
  const uploadEl = document.querySelectorAll('.upload');

  if (uploadEl.length) {
    uploadEl.forEach((e) => {
      e.addEventListener('click', (i) => {
        i.preventDefault();

        multi = i.currentTarget.dataset.multi;

        title = i.currentTarget.dataset.title;

        id = i.currentTarget.dataset.image;

        file = i.currentTarget.dataset.file;


        // Check if the file frame is already available and it so open it.
        if (file_frame) {
          file_frame.open();

          return;
        }


        // Establish the file_frame variable with the WordPress media module.
        file_frame = wp.media({

          title: title,

          button: {text: 'Select Image'},

          multiple: multi,

        });


        // Handle the on select functionality of the file_frame
        file_frame.on('select', () => {
          if (multi) {
            imageSelect = file_frame.state().get('selection').toJSON();

            imageSelect.forEach(function(value, index) {
              delete value.compat;

              if (typeof value.sizes.thumbnail !== 'undefined') {
                imageURL = value.sizes.thumbnail.url;
                imageWidth = value.sizes.thumbnail.width;
                imageHeight = value.sizes.thumbnail.height;
              } else {
                imageURL = value.url;
                imageWidth = value.width;
                imageHeight = value.height;
              }

              $html = '<li class="galleryIndImage">';
              $html += '<img src="' + imageURL + '" width="' + imageWidth + 'px" height="' + imageHeight + 'px">';
              $html += '<input type="hidden" name="' + id + '[]" value="' + value.id + '" />';
              $html += '<i class="fa fa-times-circle" aria-hidden="true"></i>';
              $html += '</li>';

              document.querySelector('div[data-receive=\'' + id + '\'] ul').innerHTML += $html;
            });
          } else {
            imageSelect = file_frame.state().get('selection').first().toJSON();
            imageClass = document.querySelector('.' + id);


            if (!file) {
              document.querySelector('#' + id).value = imageSelect.id;
              imageClass.classList.remove('no-image');

              imageClass.querySelector('div').style = 'background-image: url(' + imageSelect.url + ')';
            } else {
              document.querySelector('#' + id).value = imageSelect.url;
            }
          }
        });


        file_frame.open();
      });
    });
  }
}

/**
 * Image sorting functionality
 */
export function imageSorting() {
  const sortTable = document.getElementById('imageSortable');
  document.addEventListener('click', (e) => {
    if (e.target.nodeName === 'I' && e.target.parentElement.classList.contains('galleryIndImage')) {
      Velocity(e.target.parentElement, 'fadeOut', {duration: 300}).then(() => {
        e.target.parentElement.remove();
      });
    }
  });

  if (sortTable) {
    Sortable.create(sortTable, {
      handle: '.galleryIndImage',
    });
  }
}


/**
 * Resets images
 */
export function imageReset() {
  const pageReset = document.querySelectorAll('a.reset');
  if (pageReset.length) {
    pageReset.forEach((i) => {
      i.addEventListener('click', (e) => {
        e.preventDefault();

        const id = e.target.dataset.image;
        const imageID = document.querySelector('.' + id);

        if (e.target.classList.contains('multi')) {
          document.querySelector('div[data-receive=\'' + id + '\'] ul').innerHTML = '';
        } else {
          document.querySelector('#' + id).value = '';
          imageID.classList.add('no-image');
          imageID.querySelector('div').removeAttribute('style');
        }
      });
    });
  }
}
