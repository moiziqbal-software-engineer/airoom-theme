import ReactDOM from "react-dom";
import React from "react";

import App from "./components/carousel-full-screen/carousel-full-screen";

ReactDOM.render( <App images={data} dots={dots}/>, document.getElementById('full-width-carousel') );
