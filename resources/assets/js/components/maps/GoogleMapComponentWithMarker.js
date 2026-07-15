import * as React from 'react';
import { withScriptjs, withGoogleMap, GoogleMap } from 'react-google-maps';
import MarkerWithInfo from './maker-with-info';
import '../../../styles/projects-map.less';

const mapPin = require('../../../images/map-pin.svg').default;
const mapPinGray = require('../../../images/pin_gray.svg').default;
const styles = require('../../../data/GoogleMapsStyles.json');
const ProjectData = require('../../../data/MapProjectsData.json');
const ProjectDataNoInfo = require('../../../data/MapData_no_info.json');
const GoogleMapComponentWithMarker = withScriptjs(
    withGoogleMap(() => (
        <div>
            <GoogleMap
                defaultZoom={11}
                defaultCenter={{
                    lat: 42.011790,
                    lng: -87.906402,
                }}
                defaultOptions={{
                    disableDefaultUI: true,
                    draggable: true,
                    keyboardShortcuts: false,
                    scaleControl: true,
                    // scrollwheel: true,
                    clickableIcons: false,
                    zoomControl: false,
                    styles: styles,
                }}
            >
                {ProjectDataNoInfo.map((project, idx) => {
                    return (
                        <MarkerWithInfo
                            pinIcon={mapPinGray}
                            key={project.msg + idx}
                            markerLat={project.lat}
                            markerLong={project.long}
                            image={project.imgURL}
                            infoboxMessage={project.msg}
                            dateCompleted={project.completed}
                        />
                    );
                })}
                {ProjectData.map((project, idx) => {
                    return (
                        <MarkerWithInfo
                            pinIcon={mapPin}
                            withInfo={true}
                            key={'project' + idx}
                            markerLat={project.lat}
                            markerLong={project.long}
                            image={project.imgURL}
                            infoboxMessage={project.msg}
                            dateCompleted={project.completed}
                        />
                    );
                })}
            </GoogleMap>
        </div>

    ))
);

export default GoogleMapComponentWithMarker;
