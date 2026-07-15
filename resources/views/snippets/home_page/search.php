<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zip Code / City Geo Redirect</title>
    <style>
    
        .airoom-search-container {
            margin-bottom: 30px;
            text-align: center !important;
            position: relative;
            width: 80%;
            max-width: 700px;
            /* Use Flexbox for centering and aligning items horizontally */
            display: flex;
            flex-wrap: wrap; /* Allows items to wrap on smaller screens */
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            gap: 10px; /* Space between input and button */
        }
        .airoom-search-container input[type="text"] {
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 0px;
            /* Adjust width for flexbox, allows it to grow */
            flex-grow: 1; /* Allows input to take up available space */
            max-width: calc(100% - 120px); /* Adjust max-width to allow space for button */
            box-sizing: border-box;
            margin-right: 0; /* Remove margin-right as gap handles spacing */
        }
        .airoom-search-container button {
            padding: 10px 20px;
            font-size: 1rem;
            background-color: #b02029; /* Changed button color to #b02029 */
            color: white;
            border: none;
            border-radius: 0px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            /* Ensure button doesn't shrink too much */
            flex-shrink: 0;
        }
        .airoom-search-container button:hover {
            background-color: #8c1a22; /* Slightly darker shade for hover */
        }
        #airoom-message {
            margin-top: 15px;
            color: red;
            font-weight: bold;
            min-height: 20px;
            width: 100%; /* Ensure message takes full width */
            text-align: center;
        }
        #airoom-suggestions-container {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: white;
            border: 1px solid #ddd;
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 0 0 5px 5px;
            text-align: left;
            /* Adjustments for flex layout */
            margin-top: 0; /* Remove default margin */
            width: 100%; /* Ensure suggestions span full width of container */
            left: 50%;
            transform: translateX(-50%);
            max-width: 500px; /* Match parent max-width */
        }
        .airoom-suggestion-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }
        .airoom-suggestion-item:last-child {
            border-bottom: none;
        }
        .airoom-suggestion-item:hover {
            background-color: #f0f0f0;
        }
        /* Original location list (hidden, used as data source) */
        #airoom-location-list {
            columns: 4;
            column-gap: 3.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
            display: none;
        }
        #airoom-location-list li {
            padding: 0.5rem 0;
            margin-bottom: 0.5rem;
            transition: transform 0.2s ease-in-out;
        }
        #airoom-location-list a {
            text-decoration: none;
            color: #555;
            font-size: 1.1rem;
            display: block;
            border-left: 3px solid transparent;
            padding-left: 10px;
            transition: all 0.2s ease-in-out;
        }
        #airoom-location-list a:hover {
            transform: translateX(5px);
            border-left-color: #007bff;
            color: #007bff;
        }
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            #airoom-location-list {
                columns: 3;
            }
        }
        @media (max-width: 900px) {
            #airoom-location-list {
                columns: 2;
            }
        }
        @media (max-width: 600px) {
            #airoom-location-list {
                columns: 1;
            }
            .airoom-search-container input[type="text"] {
                width: calc(100% - 20px); /* Full width minus padding */
                margin-right: 0;
                margin-bottom: 10px; /* Add space below input when stacked */
            }
            .airoom-search-container button {
                width: calc(100% - 200px); /* Full width minus padding */
            }
            .airoom-search-container {
                flex-direction: column; /* Stack input and button vertically */
            }
        }
    </style>
