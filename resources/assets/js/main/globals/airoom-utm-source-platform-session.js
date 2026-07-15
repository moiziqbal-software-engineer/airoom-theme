if(airoomUTMSourcePlatform.airoom_utm_source_platform) {
    const airoom_utm_source_platform = airoomUTMSourcePlatform.airoom_utm_source_platform;

    if (!sessionStorage.getItem('airoomUTMSourcePlatform')) {
        sessionStorage.setItem('airoomUTMSourcePlatform', airoom_utm_source_platform);
    }
}
