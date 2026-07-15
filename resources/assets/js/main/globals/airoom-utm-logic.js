window.addEventListener('DOMContentLoaded', () => {

    const airoomUTMClass = document.querySelectorAll('.airoom-utm');
    if (airoomUTMClass.length) {

        let airoomUtms;
        if (sessionStorage.getItem('airoomUTM')) {
            airoomUtms = JSON.parse(sessionStorage.getItem('airoomUTM'));
        }

        if (airoomUtms) {
            utmArray = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_id', 'utm_term'];

            airoomUTMClass.forEach((e) => {

                for(i = 0; i< utmArray.length; i++) {
                    const input = document.createElement("input");

                    input.setAttribute("type", "hidden");

                    input.setAttribute("id", utmArray[i]);

                    input.setAttribute("name", utmArray[i]);

                    input.setAttribute("value", airoomUtms[utmArray[i]]);

                    e.querySelector('form').appendChild(input);
                }


            });
        }

        let airoomUtmSourcePlatform;
        if (sessionStorage.getItem('airoomUTMSourcePlatform')) {
            airoomUtmSourcePlatform = JSON.parse(sessionStorage.getItem('airoomUTMSourcePlatform'));
        }

        if (airoomUtmSourcePlatform) {
            utmArray = ['utm_source_platform'];

            airoomUTMClass.forEach((e) => {

                for(i = 0; i< utmArray.length; i++) {
                    const input = document.createElement("input");

                    input.setAttribute("type", "hidden");

                    input.setAttribute("id", utmArray[i]);

                    input.setAttribute("name", utmArray[i]);

                    input.setAttribute("value", airoomUtmSourcePlatform[utmArray[i]]);

                    e.querySelector('form').appendChild(input);
                }


            });
        }

    }

});
