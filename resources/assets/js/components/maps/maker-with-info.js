
import React, { useState } from 'react'
import {
    InfoWindow,
    Marker
} from 'react-google-maps'
// import ProjectGallery from '../project-gallery'
//import ImageMap from "../images_graphQL/image_mapMarker"


// const mapMarker = require('../../images/map-marker.svg')

const rightArrowIcon = require('../../../images/right-arrow.svg').default;


const MarkerWithInfo = ({ image, markerLat, markerLong, infoboxMessage, pinIcon, withInfo }) => {
    const [isInfoboxVisible, setIsInfoVisible] = useState(false);
    // const [galleryVisible, setGalleryVisible] = useState(false);

    // const onGalleryClose = () => setGalleryVisible(false);

    return (
        <Marker
            key={image}
            icon={pinIcon}
            position={{
                lat: markerLat,
                lng: markerLong,
            }}
            // onClick={() => setGalleryVisible(true)}
            onMouseOver={() => withInfo && setIsInfoVisible(true)}
            onFocus={()=> withInfo && setIsInfoVisible(true)}
            onMouseOut={()=> withInfo && setIsInfoVisible(false)}
            onBlur={()=> withInfo && setIsInfoVisible(false)}
        >
            {isInfoboxVisible && (
                <InfoWindow
                    className='info-box__map'
                    pixelOffset={10}
                    disableAutoPan={false}
                    // onCloseClick={() => setIsInfoVisible(false)}
                    options={{
                        disableAutoPan: false
                    }}
                >
                    <div className="info-box__map">
                        {/*<ImageMap
                            imageName={image}
                            className="img"
                            alt={infoboxMessage}
                        />*/}
                        <div className="info-box__info">
                            <h4 className="marker-header">{infoboxMessage}</h4>
                            {/* <img src={rightArrowIcon} alt="next"/> */}
                        </div>
                    </div>
                </InfoWindow>
            )}
            {/* {
                galleryVisible && (
                    <ProjectGallery
                    visible={galleryVisible}
                    onClose={onGalleryClose}
                />
                )

            } */}
        </Marker>
    )
}

export default MarkerWithInfo