</head>
<body>
    <div class="airoom-search-container">
    
        <input type="text" id="airoom-zipCodeCityInput" placeholder="Enter city, state, zip or address">
        <button id="airoom-searchButton">Search</button>
        <div id="airoom-suggestions-container"></div>
        <div id="airoom-message"></div>
    </div>
    <ul id="airoom-location-list" style="display: none;">
        <li data-zip="60004,60005" data-city="Arlington Heights" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/arlington-heights-remodeling/"></li>
        <li data-zip="60502,60504,60505,60506" data-city="Aurora" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/aurora-remodeling-experts/"></li>
        <li data-zip="60010,60011,60084" data-city="Barrington" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/southbarrington-remodeling-experts/"></li>
        <li data-zip="60010" data-city="Barrington Hills" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/barringtonhills-remodeling-experts/"></li>
       <li data-zip="60643" data-city="Beverly" data-state="IL" data-url="#"></li>
       <li data-zip="60616" data-city="Bronzeville" data-state="IL" data-url="#"></li>
       <li data-zip="60647,60614" data-city="Bucktown" data-state="IL" data-url="#"></li>
        <li data-zip="60089" data-city="Buffalo Grove" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/buffalogrove-remodeling-experts/"></li>
        <li data-zip="60527" data-city="Burr Ridge" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/burrridge-remodeling-experts/"></li>
         <li data-zip="60611" data-city="Cathedral District" data-state="IL" data-url="#">
        <li data-zip="60601,60625,60607,60614,60622,60654" data-city="Chicago" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/chicago-remodeling-experts/"></li>
        <li data-zip="60514" data-city="Clarendon Hills" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/clarendonhills-remodeling-experts/"></li>
        <li data-zip="60012,60014" data-city="Crystal Lake" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/crystallake-remodeling-experts/"></li>
        <li data-zip="60010" data-city="Deer Park" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/deerpark-remodeling-experts/"></li>
        <li data-zip="60015" data-city="Deerfield" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/deerfield-remodeling/"></li>
        <li data-zip="60016,60018" data-city="Des Plaines" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/desplaines-remodeling-experts/"></li>
        <li data-zip="60515,60516" data-city="Downers Grove" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/downersgrove-remodeling-experts/"></li>
        <li data-zip="60007,60009" data-city="Elk Grove Village" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/elkgrovevillage-remodeling-experts/"></li>
        <li data-zip="60126" data-city="Elmhurst" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/elmhurst-remodeling-experts/"></li>
        <li data-zip="60615" data-city="East Hyde PK" data-state="IL" data-url="#"></li>
        <li data-zip="60660" data-city="Edgewater" data-state="IL" data-url="#"></li>
        <li data-zip="60631" data-city="Edison Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60707" data-city="Elmwood Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60201,60202,60203" data-city="Evanston" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/evanston-remodeling/"></li>
        <li data-zip="60423" data-city="Frankfort" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/frankfort-remodeling-experts/"></li>
        <li data-zip="60137" data-city="Glen Ellyn" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/glenellyn-remodeling-experts/"></li>
        <li data-zip="60022" data-city="Glencoe" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/glencoe-remodeling-experts/"></li>
        <li data-zip="60025,60026" data-city="Glenview" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/glenview-remodeling/"></li>
        <li data-zip="60610" data-city="Gold Coast" data-state="IL" data-url="#"></li>
         <li data-zip="60029" data-city="Golf" data-state="IL" data-url="#"></li>
        <li data-zip="60031" data-city="Gurnee" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/gurnee-remodeling-experts/"></li>
          <li data-zip="60639" data-city="Hanson Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60035" data-city="Highland Park" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/highland-park-remodeling/"></li>
        <li data-zip="60521" data-city="Hinsdale" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/hinsdale-remodeling-experts/"></li>
        <li data-zip="60169,60192" data-city="Hoffman Estates" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/hoffmanestates-remodeling-experts/"></li>
        <li data-zip="60637" data-city="Hyde PK" data-state="IL" data-url="#"></li>
        <li data-zip="60010" data-city="Inverness" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/inverness-remodeling-experts/"></li>
        <li data-zip="60618" data-city="Irving Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60143" data-city="Itasca" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/itasca-remodeling-experts/"></li>
         <li data-zip="60630" data-city="Jefferson Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60043" data-city="Kenilworth" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/kenilworth-remodeling-experts/"></li>
        <li data-zip="60525" data-city="La Grange" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lagrange-remodeling-experts/"></li>
        <li data-zip="60526" data-city="La Grange Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60084" data-city="Lake Barrington" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lakebarrington-remodeling-experts/"></li>
        <li data-zip="60044" data-city="Lake Bluff" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lakebluff-remodeling-experts/"></li>
        <li data-zip="60045" data-city="Lake Forest" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lake-forest-remodeling/"></li>
        <li data-zip="60613" data-city="Lakeview" data-state="IL" data-url="#"></li>
        <li data-zip="60657" data-city="Lakeview Central" data-state="IL" data-url="#"></li>
        <li data-zip="60047" data-city="Lake Zurich" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lakezurich-remodeling-experts/"></li>
        <li data-zip="60439" data-city="Lemont" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lemont-remodeling-experts/"></li>
        <li data-zip="60048" data-city="Libertyville" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/libertyville-remodeling-experts/"></li>
        <li data-zip="60069" data-city="Lincolnshire" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lincolnshire-remodeling-experts/"></li>
        <li data-zip="60712" data-city="Lincolnwood" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/lincolnwood-remodeling/"></li>
        <li data-zip="60047,60049" data-city="Long Grove" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/long-grove-remodeling/"></li>
         <li data-zip="60604,60603,60606,60602" data-city="Loop" data-state="IL" data-url="#"></li>
         <li data-zip="60157" data-city="Medinah" data-state="IL" data-url="#"></li>
         <li data-zip="60646" data-city="Middle Edgebrook" data-state="IL" data-url="#"></li>
        <li data-zip="60053" data-city="Morton Grove" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/mortongrove-remodeling-experts/"></li>
          <li data-zip="60655" data-city="Mt. Greenwood" data-state="IL" data-url="#"></li>
          <li data-zip="60056" data-city="Mt. Prospect" data-state="IL" data-url="#"></li>
        <li data-zip="60060" data-city="Mundelein" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/mundelein-remodeling-experts/"></li>
        <li data-zip="60540,60563,60564,60565" data-city="Naperville" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/naperville-remodeling-experts/"></li>
        <li data-zip="60642,60612" data-city="Near North Side" data-state="IL" data-url="#"></li>
        <li data-zip="60714" data-city="Niles" data-state="IL" data-url="#"></li>
        <li data-zip="60634" data-city="Norridge" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/norridge-remodeling-experts/"></li>
        <li data-zip="60010" data-city="North Barrington" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/northbarrington-remodeling-experts/"></li>
        <li data-zip="60062,60065" data-city="Northbrook" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/northbrook-remodeling/"></li>
        <li data-zip="60093" data-city="Northfield" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/northfield-remodeling-experts/"></li>
        <li data-zip="60523" data-city="Oak Brook" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/oakbrook-remodeling-experts/"></li>
        <li data-zip="60301,60302,60304" data-city="Oak Park" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/oak-park-remodeling-experts/"></li>
         <li data-zip="60641" data-city="Old Irving Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60462,60467" data-city="Orland Park" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/orlandpark-remodeling-experts/"></li>
        <li data-zip="60067,60074" data-city="Palatine" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/palatine-remodeling-experts/"></li>
        <li data-zip="60465" data-city="Palos Hills" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/paloshills-remodeling-experts/"></li>
        <li data-zip="60068" data-city="Park Ridge" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/park-ridge-remodeling/"></li>
        <li data-zip="60544,60585" data-city="Plainfield" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/plainfield-remodeling-experts/"></li>
        <li data-zip="60659" data-city="Peterson Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60305" data-city="River Forest" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/riverforest-remodeling-experts/"></li>
        <li data-zip="60015,60070" data-city="Riverwoods" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/riverwoods-remodeling-experts/"></li>
       <li data-zip="60626" data-city="Rogers Pk" data-state="IL" data-url="#"></li>
        <li data-zip="60174,60175" data-city="Saint Charles" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/saintcharles-remodeling-experts/"></li>
        <li data-zip="60159,60168,60173" data-city="Schaumburg" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/schaumburg-remodeling-experts/"></li>
        <li data-zip="60076,60077" data-city="Skokie" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/skokie-remodeling-experts/"></li>
        <li data-zip="60010" data-city="South Barrington" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/southbarrington-remodeling-experts/"></li>
        <li data-zip="60605" data-city="South Loop" data-state="IL" data-url="#"></li>
         <li data-zip="60640" data-city="Uptown" data-state="IL" data-url="#"></li>
        <li data-zip="60061" data-city="Vernon Hills" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/vernonhills-remodeling-experts/"></li>
        <li data-zip="60645" data-city="West Ridge" data-state="IL" data-url="#"></li>
        <li data-zip="60661" data-city="West Side" data-state="IL" data-url="#"></li>
        <li data-zip="60558" data-city="Western Springs" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/westernsprings-remodeling-experts/"></li>
        <li data-zip="60559" data-city="Westmont" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/westmont-remodeling-experts/"></li>
        <li data-zip="60187,60189" data-city="Wheaton" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/wheaton-remodeling-experts/"></li>
        <li data-zip="60090" data-city="Wheeling" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/wheeling-remodeling-experts/"></li>
        <li data-zip="60091" data-city="Wilmette" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/wilmette-remodeling/"></li>
        <li data-zip="60190" data-city="Winfield" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/winfield-remodeling-experts/"></li>
        <li data-zip="60093" data-city="Winnetka" data-state="IL" data-url="https://www.airoom.com/airoom-project-near-you/winnetka-home-remodeling/"></li>
    </ul>
    <script src="script.js"></script>
