import React, {useState, useRef, useEffect} from 'react';
import { Carousel } from 'antd';

import "../../../styles/carousel-full-screen.less";
import WPHomeImages from "../images_graphQL/wp_home_image_versions";



const CarouselFullScreen = (props) => {
    const images = props.images;
    const [currentSlide, setCurrentSlide] = useState(0);
    const slider = useRef(null);
    const bannerEffect = props.bannerEffect;

    const onChange = (currentSlide) => {
        setCurrentSlide(currentSlide);
    };

    const onClickNext = () => {
        slider.current.next();
    };

    const onClickPrevious = () => {
        slider.current.prev();
    };

    useEffect(() => {
        if (bannerEffect === "scrollx") {
            document.querySelectorAll(".ant-carousel .slick-slide .fs-carousel__image").forEach((slide) => {
                slide.style.animation = "none";
            });
        }
    }, [bannerEffect]);

    return (
        <div className="carousel-full-screen">
            <Carousel
                autoplay={true}
                dots={false}
                afterChange={onChange}
                ref={slider}
                effect={bannerEffect}
                autoplaySpeed={5000}
                infinite={true}
                speed={3000}
                pauseOnHover={false}
                pauseOnFocus={false}
                waitForAnimate={false}
            >
                {

                    images.map((image, idx) => (
                        <WPHomeImages url={image} number={idx} key={idx} />
                        // <img src={item['img-url']} alt={item['img-num']} className="fs-carousel__image" key={idx} />
                    ))
                }

            </Carousel>
        </div>
    );
};

export default CarouselFullScreen;
