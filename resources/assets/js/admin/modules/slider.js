import * as Slider from "nouislider";

export function slider(){
    let sliderControl = document.querySelector('.slider-enable');

    if(sliderControl) {
        let slideValue = sliderControl.nextElementSibling;

        Slider.create(sliderControl, {
            start: [parseInt(sliderControl.dataset.sliderValue)],
            connect: true,
            snap: true,
            range:{
                'min': [1],
                '30%': [2],
                '60%': [3],
                'max': [4]
            }
        });

        sliderControl.noUiSlider.on('update', (values, handle) => {
            slideValue.value = parseInt(values[handle]);

            document.querySelector('.option.active').classList.remove('active');
            document.querySelector('.option.col' + parseInt(values[handle])).classList.add('active');
        });
    }

}
