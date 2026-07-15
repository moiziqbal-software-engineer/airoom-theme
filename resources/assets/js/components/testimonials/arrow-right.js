import React from "react";

const ArrowRight = ({onClick}) => (
    <svg className="arrow-right" onClick={onClick} width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="40" height="40" transform="matrix(-1 0 0 1 40 0)" fill="black"/>
        <path d="M13 20H27" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
        <path d="M20 27L27 20L20 13" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

export default ArrowRight;
