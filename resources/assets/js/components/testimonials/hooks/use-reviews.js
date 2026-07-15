import { useState, useEffect } from 'react';

const BUSINESS_ID = '157919195973337';
const API_KEY = 'rf3sNFGf9TJN0TLdwWOo7EUfsk5hdjeq';
const PAYLOAD = {
    "ratings": [ 4, 5 ]
};
const NUMBER_OF_REVIEWS_TO_FETCH = 100;
const url = `https://api.birdeye.com/resources/v1/review/businessId/${BUSINESS_ID}?sindex=0&count=${NUMBER_OF_REVIEWS_TO_FETCH}&api_key=${API_KEY}`;

const useReviews = () => {
    const [reviews, setReviews] = useState([]);

    useEffect(() => {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(PAYLOAD) // body data type must match "Content-Type" header
        })
            .then(response => response.json())
            .then(data => {
                const filteredReviewsWithComments = data.filter(review => review.comments);
                const reviewsToPublish = filteredReviewsWithComments.filter(review => review.comments.length > 100)
                setReviews(reviewsToPublish.slice(0,10));
            });
    }, []);

    return reviews;
};

export default useReviews;
