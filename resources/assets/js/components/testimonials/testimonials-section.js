import React from 'react';
import {Row, Col, Typography, Button} from 'antd';

import "../../../styles/testimonials-section.less";
import TestimonialsCarousel from "./testimonials-carousel";

const { Title } = Typography;
// const logo = require('../../images/airoom-logo-mobile.svg');
// const image1 = require('../../images/testimonials/01.png');
// const image2 = require('../../images/testimonials/02.png');
// const image3 = require('../../images/testimonials/03.png');
// const image4 = require('../../images/testimonials/04.png');
// const image5 = require('../../images/testimonials/05.png');
// const image6 = require('../../images/testimonials/06.png');
// const image7 = require('../../images/testimonials/07.png');
// const image8 = require('../../images/testimonials/08.png');
// const image9 = require('../../images/testimonials/09.png');
// const image10 = require('../../images/testimonials/10.png');
const stripes = require('../../../images/reviews/stripes.png').default;

const TestimonialsSection = (props) => {

    return (
        <Row align="center" className="testimonials" style={props.style}>
            <img src={stripes} className="testimonials__carousel--stripes" alt="stripes" />
            <Col span={24}>
                <Title level={2} className="testimonials-title">{props.header}</Title>
                <p className="sub_header" style={{maxWidth: `80%`, margin: `auto`}}>{props.subHeader}</p>
            </Col>

            <Col xs={24}>
                <TestimonialsCarousel />
            </Col>
            <Col xs={24}>
                <p className="sub_header">{props.bottomContent}</p>
            </Col>
        </Row>
    );
};

export default TestimonialsSection;
