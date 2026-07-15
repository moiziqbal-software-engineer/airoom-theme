if(airoomUTM.airoom_utms) {
    const airoom_utms = airoomUTM.airoom_utms;

    if (!sessionStorage.getItem('airoomUTM')) {
        sessionStorage.setItem('airoomUTM', airoom_utms);
    }
}
