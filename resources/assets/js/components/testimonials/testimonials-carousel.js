import React, { useState, useEffect } from "react";
import Carousel from "nuka-carousel";

import "../../../styles/testimonials-carousel.less";
import Testimonial from "./testimonial";
import ArrowRight from "./arrow-right";
import ArrowLeft from "./arrow-left";
import useReviews from "./hooks/use-reviews";
import useWindowSize from "./hooks/use-window-size";

const TestimonialsCarousel = () => {
    const [numberOfSlides, setNumberOfSlides] = useState(3);
    const [cellSpacing, setCellSpacing] = useState(10);
    const size = useWindowSize();
    const reviews = useReviews();

    useEffect(() => {
        const { width } = size;
        const isMobileOnly = width <= 576;
        const isTablet = width > 576 && width < 992;

        const slides = isMobileOnly ? 1 : (isTablet ? 2 : 3);
        const spacing = slides === 1 ? 10 : (slides === 2 ? 30 : 70);

        setNumberOfSlides(slides);
        setCellSpacing(spacing);
    }, [size]);

    return reviews && (
        <Carousel
            cellAlign={ numberOfSlides === 3 ? 'left' : 'center' }
            className="reviews__carousel"
            heightMode="max"
            slidesToScroll={1}
            slidesToShow={numberOfSlides}
            cellSpacing={cellSpacing}
            framePadding={ numberOfSlides === 1 ? '20px' : (numberOfSlides === 2 ? '0px' : '60px') }
            renderCenterLeftControls={({ previousSlide }) => (
                <ArrowLeft onClick={previousSlide}/>
            )}
            renderCenterRightControls={({ nextSlide }) => (
                <ArrowRight onClick={nextSlide}/>
            )}
        >
            { reviews.map(Testimonial) }
        </Carousel>
    );
};

export default TestimonialsCarousel;
