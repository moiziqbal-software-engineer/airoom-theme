import React from "react";
import Truncate from 'react-truncate';

import "../../../styles/testimonial.less";

const starRed = require('../../../images/reviews/star-red.svg').default;
const starGrey = require('../../../images/reviews/star-grey.svg').default;
const starRedGrey = require('../../../images/reviews/star-red-grey.svg').default;
const link = require('../../../images/reviews/link.png').default;
const facebook = require('../../../images/facebook-small.png').default;
const google = require('../../../images/google-small.png').default;
const houzz = require('../../../images/houzz-small.png').default;

const logoMap = {
    Facebook: facebook,
    Google: google,
    Houzz: houzz
}

const onClick = (reviewUrl) => {
    if(typeof window !== `undefined`){
        window.open(reviewUrl);
    }

}

const StarsRating = ({ rating }) => (
    <div className="stars">
        <img src={starRed} alt="star" />
        <img src={starRed} alt="star" />
        <img src={starRed} alt="star" />
        <img src={starRed} alt="star" />
        <img src={ rating <= 4 ? starGrey : rating < 4.5 ? starRedGrey : starRed} alt="star" />
    </div>
);

const Testimonial = (data, idx) => {
    const {
        sourceType,
        rating,
        reviewDate,
        comments,
        reviewer: { firstName, lastName },
        reviewUrl
    } = data;

    const sourceLogo = logoMap[sourceType];

    const click = () => onClick(reviewUrl);

    return (
        <div className="testimonial" key={firstName + lastName + idx} onClick={click}>
            <div className="testimonial__info">
                <img className="testimonial__info--link-icon" src={link} alt="link icon" />
                <div className="testimonial__info--left">
                    <div className="testimonial__info--user">
                        { `${ firstName || '' } ${ lastName || '' }` }
                    </div>
                    <div className="testimonial__info--date">
                        { reviewDate }
                    </div>
                </div>
                <div className="testimonial__info--right">
                    <StarsRating rating={rating} />
                </div>
            </div>

            <div className="testimonial__comment">
                <Truncate
                    lines={5}
                >
                    { comments }
                </Truncate>
            </div>

            <div className="testimonial__footer">
                <div className="testimonial__footer--date">
                    { reviewDate }
                </div>
                <div className="testimonial__footer--source">
                    { sourceLogo ? <img src={sourceLogo} alt="google logo" style={{width: 40, height: 40}}/> : sourceType }
                </div>
            </div>
        </div>
    );
};

export const TestimonialCard = (data) => {
    const {
        title,
        sourceType,
        rating,
        reviewDate,
        comments,
        reviewUrl,
        reviewer: { firstName, lastName }
    } = data;

    const sourceLogo = logoMap[sourceType];

    const click = () => onClick(reviewUrl);

    return (
        <div className="testimonial-c" key={firstName + lastName} onClick={click}>
            <div>
                <img className="testimonial-c__link-icon" src={link} alt="link icon" />
                <div className="testimonial-c__info">
                    <div className="testimonial-c__info--title">
                        { title }
                    </div>
                    <div className="testimonial-c__info--user">
                        { `${ firstName || '' } ${ lastName || '' }` }
                    </div>
                    <div className="testimonial-c__info--rating">
                        <div className="testimonial-c__info--numeric-rating">
                            <span className="white-letter">{rating}</span>
                            <span>{` / 5`}</span>

                        </div>
                        <StarsRating rating={rating} />
                    </div>
                    <div className="testimonial-c__comment">
                        { comments }
                    </div>
                </div>
            </div>

            <div className="testimonial-c__footer">
                <div className="testimonial-c__footer--date">
                    { reviewDate }
                </div>
                <div className="testimonial-c__footer--source">
                    { sourceLogo ? <img src={sourceLogo} alt="logo" /> : sourceType }
                </div>
            </div>
        </div>
    );
};

export default Testimonial;
