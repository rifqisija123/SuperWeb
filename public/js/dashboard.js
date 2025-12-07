var map = L.map('map').setView([-6.2, 106.816666], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var locations = [
        { name: "Lokasi 1", lat: -6.2101, lng: 106.8451 },
        { name: "Lokasi 2", lat: -6.2098, lng: 106.8462 },
        { name: "Lokasi 3", lat: -6.2112, lng: 106.8449 },
        { name: "Lokasi 4", lat: -6.2120, lng: 106.8475 },
        { name: "Lokasi 5", lat: -6.2133, lng: 106.8458 },
    ];

    for (let i = 1; i <= 300; i++) {
        locations.push({
            name: "Lokasi " + i,
            lat: -6.0 - Math.random() * 0.5,   
            lng: 106.7 + Math.random() * 0.4   
        });
    }

    locations.forEach(loc => {
        L.marker([loc.lat, loc.lng])
            .addTo(map)
            .bindPopup(`<b>${loc.name}</b><br>Lat: ${loc.lat}<br>Lng: ${loc.lng}`);
    });