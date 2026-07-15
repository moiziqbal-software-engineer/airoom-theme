import React, {useState, useRef} from 'react';
import { Carousel } from 'antd';
import WPImages from '../images_graphQL/wp_image_versions';

import "../../../styles/carousel-full-screen.less";



const CarouselFullScreen = (props) => {
    const images = props.images;
    const dots = props.dots;
    let showDots = false;

    const [currentSlide, setCurrentSlide] = useState(0);
    const slider = useRef(null);

    const onChange = (currentSlide) => {
        setCurrentSlide(currentSlide);
    };

    const onClickNext = () => {
        slider.current.next();
    };

    const onClickPrevious = () => {
        slider.current.prev();
    };

    if(dots == 1){
        showDots = true;
    }

    return (
        <div className="carousel-full-screen">
            <Carousel
                autoplay={true}
                dots = {false}
                // dots={showDots}
                // dotPosition='right'
                afterChange={onChange}
                ref={slider}
                effect='fade'
                autoplaySpeed={5000}
                infinite={true}
                speed={3000}
                pauseOnHover={false}
                pauseOnFocus={false}
                waitForAnimate={false}
            >
                {

                    images.map((image, idx) => (
                        <WPImages url={image} number={idx} key={idx} />
                        // <img src={item['img-url']} alt={item['img-num']} className="fs-carousel__image" key={idx} />
                    ))
                }

            </Carousel>
        </div>
    );
};

export default CarouselFullScreen;
