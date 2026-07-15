import React from "react"


const WPHomeImages = (props) => {
    const thumbnail = props.url.thumbnail;
    const medium = props.url.medium;
    const medium_large = props.url.medium_large;
    const large = props.url.large;
    const full = props.url.full;
    const alt = props.url.alt;


    return(
        <>
            <div className={"fs-carousel__image gatsby-image-wrapper"} style={{position: "relative", overflow: "hidden"}} >
                <img src={full} alt={alt} className="fs-carousel__image" key={props.idx} />
                <picture>
                    <source srcSet={thumbnail + " 200w," +
                        medium + " 400w," +
                        medium_large + " 800w," +
                        large + " 1200w," +
                        full + " 1600w," +
                        full + " 6000w"}/>
                    <img srcSet={thumbnail + " 200w," +
                    medium + " 400w," +
                    medium_large + " 800w," +
                    large + " 1200w," +
                    full + " 1600w," +
                    full + " 6000w"}
                         src={full}
                         alt={alt} loading="lazy"
                         style={{position: 'absolute', top: '0px', left: '0px', width: '100%', height: '100%', objectFit: 'cover', objectPosition: 'center center', opacity: 1, transition: 'opacity 500ms ease 0s'}}/>
                </picture>
            </div>
        </>
    )
};

export default WPHomeImages;
