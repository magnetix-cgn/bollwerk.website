(() => {
    const clubLabel = document.getElementById('arrival-map').dataset.clubLabel;
    const clubText = document.createElement('span');
    clubText.textContent = clubLabel;
    const clubPopup = document.createElement('span');
    clubPopup.append(clubLabel, document.createElement('br'), 'Hohenzollernring 89–93');
    const stationLabel = document.getElementById('arrival-map').dataset.stationLabel;
    const map = L.map('arrival-map', {scrollWheelZoom: false});
    const club = [50.9420093, 6.9400245];
    const station = [50.940548, 6.939951];
    map.attributionControl.setPrefix(false);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">https://www.openstreetmap.org/copyright</a>',
    }).addTo(map);
    L.marker(club, {title: clubLabel, icon: L.divIcon({className: 'map-pin club-pin', iconSize: [18, 18]})})
        .addTo(map).bindTooltip(clubText, {permanent: true, direction: 'top'})
        .bindPopup(clubPopup);
    L.marker(station, {title: stationLabel, icon: L.divIcon({className: 'map-pin station-pin', iconSize: [18, 18]})})
        .addTo(map).bindTooltip('Friesenplatz', {permanent: true, direction: 'bottom'})
        .bindPopup(stationLabel + ' · KVB');
    map.fitBounds([club, station], {padding: [45, 50], maxZoom: 18});
})();
