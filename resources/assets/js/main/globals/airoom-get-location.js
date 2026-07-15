

window.addEventListener('DOMContentLoaded', () => {

    if(document.querySelector('.page-template-template-dynamic-headline-with-location')) {


        if (navigator.geolocation) {
            const theMarkets = markets;

            navigator.geolocation.getCurrentPosition((position) => {
                const pos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                const geocoder = new google.maps.Geocoder();

                geocoder
                    .geocode({location: pos})
                    .then((response) => {
                        if (response.results && response.results.length > 0) {
                            if (response.results[0] && response.results[0].address_components && response.results[0].address_components.length > 5) {
                                const state = response.results[0].address_components.find((x) => x.types[0] === 'administrative_area_level_1');
                                if (state && state.short_name === 'IL') {
                                    const locality = response.results[0].address_components.find((x) => x.types[0] === 'locality');

                                    const inMarket = theMarkets.find((x) => (x.city === locality.short_name && x.state === state.short_name) ||
                                        (x.city === locality.long_name && x.state === state.short_name));
                                    if(inMarket){
                                        const titleH1 = document.querySelector('.title-text .ant-typography.landing__main-title');
                                        if (titleH1) {
                                            // Append text after the existing text
                                            titleH1.innerHTML += '</br>' + inMarket.city;
                                        }else{
                                            const titleNoH1 = document.querySelector('.title-text');
                                            if(titleNoH1){
                                                const tmp = titleNoH1.innerHTML;
                                                titleNoH1.innerHTML = '<h1 class="ant-typography landing__main-title">' + inMarket.city + '</h1>' + tmp;
                                            }
                                        }
                                    }

                                }
                            }
                        }
                    })
                    .catch((e) => console.log("Geocoder failed due to: " + e));

            });

        }

    }

});
