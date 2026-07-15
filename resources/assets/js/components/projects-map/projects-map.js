import React, { useState, useContext } from 'react';
import { Row, Col, Typography, Button } from 'antd';
// import Image from '../images_graphQL/homePage_GQL';
import '../../../styles/projects-map-section.less';
import MapWithMarker from '../maps/googleMapWithMarker';
// import AppContext from '../app-context';


const { Title } = Typography;

const phoneIcon = require('../../../images/phone-icon.svg').default;
const mapPinRed = require('../../../images/map-pin.svg').default;
const mapPinGray = require('../../../images/pin_gray.svg').default;
const dots = require('../../../images/dots.png').default;
const imagetest = require('../../../images/home-page/map_placeholder1.png').default;

const ProjectsMapSection = (props) => {
    //const { toggleConsultationModal } = useContext(AppContext);
    const [showMapPlaceholder, setShowMapPlaceholder] = useState(true);

    return (
        <div className="p-map" style={props.style}>
            <img className="p-map__dots-top" src={dots} alt="dots" />
            <img className="p-map__dots-bottom" src={dots} alt="dots" />

            <Row align="center">
                <Col className="p-map__heading-wrapper">
                    <Row>
                        <Col offset={1} lg={{ offset: 3 }}>
                            <div className="p-map__heading--sub">See our project map</div>
                            <Title level={2} className="p-map__heading--main">
                                Airoom is building in your neighborhood
                            </Title>
                        </Col>
                    </Row>

                    <Row className="p-map__heading--description-row">
                        <Col
                            className="p-map__heading--description"
                            xs={{ span: 24, offset: 0 }}
                            lg={{ span: 11, offset: 3 }}
                        >
                            "Airoom Architects, Builders and Remodelers" have 60+ years of
                            experience in home remodeling and building in the Chicagoland
                            area. Use the map below to explore some of the completed
                            projects in your area.
                        </Col>
                        <Col
                            className="p-map__heading--ctas"
                            xs={{ span: 23, offset: 1 }}
                            lg={{ span: 10, offset: 0 }}
                        >
                            <a className="phone-href" href="tel:+18472135107">
                                <img src={phoneIcon} /> (847) 213-5107
                            </a>

                            {/*<Button type="primary" onClick={toggleConsultationModal}>
                                Start Your Project
                            </Button>*/}
                        </Col>
                    </Row>
                </Col>
            </Row>

            <Row align="center" className="pms__map-section">
                <Col xs={{ span: 24 }} lg={{ span: 20 }}>
                    {!showMapPlaceholder && (
                        <Row>
                            <div className="map-legend">
                                <img
                                    src={mapPinRed}
                                    style={{ width: 30, marginBottom: '1em' }}
                                />
                                <p style={{ fontSize: 16, marginLeft: 5 }}>Featured Projects</p>
                                <img
                                    src={mapPinGray}
                                    style={{ width: 30, marginBottom: '1.2em', marginLeft: 20 }}
                                />
                                <p style={{ fontSize: 16, marginLeft: 5 }}>
                                    Completed Projects
                                </p>
                            </div>
                        </Row>
                    )}
                    {showMapPlaceholder ? (
                        <div
                            className="pms__map-placeholder"
                            onClick={() => setShowMapPlaceholder(false)}
                        >
                            {/*<Image imageName="map_placeholder1.png" />*/}
                            <img src={imagetest} style={{ width: '100%' }} />
                        </div>
                    ) : (
                        <MapWithMarker />
                    )}
                    {/* { !showMapPlaceholder && <MapWithMarker/> } */}
                </Col>
            </Row>
        </div>
    );
};

export default ProjectsMapSection;
