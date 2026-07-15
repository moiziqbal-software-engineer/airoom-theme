import ReactDOM from "react-dom";
import React from "react";

import App from "./components/carousel-full-screen/carousel-full-screen-home";

ReactDOM.render( <App images={data} bannerEffect={bannerEffect}/>, document.getElementById('full-width-carousel') );
