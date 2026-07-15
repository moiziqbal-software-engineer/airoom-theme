
import * as React from 'react'

import GoogleMapComponentWithMarker from './GoogleMapComponentWithMarker'


const MapWithMarker = () => (
    <div className='map-section'>
        <GoogleMapComponentWithMarker
            googleMapURL="https://maps.googleapis.com/maps/api/js?&key=AIzaSyAgKv1ZsTThubdy_cqP9c9Dc6TdaKuJbqw&libraries=geometry,drawing,places"
            loadingElement={<div style={{ height: `100%` }} />}
            containerElement={<div style={{ height: `100%` }} />}
            mapElement={<div style={{ height: `100%` }} />}
        />
    </div>
)

export default MapWithMarker
