import React from 'react';
import Carousel from "nuka-carousel";
import { Row, Col } from 'antd';


import "../../../styles/fields-of-work-carousel.less";
import WPFieldWorkImages from "../images_graphQL/wp_field_of_work_image_versions";

const FieldsOfWorkCarousel = (props) => {


    const images = props.images;

    const renderSlide = (data) => {
        return (
            <a
                key={data.work_category} className={`fowc__slide`}
                href={data.work_category_url}>
                <div className="fowc__slide--overlay" />
                <div className="fowc__slide--labels">
                    <div className="fowc__slide--labels-top">
                        {data.work_category_descriptor}
                    </div>
                    <div className="fowc__slide--labels-bottom">
                        {data.work_category}
                    </div>
                </div>

                {
                    //data.work_categories.map((image, idx) => (
                        <WPFieldWorkImages url={data.url} number={0} key={0}/>
                    //))
                }
                {/*<FieldsOfWork imageName={data.img} className="fowc__slide--image" />*/}


            </a>
        );
    }

    return (
        <Row align="center">
            <Col xs={24} lg={0} className="fields__slider-wrapper-mobile">
                <Carousel
                    className="fowc__carousel"
                    cellAlign="left"
                    heightMode="max"
                    // slideWidth="250px"
                    slidesToScroll={1}
                    slidesToShow={1.5}
                    cellSpacing={15}
                >
                    { images.work_categories.map(renderSlide) }
                </Carousel>
            </Col>
        </Row>
    );


};

export default  FieldsOfWorkCarousel;
