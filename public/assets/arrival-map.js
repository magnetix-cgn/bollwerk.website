(() => {
    const stationLabel = document.getElementById('arrival-map').dataset.stationLabel;
    const map = L.map('arrival-map', {scrollWheelZoom: false});
    const club = [50.9420093, 6.9400245];
    const station = [50.940548, 6.939951];
    map.attributionControl.setPrefix(false);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">https://www.openstreetmap.org/copyright</a>',
    }).addTo(map);
    L.marker(club, {title: 'Bollwerk Köln', icon: L.divIcon({className: 'map-pin club-pin', iconSize: [18, 18]})})
        .addTo(map).bindTooltip('Bollwerk Köln', {permanent: true, direction: 'top'})
        .bindPopup('Bollwerk Köln<br>Hohenzollernring 89–93');
    L.marker(station, {title: stationLabel, icon: L.divIcon({className: 'map-pin station-pin', iconSize: [18, 18]})})
        .addTo(map).bindTooltip('Friesenplatz', {permanent: true, direction: 'bottom'})
        .bindPopup(stationLabel + ' · KVB');
    map.fitBounds([club, station], {padding: [45, 50], maxZoom: 18});
})();