</body>
</html>
<script>
// Encapsulate your script in an IIFE to avoid global conflicts
(function() {
    'use strict'; // Enforce stricter parsing and error handling
    const zipCodeCityInput = document.getElementById('airoom-zipCodeCityInput');
    const searchButton = document.getElementById('airoom-searchButton');
    const messageDiv = document.getElementById('airoom-message');
    const suggestionsContainer = document.getElementById('airoom-suggestions-container');
    const locationListElement = document.getElementById('airoom-location-list');
    // Consolidated data structure for easier lookup by zip and city
    const geoData = [];
    const zipToGeoMap = {};
    const cityToGeoMap = {};
    // Populate geoData from the hidden HTML list
    if (locationListElement) { // Ensure the element exists before trying to access its children
        Array.from(locationListElement.children).forEach(li => {
            const zips = li.dataset.zip ? li.dataset.zip.split(',') : [];
            const city = li.dataset.city ? li.dataset.city.toLowerCase() : '';
            const state = li.dataset.state || '';
            const url = li.dataset.url || '';
            const entry = {
                city: li.dataset.city, // Store original case for display
                state: state,
                zips: zips,
                url: url
            };
            geoData.push(entry);
            zips.forEach(zip => {
                zipToGeoMap[zip.trim()] = entry;
            });
            if (city && !cityToGeoMap[city]) {
                cityToGeoMap[city] = entry;
            }
        });
    }
    const displaySuggestions = (suggestions) => {
        if (!suggestionsContainer) return; // Add check
        suggestionsContainer.innerHTML = '';
        if (suggestions.length === 0) {
            suggestionsContainer.style.display = 'none';
            return;
        }
        suggestionsContainer.style.display = 'block';
        suggestions.forEach(item => {
            const suggestionDiv = document.createElement('div');
            suggestionDiv.classList.add('airoom-suggestion-item'); // Use prefixed class
            let displayText = `${item.city}, ${item.state}`;
            if (item.zips && item.zips.length > 0) {
                const displayedZips = item.zips.slice(0, 3).join(', ');
                if (item.zips.length > 3) {
                    displayText += ` (${displayedZips}...)`;
                } else {
                    displayText += ` (${displayedZips})`;
                }
            }
            suggestionDiv.textContent = displayText;
            suggestionDiv.dataset.city = item.city;
            suggestionDiv.dataset.url = item.url;
            suggestionDiv.addEventListener('click', () => {
                if (zipCodeCityInput) { // Add check
                    zipCodeCityInput.value = item.city;
                }
                suggestionsContainer.innerHTML = '';
                suggestionsContainer.style.display = 'none';
            });
            suggestionsContainer.appendChild(suggestionDiv);
        });
    };
    const handleInput = () => {
        if (!zipCodeCityInput || !messageDiv || !suggestionsContainer) return; // Add checks
        const input = zipCodeCityInput.value.trim().toLowerCase();
        messageDiv.textContent = '';
        if (input.length === 0) {
            suggestionsContainer.innerHTML = '';
            suggestionsContainer.style.display = 'none';
            return;
        }
        const filteredSuggestions = geoData.filter(item =>
            item.city.toLowerCase().startsWith(input) ||
            item.zips.some(zip => zip.startsWith(input))
        ).sort((a, b) => {
            const aStartsWith = a.city.toLowerCase().startsWith(input);
            const bStartsWith = b.city.toLowerCase().startsWith(input);
            if (aStartsWith && !bStartsWith) return -1;
            if (!aStartsWith && bStartsWith) return 1;
            return a.city.localeCompare(b.city);
        })
        .slice(0, 10);
        displaySuggestions(filteredSuggestions);
    };
    const redirectUser = () => {
        if (!zipCodeCityInput || !messageDiv || !suggestionsContainer) return; // Add checks
        const searchTerm = zipCodeCityInput.value.trim();
        messageDiv.textContent = '';
        suggestionsContainer.innerHTML = '';
        suggestionsContainer.style.display = 'none';
        let targetUrl = null;
        if (/^\d{5}$/.test(searchTerm)) {
            targetUrl = zipToGeoMap[searchTerm.toLowerCase()]?.url;
        }
        if (!targetUrl) {
            const normalizedSearchTerm = searchTerm.toLowerCase();
            targetUrl = cityToGeoMap[normalizedSearchTerm]?.url;
            if (!targetUrl) {
                const cityMatch = geoData.find(item =>
                    item.city.toLowerCase().includes(normalizedSearchTerm)
                );
                if (cityMatch) {
                    targetUrl = cityMatch.url;
                }
            }
        }
        if (targetUrl) {
            window.location.href = targetUrl;
        } else {
            messageDiv.textContent = `Sorry, we couldn't find a specific page for "${searchTerm}". Please try a different zip code or city. 🤷‍♀️`;
        }
    };
    // Event listeners
    // Add checks before adding event listeners to ensure elements exist
    if (zipCodeCityInput) {
        zipCodeCityInput.addEventListener('input', handleInput);
        zipCodeCityInput.addEventListener('focus', handleInput);
        zipCodeCityInput.addEventListener('keypress', (event) => {
            if (event.key === 'Enter') {
                redirectUser();
            }
        });
    }
    if (searchButton) {
        searchButton.addEventListener('click', redirectUser);
    }
    document.addEventListener('click', (event) => {
        if (suggestionsContainer && zipCodeCityInput && !suggestionsContainer.contains(event.target) && event.target !== zipCodeCityInput) {
            suggestionsContainer.style.display = 'none';
        }
    });
})(); // End of IIFE
</script>