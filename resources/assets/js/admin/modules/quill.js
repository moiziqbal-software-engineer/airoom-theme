import * as Quill from 'quill';

const Video = Quill.import('formats/video');

/**
 * Overrides the default Video format to add height and width
 */
class CustomVideo extends Video {
  static create(value) {
    const node = super.create(value);
    node.setAttribute('frameborder', '0');
    node.setAttribute('allowfullscreen', true);
    node.setAttribute('src', this.sanitize(value));
    node.setAttribute('width', '560');
    node.setAttribute('height', '315');
    return node;
  }
}

Quill.register('formats/video', CustomVideo, true);

export function quillBox() {
  const editors = document.querySelectorAll('.airoom-quill-editor');
  if (editors.length) {
    editors.forEach((i) => {
      if (!i.previousElementSibling.classList.contains('ql-container')) {
        const quillId = i.previousElementSibling.id;
        const quill = new Quill('#' + quillId, {
          theme: 'snow',
          modules: {
            toolbar: [
              [{header: [false, '1', '2', '3']}],
              ['bold', 'italic', 'underline', 'strike'],
              [{list: 'ordered'}, {list: 'bullet'}],
              ['link', 'video', 'code-block']],
          },
        });

        quill.root.innerHTML = i.value;
        quill.on('text-change', function(delta, oldDelta, source) {
          i.value = quill.root.innerHTML;
        });
      }
    });
  }
}
